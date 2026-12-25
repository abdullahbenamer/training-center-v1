<?php
declare(strict_types=1);

final class OrderController extends Controller
{
    /**
     * Display the orders list.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new OrderModel();

        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'customer_id' => (int) ($_GET['customer_id'] ?? 0),
            'order_type_id' => (int) ($_GET['order_type_id'] ?? 0),
            'order_status_id' => (int) ($_GET['order_status_id'] ?? 0),
        ];

        $this->view('orders/index', [
            'title' => 'Orders',
            'orders' => $model->all($filters),
            'filters' => $filters,
            'customers' => $model->activeCustomers(),
            'orderTypes' => $model->activeOrderTypes(),
            'statuses' => $model->activeStatuses(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
        ]);
    }

    /**
     * Display the create-order form.
     */
    public function create(): void
    {
        Auth::requireLogin();

        $model = new OrderModel();

        $this->view('orders/form', [
            'title' => 'Create Order',
            'order' => [
                'request_date' => date('Y-m-d'),
                'customer_id' => '',
                'contact_id' => '',
                'order_type_id' => '',
                'order_status_id' => $this->defaultStatusId(
                    $model->activeStatuses()
                ),
                'assigned_to' => Auth::id(),
                'source' => '',
                'subject' => '',
                'request_details' => '',
                'notes' => '',
            ],
            'customers' => $model->activeCustomers(),
            'contacts' => [],
            'orderTypes' => $model->activeOrderTypes(),
            'statuses' => $model->activeStatuses(),
            'users' => $model->activeUsers(),
            'errors' => [],
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Store a new order.
     */
    public function store(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $model = new OrderModel();
        $data = $this->validatedInput($model);

        if (!empty($data['errors'])) {
            $this->showFormErrors(
                'Create Order',
                $data['values'],
                $data['errors'],
                $model
            );
            return;
        }

        $data['values']['created_by'] = Auth::id();

        try {
            $orderId = $model->create($data['values']);

            Auth::flash('success', 'Order created successfully.');
            $this->redirect('/orders/' . $orderId);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['errors'][] =
                    'The order could not be saved because one of the selected records is invalid or duplicated.';

                $this->showFormErrors(
                    'Create Order',
                    $data['values'],
                    $data['errors'],
                    $model
                );
                return;
            }

            throw $e;
        }
    }

    /**
     * Display an existing order.
     */
    public function show(string $id): void
    {
        Auth::requireLogin();

        $model = new OrderModel();
        $order = $model->find((int) $id);

        if (!$order) {
            $this->abort(404, 'Order not found.');
        }

        $this->view('orders/show', [
            'title' => 'Order Details',
            'order' => $order,
            'flash' => Auth::pullFlash(),
        ]);
    }

    /**
     * Display the edit-order form.
     */
    public function edit(string $id): void
    {
        Auth::requireLogin();

        $model = new OrderModel();
        $order = $model->find((int) $id);

        if (!$order) {
            $this->abort(404, 'Order not found.');
        }

        $contacts = !empty($order['customer_id'])
            ? $model->contactsByCustomer((int) $order['customer_id'])
            : [];

        $this->view('orders/form', [
            'title' => 'Edit Order',
            'order' => $order,
            'customers' => $model->activeCustomers(),
            'contacts' => $contacts,
            'orderTypes' => $model->activeOrderTypes(),
            'statuses' => $model->activeStatuses(),
            'users' => $model->activeUsers(),
            'errors' => [],
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Update an existing order.
     */
    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $id = (int) $id;

        $model = new OrderModel();
        $existing = $model->find($id);

        if (!$existing) {
            $this->abort(404, 'Order not found.');
        }

        $data = $this->validatedInput($model);

        if (!empty($data['errors'])) {
            $this->showFormErrors(
                'Edit Order',
                array_merge($existing, $data['values']),
                $data['errors'],
                $model
            );
            return;
        }

        try {
            $model->update($id, $data['values']);

            Auth::flash('success', 'Order updated successfully.');
            $this->redirect('/orders/' . $id);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['errors'][] =
                    'The order could not be updated because one of the selected records is invalid.';

                $this->showFormErrors(
                    'Edit Order',
                    array_merge($existing, $data['values']),
                    $data['errors'],
                    $model
                );
                return;
            }

            throw $e;
        }
    }

    /**
     * Return contacts belonging to the selected customer.
     * This action will be called by JavaScript.
     */
    public function contacts(string $id): void
    {
        Auth::requireLogin();

        $customerId = (int) $id;

        if ($customerId <= 0) {
            $this->json([
                'success' => false,
                'message' => 'Invalid customer.',
                'contacts' => [],
            ], 400);
            return;
        }

        $model = new OrderModel();
        $contacts = $model->contactsByCustomer($customerId);

        $this->json([
            'success' => true,
            'contacts' => $contacts,
        ]);
    }

    /**
     * Validate and normalize submitted order data.
     */
    private function validatedInput(OrderModel $model): array
    {
        $values = [
            'customer_id' => (int) ($_POST['customer_id'] ?? 0),
            'contact_id' => (int) ($_POST['contact_id'] ?? 0),
            'order_type_id' => (int) ($_POST['order_type_id'] ?? 0),
            'order_status_id' => (int) ($_POST['order_status_id'] ?? 0),
            'request_date' => trim((string) ($_POST['request_date'] ?? '')),
            'source' => trim((string) ($_POST['source'] ?? '')),
            'subject' => trim((string) ($_POST['subject'] ?? '')),
            'request_details' => trim((string) ($_POST['request_details'] ?? '')),
            'assigned_to' => (int) ($_POST['assigned_to'] ?? 0),
            'notes' => trim((string) ($_POST['notes'] ?? '')),
        ];

        $errors = [];

        // Customer is optional, for example, for internal work.
        if ($values['customer_id'] > 0) {
            $customerFound = false;

            foreach ($model->activeCustomers() as $customer) {
                if (
                    (int) $customer['customer_id'] ===
                    $values['customer_id']
                ) {
                    $customerFound = true;
                    break;
                }
            }

            if (!$customerFound) {
                $errors[] = 'Select a valid active customer.';
            }
        }

        // A contact must belong to the selected customer.
        if ($values['contact_id'] > 0) {
            if ($values['customer_id'] <= 0) {
                $errors[] = 'Select a customer before selecting a contact.';
            } else {
                $contactFound = false;

                foreach (
                    $model->contactsByCustomer($values['customer_id'])
                    as $contact
                ) {
                    if (
                        (int) $contact['contact_id'] ===
                        $values['contact_id']
                    ) {
                        $contactFound = true;
                        break;
                    }
                }

                if (!$contactFound) {
                    $errors[] =
                        'The selected contact does not belong to the selected customer.';
                }
            }
        }

        // Validate order type.
        $validType = false;

        foreach ($model->activeOrderTypes() as $type) {
            if (
                (int) $type['order_type_id'] ===
                $values['order_type_id']
            ) {
                $validType = true;
                break;
            }
        }

        if (!$validType) {
            $errors[] = 'Select a valid active order type.';
        }

        // Validate order status.
        $validStatus = false;

        foreach ($model->activeStatuses() as $status) {
            if (
                (int) $status['order_status_id'] ===
                $values['order_status_id']
            ) {
                $validStatus = true;
                break;
            }
        }

        if (!$validStatus) {
            $errors[] = 'Select a valid active order status.';
        }

        // Validate request date.
        $date = DateTime::createFromFormat(
            '!Y-m-d',
            $values['request_date']
        );

        if (
            !$date ||
            $date->format('Y-m-d') !== $values['request_date']
        ) {
            $errors[] = 'Enter a valid request date.';
        }

        if (mb_strlen($values['source']) > 50) {
            $errors[] = 'Source must not exceed 50 characters.';
        }

        if (mb_strlen($values['subject']) > 255) {
            $errors[] = 'Subject must not exceed 255 characters.';
        }

        // Validate assigned employee.
        if ($values['assigned_to'] > 0) {
            $userFound = false;

            foreach ($model->activeUsers() as $user) {
                if (
                    (int) $user['user_id'] ===
                    $values['assigned_to']
                ) {
                    $userFound = true;
                    break;
                }
            }

            if (!$userFound) {
                $errors[] = 'Select a valid active employee.';
            }
        } else {
            $values['assigned_to'] = 0;
        }

        if ($values['customer_id'] <= 0) {
            $values['customer_id'] = 0;
            $values['contact_id'] = 0;
        }

        return [
            'values' => $values,
            'errors' => $errors,
        ];
    }

    /**
     * Find the default NEW status.
     */
    private function defaultStatusId(array $statuses): int
    {
        foreach ($statuses as $status) {
            if (strtoupper($status['status_code']) === 'NEW') {
                return (int) $status['order_status_id'];
            }
        }

        return isset($statuses[0])
            ? (int) $statuses[0]['order_status_id']
            : 0;
    }

    /**
     * Render the order form with validation errors.
     */
    private function showFormErrors(
        string $title,
        array $order,
        array $errors,
        OrderModel $model
    ): void {
        $customerId = (int) ($order['customer_id'] ?? 0);

        $this->view('orders/form', [
            'title' => $title,
            'order' => $order,
            'customers' => $model->activeCustomers(),
            'contacts' => $customerId > 0
                ? $model->contactsByCustomer($customerId)
                : [],
            'orderTypes' => $model->activeOrderTypes(),
            'statuses' => $model->activeStatuses(),
            'users' => $model->activeUsers(),
            'errors' => $errors,
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Verify the submitted CSRF token.
     */
    private function checkCsrf(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid security token.');
        }
    }
}