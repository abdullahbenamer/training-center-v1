<?php
declare(strict_types=1);

final class TrainingEventController extends Controller
{
    /**
     * Display training events with search and filters.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new TrainingEventModel();

        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'status' => strtoupper(trim(
                (string) ($_GET['status'] ?? '')
            )),
            'course_id' => (int) ($_GET['course_id'] ?? 0)
        ];

        $this->view('training_events/index', [
            'events' => $model->all($filters),
            'filters' => $filters,
            'courses' => $model->activeCourses(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
    }

    /**
     * Display the training event creation form.
     */
    public function create(): void
    {
        Auth::requireLogin();

        $model = new TrainingEventModel();

        $event = [
            'event_source' => 'DIRECT',
            'course_id' => '',
            'quotation_course_id' => '',
            'start_date' => '',
            'end_date' => '',
            'venue_id' => '',
            'public_fee_per_participant' => '',
            'public_currency_code' => '',
            'status' => 'PLANNED',
            'notes' => ''
        ];

        $this->showForm(
            $model,
            $event,
            [],
            'Create Training Event'
        );
    }

    /**
     * Store a new training event.
     */
    public function store(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $model = new TrainingEventModel();

        $result = $this->validatedInput();

        try {
            $eventId = $model->create(
                $result['values'],
                Auth::id()
            );

            Auth::flash(
                'success',
                'Training event created successfully.'
            );

            $this->redirect('/training-events/' . $eventId);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $result['errors']['general'] =
                    'The event could not be saved because one of the selected records is invalid or duplicated.';

                $this->showForm(
                    $model,
                    $result['values'],
                    $result['errors'],
                    'Create Training Event'
                );

                return;
            }

            throw $e;

        } catch (InvalidArgumentException | RuntimeException $e) {
            $result['errors']['general'] = $e->getMessage();

            $this->showForm(
                $model,
                $result['values'],
                $result['errors'],
                'Create Training Event'
            );
        }
    }

    /**
     * Display training event details.
     */
    public function show(string $id): void
    {
        Auth::requireLogin();

        $eventId = (int) $id;

        if ($eventId <= 0) {
            $this->abort(404, 'Training event not found.');
        }

        $model = new TrainingEventModel();

        $event = $model->find($eventId);

        if (!$event) {
            $this->abort(404, 'Training event not found.');
        }

        $this->view('training_events/show', [
            'event' => $event,
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
    }

    /**
     * Display the training event editing form.
     */
    public function edit(string $id): void
    {
        Auth::requireLogin();

        $eventId = (int) $id;

        if ($eventId <= 0) {
            $this->abort(404, 'Training event not found.');
        }

        $model = new TrainingEventModel();

        $event = $model->find($eventId);

        if (!$event) {
            $this->abort(404, 'Training event not found.');
        }

        $event['event_source'] =
            !empty($event['quotation_course_id'])
                ? 'QUOTATION'
                : 'DIRECT';

        $this->showForm(
            $model,
            $event,
            [],
            'Edit Training Event'
        );
    }

    /**
     * Update an existing training event.
     */
    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $eventId = (int) $id;

        if ($eventId <= 0) {
            $this->abort(404, 'Training event not found.');
        }

        $model = new TrainingEventModel();

        $existing = $model->find($eventId);

        if (!$existing) {
            $this->abort(404, 'Training event not found.');
        }

        $result = $this->validatedInput();

        try {
            $model->update(
                $eventId,
                $result['values']
            );

            Auth::flash(
                'success',
                'Training event updated successfully.'
            );

            $this->redirect('/training-events/' . $eventId);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $result['errors']['general'] =
                    'The event could not be updated because one of the selected records is invalid.';

                $this->showForm(
                    $model,
                    array_merge($existing, $result['values']),
                    $result['errors'],
                    'Edit Training Event'
                );

                return;
            }

            throw $e;

        } catch (InvalidArgumentException | RuntimeException $e) {
            $result['errors']['general'] = $e->getMessage();

            $this->showForm(
                $model,
                array_merge($existing, $result['values']),
                $result['errors'],
                'Edit Training Event'
            );
        }
    }

    /**
     * Read and normalize submitted event data.
     */
    private function validatedInput(): array
    {
        $eventSource = strtoupper(trim(
            (string) ($_POST['event_source'] ?? 'DIRECT')
        ));

        if (!in_array(
            $eventSource,
            ['DIRECT', 'QUOTATION'],
            true
        )) {
            $eventSource = 'DIRECT';
        }

        $courseId = (int) ($_POST['course_id'] ?? 0);
        $quotationCourseId = (int) (
            $_POST['quotation_course_id'] ?? 0
        );

        $currencyCode = strtoupper(trim(
            (string) ($_POST['public_currency_code'] ?? '')
        ));

        $values = [
            'event_source' => $eventSource,

            'course_id' => $courseId > 0
                ? $courseId
                : null,

            'quotation_course_id' => (
                $eventSource === 'QUOTATION' &&
                $quotationCourseId > 0
            )
                ? $quotationCourseId
                : null,

            'start_date' => trim(
                (string) ($_POST['start_date'] ?? '')
            ),

            'end_date' => trim(
                (string) ($_POST['end_date'] ?? '')
            ),

            'venue_id' => (int) ($_POST['venue_id'] ?? 0) > 0
                ? (int) $_POST['venue_id']
                : null,

            'public_fee_per_participant' => trim(
                (string) (
                    $_POST['public_fee_per_participant'] ?? ''
                )
            ),

            'public_currency_code' => $currencyCode !== ''
                ? $currencyCode
                : null,

            'status' => strtoupper(trim(
                (string) ($_POST['status'] ?? 'PLANNED')
            )),

            'notes' => trim(
                (string) ($_POST['notes'] ?? '')
            )
        ];

        $errors = [];

        if (
            $eventSource === 'DIRECT' &&
            empty($values['course_id'])
        ) {
            $errors['course_id'] =
                'Please select a training course.';
        }

        if (
            $eventSource === 'QUOTATION' &&
            empty($values['quotation_course_id'])
        ) {
            $errors['quotation_course_id'] =
                'Please select an accepted quotation course.';
        }

        return [
            'values' => $values,
            'errors' => $errors
        ];
    }

    /**
     * Display the event form with dropdown data and errors.
     */
    private function showForm(
        TrainingEventModel $model,
        array $event,
        array $errors,
        string $pageTitle
    ): void {
        $this->view('training_events/form', [
            'pageTitle' => $pageTitle,
            'event' => $event,
            'courses' => $model->activeCourses(),
            'venues' => $model->activeVenues(),
            'currencies' => $model->activeCurrencies(),
            'acceptedQuotationCourseItems' =>
                $model->acceptedQuotationCourseItems(),
            'errors' => $errors,
            'csrfToken' => Auth::csrfToken(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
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
