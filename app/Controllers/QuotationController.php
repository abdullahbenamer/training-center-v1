<?php
declare(strict_types=1);

final class QuotationController extends Controller
{
    /**
     * Display quotations with search and filters.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new QuotationModel();

        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'customer_id' => (int) ($_GET['customer_id'] ?? 0),
            'status_id' => (int) ($_GET['status_id'] ?? 0)
        ];

        $this->view('quotations/index', [
            'quotations' => $model->all($filters),
            'filters' => $filters,
            'customers' => $model->activeCustomers(),
            'statuses' => $model->activeStatuses(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
    }

    /**
     * Display the quotation creation form.
     */
    public function create(): void
    {
        Auth::requireLogin();

        $model = new QuotationModel();

        $statuses = $model->activeStatuses();

        $defaultStatusId = 0;

        foreach ($statuses as $status) {
            if (($status['status_code'] ?? '') === 'DRAFT') {
                $defaultStatusId = (int) $status['quotation_status_id'];
                break;
            }
        }

        $quotation = [
            'customer_id' => '',
            'contact_id' => '',
            'order_id' => '',
            'quotation_date' => date('Y-m-d'),
            'quotation_status_id' => $defaultStatusId,
            'valid_until' => '',
            'notes' => ''
        ];

        $courses = [
            $this->emptyCourseItem()
        ];

        $this->view('quotations/form', [
            'pageTitle' => 'Create Quotation',
            'quotation' => $quotation,
            'courses' => $courses,
            'customers' => $model->activeCustomers(),
            'contacts' => [],
            'quotationOrders' => [],
            'activeCourses' => $model->activeCourses(),
            'venues' => $model->activeVenues(),
            'statuses' => $statuses,
            'errors' => [],
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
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

        $result = $this->validatedInput($model);

        if (!empty($result['errors'])) {
            $this->showFormErrors(
                $model,
                $result['values'],
                $result['courses'],
                $result['errors'],
                'Create Quotation'
            );
            return;
        }

        try {
            $quotationId = $model->create(
                $result['values'],
                $result['courses'],
                Auth::id()
            );

            Auth::flash(
                'success',
                'Quotation created successfully.'
            );

            $this->redirect('/quotations/' . $quotationId);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Auth::flash(
                    'error',
                    'The quotation could not be saved because one of the selected records is invalid.'
                );

                $this->showFormErrors(
                    $model,
                    $result['values'],
                    $result['courses'],
                    ['general' => 'Please check the selected customer, contact, order, course, and venue.'],
                    'Create Quotation'
                );
                return;
            }

            throw $e;

        } catch (InvalidArgumentException | RuntimeException $e) {
            $this->showFormErrors(
                $model,
                $result['values'],
                $result['courses'],
                ['general' => $e->getMessage()],
                'Create Quotation'
            );
        }
    }

    /**
     * Display a quotation.
     */
    public function show(string $id): void
    {
        Auth::requireLogin();

        $quotationId = (int) $id;

        if ($quotationId <= 0) {
            $this->abort(404, 'Quotation not found.');
        }

        $model = new QuotationModel();

        $quotation = $model->find($quotationId);

        if (!$quotation) {
            $this->abort(404, 'Quotation not found.');
        }

      $this->view('quotations/show', [
    'quotation' => $quotation,

    // Acceptance information
    'acceptanceHistory' => $model->acceptanceHistory($quotationId),
    'courseAcceptanceStatus' => $model->courseAcceptanceStatus($quotationId),

    'flash' => Auth::pullFlash(),
    'currentUser' => Auth::user()
]);

    }


/**
 * Record customer acceptance decisions for a quotation.
 */
public function recordAcceptance(string $id): void
{
    Auth::requireLogin();
    $this->checkCsrf();

    $quotationId = (int) $id;

    if ($quotationId <= 0) {
        $this->abort(404, 'Quotation not found.');
    }

    $model = new QuotationModel();

    // Confirm that the quotation exists.
    $quotation = $model->find($quotationId);

    if (!$quotation) {
        $this->abort(404, 'Quotation not found.');
    }

    // Read acceptance header information.
    $header = [
        'acceptance_date' => trim(
            (string) ($_POST['acceptance_date'] ?? '')
        ),

        'acceptance_channel' => strtoupper(trim(
            (string) ($_POST['acceptance_channel'] ?? 'MANUAL')
        )),

        'acceptance_method' => strtoupper(trim(
            (string) ($_POST['acceptance_method'] ?? 'EMAIL')
        )),

        'customer_reference' => trim(
            (string) ($_POST['customer_reference'] ?? '')
        ),

        'accepted_by_name' => trim(
            (string) ($_POST['accepted_by_name'] ?? '')
        ),

        'accepted_by_email' => trim(
            (string) ($_POST['accepted_by_email'] ?? '')
        ),

        'document_path' => null,

        'notes' => trim(
            (string) ($_POST['notes'] ?? '')
        )
    ];

    // Read individual course decisions.
   $submittedItems = $_POST['items'] ?? [];

if (!is_array($submittedItems)) {
    $submittedItems = [];
}

$items = [];

foreach ($submittedItems as $item) {
    if (!is_array($item)) {
        continue;
    }

    $decision = strtoupper(trim(
        (string) ($item['decision'] ?? '')
    ));

    // Ignore course rows without a selected decision.
    if ($decision === '') {
        continue;
    }

    $items[] = $item;
}

    if (!is_array($items)) {
        Auth::flash(
            'error',
            'Invalid course acceptance information.'
        );

        $this->redirect('/quotations/' . $quotationId);
    }

    try {
        $acceptanceId = $model->recordAcceptance(
            $quotationId,
            $header,
            $items,
            Auth::id()
        );

        Auth::flash(
            'success',
            'Customer acceptance recorded successfully. ' .
            'Reference: #' . $acceptanceId
        );

        $this->redirect('/quotations/' . $quotationId);

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            Auth::flash(
                'error',
                'The acceptance could not be recorded because ' .
                'one of the submitted records is invalid.'
            );

            $this->redirect('/quotations/' . $quotationId);
        }

        throw $e;

    } catch (InvalidArgumentException | RuntimeException $e) {
        Auth::flash('error', $e->getMessage());

        $this->redirect('/quotations/' . $quotationId);
    }
}

    /**
     * Display the quotation editing form.
     */
    public function edit(string $id): void
    {
        Auth::requireLogin();

        $quotationId = (int) $id;

        if ($quotationId <= 0) {
            $this->abort(404, 'Quotation not found.');
        }

        $model = new QuotationModel();

        $quotation = $model->find($quotationId);

        if (!$quotation) {
            $this->abort(404, 'Quotation not found.');
        }

        $customerId = (int) $quotation['customer_id'];

        $this->view('quotations/form', [
            'pageTitle' => 'Edit Quotation',
            'quotation' => $quotation,
            'courses' => $quotation['courses'],
            'customers' => $model->activeCustomers(),
            'contacts' => $model->customerContacts($customerId),
            'quotationOrders' => $model->quotationOrders($customerId),
            'activeCourses' => $model->activeCourses(),
            'venues' => $model->activeVenues(),
            'statuses' => $model->activeStatuses(),
            'errors' => [],
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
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

    if ($quotationId <= 0) {
        $this->abort(404, 'Quotation not found.');
    }

    $model = new QuotationModel();

    $existing = $model->find($quotationId);

    if (!$existing) {
        $this->abort(404, 'Quotation not found.');
    }

    $result = $this->validatedInput($model);

    // Preserve the quotation ID when redisplaying the edit form.
    $formValues = array_merge(
        $result['values'],
        ['quotation_id' => $quotationId]
    );

    if (!empty($result['errors'])) {
        $this->showFormErrors(
            $model,
            $formValues,
            $result['courses'],
            $result['errors'],
            'Edit Quotation'
        );
        return;
    }

    try {
        $model->update(
            $quotationId,
            $result['values'],
            $result['courses']
        );

        Auth::flash(
            'success',
            'Quotation updated successfully.'
        );

        $this->redirect('/quotations/' . $quotationId);

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $this->showFormErrors(
                $model,
                $formValues,
                $result['courses'],
                [
                    'general' =>
                        'One of the selected records is invalid. Please check your selections.'
                ],
                'Edit Quotation'
            );
            return;
        }

        throw $e;

    } catch (InvalidArgumentException | RuntimeException $e) {
        $this->showFormErrors(
            $model,
            $formValues,
            $result['courses'],
            ['general' => $e->getMessage()],
            'Edit Quotation'
        );
    }
}


    /**
     * Return contacts belonging to a customer.
     * Used by the quotation form.
     */
    public function contacts(string $id): void
    {
        Auth::requireLogin();

        $customerId = (int) $id;

        if ($customerId <= 0) {
            $this->json([
                'success' => false,
                'message' => 'Invalid customer ID.'
            ], 400);
            return;
        }

        $model = new QuotationModel();

        $contacts = $model->customerContacts($customerId);

        $this->json([
            'success' => true,
            'contacts' => $contacts
        ]);
    }

    /**
     * Return quotation-related orders belonging to a customer.
     * Used by the quotation form.
     */
    public function orders(string $id): void
    {
        Auth::requireLogin();

        $customerId = (int) $id;

        if ($customerId <= 0) {
            $this->json([
                'success' => false,
                'message' => 'Invalid customer ID.'
            ], 400);
            return;
        }

        $model = new QuotationModel();

        $orders = $model->quotationOrders($customerId);

        $this->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    /**
     * Return master course details for JavaScript autofill.
     *
     * The returned data includes both English and Arabic
     * course descriptions, objectives, target audience,
     * and course outlines.
     */
    public function courseDetails(string $id): void
    {
        Auth::requireLogin();

        $courseId = (int) $id;

        if ($courseId <= 0) {
            $this->json([
                'success' => false,
                'message' => 'Invalid course ID.'
            ], 400);
            return;
        }

        $model = new QuotationModel();

        $course = $model->courseDetails($courseId);

        if (!$course) {
            $this->json([
                'success' => false,
                'message' => 'Course not found or inactive.'
            ], 404);
            return;
        }

        $this->json([
            'success' => true,
            'course' => $course
        ]);
    }

    /**
     * Validate quotation header and course form input.
     *
     * Returns:
     * values  = quotation header data
     * courses = quotation course items
     * errors  = validation errors
     */
    private function validatedInput(QuotationModel $model): array
    {
        $values = [
            'customer_id' => (int) ($_POST['customer_id'] ?? 0),
            'contact_id' => trim((string) ($_POST['contact_id'] ?? '')),
            'order_id' => trim((string) ($_POST['order_id'] ?? '')),
            'quotation_date' => trim((string) ($_POST['quotation_date'] ?? '')),
            'quotation_status_id' => (int) ($_POST['quotation_status_id'] ?? 0),
            'valid_until' => trim((string) ($_POST['valid_until'] ?? '')),
            'notes' => trim((string) ($_POST['notes'] ?? ''))
        ];

        $errors = [];

        /*
         * Validate customer.
         */
        $customers = $model->activeCustomers();

        $customerIds = array_map(
            static fn(array $customer): int =>
                (int) $customer['customer_id'],
            $customers
        );

        if (
            $values['customer_id'] <= 0 ||
            !in_array($values['customer_id'], $customerIds, true)
        ) {
            $errors['customer_id'] = 'Please select a valid customer.';
        }

        /*
         * Validate contact.
         * A contact must belong to the selected customer.
         */
        if ($values['contact_id'] !== '') {
            $contactId = (int) $values['contact_id'];

            $contacts = $values['customer_id'] > 0
                ? $model->customerContacts($values['customer_id'])
                : [];

            $contactIds = array_map(
                static fn(array $contact): int =>
                    (int) $contact['contact_id'],
                $contacts
            );

            if (
                $contactId <= 0 ||
                !in_array($contactId, $contactIds, true)
            ) {
                $errors['contact_id'] = 'The selected contact does not belong to the selected customer.';
            }
        }

        /*
         * Validate related quotation order.
         */
        if ($values['order_id'] !== '') {
            $orderId = (int) $values['order_id'];

            $orders = $values['customer_id'] > 0
                ? $model->quotationOrders($values['customer_id'])
                : [];

            $orderIds = array_map(
                static fn(array $order): int =>
                    (int) $order['order_id'],
                $orders
            );

            if (
                $orderId <= 0 ||
                !in_array($orderId, $orderIds, true)
            ) {
                $errors['order_id'] = 'The selected order is not a valid quotation order for this customer.';
            }
        }

        /*
         * Validate quotation status.
         */
        $statuses = $model->activeStatuses();

        $statusIds = array_map(
            static fn(array $status): int =>
                (int) $status['quotation_status_id'],
            $statuses
        );

        if (
            $values['quotation_status_id'] <= 0 ||
            !in_array($values['quotation_status_id'], $statusIds, true)
        ) {
            $errors['quotation_status_id'] = 'Please select a valid quotation status.';
        }

        /*
         * Validate quotation date.
         */
        if (!$this->isValidDate($values['quotation_date'])) {
            $errors['quotation_date'] = 'Please enter a valid quotation date.';
        }

        /*
         * Validate expiry date.
         */
        if ($values['valid_until'] !== '') {
            if (!$this->isValidDate($values['valid_until'])) {
                $errors['valid_until'] = 'Please enter a valid expiry date.';
            } elseif (
                $this->isValidDate($values['quotation_date']) &&
                $values['valid_until'] < $values['quotation_date']
            ) {
                $errors['valid_until'] = 'Expiry date cannot be earlier than the quotation date.';
            }
        }

        /*
         * Validate quotation notes.
         */
        if (strlen($values['notes']) > 65535) {
            $errors['notes'] = 'Notes exceed the maximum allowed length.';
        }

        /*
         * Prepare active course and venue IDs.
         */
        $activeCourses = $model->activeCourses();

        $activeCourseIds = array_map(
            static fn(array $course): int =>
                (int) $course['course_id'],
            $activeCourses
        );

        $activeVenues = $model->activeVenues();

        $activeVenueIds = array_map(
            static fn(array $venue): int =>
                (int) $venue['venue_id'],
            $activeVenues
        );

        /*
         * Read course items from the form.
         */
        $submittedCourses = $_POST['courses'] ?? [];

        if (!is_array($submittedCourses)) {
            $submittedCourses = [];
            $errors['courses'] = 'Invalid course information.';
        }

        $courses = [];

        $allowedUnits = [
            'HOURS',
            'DAYS',
            'WEEKS',
            'MONTHS'
        ];

        $textFields = [
            'course_introduction',
            'course_introduction_ar',
            'objectives',
            'objectives_ar',
            'target_audience',
            'target_audience_ar',
            'course_outlines',
            'course_outlines_ar'
        ];

        foreach ($submittedCourses as $index => $item) {
            if (!is_array($item)) {
                $errors["courses_{$index}"] = 'Invalid course item.';
                continue;
            }

            /*
             * Normalize submitted values.
             */
            $course = [
                'course_id' => (int) ($item['course_id'] ?? 0),
                'duration' => trim((string) ($item['duration'] ?? '')),
                'duration_unit' => strtoupper(trim(
                    (string) ($item['duration_unit'] ?? 'DAYS')
                )),
                'number_of_trainees' => trim(
                    (string) ($item['number_of_trainees'] ?? '')
                ),
                'venue_id' => trim(
                    (string) ($item['venue_id'] ?? '')
                )
            ];

            foreach ($textFields as $field) {
                $course[$field] = trim(
                    (string) ($item[$field] ?? '')
                );
            }

            /*
             * Ignore completely empty course rows.
             */
            $hasData = false;

            foreach ($course as $value) {
                if ($value !== '' && $value !== 0) {
                    $hasData = true;
                    break;
                }
            }

            if (!$hasData) {
                continue;
            }

            $itemNumber = (int) $index + 1;

            /*
             * Validate course selection.
             */
            if (
                $course['course_id'] <= 0 ||
                !in_array(
                    $course['course_id'],
                    $activeCourseIds,
                    true
                )
            ) {
                $errors["course_{$index}"] =
                    "Please select a valid course for item {$itemNumber}.";
            }

            /*
             * Validate duration.
             */
            if (
                $course['duration'] === '' ||
                !ctype_digit($course['duration']) ||
                (int) $course['duration'] <= 0
            ) {
                $errors["duration_{$index}"] =
                    "Enter a valid duration for course item {$itemNumber}.";
            }

            /*
             * Validate duration unit.
             */
            if (!in_array(
                $course['duration_unit'],
                $allowedUnits,
                true
            )) {
                $errors["duration_unit_{$index}"] =
                    "Select a valid duration unit for course item {$itemNumber}.";
            }

            /*
             * Validate expected trainees.
             */
            if ($course['number_of_trainees'] !== '') {
                if (
                    !ctype_digit($course['number_of_trainees']) ||
                    (int) $course['number_of_trainees'] <= 0
                ) {
                    $errors["trainees_{$index}"] =
                        "Enter a valid number of trainees for course item {$itemNumber}.";
                } else {
                    $course['number_of_trainees'] =
                        (int) $course['number_of_trainees'];
                }
            } else {
                $course['number_of_trainees'] = null;
            }

            /*
             * Validate optional venue.
             */
            if ($course['venue_id'] !== '') {
                $venueId = (int) $course['venue_id'];

                if (
                    $venueId <= 0 ||
                    !in_array($venueId, $activeVenueIds, true)
                ) {
                    $errors["venue_{$index}"] =
                        "Select a valid venue for course item {$itemNumber}.";
                } else {
                    $course['venue_id'] = $venueId;
                }
            } else {
                $course['venue_id'] = null;
            }

            /*
             * Validate text field sizes.
             * Each database column is TEXT.
             */
            foreach ($textFields as $field) {
                if (strlen($course[$field]) > 65535) {
                    $errors["{$field}_{$index}"] =
                        "The {$field} content is too long for course item {$itemNumber}.";
                }
            }

            $courses[] = $course;
        }

        if (empty($courses)) {
            $errors['courses'] = 'Please add at least one course to the quotation.';
        }

        return [
            'values' => $values,
            'courses' => $courses,
            'errors' => $errors
        ];
    }

    /**
     * Render the quotation form again after validation errors.
     */
    private function showFormErrors(
        QuotationModel $model,
        array $quotation,
        array $courses,
        array $errors,
        string $pageTitle
    ): void {
        $customerId = (int) ($quotation['customer_id'] ?? 0);

        $contacts = $customerId > 0
            ? $model->customerContacts($customerId)
            : [];

        $quotationOrders = $customerId > 0
            ? $model->quotationOrders($customerId)
            : [];

        $this->view('quotations/form', [
            'pageTitle' => $pageTitle,
            'quotation' => $quotation,
            'courses' => $courses ?: [$this->emptyCourseItem()],
            'customers' => $model->activeCustomers(),
            'contacts' => $contacts,
            'quotationOrders' => $quotationOrders,
            'activeCourses' => $model->activeCourses(),
            'venues' => $model->activeVenues(),
            'statuses' => $model->activeStatuses(),
            'errors' => $errors,
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
    }

    /**
     * Return a blank course item for the form.
     */
    private function emptyCourseItem(): array
    {
        return [
            'course_id' => '',
            'duration' => 1,
            'duration_unit' => 'DAYS',
            'number_of_trainees' => '',
            'venue_id' => '',
            'course_introduction' => '',
            'course_introduction_ar' => '',
            'objectives' => '',
            'objectives_ar' => '',
            'target_audience' => '',
            'target_audience_ar' => '',
            'course_outlines' => '',
            'course_outlines_ar' => ''
        ];
    }

    /**
     * Validate a date in YYYY-MM-DD format.
     */
    private function isValidDate(string $value): bool
    {
        if ($value === '') {
            return false;
        }

        $date = \DateTime::createFromFormat('!Y-m-d', $value);

        return $date !== false &&
            $date->format('Y-m-d') === $value;
    }

    /**
     * Verify the form CSRF token.
     */
    private function checkCsrf(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid or expired form token.');
        }
    }
}

