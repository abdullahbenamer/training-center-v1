<?php

declare(strict_types=1);

final class EnrollmentController extends Controller
{
    private EnrollmentModel $enrollmentModel;
    private ParticipantModel $participantModel;

    public function __construct()
    {
        $this->enrollmentModel = new EnrollmentModel();
        $this->participantModel = new ParticipantModel();
    }

    /**
     * Display enrollments for a training group.
     */
    public function index(string $id): void
    {
        Auth::requireLogin();

        $groupId = filter_var($id, FILTER_VALIDATE_INT);

        if (!$groupId || $groupId < 1) {
            $this->abort(404, 'Invalid training group.');
        }

        $group = $this->enrollmentModel->findGroup($groupId);

        if (!$group) {
            $this->abort(404, 'Training group not found.');
        }

        $participants = $this->enrollmentModel->allByGroup($groupId);

        $this->view('training_groups.enrollments', [
            'group'        => $group,
            'participants' => $participants,
            'nationalities' => $this->participantModel->activeNationalities(),
            'csrfToken'    => Auth::csrfToken(),
            'currentUser'  => Auth::user(),
            'message'      => $this->getSuccessMessage(),
            'errors'       => [],
            'postedRows'   => [],
        ]);
    }

    /**
     * Save participants and enroll them in the selected group.
     */
    public function store(string $id): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->abort(405, 'Method not allowed.');
        }

        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid or expired security token.');
        }

        $groupId = filter_var($id, FILTER_VALIDATE_INT);

        if (!$groupId || $groupId < 1) {
            $this->abort(404, 'Invalid training group.');
        }

        $group = $this->enrollmentModel->findGroup($groupId);

        if (!$group) {
            $this->abort(404, 'Training group not found.');
        }

        $rows = $this->prepareRows();

        if (empty($rows)) {
            $this->renderEnrollmentPage(
                $groupId,
                $group,
                [],
                ['Please enter at least one participant name.'],
                $_POST
            );
            return;
        }

        try {
            $result = $this->enrollmentModel->addEnrollments(
                $groupId,
                $rows
            );

            $query = http_build_query([
                'saved'   => 1,
                'created' => $result['created'] ?? 0,
                'reused'  => $result['reused'] ?? 0,
                'enrolled' => $result['enrolled'] ?? 0,
            ]);

            $this->redirect(
                '/training-groups/' . $groupId . '/enrollments?' . $query
            );
        } catch (InvalidArgumentException | RuntimeException $e) {

            $language = $_SESSION['lang'] ?? 'en';

            $message = $e->getMessage();

            if ($message === 'ENROLLMENT_ALREADY_IN_GROUP') {

                $message = $language === 'ar'
                    ? 'هذا المشارك مسجل بالفعل في هذه المجموعة.'
                    : 'This participant is already enrolled in this group.';
            } elseif (
                str_starts_with(
                    $message,
                    'ENROLLMENT_ALREADY_IN_OTHER_GROUP:'
                )
            ) {

                $groupNumber = substr(
                    $message,
                    strlen('ENROLLMENT_ALREADY_IN_OTHER_GROUP:')
                );

                $message = $language === 'ar'
                    ? 'هذا المشارك مسجل بالفعل في المجموعة ' .
                    $groupNumber .
                    ' ضمن نفس الدورة التدريبية.'
                    : 'This participant is already enrolled in group ' .
                    $groupNumber .
                    ' in the same training event.';
            }

            $this->renderEnrollmentPage(
                $groupId,
                $group,
                $this->enrollmentModel->allByGroup($groupId),
                [$message],
                $_POST
            );
        } catch (PDOException $e) {

            $message = $e->getCode() === '23000'
                ? 'One or more participants may already be enrolled in this event.'
                : 'A database error occurred while saving enrollments.';

            $this->renderEnrollmentPage(
                $groupId,
                $group,
                $this->enrollmentModel->allByGroup($groupId),
                [$message],
                $_POST
            );
        }
    }


    /**
     * Check submitted names against existing participants
     * and detect repeated names within the same submission.
     *
     * Does not create or modify participant records.
     */
    public function checkDuplicates(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->abort(405, 'Method not allowed.');
        }

        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid or expired security token.');
        }

        $language = $_SESSION['lang'] ?? 'en';
        $isArabic = $language === 'ar';

        try {
            $rows = $this->prepareRows();

            $matches = [];
            $seenNames = [];

            foreach ($rows as $index => $row) {

                // Existing participants have already been selected.
                if (!empty($row['participant_id'])) {
                    continue;
                }

                $fullName = trim(
                    (string) ($row['full_name'] ?? '')
                );

                $fullNameAr = trim(
                    (string) ($row['full_name_ar'] ?? '')
                );

                if ($fullName === '' && $fullNameAr === '') {
                    continue;
                }

                $rowNumber = $index + 1;

                // Arabic name is mandatory.
                if ($fullNameAr === '') {
                    $this->json([
                        'success' => false,
                        'message' => $isArabic
                            ? "الاسم العربي مطلوب في الصف {$rowNumber}."
                            : "Arabic name is required in row {$rowNumber}.",
                    ], 422);
                    return;
                }

                // Arabic name must contain Arabic letters.
                if (preg_match('/\p{Arabic}/u', $fullNameAr) !== 1) {
                    $this->json([
                        'success' => false,
                        'message' => $isArabic
                            ? "يجب إدخال الاسم العربي باستخدام الحروف العربية فقط. يرجى تصحيح الاسم في الصف {$rowNumber}."
                            : "The Arabic name must contain Arabic letters. Please correct the name in row {$rowNumber}.",
                    ], 422);
                    return;
                }

                // Arabic name must not contain Latin letters.
                if (preg_match('/\p{Latin}/u', $fullNameAr) === 1) {
                    $this->json([
                        'success' => false,
                        'message' => $isArabic
                            ? "لا يجوز إدخال حروف إنجليزية في خانة الاسم العربي. يرجى تصحيح الصف {$rowNumber}."
                            : "Latin letters are not allowed in the Arabic name field. Please correct row {$rowNumber}.",
                    ], 422);
                    return;
                }

                // English name is optional, but must not contain Arabic letters.
                if (
                    $fullName !== '' &&
                    preg_match('/\p{Arabic}/u', $fullName) === 1
                ) {
                    $this->json([
                        'success' => false,
                        'message' => $isArabic
                            ? "لا يجوز إدخال حروف عربية في خانة الاسم الإنجليزي. يرجى تصحيح الصف {$rowNumber}."
                            : "Arabic letters are not allowed in the English name field. Please correct row {$rowNumber}.",
                    ], 422);
                    return;
                }

                // Normalize names for comparison.
                $nameKey = mb_strtolower(
                    preg_replace('/\s+/u', ' ', $fullName) ?? $fullName,
                    'UTF-8'
                );

                $nameArKey = mb_strtolower(
                    preg_replace('/\s+/u', ' ', $fullNameAr) ?? $fullNameAr,
                    'UTF-8'
                );

                // Check for repeated names in this submission.
                $submissionMatches = [];

                if (
                    $nameKey !== '' &&
                    isset($seenNames['en:' . $nameKey])
                ) {
                    $submissionMatches[] = $seenNames['en:' . $nameKey];
                }

                if (
                    $nameArKey !== '' &&
                    isset($seenNames['ar:' . $nameArKey])
                ) {
                    $submissionMatches[] = $seenNames['ar:' . $nameArKey];
                }

                // Check existing participant records.
                $possibleMatches = $this->enrollmentModel
                    ->findPossibleMatches($fullName, $fullNameAr);

                if (
                    !empty($possibleMatches) ||
                    !empty($submissionMatches)
                ) {
                    $matches[] = [
                        'row_index' => $index,
                        'full_name' => $fullName,
                        'full_name_ar' => $fullNameAr,
                        'matches' => $possibleMatches,
                        'duplicate_in_submission' => !empty($submissionMatches),
                        'submission_match_rows' => array_values(
                            array_unique($submissionMatches)
                        ),
                    ];
                }

                // Remember this row for subsequent comparisons.
                if ($nameKey !== '') {
                    $seenNames['en:' . $nameKey] = $index;
                }

                if ($nameArKey !== '') {
                    $seenNames['ar:' . $nameArKey] = $index;
                }
            }

            $this->json([
                'success' => true,
                'has_matches' => !empty($matches),
                'data' => $matches,
            ]);
        } catch (InvalidArgumentException $e) {

            $this->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (Throwable $e) {

            $this->json([
                'success' => false,
                'message' => $isArabic
                    ? 'تعذر التحقق من أسماء المشاركين بسبب خطأ غير متوقع.'
                    : 'An unexpected error occurred while checking participant names.',
            ], 500);
        }
    }

    /**
     * Withdraw a participant from a training group.
     */
    public function withdraw(
        string $id,
        string $enrollmentId
    ): void {

        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->abort(405, 'Method not allowed.');
        }

        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid or expired security token.');
        }

        $groupId = filter_var($id, FILTER_VALIDATE_INT);

        $enrollmentId = filter_var(
            $enrollmentId,
            FILTER_VALIDATE_INT
        );

        if (
            !$groupId || $groupId < 1 ||
            !$enrollmentId || $enrollmentId < 1
        ) {
            $this->abort(404, 'Invalid enrollment information.');
        }

        $group = $this->enrollmentModel->findGroup($groupId);

        if (!$group) {
            $this->abort(404, 'Training group not found.');
        }

        $reason = trim((string) ($_POST['reason'] ?? ''));

        try {

            $this->enrollmentModel->withdrawEnrollment(
                $enrollmentId,
                $groupId,
                $reason
            );

            $this->redirect(
                '/training-groups/' . $groupId .
                    '/enrollments?withdrawn=1'
            );
        } catch (InvalidArgumentException | RuntimeException $e) {

            $this->view('training_groups.enrollments', [
                'group' => $group,
                'participants' => $this->enrollmentModel->allByGroup($groupId),
                'nationalities' => $this->participantModel->activeNationalities(),
                'csrfToken' => Auth::csrfToken(),
                'currentUser' => Auth::user(),
                'message' => null,
                'errors' => [$e->getMessage()],
                'postedRows' => [],
            ]);
        } catch (Throwable $e) {

            $this->view('training_groups.enrollments', [
                'group' => $group,
                'participants' => $this->enrollmentModel->allByGroup($groupId),
                'nationalities' => $this->participantModel->activeNationalities(),
                'csrfToken' => Auth::csrfToken(),
                'currentUser' => Auth::user(),
                'message' => null,
                'errors' => ['Unable to withdraw this participant.'],
                'postedRows' => [],
            ]);
        }
    }

    /**
     * Prepare participant rows from the editable grid
     * and/or the pasted Arabic names field.
     */
    private function prepareRows(): array
    {
        $rows = [];

        /*
         * 1. Editable grid.
         */
        $gridRows = $_POST['participants'] ?? [];

        if (is_array($gridRows)) {
            foreach ($gridRows as $row) {

                if (!is_array($row)) {
                    continue;
                }

                $participantId = filter_var(
                    $row['participant_id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $fullName = trim(
                    (string) ($row['full_name'] ?? '')
                );

                $fullNameAr = trim(
                    (string) ($row['full_name_ar'] ?? '')
                );

                // Employment information.
                $employeeNumber = trim(
                    (string) ($row['employee_number'] ?? '')
                );

                $position = trim(
                    (string) ($row['position'] ?? '')
                );

                $department = trim(
                    (string) ($row['department'] ?? '')
                );

                // Personal information.
                $nationalId = trim(
                    (string) ($row['national_id'] ?? '')
                );

                $passportNumber = trim(
                    (string) ($row['passport_number'] ?? '')
                );

                $email = trim(
                    (string) ($row['email'] ?? '')
                );

                $mobile = trim(
                    (string) ($row['mobile'] ?? '')
                );

                $gender = trim(
                    (string) ($row['gender'] ?? '')
                );

                $nationalityId = trim(
                    (string) ($row['nationality_id'] ?? '')
                );

                $dateOfBirth = trim(
                    (string) ($row['date_of_birth'] ?? '')
                );

                $participantNotes = trim(
                    (string) ($row['participant_notes'] ?? '')
                );

                $allowDuplicateName = filter_var(
                    $row['allow_duplicate_name'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                );

                // Ignore completely empty grid rows.
                if (
                    !$participantId &&
                    $fullName === '' &&
                    $fullNameAr === '' &&
                    $employeeNumber === '' &&
                    $position === '' &&
                    $department === '' &&
                    $nationalId === '' &&
                    $passportNumber === '' &&
                    $email === '' &&
                    $mobile === '' &&
                    $gender === '' &&
                    $nationalityId === '' &&
                    $dateOfBirth === '' &&
                    $participantNotes === ''
                ) {
                    continue;
                }

                $rows[] = [
                    'participant_id' => $participantId ?: null,

                    'full_name' => $fullName,
                    'full_name_ar' => $fullNameAr,

                    'national_id' => $nationalId,
                    'passport_number' => $passportNumber,
                    'email' => $email,
                    'mobile' => $mobile,
                    'gender' => $gender,
                    'nationality_id' => $nationalityId,
                    'date_of_birth' => $dateOfBirth,
                    'participant_notes' => $participantNotes,

                    'employee_number' => $employeeNumber,
                    'position' => $position,
                    'department' => $department,

                    'allow_duplicate_name' => $allowDuplicateName,
                ];
            }
        }

        /*
         * 2. Pasted Arabic participant names.
         *
         * Names can be separated by:
         * - New lines
         * - Commas
         * - Semicolons
         */
        $pastedNames = trim(
            (string) ($_POST['pasted_names'] ?? '')
        );

        if ($pastedNames !== '') {

            $names = preg_split(
                '/[\r\n,;]+/u',
                $pastedNames,
                -1,
                PREG_SPLIT_NO_EMPTY
            );

            $confirmations = $_POST['pasted_duplicate_confirmations'] ?? [];

            foreach ($names ?: [] as $pasteIndex => $name) {

                $name = trim($name);

                if ($name === '') {
                    continue;
                }

                // Pasted names must contain Arabic text only.
                // Latin letters are not allowed in the Arabic name field.
                if (preg_match('/\p{Latin}/u', $name)) {
                    throw new InvalidArgumentException(
                        'Pasted participant name must be in Arabic at row ' .
                            ($pasteIndex + 1) . '.'
                    );
                }

                $allowDuplicate = false;

                if (is_array($confirmations)) {
                    $allowDuplicate = filter_var(
                        $confirmations[$pasteIndex] ?? false,
                        FILTER_VALIDATE_BOOLEAN
                    );
                }

                $rows[] = [
                    'participant_id' => null,

                    // Pasted names are treated as Arabic names.
                    'full_name' => '',
                    'full_name_ar' => $name,

                    'national_id' => '',
                    'passport_number' => '',
                    'email' => '',
                    'mobile' => '',
                    'gender' => '',
                    'nationality_id' => '',
                    'date_of_birth' => '',
                    'participant_notes' => '',

                    'employee_number' => '',
                    'position' => '',
                    'department' => '',

                    'allow_duplicate_name' => $allowDuplicate,
                ];
            }
        }

        // Validate names for every new participant row.
        // Existing selected participants are not revalidated here.
        foreach ($rows as $index => $row) {

            if (!empty($row['participant_id'])) {
                continue;
            }

            $fullName = trim((string) ($row['full_name'] ?? ''));
            $fullNameAr = trim((string) ($row['full_name_ar'] ?? ''));

           
        }

        return $rows;
    }

    /**
     * Search existing participants for enrollment.
     *
     * Returns matching active participants as JSON.
     */
    public function searchParticipants(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->abort(405, 'Method not allowed.');
        }

        $search = trim((string) ($_GET['q'] ?? ''));

        if (mb_strlen($search) < 2) {
            $this->json([
                'success' => true,
                'data' => [],
            ]);
            return;
        }

        try {
            $participants = $this->enrollmentModel->searchParticipants($search);

            $this->json([
                'success' => true,
                'data' => $participants,
            ]);
        } catch (Throwable $e) {
            $this->json([
                'success' => false,
                'message' => 'Unable to search participants.',
            ], 500);
        }
    }

    /**
     * Render the enrollment page again with validation errors.
     */
    private function renderEnrollmentPage(
        int $groupId,
        array $group,
        array $participants,
        array $errors,
        array $postedRows
    ): void {
        $this->view('training_groups.enrollments', [
            'group'        => $group,
            'participants' => $participants,
            'nationalities' => $this->participantModel->activeNationalities(),
            'csrfToken'    => Auth::csrfToken(),
            'currentUser'  => Auth::user(),
            'message'      => null,
            'errors'       => $errors,
            'postedRows'   => $postedRows,
        ]);
    }

    /**
     * Build a success message after saving.
     */
    private function getSuccessMessage(): ?string
    {
        if (($_GET['withdrawn'] ?? '') === '1') {
            return 'Participant successfully withdrawn from this group.';
        }
        if (($_GET['saved'] ?? '') !== '1') {
            return null;
        }

        $created = (int) ($_GET['created'] ?? 0);
        $reused = (int) ($_GET['reused'] ?? 0);
        $enrolled = (int) ($_GET['enrolled'] ?? 0);

        return sprintf(
            'Enrollment completed. New participants: %d, existing participants reused: %d, successful enrollments: %d.',
            $created,
            $reused,
            $enrolled
        );
    }
}
