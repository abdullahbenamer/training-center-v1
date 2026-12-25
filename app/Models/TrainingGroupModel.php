<?php

declare(strict_types=1);

final class TrainingGroupModel extends Model
{
    /**
     * Return training groups with search and filters.
     */
    public function all(array $filters = []): array
    {
        $sql = "
            SELECT
                tg.*,
                te.event_number,
                te.start_date,
                te.end_date,
                te.status AS event_status,
                te.public_fee_per_participant,
                te.public_currency_code,

                tc.course_title,
                tc.course_title_ar,

                c.customer_name,
                c.customer_name_ar,

                cur.currency_symbol,

                (
                    SELECT COUNT(*)
                    FROM participant_enrollments pe
                    WHERE pe.group_id = tg.group_id
                ) AS participant_count

            FROM training_groups tg

            INNER JOIN training_events te
                ON te.event_id = tg.event_id

            INNER JOIN training_courses tc
                ON tc.course_id = te.course_id

            LEFT JOIN customers c
                ON c.customer_id = tg.customer_id

            LEFT JOIN currencies cur
                ON cur.currency_code = tg.currency_code

            WHERE 1 = 1
        ";

        $params = [];

        if (!empty($filters['search'])) {
            $search = '%' . trim($filters['search']) . '%';

            $sql .= "
                AND (
                    tg.group_number LIKE :search_group
                    OR tg.group_name LIKE :search_name
                    OR tg.group_name_ar LIKE :search_name_ar
                    OR te.event_number LIKE :search_event
                    OR tc.course_title LIKE :search_course
                    OR tc.course_title_ar LIKE :search_course_ar
                    OR c.customer_name LIKE :search_customer
                    OR c.customer_name_ar LIKE :search_customer_ar
                )
            ";

            $params['search_group'] = $search;
            $params['search_name'] = $search;
            $params['search_name_ar'] = $search;
            $params['search_event'] = $search;
            $params['search_course'] = $search;
            $params['search_course_ar'] = $search;
            $params['search_customer'] = $search;
            $params['search_customer_ar'] = $search;
        }

        if (!empty($filters['event_id'])) {
            $sql .= " AND tg.event_id = :event_id";
            $params['event_id'] = (int) $filters['event_id'];
        }

        if (
            isset($filters['group_type']) &&
            $filters['group_type'] !== ''
        ) {

            if ($filters['group_type'] === 'PUBLIC') {
                $sql .= " AND tg.customer_id IS NULL";
            } elseif ($filters['group_type'] === 'CORPORATE') {
                $sql .= " AND tg.customer_id IS NOT NULL";
            }
        }

        if (!empty($filters['status'])) {
            $sql .= " AND tg.status = :status";

            $params['status'] = strtoupper(
                trim($filters['status'])
            );
        }

        $sql .= "
            ORDER BY
                te.start_date DESC,
                tg.group_id DESC
        ";

        return $this->fetchAll($sql, $params);
    }


    /**
     * Find one training group.
     */
    public function find(int $groupId): ?array
    {
        $sql = "
            SELECT
                tg.*,

                te.event_number,
                te.start_date,
                te.end_date,
                te.status AS event_status,
                te.public_fee_per_participant,
                te.public_currency_code,

                tc.course_title,
                tc.course_title_ar,

                v.venue_name,
                v.venue_name_ar,

                c.customer_name,
                c.customer_name_ar,

                cur.currency_symbol,

                (
                    SELECT COUNT(*)
                    FROM participant_enrollments pe
                    WHERE pe.group_id = tg.group_id
                ) AS participant_count

            FROM training_groups tg

            INNER JOIN training_events te
                ON te.event_id = tg.event_id

            INNER JOIN training_courses tc
                ON tc.course_id = te.course_id

            LEFT JOIN venues v
                ON v.venue_id = te.venue_id

            LEFT JOIN customers c
                ON c.customer_id = tg.customer_id

            LEFT JOIN currencies cur
                ON cur.currency_code = tg.currency_code

            WHERE tg.group_id = :group_id

            LIMIT 1
        ";

        return $this->fetchOne($sql, [
            'group_id' => $groupId
        ]);
    }


    /**
     * Return events available for group creation.
     */
    public function availableEvents(): array
    {
        return $this->fetchAll("
            SELECT
                te.event_id,
                te.event_number,
                te.start_date,
                te.end_date,
                te.status,
                te.public_fee_per_participant,
                te.public_currency_code,

                tc.course_title,
                tc.course_title_ar,

                v.venue_name,
                v.venue_name_ar

            FROM training_events te

            INNER JOIN training_courses tc
                ON tc.course_id = te.course_id

            LEFT JOIN venues v
                ON v.venue_id = te.venue_id

            ORDER BY
                te.start_date DESC,
                te.event_id DESC
        ");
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
                currency_symbol

            FROM currencies

            WHERE is_active = 1

            ORDER BY currency_code ASC
        ");
    }


    /**
     * Create a training group.
     *
     * Corporate group:
     * - customer_id is required.
     * - Agreed fee and currency are required.
     *
     * Public group:
     * - customer_id must be NULL.
     * - Only one public group is allowed per event.
     * - Fee and currency are copied from the event.
     */
    public function create(
        array $data,
        ?int $createdBy = null
    ): int {

        $eventId = (int) ($data['event_id'] ?? 0);

        $customerId = $this->nullableInt(
            $data['customer_id'] ?? null
        );

        if ($eventId <= 0) {
            throw new InvalidArgumentException(
                'Please select a training event.'
            );
        }

        $this->validateGroupData($data, $customerId);

        $lockName = 'group_number_' . date('y');

        if (!$this->acquireNumberLock($lockName)) {
            throw new RuntimeException(
                'Could not obtain the group number lock. Please try again.'
            );
        }

        try {
            $this->db->beginTransaction();

            // Lock the event row to serialize group creation
            // for the same event.
            $event = $this->fetchOne("
                SELECT
                    event_id,
                    public_fee_per_participant,
                    public_currency_code

                FROM training_events

                WHERE event_id = :event_id

                FOR UPDATE
            ", [
                'event_id' => $eventId
            ]);

            if (!$event) {
                throw new RuntimeException(
                    'The selected training event does not exist.'
                );
            }

            // Validate corporate customer.
            if ($customerId !== null) {
                $customer = $this->fetchOne("
                    SELECT customer_id
                    FROM customers
                    WHERE customer_id = :customer_id
                      AND is_active = 1
                    LIMIT 1
                ", [
                    'customer_id' => $customerId
                ]);

                if (!$customer) {
                    throw new InvalidArgumentException(
                        'Please select a valid active customer.'
                    );
                }
            }

            // Public group inherits the event's public fee.
            if ($customerId === null) {

                if (
                    $event['public_fee_per_participant'] === null ||
                    empty($event['public_currency_code'])
                ) {
                    throw new InvalidArgumentException(
                        'The event must have a public fee and currency before creating a public group.'
                    );
                }

                $agreedFee = $event['public_fee_per_participant'];

                $currencyCode = $event['public_currency_code'];

                $groupName = $this->nullableValue(
                    $data['group_name'] ?? null
                ) ?? 'Public Participants';

                $groupNameAr = $this->nullableValue(
                    $data['group_name_ar'] ?? null
                ) ?? 'المشاركون الأفراد';
            } else {

                $agreedFee = (float) $data['agreed_fee_per_participant'];

                $currencyCode = strtoupper(trim(
                    (string) $data['currency_code']
                ));

                $customerNames = $this->fetchOne("
                    SELECT
                        customer_name,
                        customer_name_ar

                    FROM customers

                    WHERE customer_id = :customer_id
                ", [
                    'customer_id' => $customerId
                ]);

                $groupName = $this->nullableValue(
                    $data['group_name'] ?? null
                ) ?? $customerNames['customer_name'];

                $groupNameAr = $this->nullableValue(
                    $data['group_name_ar'] ?? null
                ) ?? ($customerNames['customer_name_ar'] ?? null);
            }

            $groupNumber = $this->generateGroupNumber();

            $sql = "
                INSERT INTO training_groups (
                    event_id,
                    customer_id,
                    group_number,
                    group_name,
                    group_name_ar,
                    expected_participants,
                    agreed_fee_per_participant,
                    currency_code,
                    status,
                    notes,
                    created_by
                ) VALUES (
                    :event_id,
                    :customer_id,
                    :group_number,
                    :group_name,
                    :group_name_ar,
                    :expected_participants,
                    :agreed_fee,
                    :currency_code,
                    :status,
                    :notes,
                    :created_by
                )
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'event_id' => $eventId,
                'customer_id' => $customerId,
                'group_number' => $groupNumber,
                'group_name' => $groupName,
                'group_name_ar' => $groupNameAr,

                'expected_participants' => $this->nullableInt(
                    $data['expected_participants'] ?? null
                ),

                'agreed_fee' => $agreedFee,
                'currency_code' => $currencyCode,

                'status' => strtoupper(trim(
                    (string) ($data['status'] ?? 'ACTIVE')
                )),

                'notes' => $this->nullableValue(
                    $data['notes'] ?? null
                ),

                'created_by' => $createdBy
            ]);

            $groupId = (int) $this->db->lastInsertId();

            $this->db->commit();

            return $groupId;
        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        } finally {

            $this->releaseNumberLock($lockName);
        }
    }


    /**
     * Update editable group information.
     *
     * Event and customer assignment are not changed here.
     * Public group pricing remains inherited from the event.
     */
    public function update(
        int $groupId,
        array $data
    ): bool {

        if ($groupId <= 0) {
            throw new InvalidArgumentException(
                'Invalid group ID.'
            );
        }

        $existing = $this->find($groupId);

        if (!$existing) {
            throw new RuntimeException(
                'Training group not found.'
            );
        }

        $isPublic = $existing['customer_id'] === null;

        $groupName = $this->nullableValue(
            $data['group_name'] ?? null
        );

        $groupNameAr = $this->nullableValue(
            $data['group_name_ar'] ?? null
        );

        $expectedParticipants = $this->nullableInt(
            $data['expected_participants'] ?? null
        );

        $status = strtoupper(trim(
            (string) ($data['status'] ?? 'ACTIVE')
        ));

        $allowedStatuses = [
            'ACTIVE',
            'COMPLETED',
            'CANCELLED'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException(
                'Invalid group status.'
            );
        }

        if (
            $expectedParticipants !== null &&
            $expectedParticipants <= 0
        ) {
            throw new InvalidArgumentException(
                'Expected participants must be greater than zero.'
            );
        }

        if ($isPublic) {

            // Preserve the existing group's stored fee and currency.
            // Changes to the event's public pricing must not
            // automatically modify an existing group's pricing.

            $agreedFee = $existing['agreed_fee_per_participant'];

            $currencyCode = $existing['currency_code'];
        } else {

            $agreedFee = $data['agreed_fee_per_participant'] ?? null;

            $currencyCode = strtoupper(trim(
                (string) ($data['currency_code'] ?? '')
            ));

            if (
                !is_numeric($agreedFee) ||
                (float) $agreedFee < 0 ||
                $currencyCode === ''
            ) {
                throw new InvalidArgumentException(
                    'Enter a valid agreed fee and currency.'
                );
            }

            $agreedFee = (float) $agreedFee;

            $currency = $this->fetchOne("
                SELECT currency_code
                FROM currencies
                WHERE currency_code = :currency_code
                  AND is_active = 1
                LIMIT 1
            ", [
                'currency_code' => $currencyCode
            ]);

            if (!$currency) {
                throw new InvalidArgumentException(
                    'Please select a valid active currency.'
                );
            }
        }

        $this->db->beginTransaction();

        try {

            $this->fetchOne("
                SELECT group_id
                FROM training_groups
                WHERE group_id = :group_id
                FOR UPDATE
            ", [
                'group_id' => $groupId
            ]);

            $stmt = $this->db->prepare("
                UPDATE training_groups
                SET
                    group_name = :group_name,
                    group_name_ar = :group_name_ar,
                    expected_participants = :expected_participants,
                    agreed_fee_per_participant = :agreed_fee,
                    currency_code = :currency_code,
                    status = :status,
                    notes = :notes

                WHERE group_id = :group_id
            ");

            $stmt->execute([
                'group_name' => $groupName,
                'group_name_ar' => $groupNameAr,
                'expected_participants' => $expectedParticipants,
                'agreed_fee' => $agreedFee,
                'currency_code' => $currencyCode,
                'status' => $status,

                'notes' => $this->nullableValue(
                    $data['notes'] ?? null
                ),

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
     * Validate group creation data.
     */
    private function validateGroupData(
        array $data,
        ?int $customerId
    ): void {

        $expected = $data['expected_participants'] ?? '';

        if (
            $expected !== '' &&
            $expected !== null &&
            (
                !is_numeric($expected) ||
                (int) $expected <= 0
            )
        ) {
            throw new InvalidArgumentException(
                'Expected participants must be greater than zero.'
            );
        }

        $status = strtoupper(trim(
            (string) ($data['status'] ?? 'ACTIVE')
        ));

        if (!in_array(
            $status,
            ['ACTIVE', 'COMPLETED', 'CANCELLED'],
            true
        )) {
            throw new InvalidArgumentException(
                'Invalid group status.'
            );
        }

        if ($customerId !== null) {

            $fee = $data['agreed_fee_per_participant'] ?? null;

            $currencyCode = strtoupper(trim(
                (string) ($data['currency_code'] ?? '')
            ));

            if (
                !is_numeric($fee) ||
                (float) $fee < 0
            ) {
                throw new InvalidArgumentException(
                    'Enter a valid agreed fee for the corporate group.'
                );
            }

            if ($currencyCode === '') {
                throw new InvalidArgumentException(
                    'Select a currency for the corporate group.'
                );
            }

            $currency = $this->fetchOne("
                SELECT currency_code
                FROM currencies
                WHERE currency_code = :currency_code
                  AND is_active = 1
                LIMIT 1
            ", [
                'currency_code' => $currencyCode
            ]);

            if (!$currency) {
                throw new InvalidArgumentException(
                    'Please select a valid active currency.'
                );
            }
        }
    }


    /**
     * Generate group number: GRP-YY-NNNN.
     */
    private function generateGroupNumber(): string
    {
        $prefix = 'GRP-' . date('y') . '-';

        $row = $this->fetchOne("
            SELECT MAX(
                CAST(
                    SUBSTRING(group_number, 8) AS UNSIGNED
                )
            ) AS last_number

            FROM training_groups

            WHERE group_number LIKE :prefix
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
     * Acquire the group number generation lock.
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
     * Release the group number generation lock.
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
     * Convert optional integer values to NULL.
     */
    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }


    /**
     * Convert optional text values to NULL.
     */
    private function nullableValue(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return trim((string) $value);
    }
}
