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

        // Instructor assignments
        'eventInstructors' => $model->eventInstructors($eventId),

        // Instructors available for assignment
        'availableInstructors' => $model->availableInstructors($eventId),

        // Active currencies for compensation
        'currencies' => $model->activeCurrencies(),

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


/**
 * Assign an instructor to a training event.
 *
 * Performs a server-side scheduling conflict check
 * before saving the assignment.
 */
public function assignInstructor(string $id): void
{
    Auth::requireLogin();
    $this->checkCsrf();

    $eventId = (int) $id;

    if ($eventId <= 0) {
        $this->abort(404, 'Training event not found.');
    }

    $model = new TrainingEventModel();

    $instructorId = (int) ($_POST['instructor_id'] ?? 0);

    try {

        /*
         * STEP 1: CHECK SCHEDULING CONFLICTS
         */
        if ($instructorId > 0) {

            $conflicts = $model->instructorSchedulingConflicts(
                $instructorId,
                $eventId
            );

            $hasEventConflicts =
                !empty($conflicts['events']);

            $hasUnavailability =
                !empty($conflicts['unavailability']);

            $datesUnavailable =
                empty($conflicts['dates_available']);

            $requiresConfirmation =
                $hasEventConflicts ||
                $hasUnavailability ||
                $datesUnavailable;

            $confirmed = ($_POST['confirm_conflicts'] ?? '') === '1';

            if ($requiresConfirmation && !$confirmed) {

                $isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';

                Auth::flash(
                    'error',
                    $isArabic
                        ? 'تم اكتشاف تعارض أو تعذر التحقق من تواريخ الفعالية. يرجى مراجعة التحذير وتأكيد المتابعة.'
                        : 'Scheduling conflicts were detected, or the event dates could not be checked. Please review the warning and confirm before proceeding.'
                );

                $this->redirect('/training-events/' . $eventId);
            }
        }

        /*
         * STEP 2: SAVE THE ASSIGNMENT
         */
        $model->assignInstructor(
            $eventId,
            [
                'instructor_id' => $instructorId,
                'role' => $_POST['role'] ?? '',
                'agreed_daily_rate' =>
                    $_POST['agreed_daily_rate'] ?? '',
                'agreed_days' =>
                    $_POST['agreed_days'] ?? '',
                'currency_code' =>
                    $_POST['currency_code'] ?? 'USD',
                'notes' => $_POST['notes'] ?? ''
            ],
            Auth::id()
        );

        $isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';

        Auth::flash(
            'success',
            $isArabic
                ? 'تم إسناد المدرب بنجاح.'
                : 'Instructor assigned successfully.'
        );

    } catch (InvalidArgumentException | RuntimeException $e) {

        $message = $e->getMessage();

        if (($_SESSION['lang'] ?? 'en') === 'ar') {

            $translations = [
                'Please select an instructor.' =>
                    'يرجى اختيار المدرب.',

                'Please enter a valid daily rate.' =>
                    'يرجى إدخال أجر يومي صحيح.',

                'Agreed days must be greater than zero.' =>
                    'يجب أن يكون عدد الأيام المتفق عليها أكبر من صفر.',

                'Please select a currency.' =>
                    'يرجى اختيار العملة.',

                'Training event not found.' =>
                    'الفعالية التدريبية غير موجودة.',

                'The selected instructor is invalid or inactive.' =>
                    'المدرب المحدد غير صالح أو غير نشط.',

                'The selected currency is invalid or inactive.' =>
                    'العملة المحددة غير صالحة أو غير نشطة.'
            ];

            $message = $translations[$message] ?? $message;
        }

        Auth::flash('error', $message);

    } catch (PDOException $e) {

        if ((string) $e->getCode() === '23000') {

            $message = ($_SESSION['lang'] ?? 'en') === 'ar'
                ? 'هذا المدرب مرتبط بالفعل بهذه الفعالية التدريبية.'
                : 'This instructor is already assigned to this event.';

        } else {

            error_log(
                'Instructor assignment error: ' . $e->getMessage()
            );

            $message = ($_SESSION['lang'] ?? 'en') === 'ar'
                ? 'تعذر إسناد المدرب. يرجى المحاولة مرة أخرى.'
                : 'Unable to assign instructor. Please try again.';
        }

        Auth::flash('error', $message);

    } catch (Throwable $e) {

        error_log(
            'Instructor assignment error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to assign instructor. Please try again.'
        );
    }

    $this->redirect('/training-events/' . $eventId);
}



/**
 * Check instructor scheduling conflicts before assignment.
 *
 * Returns JSON for the assignment form.
 */
public function checkInstructorConflicts(string $id): void
{
    Auth::requireLogin();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->abort(405, 'Method not allowed.');
    }

    $this->checkCsrf();

    $eventId = (int) $id;
    $instructorId = (int) ($_POST['instructor_id'] ?? 0);

    if ($eventId <= 0 || $instructorId <= 0) {
        $this->json([
            'success' => false,
            'message' => 'Invalid event or instructor.'
        ], 422);

        return;
    }

    try {

        $model = new TrainingEventModel();

        $conflicts = $model->instructorSchedulingConflicts(
            $instructorId,
            $eventId
        );

        $this->json([
            'success' => true,
            'data' => $conflicts
        ]);

    } catch (Throwable $e) {

        error_log(
            'Instructor scheduling conflict check error: '
            . $e->getMessage()
        );

        $this->json([
            'success' => false,
            'message' => 'Unable to check instructor availability.'
        ], 500);
    }
}


/**
 * Update an instructor's event assignment.
 */
public function updateInstructorAssignment(
    string $id,
    string $assignmentId
): void {

    Auth::requireLogin();
    $this->checkCsrf();

    $eventId = (int) $id;
    $eventInstructorId = (int) $assignmentId;

    if ($eventId <= 0 || $eventInstructorId <= 0) {
        $this->abort(404, 'Instructor assignment not found.');
    }

    $model = new TrainingEventModel();

    try {

        $model->updateInstructorAssignment(
            $eventInstructorId,
            $eventId,
            [
                'role' => $_POST['role'] ?? '',
                'agreed_daily_rate' =>
                    $_POST['agreed_daily_rate'] ?? '',
                'agreed_days' =>
                    $_POST['agreed_days'] ?? '',
                'currency_code' =>
                    $_POST['currency_code'] ?? 'USD',
                'notes' => $_POST['notes'] ?? ''
            ]
        );

      $isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';

Auth::flash(
    'success',
    $isArabic
        ? 'تم تحديث إسناد المدرب بنجاح.'
        : 'Instructor assignment updated successfully.'
);

    } catch (InvalidArgumentException | RuntimeException $e) {

        $message = $e->getMessage();

        if (($_SESSION['lang'] ?? 'en') === 'ar') {

            $translations = [
                'Instructor assignment not found.' =>
                    'إسناد المدرب غير موجود.',

                'Please enter a valid daily rate.' =>
                    'يرجى إدخال أجر يومي صحيح.',

                'Agreed days must be greater than zero.' =>
                    'يجب أن يكون عدد الأيام المتفق عليها أكبر من صفر.',

                'The selected currency is invalid or inactive.' =>
                    'العملة المحددة غير صالحة أو غير نشطة.',

                'Financial terms cannot be changed because payment or agreement history exists.' =>
                    'لا يمكن تغيير الشروط المالية لوجود سجل مدفوعات أو اتفاقية مرتبطة بهذا الإسناد.',

                'Instructor role cannot exceed 100 characters.' =>
                    'لا يمكن أن يتجاوز المسمى الوظيفي 100 حرف.'
            ];

            $message = $translations[$message] ?? $message;
        }

        Auth::flash('error', $message);

    } catch (Throwable $e) {

        error_log(
            'Instructor assignment update error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to update instructor assignment. Please try again.'
        );
    }

    $this->redirect('/training-events/' . $eventId);
}


/**
 * Delete an instructor assignment.
 */
public function deleteInstructorAssignment(
    string $id,
    string $assignmentId
): void {

    Auth::requireLogin();
    $this->checkCsrf();

    $eventId = (int) $id;
    $eventInstructorId = (int) $assignmentId;

    if ($eventId <= 0 || $eventInstructorId <= 0) {
        $this->abort(404, 'Instructor assignment not found.');
    }

    try {

        (new TrainingEventModel())->deleteInstructorAssignment(
            $eventInstructorId,
            $eventId
        );

       $isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';

Auth::flash(
    'success',
    $isArabic
        ? 'تم حذف إسناد المدرب بنجاح.'
        : 'Instructor assignment deleted successfully.'
);

    } catch (RuntimeException $e) {

        $message = $e->getMessage();

        if (($_SESSION['lang'] ?? 'en') === 'ar') {

            $translations = [
                'Instructor assignment not found.' =>
                    'إسناد المدرب غير موجود.',

                'Assignment cannot be deleted because payment history exists.' =>
                    'لا يمكن حذف الإسناد لوجود سجل مدفوعات مرتبط به.',

                'Assignment cannot be deleted because an agreement exists.' =>
                    'لا يمكن حذف الإسناد لوجود اتفاقية مرتبطة به.',

                'Unable to delete instructor assignment.' =>
                    'تعذر حذف إسناد المدرب.'
            ];

            $message = $translations[$message] ?? $message;
        }

        Auth::flash('error', $message);

    } catch (Throwable $e) {

        error_log(
            'Delete instructor assignment error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to delete instructor assignment. Please try again.'
        );
    }

    $this->redirect('/training-events/' . $eventId);
}

    }
