<?php
declare(strict_types=1);

final class OrderModel extends Model
{
    /**
     * Retrieve orders with customer, contact, type, status,
     * and assigned employee information.
     *
     * Optional filters:
     * search, customer_id, order_type_id, order_status_id.
     */
    public function all(array $filters = []): array
    {
        $sql = "
            SELECT
                o.order_id,
                o.order_number,
                o.customer_id,
                o.contact_id,
                o.order_type_id,
                o.order_status_id,
                o.request_date,
                o.source,
                o.subject,
                o.request_details,
                o.assigned_to,
                o.notes,
                o.created_by,
                o.created_at,
                o.updated_at,

                c.customer_name,
                c.customer_name_ar,

                cc.full_name AS contact_name,
                cc.full_name_ar AS contact_name_ar,

                ot.order_type_name,
                ot.order_type_name_ar,
                ot.type_code,

                os.status_name,
                os.status_name_ar,
                os.status_code,

                u.full_name AS assigned_name,
                u.full_name_ar AS assigned_name_ar

            FROM orders AS o

            LEFT JOIN customers AS c
                ON c.customer_id = o.customer_id

            LEFT JOIN customer_contacts AS cc
                ON cc.contact_id = o.contact_id

            INNER JOIN order_types AS ot
                ON ot.order_type_id = o.order_type_id

            INNER JOIN order_statuses AS os
                ON os.order_status_id = o.order_status_id

            LEFT JOIN users AS u
                ON u.user_id = o.assigned_to

            WHERE 1 = 1
        ";

        $params = [];

        if (!empty($filters['search'])) {
            $sql .= "
                AND (
                    o.order_number LIKE :search_number
                    OR o.subject LIKE :search_subject
                    OR c.customer_name LIKE :search_customer
                    OR c.customer_name_ar LIKE :search_customer_ar
                )
            ";

            $search = '%' . trim($filters['search']) . '%';

            $params['search_number'] = $search;
            $params['search_subject'] = $search;
            $params['search_customer'] = $search;
            $params['search_customer_ar'] = $search;
        }

        if (!empty($filters['customer_id'])) {
            $sql .= " AND o.customer_id = :customer_id";
            $params['customer_id'] = (int)$filters['customer_id'];
        }

        if (!empty($filters['order_type_id'])) {
            $sql .= " AND o.order_type_id = :order_type_id";
            $params['order_type_id'] = (int)$filters['order_type_id'];
        }

        if (!empty($filters['order_status_id'])) {
            $sql .= " AND o.order_status_id = :order_status_id";
            $params['order_status_id'] = (int)$filters['order_status_id'];
        }

        $sql .= " ORDER BY o.request_date DESC, o.order_id DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Find one order by its ID.
     */
    public function find(int $orderId): ?array
    {
        $sql = "
            SELECT
                o.*,

                c.customer_name,
                c.customer_name_ar,

                cc.full_name AS contact_name,
                cc.full_name_ar AS contact_name_ar,
                cc.position AS contact_position,
                cc.position_ar AS contact_position_ar,
                cc.email AS contact_email,
                cc.telephone AS contact_telephone,
                cc.mobile AS contact_mobile,

                ot.order_type_name,
                ot.order_type_name_ar,
                ot.type_code,

                os.status_name,
                os.status_name_ar,
                os.status_code,

                u.full_name AS assigned_name,
                u.full_name_ar AS assigned_name_ar

            FROM orders AS o

            LEFT JOIN customers AS c
                ON c.customer_id = o.customer_id

            LEFT JOIN customer_contacts AS cc
                ON cc.contact_id = o.contact_id

            INNER JOIN order_types AS ot
                ON ot.order_type_id = o.order_type_id

            INNER JOIN order_statuses AS os
                ON os.order_status_id = o.order_status_id

            LEFT JOIN users AS u
                ON u.user_id = o.assigned_to

            WHERE o.order_id = :order_id
            LIMIT 1
        ";

        return $this->fetchOne($sql, [
            'order_id' => $orderId,
        ]);
    }

    /**
     * Create a new order with an automatically generated number.
     *
     * Format: ORD-YY-NNNN
     *
     * A MySQL named lock serializes number generation for
     * each year, including when multiple users create orders.
     */
    public function create(array $data): int
    {
        $year = date('y');
        $lockName = 'tc_order_number_' . $year;

        $lock = $this->fetchOne(
            'SELECT GET_LOCK(:lock_name, 10) AS acquired',
            ['lock_name' => $lockName]
        );

        if ((int)($lock['acquired'] ?? 0) !== 1) {
            throw new RuntimeException(
                'Could not acquire the order number generation lock. Please try again.'
            );
        }

        try {
            return $this->transaction(function (PDO $pdo) use ($data, $year): int {

                $prefix = 'ORD-' . $year . '-';

                $statement = $pdo->prepare("
                    SELECT order_number
                    FROM orders
                    WHERE order_number LIKE :prefix
                    ORDER BY order_number DESC
                    LIMIT 1
                ");

                $statement->execute([
                    'prefix' => $prefix . '%',
                ]);

                $lastOrder = $statement->fetch();

                $lastSequence = 0;

                if ($lastOrder) {
                    $lastSequence = (int)substr(
                        $lastOrder['order_number'],
                        strlen($prefix)
                    );
                }

                $nextSequence = $lastSequence + 1;

                $orderNumber = $prefix .
                    str_pad((string)$nextSequence, 4, '0', STR_PAD_LEFT);

                $sql = "
                    INSERT INTO orders (
                        order_number,
                        customer_id,
                        contact_id,
                        order_type_id,
                        order_status_id,
                        request_date,
                        source,
                        subject,
                        request_details,
                        assigned_to,
                        notes,
                        created_by
                    ) VALUES (
                        :order_number,
                        :customer_id,
                        :contact_id,
                        :order_type_id,
                        :order_status_id,
                        :request_date,
                        :source,
                        :subject,
                        :request_details,
                        :assigned_to,
                        :notes,
                        :created_by
                    )
                ";

                $statement = $pdo->prepare($sql);

                $statement->execute([
                    'order_number' => $orderNumber,
                    'customer_id' => $data['customer_id'] ?: null,
                    'contact_id' => $data['contact_id'] ?: null,
                    'order_type_id' => (int)$data['order_type_id'],
                    'order_status_id' => (int)$data['order_status_id'],
                    'request_date' => $data['request_date'],
                    'source' => $data['source'] ?: null,
                    'subject' => $data['subject'] ?: null,
                    'request_details' => $data['request_details'] ?: null,
                    'assigned_to' => $data['assigned_to'] ?: null,
                    'notes' => $data['notes'] ?: null,
                    'created_by' => $data['created_by'] ?: null,
                ]);

                return (int)$pdo->lastInsertId();
            });

        } finally {
            // MySQL named locks are connection-scoped.
            $this->fetchOne(
                'SELECT RELEASE_LOCK(:lock_name) AS released',
                ['lock_name' => $lockName]
            );
        }
    }

    /**
     * Update an existing order.
     *
     * The original order number and created_by are preserved.
     */
    public function update(int $orderId, array $data): bool
    {
        $sql = "
            UPDATE orders SET
                customer_id = :customer_id,
                contact_id = :contact_id,
                order_type_id = :order_type_id,
                order_status_id = :order_status_id,
                request_date = :request_date,
                source = :source,
                subject = :subject,
                request_details = :request_details,
                assigned_to = :assigned_to,
                notes = :notes
            WHERE order_id = :order_id
        ";

        $this->execute($sql, [
            'customer_id' => $data['customer_id'] ?: null,
            'contact_id' => $data['contact_id'] ?: null,
            'order_type_id' => (int)$data['order_type_id'],
            'order_status_id' => (int)$data['order_status_id'],
            'request_date' => $data['request_date'],
            'source' => $data['source'] ?: null,
            'subject' => $data['subject'] ?: null,
            'request_details' => $data['request_details'] ?: null,
            'assigned_to' => $data['assigned_to'] ?: null,
            'notes' => $data['notes'] ?: null,
            'order_id' => $orderId,
        ]);

        return true;
    }

    /**
     * Retrieve active customers.
     */
    public function activeCustomers(): array
    {
        $sql = "
            SELECT
                customer_id,
                customer_name,
                customer_name_ar,
                customer_code
            FROM customers
            WHERE is_active = 1
            ORDER BY customer_name ASC
        ";

        return $this->fetchAll($sql);
    }

    /**
     * Retrieve active contacts belonging to one customer.
     */
    public function contactsByCustomer(int $customerId): array
    {
        $sql = "
            SELECT
                contact_id,
                customer_id,
                full_name,
                full_name_ar,
                position,
                position_ar,
                telephone,
                mobile,
                email,
                is_primary
            FROM customer_contacts
            WHERE customer_id = :customer_id
              AND is_active = 1
            ORDER BY is_primary DESC, full_name ASC
        ";

        return $this->fetchAll($sql, [
            'customer_id' => $customerId,
        ]);
    }

    /**
     * Retrieve active users for order assignment.
     */
    public function activeUsers(): array
    {
        $sql = "
            SELECT
                user_id,
                full_name,
                full_name_ar,
                username
            FROM users
            WHERE is_active = 1
            ORDER BY full_name ASC
        ";

        return $this->fetchAll($sql);
    }

    /**
     * Retrieve active order types.
     */
    public function activeOrderTypes(): array
    {
        $sql = "
            SELECT
                order_type_id,
                order_type_name,
                order_type_name_ar,
                type_code
            FROM order_types
            WHERE is_active = 1
            ORDER BY order_type_id ASC
        ";

        return $this->fetchAll($sql);
    }

    /**
     * Retrieve active order statuses.
     */
    public function activeStatuses(): array
    {
        $sql = "
            SELECT
                order_status_id,
                status_name,
                status_name_ar,
                status_code,
                sort_order
            FROM order_statuses
            WHERE is_active = 1
            ORDER BY sort_order ASC
        ";

        return $this->fetchAll($sql);
    }
}
