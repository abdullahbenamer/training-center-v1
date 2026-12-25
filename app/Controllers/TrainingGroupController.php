<?php
declare(strict_types=1);

final class TrainingGroupController extends Controller
{
    /**
     * Display training groups.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new TrainingGroupModel();

        $filters = [
            'search' => trim(
                (string) ($_GET['search'] ?? '')
            ),

            'event_id' => (int) (
                $_GET['event_id'] ?? 0
            ),

            'group_type' => strtoupper(trim(
                (string) ($_GET['group_type'] ?? '')
            )),

            'status' => strtoupper(trim(
                (string) ($_GET['status'] ?? '')
            ))
        ];

        $this->view('training_groups/index', [
            'groups' => $model->all($filters),
            'filters' => $filters,
            'events' => $model->availableEvents(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
    }


    /**
     * Display group creation form.
     */
    public function create(): void
    {
        Auth::requireLogin();

        $model = new TrainingGroupModel();

        $eventId = (int) ($_GET['event_id'] ?? 0);

        $group = [
            'event_id' => $eventId > 0 ? $eventId : '',
            'customer_id' => '',
            'group_name' => '',
            'group_name_ar' => '',
            'expected_participants' => '',
            'agreed_fee_per_participant' => '',
            'currency_code' => '',
            'status' => 'ACTIVE',
            'notes' => ''
        ];

        $this->showForm(
            $model,
            $group,
            [],
            'Create Training Group'
        );
    }


    /**
     * Store a new training group.
     */
    public function store(): void
    {
        Auth::requireLogin();

        $this->checkCsrf();

        $model = new TrainingGroupModel();

        $result = $this->validatedInput();

        try {
            $groupId = $model->create(
                $result['values'],
                Auth::id()
            );

            Auth::flash(
                'success',
                'Training group created successfully.'
            );

            $this->redirect(
                '/training-groups/' . $groupId
            );

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {

                $result['errors']['general'] =
                    'A group already exists for this customer or the public group already exists for this event.';

                $this->showForm(
                    $model,
                    $result['values'],
                    $result['errors'],
                    'Create Training Group'
                );

                return;
            }

            throw $e;

        } catch (
            InvalidArgumentException |
            RuntimeException $e
        ) {

            $result['errors']['general'] =
                $e->getMessage();

            $this->showForm(
                $model,
                $result['values'],
                $result['errors'],
                'Create Training Group'
            );
        }
    }


    /**
     * Display group details.
     */
    public function show(string $id): void
    {
        Auth::requireLogin();

        $groupId = (int) $id;

        if ($groupId <= 0) {
            $this->abort(
                404,
                'Training group not found.'
            );
        }

        $model = new TrainingGroupModel();

        $group = $model->find($groupId);

        if (!$group) {
            $this->abort(
                404,
                'Training group not found.'
            );
        }

        $this->view('training_groups/show', [
            'group' => $group,
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
    }


    /**
     * Display group editing form.
     */
    public function edit(string $id): void
    {
        Auth::requireLogin();

        $groupId = (int) $id;

        if ($groupId <= 0) {
            $this->abort(
                404,
                'Training group not found.'
            );
        }

        $model = new TrainingGroupModel();

        $group = $model->find($groupId);

        if (!$group) {
            $this->abort(
                404,
                'Training group not found.'
            );
        }

        $this->showForm(
            $model,
            $group,
            [],
            'Edit Training Group'
        );
    }


    /**
     * Update an existing group.
     */
    public function update(string $id): void
    {
        Auth::requireLogin();

        $this->checkCsrf();

        $groupId = (int) $id;

        if ($groupId <= 0) {
            $this->abort(
                404,
                'Training group not found.'
            );
        }

        $model = new TrainingGroupModel();

        $existing = $model->find($groupId);

        if (!$existing) {
            $this->abort(
                404,
                'Training group not found.'
            );
        }

        $result = $this->validatedInput();

        try {
            $model->update(
                $groupId,
                $result['values']
            );

            Auth::flash(
                'success',
                'Training group updated successfully.'
            );

            $this->redirect(
                '/training-groups/' . $groupId
            );

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {

                $result['errors']['general'] =
                    'The group could not be updated because one of the selected records is invalid.';

                $this->showForm(
                    $model,
                    array_merge(
                        $existing,
                        $result['values']
                    ),
                    $result['errors'],
                    'Edit Training Group'
                );

                return;
            }

            throw $e;

        } catch (
            InvalidArgumentException |
            RuntimeException $e
        ) {

            $result['errors']['general'] =
                $e->getMessage();

            $this->showForm(
                $model,
                array_merge(
                    $existing,
                    $result['values']
                ),
                $result['errors'],
                'Edit Training Group'
            );
        }
    }


    /**
     * Read and normalize submitted group data.
     */
    private function validatedInput(): array
    {
        $customerId = (int) (
            $_POST['customer_id'] ?? 0
        );

        $currencyCode = strtoupper(trim(
            (string) (
                $_POST['currency_code'] ?? ''
            )
        ));

        $values = [
            'event_id' => (int) (
                $_POST['event_id'] ?? 0
            ),

            'customer_id' => $customerId > 0
                ? $customerId
                : null,

            'group_name' => trim(
                (string) (
                    $_POST['group_name'] ?? ''
                )
            ),

            'group_name_ar' => trim(
                (string) (
                    $_POST['group_name_ar'] ?? ''
                )
            ),

            'expected_participants' => trim(
                (string) (
                    $_POST['expected_participants'] ?? ''
                )
            ),

            'agreed_fee_per_participant' => trim(
                (string) (
                    $_POST['agreed_fee_per_participant'] ?? ''
                )
            ),

            'currency_code' => $currencyCode,

            'status' => strtoupper(trim(
                (string) (
                    $_POST['status'] ?? 'ACTIVE'
                )
            )),

            'notes' => trim(
                (string) (
                    $_POST['notes'] ?? ''
                )
            )
        ];

        $errors = [];

        if ($values['event_id'] <= 0) {
            $errors['event_id'] =
                'Please select a training event.';
        }

        if ($values['customer_id'] !== null) {

            if (
                $values['agreed_fee_per_participant'] === '' ||
                !is_numeric(
                    $values['agreed_fee_per_participant']
                ) ||
                (float) $values['agreed_fee_per_participant'] < 0
            ) {
                $errors['agreed_fee_per_participant'] =
                    'Enter a valid agreed fee.';
            }

            if ($values['currency_code'] === '') {
                $errors['currency_code'] =
                    'Please select a currency.';
            }
        }

        if (
            $values['expected_participants'] !== '' &&
            (
                !ctype_digit(
                    $values['expected_participants']
                ) ||
                (int) $values['expected_participants'] <= 0
            )
        ) {
            $errors['expected_participants'] =
                'Expected participants must be greater than zero.';
        }

        return [
            'values' => $values,
            'errors' => $errors
        ];
    }


    /**
     * Display group form with dropdown data.
     */
    private function showForm(
        TrainingGroupModel $model,
        array $group,
        array $errors,
        string $pageTitle
    ): void {

        $this->view('training_groups/form', [
            'pageTitle' => $pageTitle,
            'group' => $group,
            'events' => $model->availableEvents(),
            'customers' => $model->activeCustomers(),
            'currencies' => $model->activeCurrencies(),
            'errors' => $errors,
            'csrfToken' => Auth::csrfToken(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
    }


    /**
     * Verify CSRF token.
     */
    private function checkCsrf(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(
                419,
                'Invalid or expired form token.'
            );
        }
    }
}
