<?php
declare(strict_types=1);

/**
 * Manage customer quotations.
 */
final class QuotationController extends Controller
{
    /**
     * Display the quotations list.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new QuotationModel();

        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'customer_id' => (int) ($_GET['customer_id'] ?? 0),
            'status_id' => (int) ($_GET['status_id'] ?? 0),
        ];

        $this->view('quotations/index', [
            'title' => 'Quotations',
            'quotations' => $model->all($filters),
            'filters' => $filters,
            'customers' => $model->activeCustomers(),
            'statuses' => $model->activeStatuses(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
        ]);
    }

    /**
     * Display the create quotation form.
     */
    public function create(): void
    {
        Auth::requireLogin();

        $model = new QuotationModel();

        $statuses = $model->activeStatuses();

        $this->view('quotations/form', [
            'title' => 'Create Quotation',

            'quotation' => [
                'customer_id' => '',
                'contact_id' => '',
                'order_id' => '',
                'quotation_date' => date('Y-m-d'),
                'quotation_status_id' => $this->defaultStatusId($statuses),
                'valid_until' => '',
                'notes' => '',
                'courses' => [
                    [
                        'course_id' => '',
                        'duration' => 1,
                        'duration_unit' => 'DAYS',
                    ],
                ],
            ],

            'customers' => $model->activeCustomers(),
            'contacts' => [],
            'orders' => [],
            'courses' => $model->activeCourses(),
            'statuses' => $statuses,
            'errors' => [],
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Store a new quotation.
     */
    public function store(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $model = new QuotationModel();

        $data = $this->validatedInput($model);

        if (!empty($data['errors'])) {
            $this->showFormErrors(
                'Create Quotation',
                $data['values'],
                $data['courses'],
                $data['errors'],
                $model
            );

            return;
        }

        try {
            $quotationId = $model->create(
                $data['values'],
                $data['courses'],
                Auth::id()
            );

            Auth::flash(
                'success',
                'Quotation created successfully.'
            );

            $this->redirect('/quotations/' . $quotationId);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['errors'][] =
                    'The quotation could not be saved because one of the selected records is invalid or duplicated.';

                $this->showFormErrors(
                    'Create Quotation',
                    $data['values'],
                    $data['courses'],
                    $data['errors'],
                    $model
                );

                return;
            }

            throw $e;
        } catch (InvalidArgumentException | RuntimeException $e) {
            $data['errors'][] = $e->getMessage();

            $this->showFormErrors(
                'Create Quotation',
                $data['values'],
                $data['courses'],
                $data['errors'],
                $model
            );

            return;
        }
    }

    /**
     * Display quotation details.
     */
    public function show(string $id): void
    {
        Auth::requireLogin();

        $model = new QuotationModel();

        $quotation = $model->find((int) $id);

        if (!$quotation) {
            $this->abort(404, 'Quotation not found.');
        }

        $this->view('quotations/show', [
            'title' => 'Quotation Details',
            'quotation' => $quotation,
            'flash' => Auth::pullFlash(),
        ]);
    }

    /**
     * Display the edit quotation form.
     */
    public function edit(string $id): void
    {
        Auth::requireLogin();

        $model = new QuotationModel();

        $quotation = $model->find((int) $id);

        if (!$quotation) {
            $this->abort(404, 'Quotation not found.');
        }

        $customerId = (int) $quotation['customer_id'];

        $this->view('quotations/form', [
            'title' => 'Edit Quotation',
            'quotation' => $quotation,
            'customers' => $model->activeCustomers(),
            'contacts' => $model->customerContacts($customerId),
            'orders' => $model->quotationOrders($customerId),
            'courses' => $model->activeCourses(),
            'statuses' => $model->activeStatuses(),
            'errors' => [],
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Update an existing quotation.
     */
    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $quotationId = (int) $id;

        $model = new QuotationModel();

        $existing = $model->find($quotationId);

        if (!$existing) {
            $this->abort(404, 'Quotation not found.');
        }

        $data = $this->validatedInput($model);

        if (!empty($data['errors'])) {
            $this->showFormErrors(
                'Edit Quotation',
                array_merge($existing, $data['values']),
                $data['courses'],
                $data['errors'],
                $model
            );

            return;
        }

        try {
            $model->update(
                $quotationId,
                $data['values'],
                $data['courses']
            );

            Auth::flash(
                'success',
                'Quotation updated successfully.'
            );

            $this->redirect('/quotations/' . $quotationId);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['errors'][] =
                    'The quotation could not be updated because one of the selected records is invalid.';

                $this->showFormErrors(
                    'Edit Quotation',
                    array_merge($existing, $data['values']),
                    $data['courses'],
                    $data['errors'],
                    $model
                );

                return;
            }

            throw $e;

        } catch (InvalidArgumentException | RuntimeException $e) {
            $data['errors'][] = $e->getMessage();

            $this->showFormErrors(
                'Edit Quotation',
                array_merge($existing, $data['values']),
                $data['courses'],
                $data['errors'],
                $model
            );

            return;
        }
    }

    /**
     * Return contacts belonging to a selected customer.
     * Called by JavaScript.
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

        $model = new QuotationModel();

        $contacts = $model->customerContacts($customerId);

        $this->json([
            'success' => true,
            'contacts' => $contacts,
        ]);
    }

    /**
     * Return quotation-related orders belonging to a customer.
     * Called by JavaScript.
     */
    public function orders(string $id): void
    {
        Auth::requireLogin();

        $customerId = (int) $id;

        if ($customerId <= 0) {
            $this->json([
                'success' => false,
                'message' => 'Invalid customer.',
                'orders' => [],
            ], 400);

            return;
        }

        $model = new QuotationModel();

        $orders = $model->quotationOrders($customerId);

        $this->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }

    /**
     * Validate and normalize submitted quotation data.
     */
    private function validatedInput(QuotationModel $model): array
    {
        $values = [
            'customer_id' => (int) ($_POST['customer_id'] ?? 0),
            'contact_id' => (int) ($_POST['contact_id'] ?? 0),
            'order_id' => (int) ($_POST['order_id'] ?? 0),
            'quotation_date' => trim(
                (string) ($_POST['quotation_date'] ?? '')
            ),
            'quotation_status_id' => (int) (
                $_POST['quotation_status_id'] ?? 0
            ),
            'valid_until' => trim(
                (string) ($_POST['valid_until'] ?? '')
            ),
            'notes' => trim(
                (string) ($_POST['notes'] ?? '')
            ),
        ];

        $errors = [];

        /*
         * Customer validation.
         */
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

        /*
         * Contact validation.
         * The contact must belong to the selected customer.
         */
        if ($values['contact_id'] > 0) {
            $contactFound = false;

            if ($values['customer_id'] > 0) {
                foreach (
                    $model->customerContacts($values['customer_id'])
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
            }

            if (!$contactFound) {
                $errors[] =
                    'The selected contact does not belong to the selected customer.';
            }
        } else {
            $values['contact_id'] = 0;
        }

        /*
         * Related order validation.
         * A quotation may exist without an order.
         */
        if ($values['order_id'] > 0) {
            $orderFound = false;

            if ($values['customer_id'] > 0) {
                foreach (
                    $model->quotationOrders($values['customer_id'])
                    as $order
                ) {
                    if (
                        (int) $order['order_id'] ===
                        $values['order_id']
                    ) {
                        $orderFound = true;
                        break;
                    }
                }
            }

            if (!$orderFound) {
                $errors[] =
                    'Select a valid quotation order belonging to the selected customer.';
            }
        } else {
            $values['order_id'] = 0;
        }

        /*
         * Quotation status validation.
         */
        $validStatus = false;

        foreach ($model->activeStatuses() as $status) {
            if (
                (int) $status['quotation_status_id'] ===
                $values['quotation_status_id']
            ) {
                $validStatus = true;
                break;
            }
        }

        if (!$validStatus) {
            $errors[] = 'Select a valid active quotation status.';
        }

        /*
         * Quotation date validation.
         */
        $date = DateTime::createFromFormat(
            '!Y-m-d',
            $values['quotation_date']
        );

        if (
            !$date ||
            $date->format('Y-m-d') !== $values['quotation_date']
        ) {
            $errors[] = 'Enter a valid quotation date.';
        }

        /*
         * Expiry date validation.
         */
        if ($values['valid_until'] !== '') {
            $validUntil = DateTime::createFromFormat(
                '!Y-m-d',
                $values['valid_until']
            );

            if (
                !$validUntil ||
                $validUntil->format('Y-m-d') !== $values['valid_until']
            ) {
                $errors[] = 'Enter a valid quotation expiry date.';
            } elseif (
                $date &&
                $validUntil < $date
            ) {
                $errors[] =
                    'The expiry date cannot be earlier than the quotation date.';
            }
        }

        /*
         * Notes validation.
         */
        if (mb_strlen($values['notes']) > 65535) {
            $errors[] = 'Notes are too long.';
        }

        /*
         * Course item validation.
         */
        $submittedCourses = $_POST['courses'] ?? [];

        $courses = [];

        if (!is_array($submittedCourses)) {
            $submittedCourses = [];
            $errors[] = 'Invalid course information.';
        }

        $activeCourses = $model->activeCourses();
        $activeCourseIds = array_map(
            static fn(array $course): int =>
                (int) $course['course_id'],
            $activeCourses
        );

        foreach ($submittedCourses as $index => $course) {
            if (!is_array($course)) {
                $errors[] =
                    'Invalid course information at item ' .
                    ((int) $index + 1) . '.';

                continue;
            }

            $courseId = (int) ($course['course_id'] ?? 0);
            $duration = (int) ($course['duration'] ?? 0);
            $durationUnit = strtoupper(trim(
                (string) ($course['duration_unit'] ?? 'DAYS')
            ));

            /*
             * Ignore completely empty rows.
             */
            if (
                $courseId === 0 &&
                $duration === 0
            ) {
                continue;
            }

            if (
                !in_array($courseId, $activeCourseIds, true)
            ) {
                $errors[] =
                    'Select a valid active course at item ' .
                    ((int) $index + 1) . '.';
            }

            if ($duration <= 0) {
                $errors[] =
                    'Enter a valid duration at item ' .
                    ((int) $index + 1) . '.';
            }

            $allowedUnits = [
                'HOURS',
                'DAYS',
                'WEEKS',
                'MONTHS',
            ];

            if (!in_array($durationUnit, $allowedUnits, true)) {
                $errors[] =
                    'Select a valid duration unit at item ' .
                    ((int) $index + 1) . '.';
            }

            if (
                in_array($courseId, $activeCourseIds, true) &&
                $duration > 0 &&
                in_array($durationUnit, $allowedUnits, true)
            ) {
                $courses[] = [
                    'course_id' => $courseId,
                    'duration' => $duration,
                    'duration_unit' => $durationUnit,
                ];
            }
        }

        if (empty($courses)) {
            $errors[] =
                'Add at least one valid training course to the quotation.';
        }

        return [
            'values' => $values,
            'courses' => $courses,
            'errors' => $errors,
        ];
    }

    /**
     * Find the default DRAFT status.
     */
    private function defaultStatusId(array $statuses): int
    {
        foreach ($statuses as $status) {
            if (
                strtoupper((string) $status['status_code']) ===
                'DRAFT'
            ) {
                return (int) $status['quotation_status_id'];
            }
        }

        return isset($statuses[0])
            ? (int) $statuses[0]['quotation_status_id']
            : 0;
    }

    /**
     * Render the quotation form with validation errors.
     */
    private function showFormErrors(
        string $title,
        array $quotation,
        array $submittedCourses,
        array $errors,
        QuotationModel $model
    ): void {
        $customerId = (int) ($quotation['customer_id'] ?? 0);

        $quotation['courses'] = $submittedCourses;

        $this->view('quotations/form', [
            'title' => $title,
            'quotation' => $quotation,

            'customers' => $model->activeCustomers(),

            'contacts' => $customerId > 0
                ? $model->customerContacts($customerId)
                : [],

            'orders' => $customerId > 0
                ? $model->quotationOrders($customerId)
                : [],

            'courses' => $model->activeCourses(),
            'statuses' => $model->activeStatuses(),
            'errors' => $errors,
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Verify the submitted CSRF token.
     *
     * Uses the same _token field as the Orders module.
     */
    private function checkCsrf(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid security token.');
        }
    }
}
