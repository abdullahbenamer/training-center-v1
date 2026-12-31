<?php

declare(strict_types=1);

/**
 * Participant Model
 *
 * Handles participant database operations.
 */
final class ParticipantModel extends Model
{
    /**
     * Retrieve participants with optional search and status filters.
     */

    public function all(array $filters = []): array
    {
        $sql = "
        SELECT
            p.participant_id,
            p.participant_code,
            p.full_name,
            p.full_name_ar,
            p.national_id,
            p.passport_number,
            p.email,
            p.mobile,
            p.gender,
            p.is_active,
            n.nationality_name,
            n.nationality_name_ar,
            (
                SELECT COUNT(*)
                FROM participant_enrollments pe
                WHERE pe.participant_id = p.participant_id
            ) AS enrollment_count
        FROM participants p
        LEFT JOIN nationalities n
            ON n.nationality_id = p.nationality_id
        WHERE 1 = 1
    ";

        $params = [];

        // Search filter
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $search = '%' . $search . '%';

            $sql .= "
            AND (
                p.participant_code LIKE :search_code
                OR p.full_name LIKE :search_name
                OR p.full_name_ar LIKE :search_name_ar
                OR p.national_id LIKE :search_national_id
                OR p.passport_number LIKE :search_passport
                OR p.email LIKE :search_email
                OR p.mobile LIKE :search_mobile
            )
        ";

            $params['search_code'] = $search;
            $params['search_name'] = $search;
            $params['search_name_ar'] = $search;
            $params['search_national_id'] = $search;
            $params['search_passport'] = $search;
            $params['search_email'] = $search;
            $params['search_mobile'] = $search;
        }

        // Status filter
        $status = $filters['status'] ?? '';

        if ($status === 'active') {
            $sql .= " AND p.is_active = 1";
        } elseif ($status === 'inactive') {
            $sql .= " AND p.is_active = 0";
        }

        $sql .= "
        ORDER BY p.participant_id DESC
    ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find one participant by database ID.
     */
    public function find(int $participantId): ?array
    {
        $sql = "
            SELECT
                p.*,
                n.nationality_name,
                n.nationality_name_ar,
                c.country_name,
                c.country_name_ar
            FROM participants p
            LEFT JOIN nationalities n
                ON n.nationality_id = p.nationality_id
            LEFT JOIN countries c
                ON c.country_id = n.country_id
            WHERE p.participant_id = :participant_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'participant_id' => $participantId
        ]);

        $participant = $stmt->fetch(PDO::FETCH_ASSOC);

        return $participant ?: null;
    }

    /**
     * Retrieve the complete training enrollment history
     * for one participant.
     *
     * Includes course, event, group, customer,
     * enrollment status, dates, and agreed fee.
     */
    public function enrollmentHistory(int $participantId): array
    {
        if ($participantId <= 0) {
            return [];
        }

        return $this->fetchAll("
        SELECT
            pe.enrollment_id,
            pe.participant_id,
            pe.event_id,
            pe.group_id,

            pe.enrollment_date,
            pe.agreed_fee,
            pe.currency_code,
            pe.status AS enrollment_status,
            pe.notes AS enrollment_notes,

            tg.group_number,
            tg.group_name,
            tg.group_name_ar,

            te.event_number,
            te.start_date,
            te.end_date,
            te.status AS event_status,

            tc.course_title,
            tc.course_title_ar,

            c.customer_name,
            c.customer_name_ar,

            cur.currency_symbol

        FROM participant_enrollments pe

        INNER JOIN training_groups tg
            ON tg.group_id = pe.group_id
           AND tg.event_id = pe.event_id

        INNER JOIN training_events te
            ON te.event_id = pe.event_id

        INNER JOIN training_courses tc
            ON tc.course_id = te.course_id

        LEFT JOIN customers c
            ON c.customer_id = tg.customer_id

        LEFT JOIN currencies cur
            ON cur.currency_code = pe.currency_code

        WHERE pe.participant_id = :participant_id

        ORDER BY
            te.start_date DESC,
            pe.enrollment_id DESC
    ", [
            'participant_id' => $participantId
        ]);
    }

    /**
     * Retrieve active nationalities for the form dropdown.
     */
    public function activeNationalities(): array
    {
        $sql = "
            SELECT
                nationality_id,
                nationality_name,
                nationality_name_ar,
                country_id
            FROM nationalities
            WHERE is_active = 1
            ORDER BY nationality_name ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Create a participant and generate a permanent participant number.
     *
     * Format: P-000001
     *
     * The number is derived from the AUTO_INCREMENT participant_id.
     */
    public function create(array $data): int
    {
        $data = $this->validateData($data);

        try {
            $this->db->beginTransaction();

            $sql = "
              INSERT INTO participants (
    participant_code,
    full_name,
    full_name_ar,
    photo_path,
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
    NULL,
    :full_name,
    :full_name_ar,
    :photo_path,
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
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute($data);

            $participantId = (int) $this->db->lastInsertId();

            if ($participantId <= 0) {
                throw new RuntimeException(
                    'Unable to generate participant ID.'
                );
            }

            $participantCode = 'P-' . str_pad(
                (string) $participantId,
                6,
                '0',
                STR_PAD_LEFT
            );

            $update = $this->db->prepare("
                UPDATE participants
                SET participant_code = :participant_code
                WHERE participant_id = :participant_id
            ");

            $update->execute([
                'participant_code' => $participantCode,
                'participant_id' => $participantId
            ]);

            $this->db->commit();

            return $participantId;
        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Update participant personal information.
     *
     * Participant number is deliberately excluded.
     */
    public function update(int $participantId, array $data): void
    {
        if ($participantId <= 0) {
            throw new InvalidArgumentException(
                'Invalid participant ID.'
            );
        }

        $data = $this->validateData($data);

        $data['participant_id'] = $participantId;

        $sql = "
            UPDATE participants SET
                full_name = :full_name,
                full_name_ar = :full_name_ar,
                national_id = :national_id,
                passport_number = :passport_number,
                email = :email,
                mobile = :mobile,
                gender = :gender,
                nationality_id = :nationality_id,
                date_of_birth = :date_of_birth,
                notes = :notes
            WHERE participant_id = :participant_id
        ";

        $stmt = $this->db->prepare($sql);

        // Photo is managed separately by updatePhotoPath().
        unset($data['photo_path']);

        $stmt->execute($data);

        if ($stmt->rowCount() === 0 && !$this->find($participantId)) {
            throw new RuntimeException(
                'Participant not found.'
            );
        }
    }
    /**
     * Update participant photo path.
     *
     * This method is separate from personal information
     * updates to prevent accidental photo removal.
     */
    public function updatePhotoPath(
        int $participantId,
        ?string $photoPath
    ): void {
        if ($participantId <= 0) {
            throw new InvalidArgumentException(
                'Invalid participant ID.'
            );
        }

        $photoPath = $this->nullableString($photoPath);

        $stmt = $this->db->prepare("
        UPDATE participants
        SET photo_path = :photo_path
        WHERE participant_id = :participant_id
    ");

        $stmt->execute([
            'photo_path' => $photoPath,
            'participant_id' => $participantId
        ]);

        if (
            $stmt->rowCount() === 0 &&
            !$this->find($participantId)
        ) {
            throw new RuntimeException(
                'Participant not found.'
            );
        }
    }

    /**
     * Deactivate a participant.
     */
    public function deactivate(int $participantId): void
    {
        $this->changeStatus($participantId, 0);
    }

    /**
     * Permanently delete a participant only when no
     * enrollment or payment history exists.
     */
    public function delete(int $participantId): void
    {
        if ($participantId <= 0) {
            throw new InvalidArgumentException(
                'Invalid participant ID.'
            );
        }

        $this->db->beginTransaction();

        try {
            // Lock the participant record.
            $participant = $this->fetchOne("
            SELECT participant_id
            FROM participants
            WHERE participant_id = :participant_id
            FOR UPDATE
        ", [
                'participant_id' => $participantId
            ]);

            if (!$participant) {
                throw new RuntimeException(
                    'Participant not found.'
                );
            }

            // Check enrollment history.
            $enrollmentCount = $this->fetchOne("
            SELECT COUNT(*) AS total
            FROM participant_enrollments
            WHERE participant_id = :participant_id
        ", [
                'participant_id' => $participantId
            ]);

            if ((int) ($enrollmentCount['total'] ?? 0) > 0) {
                throw new RuntimeException(
                    'PARTICIPANT_HAS_ENROLLMENT_HISTORY'
                );
            }

            // Check direct customer payment references.
            $paymentCount = $this->fetchOne("
            SELECT COUNT(*) AS total
            FROM customer_payments
            WHERE participant_id = :participant_id
        ", [
                'participant_id' => $participantId
            ]);

            if ((int) ($paymentCount['total'] ?? 0) > 0) {
                throw new RuntimeException(
                    'PARTICIPANT_HAS_PAYMENT_HISTORY'
                );
            }

            // Safe to delete.
            $this->execute("
            DELETE FROM participants
            WHERE participant_id = :participant_id
        ", [
                'participant_id' => $participantId
            ]);

            $this->db->commit();
        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Activate a participant.
     */
    public function activate(int $participantId): void
    {
        $this->changeStatus($participantId, 1);
    }

    /**
     * Update participant active status.
     */
    private function changeStatus(
        int $participantId,
        int $status
    ): void {
        if ($participantId <= 0) {
            throw new InvalidArgumentException(
                'Invalid participant ID.'
            );
        }

        $stmt = $this->db->prepare("
            UPDATE participants
            SET is_active = :status
            WHERE participant_id = :participant_id
        ");

        $stmt->execute([
            'status' => $status,
            'participant_id' => $participantId
        ]);

        if ($stmt->rowCount() === 0 && !$this->find($participantId)) {
            throw new RuntimeException(
                'Participant not found.'
            );
        }
    }


    private function validateData(array $data): array
    {
        $fullName = trim((string) ($data['full_name'] ?? ''));
        $fullNameAr = trim((string) ($data['full_name_ar'] ?? ''));

        // Arabic full name is mandatory.
        // English full name is optional.
        if ($fullNameAr === '') {
            throw new InvalidArgumentException(
                'Participant Arabic name is required.'
            );
        }

        $email = trim((string) ($data['email'] ?? ''));

        if (
            $email !== '' &&
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new InvalidArgumentException(
                'Invalid email address.'
            );
        }

     $gender = strtoupper(
    trim((string) ($data['gender'] ?? ''))
);

if ($gender === '') {
    throw new InvalidArgumentException(
        'Participant gender is required.'
    );
}

if (!in_array($gender, ['MALE', 'FEMALE'], true)) {
    throw new InvalidArgumentException(
        'Invalid gender value.'
    );
}

        $dateOfBirth = trim(
            (string) ($data['date_of_birth'] ?? '')
        );

        if ($dateOfBirth !== '') {
            $date = DateTime::createFromFormat(
                '!Y-m-d',
                $dateOfBirth
            );

            if (
                !$date ||
                $date->format('Y-m-d') !== $dateOfBirth
            ) {
                throw new InvalidArgumentException(
                    'Invalid date of birth.'
                );
            }
        }

        $nationalityId = $data['nationality_id'] ?? null;

        if ($nationalityId === '' || $nationalityId === null) {
            $nationalityId = null;
        } else {
            $nationalityId = filter_var(
                $nationalityId,
                FILTER_VALIDATE_INT
            );

            if ($nationalityId === false || $nationalityId <= 0) {
                throw new InvalidArgumentException(
                    'Invalid nationality.'
                );
            }
        }

        return [
            'full_name' => $fullName !== '' ? $fullName : null,

            'full_name_ar' => $fullNameAr,

            'photo_path' => $this->nullableString(
                $data['photo_path'] ?? null
            ),

            'national_id' => $this->nullableString(
                $data['national_id'] ?? null
            ),

            'passport_number' => $this->nullableString(
                $data['passport_number'] ?? null
            ),

            'email' => $email !== '' ? $email : null,

            'mobile' => $this->nullableString(
                $data['mobile'] ?? null
            ),

            'gender' => $gender !== '' ? $gender : null,

            'nationality_id' => $nationalityId,

            'date_of_birth' => $dateOfBirth !== ''
                ? $dateOfBirth
                : null,

            'notes' => $this->nullableString(
                $data['notes'] ?? null
            )
        ];
    }


    /**
     * Convert empty strings to NULL.
     */
    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value !== '' ? $value : null;
    }
}
