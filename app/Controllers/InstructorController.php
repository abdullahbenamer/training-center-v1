<?php
declare(strict_types=1);

/**
 * Instructor Controller
 *
 * Handles instructor directory, registration and editing.
 */
final class InstructorController extends Controller
{
    /**
     * Display instructor directory.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new InstructorModel();

        $filters = [
            'search' => trim(
                (string) ($_GET['search'] ?? '')
            ),
            'status' => trim(
                (string) ($_GET['status'] ?? 'active')
            ),
            'course_id' => (int) (
                $_GET['course_id'] ?? 0
            ),
            'specialization_id' => (int) (
                $_GET['specialization_id'] ?? 0
            ),
        ];

        if (!in_array(
            $filters['status'],
            ['active', 'inactive', 'all'],
            true
        )) {
            $filters['status'] = 'active';
        }

        if ($filters['course_id'] < 0) {
            $filters['course_id'] = 0;
        }

        if ($filters['specialization_id'] < 0) {
            $filters['specialization_id'] = 0;
        }

        $this->view('instructors/index', [
            'pageTitle' => 'Instructor Directory',
            'instructors' => $model->all($filters),
            'filters' => $filters,
            'courses' => $model->activeCourses(),
            'specializations' => $model->activeSpecializations(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
        ]);
    }

    /**
     * Display instructor creation form.
     */
    public function create(): void
    {
        Auth::requireLogin();

        $model = new InstructorModel();

        $this->showForm(
            $model,
            [],
            [],
            [],
            [],
            'Create Instructor'
        );
    }

    /**
     * Save a new instructor.
     */
    public function store(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $model = new InstructorModel();

        $data = $this->inputData();

        $courseIds = $this->inputIds('course_ids');

        $specializationIds =
            $this->inputIds('specialization_ids');

        try {
            $instructorId = $model->createWithAssociations(
                $data,
                $courseIds,
                $specializationIds
            );

            Auth::flash(
                'success',
                'Instructor created successfully.'
            );

            $this->redirect('/instructors/' . $instructorId);

        } catch (InvalidArgumentException $e) {

            $this->showForm(
                $model,
                $data,
                $courseIds,
                $specializationIds,
                ['general' => $this->translateValidationError(
                    $e->getMessage()
                )],
                'Create Instructor'
            );

        } catch (Throwable $e) {

            error_log(
                'Instructor creation error: ' . $e->getMessage()
            );

            $this->showForm(
                $model,
                $data,
                $courseIds,
                $specializationIds,
                ['general' => 'Unable to save instructor. Please try again.'],
                'Create Instructor'
            );
        }
    }

    /**
     * Display instructor editing form.
     */
    public function edit(string $id): void
    {
        Auth::requireLogin();

        $instructorId = (int) $id;

        if ($instructorId <= 0) {
            $this->abort(404, 'Instructor not found.');
        }

        $model = new InstructorModel();

        $instructor = $model->find($instructorId);

        if (!$instructor) {
            $this->abort(404, 'Instructor not found.');
        }

        $this->showForm(
            $model,
            $instructor,
            $model->instructorCourseIds($instructorId),
            $model->instructorSpecializationIds($instructorId),
            [],
            'Edit Instructor'
        );
    }

    /**
     * Update instructor profile and associations.
     */
    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $instructorId = (int) $id;

        if ($instructorId <= 0) {
            $this->abort(404, 'Instructor not found.');
        }

        $model = new InstructorModel();

        $existing = $model->find($instructorId);

        if (!$existing) {
            $this->abort(404, 'Instructor not found.');
        }

        $data = $this->inputData();

        $courseIds = $this->inputIds('course_ids');

        $specializationIds =
            $this->inputIds('specialization_ids');

        try {
            $model->updateWithAssociations(
                $instructorId,
                $data,
                $courseIds,
                $specializationIds
            );

            Auth::flash(
                'success',
                'Instructor updated successfully.'
            );

            $this->redirect('/instructors/' . $instructorId);

        } catch (InvalidArgumentException $e) {

            $this->showForm(
                $model,
                $data,
                $courseIds,
                $specializationIds,
                ['general' => $this->translateValidationError(
                    $e->getMessage()
                )],
                'Edit Instructor'
            );

        } catch (Throwable $e) {

            error_log(
                'Instructor update error: ' . $e->getMessage()
            );

            $this->showForm(
                $model,
                $data,
                $courseIds,
                $specializationIds,
                ['general' => 'Unable to update instructor. Please try again.'],
                'Edit Instructor'
            );
        }
    }

    /**
     * Display instructor form with dropdown data.
     */
    private function showForm(
        InstructorModel $model,
        array $instructor,
        array $courseIds,
        array $specializationIds,
        array $errors,
        string $pageTitle
    ): void {
        $this->view('instructors/form', [
            'pageTitle' => $pageTitle,
            'instructor' => $instructor,
            'courseIds' => $courseIds,
            'specializationIds' => $specializationIds,
            'courses' => $model->activeCourses(),
            'specializations' => $model->activeSpecializations(),
            'nationalities' => $model->activeNationalities(),
            'countries' => $model->activeCountries(),
            'errors' => $errors,
            'csrfToken' => Auth::csrfToken(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
        ]);
    }

    /**
     * Collect instructor personal information.
     */
    private function inputData(): array
    {
        return [
            'full_name' => trim(
                (string) ($_POST['full_name'] ?? '')
            ),
            'full_name_ar' => trim(
                (string) ($_POST['full_name_ar'] ?? '')
            ),
            'email' => trim(
                (string) ($_POST['email'] ?? '')
            ),
            'mobile' => trim(
                (string) ($_POST['mobile'] ?? '')
            ),
            'telephone' => trim(
                (string) ($_POST['telephone'] ?? '')
            ),
            'nationality_id' => $_POST['nationality_id'] ?? '',
            'city' => trim(
                (string) ($_POST['city'] ?? '')
            ),
            'country_id' => $_POST['country_id'] ?? '',
            'address' => trim(
                (string) ($_POST['address'] ?? '')
            ),
            'bio' => trim(
                (string) ($_POST['bio'] ?? '')
            ),
            'bio_ar' => trim(
                (string) ($_POST['bio_ar'] ?? '')
            ),
            'notes' => trim(
                (string) ($_POST['notes'] ?? '')
            ),
        ];
    }

    /**
     * Collect and normalize submitted ID arrays.
     */
    private function inputIds(string $field): array
    {
        $values = $_POST[$field] ?? [];

        if (!is_array($values)) {
            return [];
        }

        return array_values(array_unique(
            array_filter(
                array_map('intval', $values),
                static fn($id) => $id > 0
            )
        ));
    }

    /**
     * Verify submitted CSRF token.
     */
    private function checkCsrf(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(
                419,
                'Your session has expired or the security token is invalid. '
                . 'Please refresh the page and try again.'
            );
        }
    }

    /**
     * Translate validation messages.
     */
    private function translateValidationError(string $message): string
    {
        $translations = [
            'At least one instructor name is required.' => [
                'en' => 'At least one instructor name is required.',
                'ar' => 'يجب إدخال اسم المدرب باللغة العربية أو الإنجليزية.',
            ],
            'Invalid email address.' => [
                'en' => 'Invalid email address.',
                'ar' => 'البريد الإلكتروني غير صالح.',
            ],
            'One or more selected courses are invalid or inactive.' => [
                'en' => 'One or more selected courses are invalid or inactive.',
                'ar' => 'إحدى الدورات المحددة غير صالحة أو غير نشطة.',
            ],
            'One or more selected specializations are invalid or inactive.' => [
                'en' => 'One or more selected specializations are invalid or inactive.',
                'ar' => 'إحدى التخصصات المحددة غير صالحة أو غير نشطة.',
            ],
        ];

        $language = $_SESSION['lang'] ?? 'en';

        return $translations[$message][$language] ?? $message;
    }

    /**
 * Display instructor profile.
 */
public function show(string $id): void
{
    Auth::requireLogin();

    $instructorId = (int) $id;

    if ($instructorId <= 0) {
        $this->abort(404, 'Instructor not found.');
    }

    $model = new InstructorModel();

    $instructor = $model->find($instructorId);

    if (!$instructor) {
        $this->abort(404, 'Instructor not found.');
    }

    $this->view('instructors/show', [
        'pageTitle' => 'Instructor Profile',
        'instructor' => $instructor,
        'courseIds' => $model->instructorCourseIds($instructorId),
        'specializationIds' => $model->instructorSpecializationIds($instructorId),
        'flash' => Auth::pullFlash(),
        'currentUser' => Auth::user(),
        'specializations' => $model->instructorSpecializations($instructorId),
    ]);
}
    }
