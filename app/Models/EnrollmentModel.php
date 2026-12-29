<?php

declare(strict_types=1);

final class EnrollmentModel extends Model
{
    /**
     * Return a group with its event and pricing information.
     */
    public function findGroup(int $groupId): ?array
    {
        return $this->fetchOne("
            SELECT
                tg.group_id,
                tg.group_number,
                tg.group_name,
                tg.group_name_ar,
                tg.event_id,
                tg.customer_id,
                tg.agreed_fee_per_participant,
                tg.currency_code,
                tg.status AS group_status,

                te.event_number,
                te.start_date,
                te.end_date,
                te.status AS event_status,

                tc.course_title,
                tc.course_title_ar,

                c.customer_name,
                c.customer_name_ar,

                cur.currency_symbol

            FROM training_groups tg

            INNER JOIN training_events te
                ON te.event_id = tg.event_id

            INNER JOIN training_courses tc
                ON tc.course_id = te.course_id

            LEFT JOIN customers c
                ON c.customer_id = tg.customer_id

            LEFT JOIN currencies cur
                ON cur.currency_code = tg.currency_code

            WHERE tg.group_id = :group_id
            LIMIT 1
        ", [
            'group_id' => $groupId
        ]);
    }


    /**
     * Return participants enrolled in a group.
     */
    public function allByGroup(int $groupId): array
    {
        return $this->fetchAll("
            SELECT
                pe.enrollment_id,
                pe.participant_id,
                pe.employee_number,
                pe.position,
                pe.department,
                pe.enrollment_date,
                pe.agreed_fee,
                pe.currency_code,
                pe.status AS enrollment_status,
                pe.notes AS enrollment_notes,

                p.participant_code,
                p.full_name,
                p.full_name_ar,
                p.email,
                p.mobile,
                p.national_id,
                p.passport_number

            FROM participant_enrollments pe

            INNER JOIN participants p
                ON p.participant_id = pe.participant_id

            WHERE pe.group_id = :group_id

            ORDER BY
                p.full_name ASC,
                pe.enrollment_id ASC
        ", [
            'group_id' => $groupId
        ]);
    }


    /**
     * Search existing participants.
     *
     * This method only suggests possible matches.
     * It never automatically merges participants.
     */
    public function searchParticipants(string $search): array
    {
        $search = trim($search);

        if ($search === '') {
            return [];
        }

        $term = '%' . $search . '%';

        return $this->fetchAll("
            SELECT
                participant_id,
                participant_code,
                full_name,
                full_name_ar,
                national_id,
                passport_number,
                email,
                mobile

            FROM participants

            WHERE is_active = 1
              AND (
                    full_name LIKE :name_en
                    OR full_name_ar LIKE :name_ar
                    OR participant_code LIKE :code
                    OR national_id LIKE :national_id
                    OR passport_number LIKE :passport
                    OR email LIKE :email
                    OR mobile LIKE :mobile
              )

            ORDER BY full_name ASC
            LIMIT 30
        ", [
            'name_en' => $term,
            'name_ar' => $term,
            'code' => $term,
            'national_id' => $term,
            'passport' => $term,
            'email' => $term,
            'mobile' => $term
        ]);
    }

    /**
     * Find possible duplicate participant records by exact name.
     *
     * Names are normalized for case and repeated whitespace.
     * Matching records are returned for user review.
     * No records are merged or modified.
     */
    public function findPossibleMatches(
        string $fullName,
        string $fullNameAr = ''
    ): array {

        $fullName = $this->normalizeName($fullName);
        $fullNameAr = $this->normalizeName($fullNameAr);

        if ($fullName === '' && $fullNameAr === '') {
            return [];
        }

        $conditions = [];
        $params = [];

        if ($fullName !== '') {
            $conditions[] = "
            LOWER(TRIM(full_name)) = LOWER(:full_name)
        ";

            $params['full_name'] = $fullName;
        }

        if ($fullNameAr !== '') {
            $conditions[] = "
            LOWER(TRIM(full_name_ar)) = LOWER(:full_name_ar)
        ";

            $params['full_name_ar'] = $fullNameAr;
        }

        $sql = "
        SELECT
            participant_id,
            participant_code,
            full_name,
            full_name_ar,
            national_id,
            passport_number,
            mobile,
            email,
            is_active

        FROM participants

        WHERE " . implode(' OR ', $conditions) . "

        ORDER BY full_name ASC

        LIMIT 20
    ";

        return $this->fetchAll($sql, $params);
    }


    /**
     * Normalize participant names before comparison.
     */
    private function normalizeName(string $name): string
    {
        $name = trim($name);

        $name = preg_replace('/\s+/u', ' ', $name) ?? $name;

        return mb_strtolower($name, 'UTF-8');
    }

     /**
     * Save multiple enrollments in one transaction.
     *
     * Each row must contain either:
     * - participant_id for an existing participant
     * - full_name_ar for a new participant (mandatory)
     *
     * English full_name is optional.
     * Possible name matches are not merged automatically.
     */
    public function addEnrollments(
        int $groupId,
        array $rows
    ): array {

        if ($groupId <= 0) {
            throw new InvalidArgumentException(
                'Invalid training group.'
            );
        }

        if (empty($rows)) {
            throw new InvalidArgumentException(
                'No participants were submitted.'
            );
        }

        if (count($rows) > 500) {
            throw new InvalidArgumentException(
                'A maximum of 500 participants can be processed at once.'
            );
        }

        $result = [
            'created' => 0,
            'reused' => 0,
            'enrolled' => 0
        ];

        $this->db->beginTransaction();

        try {

            // Lock group and event information.
            $group = $this->fetchOne("
                SELECT
                    tg.group_id,
                    tg.event_id,
                    tg.agreed_fee_per_participant,
                    tg.currency_code,
                    tg.status AS group_status,
                    te.status AS event_status

                FROM training_groups tg

                INNER JOIN training_events te
                    ON te.event_id = tg.event_id

                WHERE tg.group_id = :group_id

                FOR UPDATE
            ", [
                'group_id' => $groupId
            ]);

            if (!$group) {
                throw new RuntimeException(
                    'Training group not found.'
                );
            }

            if ($group['group_status'] !== 'ACTIVE') {
                throw new InvalidArgumentException(
                    'Participants can only be added to active groups.'
                );
            }

            if (in_array(
                $group['event_status'],
                ['COMPLETED', 'CANCELLED'],
                true
            )) {
                throw new InvalidArgumentException(
                    'Participants cannot be enrolled in a completed or cancelled event.'
                );
            }

            $eventId = (int) $group['event_id'];

            $fee = $group['agreed_fee_per_participant'];
            $currencyCode = $group['currency_code'];

            if ($fee === null || empty($currencyCode)) {
                throw new RuntimeException(
                    'The group must have a fee and currency before enrollment.'
                );
            }

            $seenParticipantIds = [];
            $seenNames = [];

            foreach ($rows as $index => $row) {

                if (!is_array($row)) {
                    throw new InvalidArgumentException(
                        'Invalid participant data at row ' . ($index + 1) . '.'
                    );
                }

                $participantId = (int) (
                    $row['participant_id'] ?? 0
                );

                $fullName = trim(
                    (string) ($row['full_name'] ?? '')
                );

                $fullNameAr = trim(
                    (string) ($row['full_name_ar'] ?? '')
                );

                // An existing participant must be explicitly selected.
                if ($participantId > 0) {

                    $participant = $this->fetchOne("
                        SELECT participant_id
                        FROM participants
                        WHERE participant_id = :participant_id
                          AND is_active = 1
                        LIMIT 1
                    ", [
                        'participant_id' => $participantId
                    ]);

                    if (!$participant) {
                        throw new InvalidArgumentException(
                            'Selected participant at row ' .
                                ($index + 1) .
                                ' does not exist or is inactive.'
                        );
                    }

                    if (isset($seenParticipantIds[$participantId])) {
                        throw new InvalidArgumentException(
                            'The same participant was selected more than once.'
                        );
                    }

                    $seenParticipantIds[$participantId] = true;

                    $result['reused']++;
                
                    } else {
                        
                
// Arabic full name is mandatory.
if ($fullNameAr === '') {
    throw new InvalidArgumentException(
        'Arabic full name is required at row ' .
        ($index + 1) . '.'
    );
}

// Arabic name must contain Arabic letters only.
// Arabic punctuation, spaces and diacritics are allowed.
if (preg_match('/\p{Arabic}/u', $fullNameAr) !== 1) {
    throw new InvalidArgumentException(
        'Arabic name must contain Arabic letters at row ' .
        ($index + 1) . '.'
    );
}

// Arabic name must not contain Latin letters.
if (preg_match('/\p{Latin}/u', $fullNameAr) === 1) {
    throw new InvalidArgumentException(
        'Arabic name must not contain Latin letters at row ' .
        ($index + 1) . '.'
    );
}

// English name is optional but must not contain Arabic letters.
if (
    $fullName !== '' &&
    preg_match('/\p{Arabic}/u', $fullName) === 1
) {
    throw new InvalidArgumentException(
        'English name must not contain Arabic letters at row ' .
        ($index + 1) . '.'
    );
}


                    // Normalize names before checking duplicates.
                    $nameKey = $this->normalizeName($fullName);
                    $nameArKey = $this->normalizeName($fullNameAr);

                    $hasPossibleDuplicate = false;

                    // Check duplicates within the current submission.
                    if (
                        $nameKey !== '' &&
                        isset($seenNames['en:' . $nameKey])
                    ) {
                        $hasPossibleDuplicate = true;
                    }

                    if (
                        $nameArKey !== '' &&
                        isset($seenNames['ar:' . $nameArKey])
                    ) {
                        $hasPossibleDuplicate = true;
                    }

                    // Check existing participant records in the database.
                    $possibleMatches = $this->findPossibleMatches(
                        $fullName,
                        $fullNameAr
                    );

                    if (!empty($possibleMatches)) {
                        $hasPossibleDuplicate = true;
                    }

                    // Require explicit confirmation from the user.
                    $duplicateConfirmed = filter_var(
                        $row['allow_duplicate_name'] ?? false,
                        FILTER_VALIDATE_BOOLEAN
                    );

                    if ($hasPossibleDuplicate && !$duplicateConfirmed) {
                        throw new InvalidArgumentException(
                            'Possible duplicate participant found at row ' .
                                ($index + 1) .
                                '. Please review and confirm before creating a new record: ' .
                                $fullNameAr
                        );
                    }

                    // Remember only names that were actually supplied.
                    if ($nameKey !== '') {
                        $seenNames['en:' . $nameKey] = true;
                    }

                    if ($nameArKey !== '') {
                        $seenNames['ar:' . $nameArKey] = true;
                    }

                    // Create participant record with personal information.
                    $stmt = $this->db->prepare("
                        INSERT INTO participants (
                            full_name,
                            full_name_ar,
                            national_id,
                            passport_number,
                            email,
                            mobile,
                            gender,
                            nationality_id,
                            date_of_birth,
                            notes,
                            is_active
                        ) VALUES (
                            :full_name,
                            :full_name_ar,
                            :national_id,
                            :passport_number,
                            :email,
                            :mobile,
                            :gender,
                            :nationality_id,
                            :date_of_birth,
                            :notes,
                            1
                        )
                    ");

                    $nationalityId = (int) (
                        $row['nationality_id'] ?? 0
                    );

                    $stmt->execute([
                        'full_name' => $fullName !== ''
                            ? $fullName
                            : null,

                        'full_name_ar' => $fullNameAr,

                        'national_id' => $this->nullableValue(
                            $row['national_id'] ?? null
                        ),

                        'passport_number' => $this->nullableValue(
                            $row['passport_number'] ?? null
                        ),

                        'email' => $this->nullableValue(
                            $row['email'] ?? null
                        ),

                        'mobile' => $this->nullableValue(
                            $row['mobile'] ?? null
                        ),

                        'gender' => $this->nullableValue(
                            $row['gender'] ?? null
                        ),

                        'nationality_id' => $nationalityId > 0
                            ? $nationalityId
                            : null,

                        'date_of_birth' => $this->nullableValue(
                            $row['date_of_birth'] ?? null
                        ),

                        'notes' => $this->nullableValue(
                            $row['participant_notes'] ?? null
                        )
                    ]);

                    $participantId = (int) $this->db->lastInsertId();

                    // Permanent participant number.
                    $participantCode = 'P-' . str_pad(
                        (string) $participantId,
                        6,
                        '0',
                        STR_PAD_LEFT
                    );

                    $stmt = $this->db->prepare("
                        UPDATE participants
                        SET participant_code = :participant_code
                        WHERE participant_id = :participant_id
                    ");

                    $stmt->execute([
                        'participant_code' => $participantCode,
                        'participant_id' => $participantId
                    ]);

                    $result['created']++;
                }

                // Check whether this participant already has an enrollment
                // in the same training event.
                $existingEnrollment = $this->fetchOne("
    SELECT
        pe.enrollment_id,
        pe.group_id,
        pe.status AS enrollment_status,
        pe.notes AS enrollment_notes,
        tg.group_number

    FROM participant_enrollments pe

    INNER JOIN training_groups tg
        ON tg.group_id = pe.group_id

    WHERE pe.participant_id = :participant_id
      AND pe.event_id = :event_id

    LIMIT 1

    FOR UPDATE
", [
                    'participant_id' => $participantId,
                    'event_id' => $eventId
                ]);

                if ($existingEnrollment) {

                  // An active enrollment must not be duplicated or moved.
if ($existingEnrollment['enrollment_status'] !== 'WITHDRAWN') {

    if ((int) $existingEnrollment['group_id'] === $groupId) {
        throw new InvalidArgumentException(
            'ENROLLMENT_ALREADY_IN_GROUP'
        );
    }

    throw new InvalidArgumentException(
        'ENROLLMENT_ALREADY_IN_OTHER_GROUP:' .
        $existingEnrollment['group_number']
    );
}

                    // The previous enrollment was withdrawn.
                    // Reactivate the existing record instead of inserting another one.
                    $existingNotes = trim(
                        (string) ($existingEnrollment['enrollment_notes'] ?? '')
                    );

                    $newNotes = trim(
                        (string) ($row['notes'] ?? '')
                    );

                    $reEnrollmentNote = 'Re-enrolled on ' . date('Y-m-d');

                    $notesParts = array_filter([
                        $existingNotes,
                        $reEnrollmentNote,
                        $newNotes
                    ], static fn(string $value): bool => $value !== '');

                    $updatedNotes = implode("\n", $notesParts);

                    $stmt = $this->db->prepare("
        UPDATE participant_enrollments
        SET
            group_id = :group_id,
            employee_number = :employee_number,
            position = :position,
            department = :department,
            enrollment_date = :enrollment_date,
            agreed_fee = :agreed_fee,
            currency_code = :currency_code,
            status = 'ENROLLED',
            notes = :notes
        WHERE enrollment_id = :enrollment_id
    ");

                    $stmt->execute([
                        'group_id' => $groupId,

                        'employee_number' => $this->nullableValue(
                            $row['employee_number'] ?? null
                        ),

                        'position' => $this->nullableValue(
                            $row['position'] ?? null
                        ),

                        'department' => $this->nullableValue(
                            $row['department'] ?? null
                        ),

                        'enrollment_date' => date('Y-m-d'),
                        'agreed_fee' => $fee,
                        'currency_code' => $currencyCode,
                        'notes' => $updatedNotes !== '' ? $updatedNotes : null,
                        'enrollment_id' => (int) $existingEnrollment['enrollment_id']
                    ]);

                    $result['enrolled']++;

                    // Do not insert a second enrollment record.
                    continue;
                }

                // Insert enrollment and preserve the group's
                // agreed fee as a historical snapshot.
                $stmt = $this->db->prepare("
                    INSERT INTO participant_enrollments (
                        participant_id,
                        event_id,
                        group_id,
                        employee_number,
                        position,
                        department,
                        enrollment_date,
                        agreed_fee,
                        currency_code,
                        status,
                        notes
                    ) VALUES (
                        :participant_id,
                        :event_id,
                        :group_id,
                        :employee_number,
                        :position,
                        :department,
                        :enrollment_date,
                        :agreed_fee,
                        :currency_code,
                        'ENROLLED',
                        :notes
                    )
                ");

                $stmt->execute([
                    'participant_id' => $participantId,
                    'event_id' => $eventId,
                    'group_id' => $groupId,

                    'employee_number' => $this->nullableValue(
                        $row['employee_number'] ?? null
                    ),

                    'position' => $this->nullableValue(
                        $row['position'] ?? null
                    ),

                    'department' => $this->nullableValue(
                        $row['department'] ?? null
                    ),

                    'enrollment_date' => date('Y-m-d'),

                    'agreed_fee' => $fee,
                    'currency_code' => $currencyCode,

                    'notes' => $this->nullableValue(
                        $row['notes'] ?? null
                    )
                ]);

                $result['enrolled']++;
            }

            $this->db->commit();

            return $result;
        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Withdraw a participant from a training group.
     *
     * The enrollment record is retained for historical purposes.
     */
    public function withdrawEnrollment(
        int $enrollmentId,
        int $groupId,
        string $reason = ''
    ): bool {

        if ($enrollmentId <= 0 || $groupId <= 0) {
            throw new InvalidArgumentException(
                'Invalid enrollment information.'
            );
        }

        $this->db->beginTransaction();

        try {

            $enrollment = $this->fetchOne("
            SELECT
                enrollment_id,
                participant_id,
                status

            FROM participant_enrollments

            WHERE enrollment_id = :enrollment_id
              AND group_id = :group_id

            LIMIT 1

            FOR UPDATE
        ", [
                'enrollment_id' => $enrollmentId,
                'group_id' => $groupId
            ]);

            if (!$enrollment) {
                throw new RuntimeException(
                    'Enrollment record not found.'
                );
            }

            if ($enrollment['status'] === 'WITHDRAWN') {
                throw new InvalidArgumentException(
                    'This participant has already been withdrawn.'
                );
            }

            $reason = trim($reason);

            $existingNotes = $this->fetchOne("
            SELECT notes
            FROM participant_enrollments
            WHERE enrollment_id = :enrollment_id
        ", [
                'enrollment_id' => $enrollmentId
            ]);

            $notes = trim((string) ($existingNotes['notes'] ?? ''));

            if ($reason !== '') {
                $withdrawalNote = 'Withdrawal reason: ' . $reason;

                $notes = $notes !== ''
                    ? $notes . "\n" . $withdrawalNote
                    : $withdrawalNote;
            }

            $stmt = $this->db->prepare("
            UPDATE participant_enrollments

            SET
                status = 'WITHDRAWN',
                notes = :notes

            WHERE enrollment_id = :enrollment_id
              AND group_id = :group_id
        ");

            $stmt->execute([
                'notes' => $notes !== '' ? $notes : null,
                'enrollment_id' => $enrollmentId,
                'group_id' => $groupId
            ]);

            $this->db->commit();

            return true;
        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
    /**
     * Convert empty values to NULL.
     */
    private function nullableValue($value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }
}
