<?php
declare(strict_types=1);

class QuotationModel extends Model
{
    /**
     * Return all quotations, with optional search and status filters.
     */
    public function all(array $filters = []): array
    {
        $sql = "
            SELECT
                q.quotation_id,
                q.quotation_number,
                q.quotation_date,
                q.valid_until,
                q.customer_id,
                q.contact_id,
                q.order_id,
                q.notes,
                c.customer_name,
                c.customer_name_ar,
                cc.full_name AS contact_name,
                cc.full_name_ar AS contact_name_ar,
                qs.status_code,
                qs.status_name,
                qs.status_name_ar,
                (
                    SELECT COUNT(*)
                    FROM quotation_courses qc
                    WHERE qc.quotation_id = q.quotation_id
                ) AS course_count
            FROM quotations q
            INNER JOIN customers c
                ON c.customer_id = q.customer_id
            INNER JOIN quotation_statuses qs
                ON qs.quotation_status_id = q.quotation_status_id
            LEFT JOIN customer_contacts cc
                ON cc.contact_id = q.contact_id
            WHERE 1 = 1
        ";

        $params = [];

        if (!empty($filters['search'])) {
            $sql .= "
                AND (
                    q.quotation_number LIKE :search
                    OR c.customer_name LIKE :search
                    OR c.customer_name_ar LIKE :search
                )
            ";

            $params['search'] = '%' . trim($filters['search']) . '%';
        }

        if (!empty($filters['status_id'])) {
            $sql .= " AND q.quotation_status_id = :status_id";
            $params['status_id'] = (int) $filters['status_id'];
        }

        if (!empty($filters['customer_id'])) {
            $sql .= " AND q.customer_id = :customer_id";
            $params['customer_id'] = (int) $filters['customer_id'];
        }

        $sql .= "
            ORDER BY q.quotation_date DESC, q.quotation_id DESC
        ";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Find a quotation by its ID, including its course items.
     */
    public function find(int $quotationId): ?array
    {
        $sql = "
            SELECT
                q.*,
                c.customer_name,
                c.customer_name_ar,
                c.customer_code,
                c.address AS customer_address,
                c.telephone AS customer_telephone,
                c.email AS customer_email,

                cc.full_name AS contact_name,
                cc.full_name_ar AS contact_name_ar,
                cc.position AS contact_position,
                cc.position_ar AS contact_position_ar,
                cc.mobile AS contact_mobile,
                cc.email AS contact_email,

                qs.status_code,
                qs.status_name,
                qs.status_name_ar,

                o.order_number

            FROM quotations q

            INNER JOIN customers c
                ON c.customer_id = q.customer_id

            INNER JOIN quotation_statuses qs
                ON qs.quotation_status_id = q.quotation_status_id

            LEFT JOIN customer_contacts cc
                ON cc.contact_id = q.contact_id

            LEFT JOIN orders o
                ON o.order_id = q.order_id

            WHERE q.quotation_id = :quotation_id
            LIMIT 1
        ";

        $quotation = $this->fetchOne($sql, [
            'quotation_id' => $quotationId
        ]);

        if (!$quotation) {
            return null;
        }

        $quotation['courses'] = $this->coursesForQuotation($quotationId);

        return $quotation;
    }

    /**
     * Return course items belonging to a quotation.
     *
     * Returns the saved quotation-specific content,
     * not the current master course descriptions.
     */
    public function coursesForQuotation(int $quotationId): array
    {
        $sql = "
            SELECT
                qc.*,
                tc.course_title,
                tc.course_title_ar,
                v.venue_name,
                v.venue_name_ar

            FROM quotation_courses qc

            INNER JOIN training_courses tc
                ON tc.course_id = qc.course_id

            LEFT JOIN venues v
                ON v.venue_id = qc.venue_id

            WHERE qc.quotation_id = :quotation_id

            ORDER BY qc.quotation_course_id ASC
        ";

        return $this->fetchAll($sql, [
            'quotation_id' => $quotationId
        ]);
    }

    /**
     * Return active customers.
     */
    public function activeCustomers(): array
    {
        return $this->fetchAll("
            SELECT
                customer_id,
                customer_name,
                customer_name_ar,
                customer_code
            FROM customers
            WHERE is_active = 1
            ORDER BY customer_name ASC
        ");
    }

    /**
     * Return active contacts for a specific customer.
     */
    public function customerContacts(int $customerId): array
    {
        return $this->fetchAll("
            SELECT
                contact_id,
                customer_id,
                full_name,
                full_name_ar,
                position,
                position_ar,
                mobile,
                telephone,
                email,
                is_primary
            FROM customer_contacts
            WHERE customer_id = :customer_id
              AND is_active = 1
            ORDER BY is_primary DESC, full_name ASC
        ", [
            'customer_id' => $customerId
        ]);
    }

    /**
     * Return active training courses, including all
     * bilingual master course content.
     */
    public function activeCourses(): array
    {
        return $this->fetchAll("
            SELECT
                course_id,
                course_title,
                course_title_ar,
                description,
                description_ar,
                objectives,
                objectives_ar,
                target_audience,
                target_audience_ar,
                course_outlines,
                course_outlines_ar
            FROM training_courses
            WHERE is_active = 1
            ORDER BY course_title ASC
        ");
    }

    /**
     * Return one active course with its complete details.
     *
     * Used by the quotation form when a course is selected.
     */
    public function courseDetails(int $courseId): ?array
    {
        if ($courseId <= 0) {
            return null;
        }

        return $this->fetchOne("
            SELECT
                course_id,
                course_title,
                course_title_ar,
                description,
                description_ar,
                objectives,
                objectives_ar,
                target_audience,
                target_audience_ar,
                course_outlines,
                course_outlines_ar
            FROM training_courses
            WHERE course_id = :course_id
              AND is_active = 1
            LIMIT 1
        ", [
            'course_id' => $courseId
        ]);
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
                venue_name_ar,
                venue_type,
                address,
                city,
                country
            FROM venues
            WHERE is_active = 1
            ORDER BY venue_name ASC
        ");
    }

    /**
     * Return active quotation statuses.
     */
    public function activeStatuses(): array
    {
        return $this->fetchAll("
            SELECT
                quotation_status_id,
                status_name,
                status_name_ar,
                status_code,
                sort_order
            FROM quotation_statuses
            WHERE is_active = 1
            ORDER BY sort_order ASC, status_name ASC
        ");
    }

    /**
     * Return quotation-related orders for a customer.
     *
     * The order is optional when creating a quotation.
     */
    public function quotationOrders(?int $customerId = null): array
    {
        $sql = "
            SELECT
                o.order_id,
                o.order_number,
                o.customer_id,
                o.subject,
                o.request_date
            FROM orders o
            INNER JOIN order_types ot
                ON ot.order_type_id = o.order_type_id
            WHERE ot.type_code = 'QUOTATION'
        ";

        $params = [];

        if ($customerId !== null) {
            $sql .= " AND o.customer_id = :customer_id";
            $params['customer_id'] = $customerId;
        }

        $sql .= "
            ORDER BY o.request_date DESC, o.order_id DESC
        ";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Create a quotation and its course items.
     */
    public function create(
        array $data,
        array $courses,
        ?int $createdBy = null
    ): int {
        if (empty($courses)) {
            throw new InvalidArgumentException(
                'A quotation must contain at least one course.'
            );
        }

        $this->validateQuotationData($data);
        $this->validateCourseItems($courses);

        $lockName = $this->quotationNumberLockName();
        $lockAcquired = false;

        try {
            $lockAcquired = $this->acquireNumberLock($lockName);

            if (!$lockAcquired) {
                throw new RuntimeException(
                    'Could not obtain a quotation number. Please try again.'
                );
            }

            $this->db->beginTransaction();

            $quotationNumber = $this->generateQuotationNumber();

            $sql = "
                INSERT INTO quotations (
                    quotation_number,
                    order_id,
                    customer_id,
                    contact_id,
                    quotation_date,
                    quotation_status_id,
                    valid_until,
                    notes,
                    created_by
                ) VALUES (
                    :quotation_number,
                    :order_id,
                    :customer_id,
                    :contact_id,
                    :quotation_date,
                    :quotation_status_id,
                    :valid_until,
                    :notes,
                    :created_by
                )
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'quotation_number' => $quotationNumber,
                'order_id' => $this->nullableInt($data['order_id'] ?? null),
                'customer_id' => (int) $data['customer_id'],
                'contact_id' => $this->nullableInt($data['contact_id'] ?? null),
                'quotation_date' => $data['quotation_date'],
                'quotation_status_id' => (int) $data['quotation_status_id'],
                'valid_until' => $this->nullableValue($data['valid_until'] ?? null),
                'notes' => $this->nullableValue($data['notes'] ?? null),
                'created_by' => $createdBy
            ]);

            $quotationId = (int) $this->db->lastInsertId();

            $this->insertCourseItems($quotationId, $courses);

            $this->db->commit();

            return $quotationId;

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
 * Update a quotation and replace its course items.
 *
 * Existing quotation course item IDs are recreated only
 * when they have no acceptance history or training events.
 */
public function update(
    int $quotationId,
    array $data,
    array $courses
): bool {
    if ($quotationId <= 0) {
        throw new InvalidArgumentException(
            'Invalid quotation ID.'
        );
    }

    if (empty($courses)) {
        throw new InvalidArgumentException(
            'A quotation must contain at least one course.'
        );
    }

    $this->validateQuotationData($data);
    $this->validateCourseItems($courses);

    $this->db->beginTransaction();

    try {
        // Lock the quotation while updating it.
        $existing = $this->fetchOne("
            SELECT quotation_id
            FROM quotations
            WHERE quotation_id = :quotation_id
            FOR UPDATE
        ", [
            'quotation_id' => $quotationId
        ]);

        if (!$existing) {
            throw new RuntimeException(
                'Quotation not found.'
            );
        }

        // Prevent replacing course items that have
        // already been used in an acceptance record.
        $acceptedItems = $this->fetchOne("
            SELECT COUNT(*) AS total
            FROM quotation_courses qc
            INNER JOIN quotation_acceptance_items qai
                ON qai.quotation_course_id = qc.quotation_course_id
            WHERE qc.quotation_id = :quotation_id
        ", [
            'quotation_id' => $quotationId
        ]);

        if ((int) ($acceptedItems['total'] ?? 0) > 0) {
            throw new RuntimeException(
                'This quotation has acceptance history. ' .
                'Its course items cannot be replaced.'
            );
        }

        // Prevent replacing course items already linked
        // to training events.
        $usedItems = $this->fetchOne("
            SELECT COUNT(*) AS total
            FROM quotation_courses qc
            INNER JOIN training_events te
                ON te.quotation_course_id = qc.quotation_course_id
            WHERE qc.quotation_id = :quotation_id
        ", [
            'quotation_id' => $quotationId
        ]);

        if ((int) ($usedItems['total'] ?? 0) > 0) {
            throw new RuntimeException(
                'This quotation already has training events. ' .
                'Its course items cannot be replaced.'
            );
        }

        // Update quotation header.
        $sql = "
            UPDATE quotations
            SET
                order_id = :order_id,
                customer_id = :customer_id,
                contact_id = :contact_id,
                quotation_date = :quotation_date,
                quotation_status_id = :quotation_status_id,
                valid_until = :valid_until,
                notes = :notes
            WHERE quotation_id = :quotation_id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'order_id' => $this->nullableInt(
                $data['order_id'] ?? null
            ),
            'customer_id' => (int) $data['customer_id'],
            'contact_id' => $this->nullableInt(
                $data['contact_id'] ?? null
            ),
            'quotation_date' => $data['quotation_date'],
            'quotation_status_id' => (int) $data['quotation_status_id'],
            'valid_until' => $this->nullableValue(
                $data['valid_until'] ?? null
            ),
            'notes' => $this->nullableValue(
                $data['notes'] ?? null
            ),
            'quotation_id' => $quotationId
        ]);

        // Replace quotation course items.
        $delete = $this->db->prepare("
            DELETE FROM quotation_courses
            WHERE quotation_id = :quotation_id
        ");

        $delete->execute([
            'quotation_id' => $quotationId
        ]);

        $this->insertCourseItems($quotationId, $courses);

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
     * Insert course items for a quotation.
     *
     * Each item stores a snapshot of the master course content.
     */
    private function insertCourseItems(
        int $quotationId,
        array $courses
    ): void {
        $sql = "
            INSERT INTO quotation_courses (
                quotation_id,
                course_id,
                duration,
                duration_unit,
                number_of_trainees,
                venue_id,
                course_introduction,
                course_introduction_ar,
                objectives,
                objectives_ar,
                target_audience,
                target_audience_ar,
                course_outlines,
                course_outlines_ar
            ) VALUES (
                :quotation_id,
                :course_id,
                :duration,
                :duration_unit,
                :number_of_trainees,
                :venue_id,
                :course_introduction,
                :course_introduction_ar,
                :objectives,
                :objectives_ar,
                :target_audience,
                :target_audience_ar,
                :course_outlines,
                :course_outlines_ar
            )
        ";

        $stmt = $this->db->prepare($sql);

        foreach ($courses as $course) {
            $stmt->execute([
                'quotation_id' => $quotationId,
                'course_id' => (int) $course['course_id'],
                'duration' => (int) $course['duration'],
                'duration_unit' => strtoupper(
                    trim((string) $course['duration_unit'])
                ),

                'number_of_trainees' => $this->nullableInt(
                    $course['number_of_trainees'] ?? null
                ),

                'venue_id' => $this->nullableInt(
                    $course['venue_id'] ?? null
                ),

                'course_introduction' => $this->nullableValue(
                    $course['course_introduction'] ?? null
                ),

                'course_introduction_ar' => $this->nullableValue(
                    $course['course_introduction_ar'] ?? null
                ),

                'objectives' => $this->nullableValue(
                    $course['objectives'] ?? null
                ),

                'objectives_ar' => $this->nullableValue(
                    $course['objectives_ar'] ?? null
                ),

                'target_audience' => $this->nullableValue(
                    $course['target_audience'] ?? null
                ),

                'target_audience_ar' => $this->nullableValue(
                    $course['target_audience_ar'] ?? null
                ),

                'course_outlines' => $this->nullableValue(
                    $course['course_outlines'] ?? null
                ),

                'course_outlines_ar' => $this->nullableValue(
                    $course['course_outlines_ar'] ?? null
                )
            ]);
        }
    }

    /**
     * Validate quotation header data.
     */
    private function validateQuotationData(array $data): void
    {
        if ((int) ($data['customer_id'] ?? 0) <= 0) {
            throw new InvalidArgumentException(
                'A valid customer is required.'
            );
        }

        if ((int) ($data['quotation_status_id'] ?? 0) <= 0) {
            throw new InvalidArgumentException(
                'A valid quotation status is required.'
            );
        }

        if (empty($data['quotation_date'])) {
            throw new InvalidArgumentException(
                'Quotation date is required.'
            );
        }

        $date = \DateTime::createFromFormat(
            '!Y-m-d',
            (string) $data['quotation_date']
        );

        if (
            !$date ||
            $date->format('Y-m-d') !== $data['quotation_date']
        ) {
            throw new InvalidArgumentException(
                'Invalid quotation date.'
            );
        }

        if (!empty($data['valid_until'])) {
            $validUntil = \DateTime::createFromFormat(
                '!Y-m-d',
                (string) $data['valid_until']
            );

            if (
                !$validUntil ||
                $validUntil->format('Y-m-d') !== $data['valid_until']
            ) {
                throw new InvalidArgumentException(
                    'Invalid quotation expiry date.'
                );
            }

            if ($validUntil < $date) {
                throw new InvalidArgumentException(
                    'Quotation expiry date cannot be earlier than the quotation date.'
                );
            }
        }
    }

    /**
     * Validate quotation course items.
     */
    private function validateCourseItems(array $courses): void
    {
        $allowedUnits = [
            'HOURS',
            'DAYS',
            'WEEKS',
            'MONTHS'
        ];

        foreach ($courses as $index => $course) {
            $itemNumber = $index + 1;

            $courseId = (int) ($course['course_id'] ?? 0);
            $duration = (int) ($course['duration'] ?? 0);

            $unit = strtoupper(trim(
                (string) ($course['duration_unit'] ?? 'DAYS')
            ));

            if ($courseId <= 0) {
                throw new InvalidArgumentException(
                    "Invalid course ID at item {$itemNumber}."
                );
            }

            if ($duration <= 0) {
                throw new InvalidArgumentException(
                    "Course duration must be greater than zero at item {$itemNumber}."
                );
            }

            if (!in_array($unit, $allowedUnits, true)) {
                throw new InvalidArgumentException(
                    "Invalid duration unit at item {$itemNumber}."
                );
            }

            $trainees = $course['number_of_trainees'] ?? '';

            if ($trainees !== '' && $trainees !== null) {
                if (
                    !is_numeric($trainees) ||
                    (int) $trainees <= 0
                ) {
                    throw new InvalidArgumentException(
                        "Number of trainees must be greater than zero at item {$itemNumber}."
                    );
                }
            }

            $venueId = $course['venue_id'] ?? '';

            if ($venueId !== '' && $venueId !== null) {
                if (
                    !is_numeric($venueId) ||
                    (int) $venueId <= 0
                ) {
                    throw new InvalidArgumentException(
                        "Invalid venue at item {$itemNumber}."
                    );
                }
            }
        }
    }

    /**
     * Generate quotation number:
     * QUO-YY-NNNN
     *
     * Example: QUO-26-0001
     */
    private function generateQuotationNumber(): string
    {
        $year = date('y');
        $prefix = 'QUO-' . $year . '-';

        $row = $this->fetchOne("
            SELECT MAX(
                CAST(
                    SUBSTRING(quotation_number, 8) AS UNSIGNED
                )
            ) AS last_number
            FROM quotations
            WHERE quotation_number LIKE :prefix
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
     * Obtain a MySQL named lock for quotation number generation.
     */
    private function quotationNumberLockName(): string
    {
        return 'quotation_number_' . date('y');
    }

    private function acquireNumberLock(string $lockName): bool
    {
        $row = $this->fetchOne("
            SELECT GET_LOCK(:lock_name, 10) AS lock_result
        ", [
            'lock_name' => $lockName
        ]);

        return (int) ($row['lock_result'] ?? 0) === 1;
    }

    private function releaseNumberLock(string $lockName): void
    {
        $this->fetchOne("
            SELECT RELEASE_LOCK(:lock_name) AS release_result
        ", [
            'lock_name' => $lockName
        ]);
    }

    /**
     * Convert optional integer values to NULL when empty.
     */
    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    /**
     * Convert optional values to NULL when empty.
     */
    private function nullableValue(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return trim((string) $value);
    }


/**
 * Record a customer acceptance response.
 *
 * Each response can contain decisions for multiple
 * quotation course items.
 *
 * Decisions: ACCEPTED, REJECTED, POSTPONED.
 */
public function recordAcceptance(
    int $quotationId,
    array $header,
    array $items,
    ?int $recordedBy = null
): int {
    if ($quotationId <= 0) {
        throw new InvalidArgumentException(
            'Invalid quotation ID.'
        );
    }

    if (empty($items)) {
        throw new InvalidArgumentException(
            'At least one course decision is required.'
        );
    }

    $acceptanceDate = trim(
        (string) ($header['acceptance_date'] ?? '')
    );

    $date = \DateTime::createFromFormat(
        '!Y-m-d',
        $acceptanceDate
    );

    if (
        !$date ||
        $date->format('Y-m-d') !== $acceptanceDate
    ) {
        throw new InvalidArgumentException(
            'Invalid acceptance date.'
        );
    }

    $allowedChannels = ['MANUAL', 'PORTAL'];

    $allowedMethods = [
        'EMAIL',
        'SIGNED_DOCUMENT',
        'PURCHASE_ORDER',
        'PORTAL',
        'OTHER'
    ];

    $channel = strtoupper(trim(
        (string) ($header['acceptance_channel'] ?? 'MANUAL')
    ));

    $method = strtoupper(trim(
        (string) ($header['acceptance_method'] ?? 'EMAIL')
    ));

    if (!in_array($channel, $allowedChannels, true)) {
        throw new InvalidArgumentException(
            'Invalid acceptance channel.'
        );
    }

    if (!in_array($method, $allowedMethods, true)) {
        throw new InvalidArgumentException(
            'Invalid acceptance method.'
        );
    }

    if ($channel === 'PORTAL' && $method !== 'PORTAL') {
        throw new InvalidArgumentException(
            'Portal acceptance must use the PORTAL method.'
        );
    }

    $allowedDecisions = [
        'ACCEPTED',
        'REJECTED',
        'POSTPONED'
    ];

    $normalizedItems = [];
    $seenCourseIds = [];

    foreach ($items as $index => $item) {
        $courseItemId = (int) (
            $item['quotation_course_id'] ?? 0
        );

        $decision = strtoupper(trim(
            (string) ($item['decision'] ?? '')
        ));

        if ($courseItemId <= 0) {
            throw new InvalidArgumentException(
                'Invalid quotation course item at row ' .
                ($index + 1) . '.'
            );
        }

        if (!in_array($decision, $allowedDecisions, true)) {
            throw new InvalidArgumentException(
                'Invalid decision at row ' .
                ($index + 1) . '.'
            );
        }

        if (isset($seenCourseIds[$courseItemId])) {
            throw new InvalidArgumentException(
                'A course item cannot appear more than once ' .
                'in the same acceptance.'
            );
        }

        $seenCourseIds[$courseItemId] = true;

        $normalizedItems[] = [
            'quotation_course_id' => $courseItemId,
            'decision' => $decision,
            'decision_notes' => $this->nullableValue(
                $item['decision_notes'] ?? null
            )
        ];
    }

    $this->db->beginTransaction();

    try {
        // Lock quotation to prevent concurrent acceptance
        // submissions from changing its decisions simultaneously.
        $quotation = $this->fetchOne("
            SELECT
                q.quotation_id,
                qs.status_code
            FROM quotations q
            INNER JOIN quotation_statuses qs
                ON qs.quotation_status_id = q.quotation_status_id
            WHERE q.quotation_id = :quotation_id
            FOR UPDATE
        ", [
            'quotation_id' => $quotationId
        ]);

        if (!$quotation) {
            throw new RuntimeException(
                'Quotation not found.'
            );
        }

        $statusCode = strtoupper(
            (string) $quotation['status_code']
        );

        if (in_array(
            $statusCode,
            ['DRAFT', 'EXPIRED', 'CANCELLED', 'REJECTED'],
            true
        )) {
            throw new RuntimeException(
                'This quotation cannot receive acceptance decisions ' .
                'while its current status is ' . $statusCode . '.'
            );
        }

        // Verify that every submitted course item belongs
        // to this quotation.
        $courseItemIds = array_column(
            $normalizedItems,
            'quotation_course_id'
        );

        $placeholders = implode(
            ',',
            array_fill(0, count($courseItemIds), '?')
        );

        $stmt = $this->db->prepare("
            SELECT quotation_course_id
            FROM quotation_courses
            WHERE quotation_id = ?
              AND quotation_course_id IN ($placeholders)
            FOR UPDATE
        ");

        $stmt->execute(array_merge(
            [$quotationId],
            $courseItemIds
        ));

        $validIds = array_map(
            'intval',
            array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'quotation_course_id')
        );

        if (count($validIds) !== count($courseItemIds)) {
            throw new InvalidArgumentException(
                'One or more course items do not belong to this quotation.'
            );
        }

        // Do not allow an already accepted course item
        // to be changed to another decision.
        foreach ($normalizedItems as $item) {
            $latest = $this->fetchOne("
                SELECT qai.decision
                FROM quotation_acceptance_items qai
                INNER JOIN quotation_acceptances qa
                    ON qa.acceptance_id = qai.acceptance_id
                WHERE qai.quotation_course_id = :course_item_id
                ORDER BY
                    qa.acceptance_date DESC,
                    qa.acceptance_id DESC,
                    qai.acceptance_item_id DESC
                LIMIT 1
            ", [
                'course_item_id' => $item['quotation_course_id']
            ]);

            if (
                $latest &&
                $latest['decision'] === 'ACCEPTED'
            ) {
                throw new RuntimeException(
                    'An accepted course item cannot be changed. ' .
                    'Course item ID: ' .
                    $item['quotation_course_id']
                );
            }
        }

        // Insert acceptance header.
        $stmt = $this->db->prepare("
            INSERT INTO quotation_acceptances (
                quotation_id,
                acceptance_date,
                acceptance_channel,
                acceptance_method,
                customer_reference,
                accepted_by_name,
                accepted_by_email,
                document_path,
                notes,
                recorded_by
            ) VALUES (
                :quotation_id,
                :acceptance_date,
                :acceptance_channel,
                :acceptance_method,
                :customer_reference,
                :accepted_by_name,
                :accepted_by_email,
                :document_path,
                :notes,
                :recorded_by
            )
        ");

        $stmt->execute([
            'quotation_id' => $quotationId,
            'acceptance_date' => $acceptanceDate,
            'acceptance_channel' => $channel,
            'acceptance_method' => $method,
            'customer_reference' => $this->nullableValue(
                $header['customer_reference'] ?? null
            ),
            'accepted_by_name' => $this->nullableValue(
                $header['accepted_by_name'] ?? null
            ),
            'accepted_by_email' => $this->nullableValue(
                $header['accepted_by_email'] ?? null
            ),
            'document_path' => $this->nullableValue(
                $header['document_path'] ?? null
            ),
            'notes' => $this->nullableValue(
                $header['notes'] ?? null
            ),
            'recorded_by' => $recordedBy
        ]);

        $acceptanceId = (int) $this->db->lastInsertId();

        // Insert individual course decisions.
        $stmt = $this->db->prepare("
            INSERT INTO quotation_acceptance_items (
                acceptance_id,
                quotation_course_id,
                decision,
                decision_notes
            ) VALUES (
                :acceptance_id,
                :quotation_course_id,
                :decision,
                :decision_notes
            )
        ");

        foreach ($normalizedItems as $item) {
            $stmt->execute([
                'acceptance_id' => $acceptanceId,
                'quotation_course_id' => $item['quotation_course_id'],
                'decision' => $item['decision'],
                'decision_notes' => $item['decision_notes']
            ]);
        }

        // Recalculate the overall quotation status.
        $this->refreshAcceptanceQuotationStatus($quotationId);

        $this->db->commit();

        return $acceptanceId;

    } catch (Throwable $e) {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        throw $e;
    }
}

/**
 * Return the full acceptance history for a quotation.
 */
public function acceptanceHistory(int $quotationId): array
{
    return $this->fetchAll("
        SELECT
            qa.*,
            qai.acceptance_item_id,
            qai.quotation_course_id,
            qai.decision,
            qai.decision_notes,
            qc.course_id,
            tc.course_title,
            tc.course_title_ar
        FROM quotation_acceptances qa
        INNER JOIN quotation_acceptance_items qai
            ON qai.acceptance_id = qa.acceptance_id
        INNER JOIN quotation_courses qc
            ON qc.quotation_course_id = qai.quotation_course_id
        INNER JOIN training_courses tc
            ON tc.course_id = qc.course_id
        WHERE qa.quotation_id = :quotation_id
        ORDER BY
            qa.acceptance_date DESC,
            qa.acceptance_id DESC,
            qai.acceptance_item_id DESC
    ", [
        'quotation_id' => $quotationId
    ]);
}

/**
 * Return the latest acceptance decision for each
 * quotation course item.
 */
public function courseAcceptanceStatus(int $quotationId): array
{
    return $this->fetchAll("
        SELECT
            qc.quotation_course_id,
            qc.course_id,
            tc.course_title,
            tc.course_title_ar,
            latest.decision,
            latest.acceptance_date,
            latest.acceptance_id
        FROM quotation_courses qc
        INNER JOIN training_courses tc
            ON tc.course_id = qc.course_id
        LEFT JOIN (
            SELECT
                qai.quotation_course_id,
                qai.decision,
                qa.acceptance_date,
                qa.acceptance_id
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
            ) latest_ids
                ON latest_ids.quotation_course_id =
                   qai.quotation_course_id
               AND latest_ids.latest_acceptance_id =
                   qa.acceptance_id
        ) latest
            ON latest.quotation_course_id =
               qc.quotation_course_id
        WHERE qc.quotation_id = :quotation_id
        ORDER BY qc.quotation_course_id ASC
    ", [
        'quotation_id' => $quotationId
    ]);
}

/**
 * Recalculate the overall quotation status based on
 * the latest decision for every course item.
 */
private function refreshAcceptanceQuotationStatus(
    int $quotationId
): void {
    $rows = $this->courseAcceptanceStatus($quotationId);

    if (empty($rows)) {
        return;
    }

    $total = count($rows);
    $accepted = 0;
    $rejected = 0;

    foreach ($rows as $row) {
        if ($row['decision'] === 'ACCEPTED') {
            $accepted++;
        } elseif ($row['decision'] === 'REJECTED') {
            $rejected++;
        }
    }

    $newStatusCode = null;

    if ($accepted === $total) {
        $newStatusCode = 'ACCEPTED';
    } elseif ($rejected === $total) {
        $newStatusCode = 'REJECTED';
    } elseif ($accepted > 0) {
        $newStatusCode = 'PARTIALLY_ACCEPTED';
    }

    // Keep the current status if no final decision
    // or partial acceptance has been recorded.
    if ($newStatusCode === null) {
        return;
    }

    $this->db->prepare("
        UPDATE quotations
        SET quotation_status_id = (
            SELECT quotation_status_id
            FROM quotation_statuses
            WHERE status_code = :status_code
              AND is_active = 1
            LIMIT 1
        )
        WHERE quotation_id = :quotation_id
    ")->execute([
        'status_code' => $newStatusCode,
        'quotation_id' => $quotationId
    ]);
}


    }
