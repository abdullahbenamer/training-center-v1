<?php
declare(strict_types=1);

final class TrainingEventModel extends Model
{
    
/**
 * List training events with optional search and filters.
 */
public function all(array $filters = []): array
{
    $sql = "
        SELECT
            te.*,
            tc.course_title,
            tc.course_title_ar,
            v.venue_name,
            v.venue_name_ar,
            q.quotation_number,
            c.customer_name,
            c.customer_name_ar,
            cur.currency_symbol
        FROM training_events te

        INNER JOIN training_courses tc
            ON tc.course_id = te.course_id

        LEFT JOIN venues v
            ON v.venue_id = te.venue_id

        LEFT JOIN quotation_courses qc
            ON qc.quotation_course_id = te.quotation_course_id

        LEFT JOIN quotations q
            ON q.quotation_id = qc.quotation_id

        LEFT JOIN customers c
            ON c.customer_id = q.customer_id

        LEFT JOIN currencies cur
            ON cur.currency_code = te.public_currency_code

        WHERE 1 = 1
    ";

    $params = [];

    if (!empty($filters['search'])) {
        $search = '%' . trim($filters['search']) . '%';

        $sql .= "
            AND (
                te.event_number LIKE :search_event
                OR tc.course_title LIKE :search_course
                OR tc.course_title_ar LIKE :search_course_ar
                OR q.quotation_number LIKE :search_quotation
                OR c.customer_name LIKE :search_customer
                OR c.customer_name_ar LIKE :search_customer_ar
            )
        ";

        $params['search_event'] = $search;
        $params['search_course'] = $search;
        $params['search_course_ar'] = $search;
        $params['search_quotation'] = $search;
        $params['search_customer'] = $search;
        $params['search_customer_ar'] = $search;
    }

    if (!empty($filters['status'])) {
        $sql .= " AND te.status = :status";

        $params['status'] = strtoupper(
            trim($filters['status'])
        );
    }

    if (!empty($filters['course_id'])) {
        $sql .= " AND te.course_id = :course_id";

        $params['course_id'] = (int) $filters['course_id'];
    }

    $sql .= "
        ORDER BY
            te.start_date DESC,
            te.event_id DESC
    ";

    return $this->fetchAll($sql, $params);
}


    /**
     * Find one training event by ID.
     */
    public function find(int $eventId): ?array
    {
        if ($eventId <= 0) {
            return null;
        }

        return $this->fetchOne("
            SELECT
                te.*,

                tc.course_title,
                tc.course_title_ar,

                v.venue_name,
                v.venue_name_ar,
                v.address AS venue_address,

                qc.duration,
                qc.duration_unit,
                qc.number_of_trainees,

                q.quotation_id,
                q.quotation_number,

                c.customer_name,
                c.customer_name_ar,

                cur.currency_name,
                cur.currency_name_ar,
                cur.currency_symbol

            FROM training_events te

            INNER JOIN training_courses tc
                ON tc.course_id = te.course_id

            LEFT JOIN venues v
                ON v.venue_id = te.venue_id

            LEFT JOIN quotation_courses qc
                ON qc.quotation_course_id = te.quotation_course_id

            LEFT JOIN quotations q
                ON q.quotation_id = qc.quotation_id

            LEFT JOIN customers c
                ON c.customer_id = q.customer_id

            LEFT JOIN currencies cur
                ON cur.currency_code = te.public_currency_code

            WHERE te.event_id = :event_id
            LIMIT 1
        ", [
            'event_id' => $eventId
        ]);
    }

    /**
     * Return active training courses.
     */
    public function activeCourses(): array
    {
        return $this->fetchAll("
            SELECT
                course_id,
                course_title,
                course_title_ar
            FROM training_courses
            WHERE is_active = 1
            ORDER BY course_title ASC
        ");
    }

    /**
     * Return active venues.
     */
    public function activeVenues(): array
    {
        return $this->fetchAll("
            SELECT
                venue_id,
                venue_name,
                venue_name_ar
            FROM venues
            WHERE is_active = 1
            ORDER BY venue_name ASC
        ");
    }

    /**
     * Return active currencies.
     */
    public function activeCurrencies(): array
    {
        return $this->fetchAll("
            SELECT
                currency_id,
                currency_code,
                currency_name,
                currency_name_ar,
                currency_symbol,
                decimal_places,
                is_base_currency
            FROM currencies
            WHERE is_active = 1
            ORDER BY
                is_base_currency DESC,
                currency_code ASC
        ");
    }

    /**
     * Return quotation course items whose latest
     * acceptance decision is ACCEPTED.
     *
     * Each accepted quotation item may be used to
     * create multiple training events.
     */
    public function acceptedQuotationCourseItems(): array
    {
        return $this->fetchAll("
            SELECT
                qc.quotation_course_id,
                qc.quotation_id,
                qc.course_id,
                qc.duration,
                qc.duration_unit,
                qc.number_of_trainees,
                qc.venue_id,

                tc.course_title,
                tc.course_title_ar,

                q.quotation_number,
                q.quotation_date,

                c.customer_name,
                c.customer_name_ar

            FROM quotation_courses qc

            INNER JOIN quotations q
                ON q.quotation_id = qc.quotation_id

            INNER JOIN training_courses tc
                ON tc.course_id = qc.course_id

            INNER JOIN customers c
                ON c.customer_id = q.customer_id

            INNER JOIN (
                SELECT
                    qai.quotation_course_id,
                    qai.decision
                FROM quotation_acceptance_items qai
                INNER JOIN quotation_acceptances qa
                    ON qa.acceptance_id = qai.acceptance_id
                INNER JOIN (
                    SELECT
                        qai2.quotation_course_id,
                        MAX(qa2.acceptance_id) AS latest_acceptance_id
                    FROM quotation_acceptance_items qai2
                    INNER JOIN quotation_acceptances qa2
                        ON qa2.acceptance_id = qai2.acceptance_id
                    GROUP BY qai2.quotation_course_id
                ) latest
                    ON latest.quotation_course_id =
                       qai.quotation_course_id
                   AND latest.latest_acceptance_id =
                       qa.acceptance_id
            ) latest_decision
                ON latest_decision.quotation_course_id =
                   qc.quotation_course_id

            WHERE latest_decision.decision = 'ACCEPTED'

            ORDER BY
                q.quotation_date DESC,
                q.quotation_id DESC,
                qc.quotation_course_id ASC
        ");
    }

    /**
     * Create a training event.
     *
     * If quotation_course_id is provided, course_id is
     * obtained from that accepted quotation course item.
     *
     * Otherwise, the event is created directly from
     * the selected master training course.
     */
    public function create(
        array $data,
        ?int $createdBy = null
    ): int {
        $this->validateEventData($data);

        $lockName = $this->eventNumberLockName();
        $lockAcquired = false;

        try {
            $lockAcquired = $this->acquireNumberLock($lockName);

            if (!$lockAcquired) {
                throw new RuntimeException(
                    'Could not obtain an event number. Please try again.'
                );
            }

            $this->db->beginTransaction();

            $quotationCourseId = $this->nullableInt(
                $data['quotation_course_id'] ?? null
            );

            $courseId = (int) ($data['course_id'] ?? 0);

            if ($quotationCourseId !== null) {
                $courseItem = $this->acceptedQuotationCourseItemForUpdate(
                    $quotationCourseId
                );

                if (!$courseItem) {
                    throw new RuntimeException(
                        'The selected quotation course item is not currently accepted.'
                    );
                }

                // The course must come from the accepted quotation item.
                $courseId = (int) $courseItem['course_id'];
            } else {
                $this->validateActiveCourse($courseId);
            }

            $eventNumber = $this->generateEventNumber();

            $stmt = $this->db->prepare("
                INSERT INTO training_events (
                    course_id,
                    quotation_course_id,
                    event_number,
                    start_date,
                    end_date,
                    venue_id,
                    public_fee_per_participant,
                    public_currency_code,
                    status,
                    notes,
                    created_by
                ) VALUES (
                    :course_id,
                    :quotation_course_id,
                    :event_number,
                    :start_date,
                    :end_date,
                    :venue_id,
                    :public_fee_per_participant,
                    :public_currency_code,
                    :status,
                    :notes,
                    :created_by
                )
            ");

            $stmt->execute([
                'course_id' => $courseId,
                'quotation_course_id' => $quotationCourseId,
                'event_number' => $eventNumber,
                'start_date' => $this->nullableValue(
                    $data['start_date'] ?? null
                ),
                'end_date' => $this->nullableValue(
                    $data['end_date'] ?? null
                ),
                'venue_id' => $this->nullableInt(
                    $data['venue_id'] ?? null
                ),
                'public_fee_per_participant' =>
                    $this->nullableValue(
                        $data['public_fee_per_participant'] ?? null
                    ),
                'public_currency_code' =>
                    $this->nullableValue(
                        $data['public_currency_code'] ?? null
                    ),
                'status' => strtoupper(trim(
                    (string) ($data['status'] ?? 'PLANNED')
                )),
                'notes' => $this->nullableValue(
                    $data['notes'] ?? null
                ),
                'created_by' => $createdBy
            ]);

            $eventId = (int) $this->db->lastInsertId();

            $this->db->commit();

            return $eventId;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;

        } finally {
            if ($lockAcquired) {
                $this->releaseNumberLock($lockName);
            }
        }
    }

    /**
     * Update an existing training event.
     *
     * The quotation source and master course cannot be
     * changed through this operation.
     */
    public function update(
        int $eventId,
        array $data
    ): bool {
        if ($eventId <= 0) {
            throw new InvalidArgumentException(
                'Invalid event ID.'
            );
        }

        $this->validateEventData($data);

        $this->db->beginTransaction();

        try {
            $event = $this->fetchOne("
                SELECT
                    event_id,
                    course_id,
                    quotation_course_id
                FROM training_events
                WHERE event_id = :event_id
                FOR UPDATE
            ", [
                'event_id' => $eventId
            ]);

            if (!$event) {
                throw new RuntimeException(
                    'Training event not found.'
                );
            }

            // Recheck the accepted quotation item.
            // This also protects events whose quotation
            // item has subsequently received a new decision.
            if ($event['quotation_course_id'] !== null) {
                $courseItem = $this->acceptedQuotationCourseItemForUpdate(
                    (int) $event['quotation_course_id']
                );

                if (
                    !$courseItem ||
                    (int) $courseItem['course_id'] !==
                    (int) $event['course_id']
                ) {
                    throw new RuntimeException(
                        'The linked quotation course item is no longer accepted. ' .
                        'The event cannot be updated.'
                    );
                }
            }

            $stmt = $this->db->prepare("
                UPDATE training_events
                SET
                    start_date = :start_date,
                    end_date = :end_date,
                    venue_id = :venue_id,
                    public_fee_per_participant =
                        :public_fee_per_participant,
                    public_currency_code = :public_currency_code,
                    status = :status,
                    notes = :notes
                WHERE event_id = :event_id
            ");

            $stmt->execute([
                'start_date' => $this->nullableValue(
                    $data['start_date'] ?? null
                ),
                'end_date' => $this->nullableValue(
                    $data['end_date'] ?? null
                ),
                'venue_id' => $this->nullableInt(
                    $data['venue_id'] ?? null
                ),
                'public_fee_per_participant' =>
                    $this->nullableValue(
                        $data['public_fee_per_participant'] ?? null
                    ),
                'public_currency_code' =>
                    $this->nullableValue(
                        $data['public_currency_code'] ?? null
                    ),
                'status' => strtoupper(trim(
                    (string) ($data['status'] ?? 'PLANNED')
                )),
                'notes' => $this->nullableValue(
                    $data['notes'] ?? null
                ),
                'event_id' => $eventId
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
 * Find and lock a quotation course item.
 *
 * Returns the item only if its latest recorded decision
 * is ACCEPTED.
 */
private function acceptedQuotationCourseItemForUpdate(
    int $quotationCourseId
): ?array {
    if ($quotationCourseId <= 0) {
        return null;
    }

    $item = $this->fetchOne("
        SELECT
            qc.quotation_course_id,
            qc.quotation_id,
            qc.course_id,
            qai.decision
        FROM quotation_courses qc

        INNER JOIN quotation_acceptance_items qai
            ON qai.quotation_course_id =
               qc.quotation_course_id

        INNER JOIN quotation_acceptances qa
            ON qa.acceptance_id = qai.acceptance_id

        WHERE qc.quotation_course_id = :course_item_id

        ORDER BY
            qa.acceptance_id DESC,
            qai.acceptance_item_id DESC

        LIMIT 1
        FOR UPDATE
    ", [
        'course_item_id' => $quotationCourseId
    ]);

    if (!$item || $item['decision'] !== 'ACCEPTED') {
        return null;
    }

    return $item;
}

    /**
     * Validate that a direct event uses an active course.
     */
    private function validateActiveCourse(int $courseId): void
    {
        if ($courseId <= 0) {
            throw new InvalidArgumentException(
                'Please select a training course.'
            );
        }

        $course = $this->fetchOne("
            SELECT course_id
            FROM training_courses
            WHERE course_id = :course_id
              AND is_active = 1
            LIMIT 1
        ", [
            'course_id' => $courseId
        ]);

        if (!$course) {
            throw new InvalidArgumentException(
                'The selected training course is invalid or inactive.'
            );
        }
    }

    /**
     * Validate event form data.
     */
    private function validateEventData(array $data): void
    {
        $allowedStatuses = [
            'PLANNED',
            'CONFIRMED',
            'IN_PROGRESS',
            'COMPLETED',
            'CANCELLED'
        ];

        $status = strtoupper(trim(
            (string) ($data['status'] ?? 'PLANNED')
        ));

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException(
                'Invalid training event status.'
            );
        }

        $startDate = $this->nullableValue(
            $data['start_date'] ?? null
        );

        $endDate = $this->nullableValue(
            $data['end_date'] ?? null
        );

        if ($startDate !== null && !$this->isValidDate($startDate)) {
            throw new InvalidArgumentException(
                'Invalid event start date.'
            );
        }

        if ($endDate !== null && !$this->isValidDate($endDate)) {
            throw new InvalidArgumentException(
                'Invalid event end date.'
            );
        }

        if (
            $startDate !== null &&
            $endDate !== null &&
            $endDate < $startDate
        ) {
            throw new InvalidArgumentException(
                'Event end date cannot be earlier than its start date.'
            );
        }

        $venueId = $this->nullableInt(
            $data['venue_id'] ?? null
        );

        if ($venueId !== null) {
            $venue = $this->fetchOne("
                SELECT venue_id
                FROM venues
                WHERE venue_id = :venue_id
                  AND is_active = 1
                LIMIT 1
            ", [
                'venue_id' => $venueId
            ]);

            if (!$venue) {
                throw new InvalidArgumentException(
                    'The selected venue is invalid or inactive.'
                );
            }
        }

        $fee = $this->nullableValue(
            $data['public_fee_per_participant'] ?? null
        );

        $currencyCode = $this->nullableValue(
            $data['public_currency_code'] ?? null
        );

        if ($fee !== null) {
            if (!is_numeric($fee) || (float) $fee < 0) {
                throw new InvalidArgumentException(
                    'Public fee must be a valid non-negative amount.'
                );
            }

            if ($currencyCode === null) {
                throw new InvalidArgumentException(
                    'Please select a currency for the public fee.'
                );
            }
        }

        if ($currencyCode !== null) {
            $currency = $this->fetchOne("
                SELECT currency_code
                FROM currencies
                WHERE currency_code = :currency_code
                  AND is_active = 1
                LIMIT 1
            ", [
                'currency_code' => strtoupper($currencyCode)
            ]);

            if (!$currency) {
                throw new InvalidArgumentException(
                    'The selected currency is invalid or inactive.'
                );
            }
        }
    }

    /**
     * Generate event number: EVT-YY-NNNN.
     */
    private function generateEventNumber(): string
    {
        $year = date('y');
        $prefix = 'EVT-' . $year . '-';

        $row = $this->fetchOne("
            SELECT MAX(
                CAST(
                    SUBSTRING(event_number, 8) AS UNSIGNED
                )
            ) AS last_number
            FROM training_events
            WHERE event_number LIKE :prefix
        ", [
            'prefix' => $prefix . '%'
        ]);

        $nextNumber = (int) ($row['last_number'] ?? 0) + 1;

        return $prefix . str_pad(
            (string) $nextNumber,
            4,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Return the event numbering lock name.
     */
    private function eventNumberLockName(): string
    {
        return 'training_event_number_' . date('y');
    }

    /**
     * Acquire a MySQL named lock.
     */
    private function acquireNumberLock(string $lockName): bool
    {
        $row = $this->fetchOne("
            SELECT GET_LOCK(:lock_name, 10) AS lock_result
        ", [
            'lock_name' => $lockName
        ]);

        return (int) ($row['lock_result'] ?? 0) === 1;
    }

    /**
     * Release a MySQL named lock.
     */
    private function releaseNumberLock(string $lockName): void
    {
        $this->fetchOne("
            SELECT RELEASE_LOCK(:lock_name) AS release_result
        ", [
            'lock_name' => $lockName
        ]);
    }

    /**
     * Validate YYYY-MM-DD dates.
     */
    private function isValidDate(string $value): bool
    {
        $date = \DateTime::createFromFormat('!Y-m-d', $value);

        return $date !== false &&
            $date->format('Y-m-d') === $value;
    }

    /**
     * Convert optional values to NULL.
     */
    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    /**
     * Convert optional strings to NULL.
     */
    private function nullableValue(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return trim((string) $value);
    }


/**
 * Retrieve instructors assigned to a training event.
 */
public function eventInstructors(int $eventId): array
{
    if ($eventId <= 0) {
        return [];
    }

    return $this->fetchAll("
        SELECT
            ei.event_instructor_id,
            ei.event_id,
            ei.instructor_id,
            ei.role,
            ei.agreed_daily_rate,
            ei.agreed_days,
            ei.total_agreed_amount,
            ei.currency_code,
            ei.notes,
            ei.created_at,

            i.instructor_code,
            i.full_name,
            i.full_name_ar,
            i.email,
            i.mobile

        FROM event_instructors ei

        INNER JOIN instructors i
            ON i.instructor_id = ei.instructor_id

        WHERE ei.event_id = :event_id

        ORDER BY
            ei.role ASC,
            i.full_name ASC,
            i.instructor_id ASC
    ", [
        'event_id' => $eventId
    ]);
}


/**
 * Retrieve active instructors not yet assigned to an event.
 */
public function availableInstructors(int $eventId): array
{
    if ($eventId <= 0) {
        return [];
    }

    return $this->fetchAll("
        SELECT
            i.instructor_id,
            i.instructor_code,
            i.full_name,
            i.full_name_ar,
            i.email,
            i.mobile,

            (
                SELECT GROUP_CONCAT(
                    DISTINCT tc.course_title
                    ORDER BY tc.course_title
                    SEPARATOR ', '
                )
                FROM instructor_courses ic
                INNER JOIN training_courses tc
                    ON tc.course_id = ic.course_id
                WHERE ic.instructor_id = i.instructor_id
            ) AS course_titles

        FROM instructors i

        WHERE i.is_active = 1

        AND NOT EXISTS (
            SELECT 1
            FROM event_instructors ei
            WHERE ei.instructor_id = i.instructor_id
              AND ei.event_id = :event_id
        )

        ORDER BY
            i.full_name ASC,
            i.instructor_id ASC
    ", [
        'event_id' => $eventId
    ]);
}



/**
 * Assign an instructor to a training event.
 *
 * Uses a per-instructor MySQL named lock to prevent
 * simultaneous conflicting assignments.
 *
 * Scheduling conflicts are rechecked while holding
 * the lock, immediately before inserting the assignment.
 */
public function assignInstructor(
    int $eventId,
    array $data,
    ?int $createdBy = null
): int {

    if ($eventId <= 0) {
        throw new InvalidArgumentException(
            'Invalid training event.'
        );
    }

    $instructorId = (int) ($data['instructor_id'] ?? 0);

    $role = trim((string) ($data['role'] ?? ''));

    $dailyRate = trim(
        (string) ($data['agreed_daily_rate'] ?? '')
    );

    $agreedDays = trim(
        (string) ($data['agreed_days'] ?? '')
    );

    $currencyCode = strtoupper(trim(
        (string) ($data['currency_code'] ?? 'USD')
    ));

    $notes = trim((string) ($data['notes'] ?? ''));

    $confirmed = ($data['confirm_conflicts'] ?? false) === true
        || ($data['confirm_conflicts'] ?? '') === '1';

    if ($instructorId <= 0) {
        throw new InvalidArgumentException(
            'Please select an instructor.'
        );
    }

    if (
        $dailyRate === '' ||
        !is_numeric($dailyRate) ||
        (float) $dailyRate < 0
    ) {
        throw new InvalidArgumentException(
            'Please enter a valid daily rate.'
        );
    }

    if (
        $agreedDays === '' ||
        !is_numeric($agreedDays) ||
        (float) $agreedDays <= 0
    ) {
        throw new InvalidArgumentException(
            'Agreed days must be greater than zero.'
        );
    }

    if ($currencyCode === '') {
        throw new InvalidArgumentException(
            'Please select a currency.'
        );
    }

    $dailyRateValue = round((float) $dailyRate, 2);
    $agreedDaysValue = round((float) $agreedDays, 2);

    $totalAmount = round(
        $dailyRateValue * $agreedDaysValue,
        2
    );

    /*
     * A named lock is shared by all database connections
     * assigning this particular instructor.
     */
    $lockName = 'instructor_schedule_' . $instructorId;

    $lockStmt = $this->db->prepare("
        SELECT GET_LOCK(:lock_name, 15)
    ");

    $lockStmt->execute([
        'lock_name' => $lockName
    ]);

    $lockResult = $lockStmt->fetchColumn();

    if ((int) $lockResult !== 1) {
        throw new RuntimeException(
            'Unable to obtain instructor scheduling lock. Please try again.'
        );
    }

    try {

        return $this->transaction(
            function (PDO $db) use (
                $eventId,
                $instructorId,
                $role,
                $dailyRateValue,
                $agreedDaysValue,
                $totalAmount,
                $currencyCode,
                $notes,
                $createdBy,
                $confirmed
            ): int {

                // Lock the target event record.
                $stmt = $db->prepare("
                    SELECT
                        event_id,
                        start_date,
                        end_date
                    FROM training_events
                    WHERE event_id = :event_id
                    FOR UPDATE
                ");

                $stmt->execute([
                    'event_id' => $eventId
                ]);

                $event = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$event) {
                    throw new RuntimeException(
                        'Training event not found.'
                    );
                }

                // Confirm that the instructor is active.
                $stmt = $db->prepare("
                    SELECT instructor_id
                    FROM instructors
                    WHERE instructor_id = :instructor_id
                      AND is_active = 1
                    LIMIT 1
                ");

                $stmt->execute([
                    'instructor_id' => $instructorId
                ]);

                if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                    throw new RuntimeException(
                        'The selected instructor is invalid or inactive.'
                    );
                }

                // Confirm that the currency is active.
                $stmt = $db->prepare("
                    SELECT currency_code
                    FROM currencies
                    WHERE currency_code = :currency_code
                      AND is_active = 1
                    LIMIT 1
                ");

                $stmt->execute([
                    'currency_code' => $currencyCode
                ]);

                if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                    throw new RuntimeException(
                        'The selected currency is invalid or inactive.'
                    );
                }

                /*
                 * RECHECK SCHEDULING CONFLICTS WHILE
                 * HOLDING THE INSTRUCTOR'S NAMED LOCK.
                 */
                $hasConflicts = false;

                if (
                    empty($event['start_date']) ||
                    empty($event['end_date'])
                ) {

                    $hasConflicts = true;

                } else {

                    // Check other overlapping assigned events.
                    $stmt = $db->prepare("
                        SELECT te.event_id
                        FROM event_instructors ei

                        INNER JOIN training_events te
                            ON te.event_id = ei.event_id

                        WHERE ei.instructor_id = :instructor_id
                          AND ei.event_id <> :event_id
                          AND te.start_date IS NOT NULL
                          AND te.end_date IS NOT NULL
                          AND te.start_date <= :proposed_end
                          AND te.end_date >= :proposed_start
                          AND te.status <> 'CANCELLED'

                        LIMIT 1
                    ");

                    $stmt->execute([
                        'instructor_id' => $instructorId,
                        'event_id' => $eventId,
                        'proposed_end' => $event['end_date'],
                        'proposed_start' => $event['start_date']
                    ]);

                    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                        $hasConflicts = true;
                    }

                    // Check manually recorded unavailability.
                    $stmt = $db->prepare("
                        SELECT unavailability_id
                        FROM instructor_unavailability

                        WHERE instructor_id = :instructor_id
                          AND start_date <= :proposed_end
                          AND end_date >= :proposed_start

                        LIMIT 1
                    ");

                    $stmt->execute([
                        'instructor_id' => $instructorId,
                        'proposed_end' => $event['end_date'],
                        'proposed_start' => $event['start_date']
                    ]);

                    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                        $hasConflicts = true;
                    }
                }

                if ($hasConflicts && !$confirmed) {
                    throw new RuntimeException(
                        'INSTRUCTOR_SCHEDULING_CONFLICT_CONFIRMATION_REQUIRED'
                    );
                }

                // Insert the assignment.
                $stmt = $db->prepare("
                    INSERT INTO event_instructors (
                        event_id,
                        instructor_id,
                        role,
                        agreed_daily_rate,
                        agreed_days,
                        total_agreed_amount,
                        currency_code,
                        notes,
                        created_by
                    ) VALUES (
                        :event_id,
                        :instructor_id,
                        :role,
                        :agreed_daily_rate,
                        :agreed_days,
                        :total_agreed_amount,
                        :currency_code,
                        :notes,
                        :created_by
                    )
                ");

                $stmt->execute([
                    'event_id' => $eventId,
                    'instructor_id' => $instructorId,
                    'role' => $role !== '' ? $role : null,
                    'agreed_daily_rate' => $dailyRateValue,
                    'agreed_days' => $agreedDaysValue,
                    'total_agreed_amount' => $totalAmount,
                    'currency_code' => $currencyCode,
                    'notes' => $notes !== '' ? $notes : null,
                    'created_by' => $createdBy
                ]);

                return (int) $db->lastInsertId();
            }
        );

    } finally {

        // Always release the named lock.
        $releaseStmt = $this->db->prepare("
            SELECT RELEASE_LOCK(:lock_name)
        ");

        $releaseStmt->execute([
            'lock_name' => $lockName
        ]);
    }
}

  

/**
 * Update an existing instructor assignment.
 *
 * Financial terms cannot be changed after payments
 * or an instructor agreement have been recorded.
 */
public function updateInstructorAssignment(
    int $eventInstructorId,
    int $eventId,
    array $data
): bool {

    if ($eventInstructorId <= 0 || $eventId <= 0) {
        throw new InvalidArgumentException(
            'Invalid instructor assignment.'
        );
    }

    $role = trim((string) ($data['role'] ?? ''));

    $dailyRate = trim(
        (string) ($data['agreed_daily_rate'] ?? '')
    );

    $agreedDays = trim(
        (string) ($data['agreed_days'] ?? '')
    );

    $currencyCode = strtoupper(trim(
        (string) ($data['currency_code'] ?? 'USD')
    ));

    $notes = trim((string) ($data['notes'] ?? ''));

    if (strlen($role) > 100) {
        throw new InvalidArgumentException(
            'Instructor role cannot exceed 100 characters.'
        );
    }

    if (
        $dailyRate === '' ||
        !is_numeric($dailyRate) ||
        (float) $dailyRate < 0
    ) {
        throw new InvalidArgumentException(
            'Please enter a valid daily rate.'
        );
    }

    if (
        $agreedDays === '' ||
        !is_numeric($agreedDays) ||
        (float) $agreedDays <= 0
    ) {
        throw new InvalidArgumentException(
            'Agreed days must be greater than zero.'
        );
    }

    if ($currencyCode === '') {
        throw new InvalidArgumentException(
            'Please select a currency.'
        );
    }

    $dailyRateValue = round((float) $dailyRate, 2);
    $agreedDaysValue = round((float) $agreedDays, 2);

    $totalAmount = round(
        $dailyRateValue * $agreedDaysValue,
        2
    );

    return $this->transaction(
        function (PDO $db) use (
            $eventInstructorId,
            $eventId,
            $role,
            $dailyRateValue,
            $agreedDaysValue,
            $totalAmount,
            $currencyCode,
            $notes
        ): bool {

            // Lock the assignment.
            $stmt = $db->prepare("
                SELECT
                    event_instructor_id,
                    agreed_daily_rate,
                    agreed_days,
                    currency_code
                FROM event_instructors
                WHERE event_instructor_id = :assignment_id
                  AND event_id = :event_id
                FOR UPDATE
            ");

            $stmt->execute([
                'assignment_id' => $eventInstructorId,
                'event_id' => $eventId
            ]);

            $assignment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$assignment) {
                throw new RuntimeException(
                    'Instructor assignment not found.'
                );
            }

            // Check for existing financial history.
            $stmt = $db->prepare("
                SELECT
                    EXISTS (
                        SELECT 1
                        FROM instructor_payments
                        WHERE event_instructor_id = :payment_id
                    ) AS has_payments,

                    EXISTS (
                        SELECT 1
                        FROM instructor_agreements
                        WHERE event_instructor_id = :agreement_id
                    ) AS has_agreement
            ");

            $stmt->execute([
                'payment_id' => $eventInstructorId,
                'agreement_id' => $eventInstructorId
            ]);

            $history = $stmt->fetch(PDO::FETCH_ASSOC);

            $hasFinancialHistory =
                (int) $history['has_payments'] === 1 ||
                (int) $history['has_agreement'] === 1;

            $financialTermsChanged =
                (float) $assignment['agreed_daily_rate']
                    !== $dailyRateValue ||
                (float) $assignment['agreed_days']
                    !== $agreedDaysValue ||
                strtoupper($assignment['currency_code'])
                    !== $currencyCode;

            if (
                $hasFinancialHistory &&
                $financialTermsChanged
            ) {
                throw new RuntimeException(
                    'Financial terms cannot be changed because payment or agreement history exists.'
                );
            }

            // Validate the currency.
            $stmt = $db->prepare("
                SELECT currency_code
                FROM currencies
                WHERE currency_code = :currency_code
                  AND is_active = 1
                LIMIT 1
            ");

            $stmt->execute([
                'currency_code' => $currencyCode
            ]);

            if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                throw new InvalidArgumentException(
                    'The selected currency is invalid or inactive.'
                );
            }

            // Update assignment.
            $stmt = $db->prepare("
                UPDATE event_instructors
                SET
                    role = :role,
                    agreed_daily_rate = :daily_rate,
                    agreed_days = :agreed_days,
                    total_agreed_amount = :total_amount,
                    currency_code = :currency_code,
                    notes = :notes
                WHERE event_instructor_id = :assignment_id
                  AND event_id = :event_id
            ");

            $stmt->execute([
                'role' => $role !== '' ? $role : null,
                'daily_rate' => $dailyRateValue,
                'agreed_days' => $agreedDaysValue,
                'total_amount' => $totalAmount,
                'currency_code' => $currencyCode,
                'notes' => $notes !== '' ? $notes : null,
                'assignment_id' => $eventInstructorId,
                'event_id' => $eventId
            ]);

            return true;
        }
    );
}


/**
 * Delete an instructor assignment.
 *
 * Assignments with payment or agreement history
 * cannot be permanently deleted.
 */
public function deleteInstructorAssignment(
    int $eventInstructorId,
    int $eventId
): void {

    if ($eventInstructorId <= 0 || $eventId <= 0) {
        throw new InvalidArgumentException(
            'Invalid instructor assignment.'
        );
    }

    $this->transaction(
        function (PDO $db) use (
            $eventInstructorId,
            $eventId
        ): void {

            // Lock the assignment.
            $stmt = $db->prepare("
                SELECT event_instructor_id
                FROM event_instructors
                WHERE event_instructor_id = :assignment_id
                  AND event_id = :event_id
                FOR UPDATE
            ");

            $stmt->execute([
                'assignment_id' => $eventInstructorId,
                'event_id' => $eventId
            ]);

            if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                throw new RuntimeException(
                    'Instructor assignment not found.'
                );
            }

            // Check payment history.
            $stmt = $db->prepare("
                SELECT instructor_payment_id
                FROM instructor_payments
                WHERE event_instructor_id = :assignment_id
                LIMIT 1
            ");

            $stmt->execute([
                'assignment_id' => $eventInstructorId
            ]);

            if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                throw new RuntimeException(
                    'Assignment cannot be deleted because payment history exists.'
                );
            }

            // Check agreement history.
            $stmt = $db->prepare("
                SELECT instructor_agreement_id
                FROM instructor_agreements
                WHERE event_instructor_id = :assignment_id
                LIMIT 1
            ");

            $stmt->execute([
                'assignment_id' => $eventInstructorId
            ]);

            if ($stmt->fetch(PDO::FETCH_ASSOC)) {
                throw new RuntimeException(
                    'Assignment cannot be deleted because an agreement exists.'
                );
            }

            // Safe to delete.
            $stmt = $db->prepare("
                DELETE FROM event_instructors
                WHERE event_instructor_id = :assignment_id
                  AND event_id = :event_id
            ");

            $stmt->execute([
                'assignment_id' => $eventInstructorId,
                'event_id' => $eventId
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    'Unable to delete instructor assignment.'
                );
            }
        }
    );
}


/**
 * Find scheduling conflicts for an instructor.
 *
 * Checks:
 * 1. Other assigned events with overlapping dates.
 * 2. Registered instructor unavailability periods.
 *
 * The current event is excluded from the event conflict search.
 */
public function instructorSchedulingConflicts(
    int $instructorId,
    int $eventId
): array {

    if ($instructorId <= 0 || $eventId <= 0) {
        throw new InvalidArgumentException(
            'Invalid instructor or event.'
        );
    }

    $event = $this->fetchOne("
        SELECT
            event_id,
            start_date,
            end_date
        FROM training_events
        WHERE event_id = :event_id
        LIMIT 1
    ", [
        'event_id' => $eventId
    ]);

    if (!$event) {
        throw new RuntimeException(
            'Training event not found.'
        );
    }

    // Without both event dates, overlap cannot be checked.
    if (
        empty($event['start_date']) ||
        empty($event['end_date'])
    ) {
        return [
            'events' => [],
            'unavailability' => [],
            'dates_available' => false
        ];
    }

    $startDate = $event['start_date'];
    $endDate = $event['end_date'];

    // Find other assigned events with overlapping dates.
    $eventConflicts = $this->fetchAll("
        SELECT
            te.event_id,
            te.event_number,
            te.start_date,
            te.end_date,
            te.status,
            tc.course_title,
            tc.course_title_ar

        FROM event_instructors ei

        INNER JOIN training_events te
            ON te.event_id = ei.event_id

        INNER JOIN training_courses tc
            ON tc.course_id = te.course_id

        WHERE ei.instructor_id = :instructor_id
          AND ei.event_id <> :current_event_id

          AND te.start_date IS NOT NULL
          AND te.end_date IS NOT NULL

          AND te.start_date <= :proposed_end
          AND te.end_date >= :proposed_start

          AND te.status <> 'CANCELLED'

        ORDER BY te.start_date ASC
    ", [
        'instructor_id' => $instructorId,
        'current_event_id' => $eventId,
        'proposed_end' => $endDate,
        'proposed_start' => $startDate
    ]);

    // Find registered unavailability periods overlapping the event.
    $unavailabilityConflicts = $this->fetchAll("
        SELECT
            unavailability_id,
            start_date,
            end_date,
            reason,
            notes

        FROM instructor_unavailability

        WHERE instructor_id = :instructor_id
          AND start_date <= :proposed_end
          AND end_date >= :proposed_start

        ORDER BY start_date ASC
    ", [
        'instructor_id' => $instructorId,
        'proposed_end' => $endDate,
        'proposed_start' => $startDate
    ]);

    return [
        'events' => $eventConflicts,
        'unavailability' => $unavailabilityConflicts,
        'dates_available' => true
    ];
}

    }
