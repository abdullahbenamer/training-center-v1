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
        'courses' => $model->instructorCourses($instructorId),
        'qualifications' => $model->qualifications($instructorId),
        'countries' => $model->activeCountries(),
                'experience' => $model->experience($instructorId),
                'unavailability' => $model->unavailability($instructorId),
    ]);
}


/**
 * Add a qualification to an instructor.
 */
public function addQualification(string $id): void
{
    Auth::requireLogin();
    $this->checkCsrf();

    $instructorId = (int) $id;

    if ($instructorId <= 0) {
        $this->abort(404, 'Instructor not found.');
    }

    $model = new InstructorModel();

    if (!$model->find($instructorId)) {
        $this->abort(404, 'Instructor not found.');
    }

    try {
        $model->addQualification(
            $instructorId,
            $this->qualificationInputData()
        );

        Auth::flash(
            'success',
            'Qualification added successfully.'
        );

    } catch (InvalidArgumentException | RuntimeException $e) {

        Auth::flash(
            'error',
            $this->translateQualificationError($e->getMessage())
        );

    } catch (Throwable $e) {

        error_log(
            'Add instructor qualification error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to add qualification. Please try again.'
        );
    }

    $this->redirect('/instructors/' . $instructorId);
}


/**
 * Update an instructor qualification.
 */
public function updateQualification(
    string $id,
    string $qualificationId
): void {
    Auth::requireLogin();
    $this->checkCsrf();

    $instructorId = (int) $id;
    $qualificationId = (int) $qualificationId;

    if ($instructorId <= 0 || $qualificationId <= 0) {
        $this->abort(404, 'Qualification not found.');
    }

    $model = new InstructorModel();

    if (!$model->find($instructorId)) {
        $this->abort(404, 'Instructor not found.');
    }

    try {
        $model->updateQualification(
            $instructorId,
            $qualificationId,
            $this->qualificationInputData()
        );

        Auth::flash(
            'success',
            'Qualification updated successfully.'
        );

    } catch (InvalidArgumentException | RuntimeException $e) {

        Auth::flash(
            'error',
            $this->translateQualificationError($e->getMessage())
        );

    } catch (Throwable $e) {

        error_log(
            'Update instructor qualification error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to update qualification. Please try again.'
        );
    }

    $this->redirect('/instructors/' . $instructorId);
}


/**
 * Delete an instructor qualification.
 */
public function deleteQualification(
    string $id,
    string $qualificationId
): void {
    Auth::requireLogin();
    $this->checkCsrf();

    $instructorId = (int) $id;
    $qualificationId = (int) $qualificationId;

    if ($instructorId <= 0 || $qualificationId <= 0) {
        $this->abort(404, 'Qualification not found.');
    }

    try {
        (new InstructorModel())->deleteQualification(
            $instructorId,
            $qualificationId
        );

        Auth::flash(
            'success',
            'Qualification deleted successfully.'
        );

    } catch (RuntimeException $e) {

        Auth::flash(
            'error',
            $this->translateQualificationError($e->getMessage())
        );

    } catch (Throwable $e) {

        error_log(
            'Delete instructor qualification error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to delete qualification. Please try again.'
        );
    }

    $this->redirect('/instructors/' . $instructorId);
}


/**
 * Collect qualification form data.
 */
private function qualificationInputData(): array
{
    return [
        'qualification' => trim(
            (string) ($_POST['qualification'] ?? '')
        ),

        'major' => trim(
            (string) ($_POST['major'] ?? '')
        ),

        'institution' => trim(
            (string) ($_POST['institution'] ?? '')
        ),

        'country_id' => $_POST['country_id'] ?? '',

        'graduation_year' => trim(
            (string) ($_POST['graduation_year'] ?? '')
        ),

        'notes' => trim(
            (string) ($_POST['notes'] ?? '')
        ),
    ];
}


/**
 * Translate qualification validation errors.
 */
private function translateQualificationError(string $message): string
{
    $translations = [
        'Qualification is required.' => [
            'en' => 'Qualification is required.',
            'ar' => 'المؤهل العلمي مطلوب.',
        ],

        'Invalid graduation year.' => [
            'en' => 'Invalid graduation year.',
            'ar' => 'سنة التخرج غير صالحة.',
        ],

        'Qualification not found.' => [
            'en' => 'Qualification not found.',
            'ar' => 'المؤهل غير موجود.',
        ],

        'Instructor not found.' => [
            'en' => 'Instructor not found.',
            'ar' => 'المدرب غير موجود.',
        ],
    ];

    $language = $_SESSION['lang'] ?? 'en';

    return $translations[$message][$language] ?? $message;
}



/**
 * Add professional experience.
 */
public function addExperience(string $id): void
{
    Auth::requireLogin();
    $this->checkCsrf();

    $instructorId = (int) $id;

    if ($instructorId <= 0) {
        $this->abort(404, 'Instructor not found.');
    }

    $model = new InstructorModel();

    if (!$model->find($instructorId)) {
        $this->abort(404, 'Instructor not found.');
    }

    try {
        $model->addExperience(
            $instructorId,
            $this->experienceInputData()
        );

        Auth::flash(
            'success',
            'Professional experience added successfully.'
        );

    } catch (InvalidArgumentException | RuntimeException $e) {

        Auth::flash(
            'error',
            $this->translateExperienceError($e->getMessage())
        );

    } catch (Throwable $e) {

        error_log(
            'Add instructor experience error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to add professional experience. Please try again.'
        );
    }

    $this->redirect('/instructors/' . $instructorId);
}


/**
 * Update professional experience.
 */
public function updateExperience(
    string $id,
    string $experienceId
): void {
    Auth::requireLogin();
    $this->checkCsrf();

    $instructorId = (int) $id;
    $experienceId = (int) $experienceId;

    if ($instructorId <= 0 || $experienceId <= 0) {
        $this->abort(404, 'Experience record not found.');
    }

    $model = new InstructorModel();

    if (!$model->find($instructorId)) {
        $this->abort(404, 'Instructor not found.');
    }

    try {
        $model->updateExperience(
            $instructorId,
            $experienceId,
            $this->experienceInputData()
        );

        Auth::flash(
            'success',
            'Professional experience updated successfully.'
        );

    } catch (InvalidArgumentException | RuntimeException $e) {

        Auth::flash(
            'error',
            $this->translateExperienceError($e->getMessage())
        );

    } catch (Throwable $e) {

        error_log(
            'Update instructor experience error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to update professional experience. Please try again.'
        );
    }

    $this->redirect('/instructors/' . $instructorId);
}


/**
 * Delete professional experience.
 */
public function deleteExperience(
    string $id,
    string $experienceId
): void {
    Auth::requireLogin();
    $this->checkCsrf();

    $instructorId = (int) $id;
    $experienceId = (int) $experienceId;

    if ($instructorId <= 0 || $experienceId <= 0) {
        $this->abort(404, 'Experience record not found.');
    }

    try {
        (new InstructorModel())->deleteExperience(
            $instructorId,
            $experienceId
        );

        Auth::flash(
            'success',
            'Professional experience deleted successfully.'
        );

    } catch (RuntimeException $e) {

        Auth::flash(
            'error',
            $this->translateExperienceError($e->getMessage())
        );

    } catch (Throwable $e) {

        error_log(
            'Delete instructor experience error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to delete professional experience. Please try again.'
        );
    }

    $this->redirect('/instructors/' . $instructorId);
}


/**
 * Collect experience form data.
 */
private function experienceInputData(): array
{
    return [
        'organization_name' => trim(
            (string) ($_POST['organization_name'] ?? '')
        ),

        'position' => trim(
            (string) ($_POST['position'] ?? '')
        ),

        'start_date' => trim(
            (string) ($_POST['start_date'] ?? '')
        ),

        'end_date' => trim(
            (string) ($_POST['end_date'] ?? '')
        ),

        'is_current' => $_POST['is_current'] ?? 0,

        'description' => trim(
            (string) ($_POST['description'] ?? '')
        ),
    ];
}


/**
 * Translate experience validation errors.
 */
private function translateExperienceError(string $message): string
{
    $translations = [
        'Organization name is required.' => [
            'en' => 'Organization name is required.',
            'ar' => 'اسم المؤسسة أو الشركة مطلوب.',
        ],

        'Invalid experience start date.' => [
            'en' => 'Invalid experience start date.',
            'ar' => 'تاريخ بداية الخبرة غير صالح.',
        ],

        'Invalid experience end date.' => [
            'en' => 'Invalid experience end date.',
            'ar' => 'تاريخ نهاية الخبرة غير صالح.',
        ],

        'Experience end date cannot be earlier than start date.' => [
            'en' => 'Experience end date cannot be earlier than start date.',
            'ar' => 'تاريخ نهاية الخبرة لا يمكن أن يسبق تاريخ البداية.',
        ],

        'Experience record not found.' => [
            'en' => 'Experience record not found.',
            'ar' => 'سجل الخبرة المهنية غير موجود.',
        ],

        'Instructor not found.' => [
            'en' => 'Instructor not found.',
            'ar' => 'المدرب غير موجود.',
        ],
    ];

    $language = $_SESSION['lang'] ?? 'en';

    return $translations[$message][$language] ?? $message;
}


/**
 * Add an instructor unavailability period.
 */
public function addUnavailability(string $id): void
{
    Auth::requireLogin();
    $this->checkCsrf();

    $instructorId = (int) $id;

    if ($instructorId <= 0) {
        $this->abort(404, 'Instructor not found.');
    }

    try {

        (new InstructorModel())->addUnavailability(
            $instructorId,
            [
                'start_date' => $_POST['start_date'] ?? '',
                'end_date' => $_POST['end_date'] ?? '',
                'reason' => $_POST['reason'] ?? '',
                'notes' => $_POST['notes'] ?? '',
            ],
            Auth::id()
        );

        $message = ($_SESSION['lang'] ?? 'en') === 'ar'
            ? 'تم تسجيل فترة عدم التوفر بنجاح.'
            : 'Unavailability period added successfully.';

        Auth::flash('success', $message);

    } catch (InvalidArgumentException | RuntimeException $e) {

        $translations = [
            'Instructor not found.' =>
                'المدرب غير موجود.',

            'Invalid start date.' =>
                'تاريخ البداية غير صالح.',

            'Invalid end date.' =>
                'تاريخ النهاية غير صالح.',

            'End date cannot be earlier than start date.' =>
                'تاريخ النهاية لا يمكن أن يسبق تاريخ البداية.',

            'Reason cannot exceed 255 characters.' =>
                'لا يمكن أن يتجاوز السبب 255 حرفاً.'
        ];

        $message = $e->getMessage();

        if (($_SESSION['lang'] ?? 'en') === 'ar') {
            $message = $translations[$message] ?? $message;
        }

        Auth::flash('error', $message);

    } catch (Throwable $e) {

        error_log(
            'Add instructor unavailability error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to add unavailability period.'
        );
    }

    $this->redirect('/instructors/' . $instructorId);
}

/**
 * Delete an instructor unavailability period.
 */
public function deleteUnavailability(
    string $id,
    string $unavailabilityId
): void {

    Auth::requireLogin();
    $this->checkCsrf();

    $instructorId = (int) $id;
    $recordId = (int) $unavailabilityId;

    if ($instructorId <= 0 || $recordId <= 0) {
        $this->abort(404, 'Invalid unavailability record.');
    }

    try {

        (new InstructorModel())->deleteUnavailability(
            $instructorId,
            $recordId
        );

        $message = ($_SESSION['lang'] ?? 'en') === 'ar'
            ? 'تم حذف فترة عدم التوفر بنجاح.'
            : 'Unavailability period deleted successfully.';

        Auth::flash('success', $message);

    } catch (RuntimeException $e) {

        $message = $e->getMessage();

        if (($_SESSION['lang'] ?? 'en') === 'ar') {
            $message = $message === 'Unavailability record not found.'
                ? 'سجل عدم التوفر غير موجود.'
                : 'تعذر حذف سجل عدم التوفر.';
        }

        Auth::flash('error', $message);

    } catch (Throwable $e) {

        error_log(
            'Delete instructor unavailability error: ' . $e->getMessage()
        );

        Auth::flash(
            'error',
            'Unable to delete unavailability record.'
        );
    }

    $this->redirect('/instructors/' . $instructorId);
}
    }
