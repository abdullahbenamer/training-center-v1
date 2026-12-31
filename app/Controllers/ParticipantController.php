<?php

declare(strict_types=1);

/**
 * Participant Controller
 *
 * Manages participant registration, profiles, editing,
 * searching, activation and deactivation.
 */
final class ParticipantController extends Controller
{
    /**
     * Display participants list.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new ParticipantModel();

        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
        ];

        if (!in_array($filters['status'], ['', 'active', 'inactive'], true)) {
            $filters['status'] = '';
        }

        $this->view('participants/index', [
            'pageTitle' => 'Participants',
            'participants' => $model->all($filters),
            'filters' => $filters,
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
        ]);
    }

    /**
     * Display participant creation form.
     */
    public function create(): void
    {
        Auth::requireLogin();

        $this->showForm(
            new ParticipantModel(),
            [],
            [],
            'Create Participant'
        );
    }

    /**
     * Save a new participant.
     */
    public function store(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $model = new ParticipantModel();
        $participant = $this->inputData();

        $uploadedPhotoPath = null;

        try {
            $uploadedPhotoPath = $this->uploadParticipantPhoto();

            $participant['photo_path'] = $uploadedPhotoPath;

            $participantId = $model->create($participant);

            Auth::flash(
                'success',
                'Participant created successfully.'
            );

            $this->redirect('/participants/' . $participantId);
        } catch (Throwable $e) {

            // Remove uploaded file if database saving failed.
            if ($uploadedPhotoPath !== null) {
                $this->deleteParticipantPhoto($uploadedPhotoPath);
            }

            if ($e instanceof InvalidArgumentException) {
                $message = $this->translateValidationError(
                    $e->getMessage()
                );
            } elseif ($e instanceof RuntimeException) {
                $message = $e->getMessage();
            } else {
                $message = 'Unable to save the participant. Please try again.';
            }

            $this->showForm(
                $model,
                $participant,
                ['general' => $message],
                'Create Participant'
            );
        }
    }
    /**
     * Display participant profile.
     */
    public function show(string $id): void
    {
        Auth::requireLogin();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(404, 'Participant not found.');
        }

        $model = new ParticipantModel();

        $participant = $model->find($participantId);

        if (!$participant) {
            $this->abort(404, 'Participant not found.');
        }

        //CONNECT ENROLLMENT HISTORY TO THE CONTROLLER
        $enrollmentHistory = $model->enrollmentHistory($participantId);

        $this->view('participants/show', [
            'pageTitle' => 'Participant Profile',
            'participant' => $participant,
            'enrollmentHistory' => $enrollmentHistory,
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
        ]);
    }

    /**
     * Display participant editing form.
     */
    public function edit(string $id): void
    {
        Auth::requireLogin();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(404, 'Participant not found.');
        }

        $model = new ParticipantModel();

        $participant = $model->find($participantId);

        if (!$participant) {
            $this->abort(404, 'Participant not found.');
        }

        $this->showForm(
            $model,
            $participant,
            [],
            'Edit Participant'
        );
    }

    /**
     * Update participant personal information and photo.
     */
    public function update(string $id): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(404, 'Participant not found.');
        }

        $model = new ParticipantModel();

        $existingParticipant = $model->find($participantId);

        if (!$existingParticipant) {
            $this->abort(404, 'Participant not found.');
        }

        $participant = $this->inputData();

        // Preserve permanent participant number and ID.
        $participant['participant_id'] = $participantId;
        $participant['participant_code'] =
            $existingParticipant['participant_code'];

        $oldPhotoPath = $existingParticipant['photo_path'] ?? null;

        $uploadedPhotoPath = null;

        try {

            // Check whether a new photo was uploaded.
            $uploadedPhotoPath = $this->uploadParticipantPhoto();

            // Update personal information.
            $model->update($participantId, $participant);

            if ($uploadedPhotoPath !== null) {

                // NEW PHOTO: Replace existing photo.
                $model->updatePhotoPath(
                    $participantId,
                    $uploadedPhotoPath
                );

                // Delete old photo only after successful DB update.
                $this->deleteParticipantPhoto($oldPhotoPath);
            } elseif (
                isset($_POST['remove_photo']) &&
                $_POST['remove_photo'] === '1'
            ) {

                // NO NEW PHOTO: Remove existing photo.
                $model->updatePhotoPath(
                    $participantId,
                    null
                );

                $this->deleteParticipantPhoto($oldPhotoPath);
            }

            Auth::flash(
                'success',
                'Participant updated successfully.'
            );

            $this->redirect('/participants/' . $participantId);
        } catch (Throwable $e) {

            // Clean up newly uploaded file if saving failed.
            if ($uploadedPhotoPath !== null) {
                $this->deleteParticipantPhoto($uploadedPhotoPath);
            }

            if ($e instanceof InvalidArgumentException) {

                $message = $this->translateValidationError(
                    $e->getMessage()
                );
            } elseif ($e instanceof RuntimeException) {

                $message = $e->getMessage();
            } else {

                $message = 'Unable to update the participant. Please try again.';
            }

            $this->showForm(
                $model,
                $participant,
                ['general' => $message],
                'Edit Participant'
            );
        }
    }

    /**
     * Permanently delete a participant when no
     * enrollment or payment history exists.
     */
    public function delete(string $id): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(404, 'Participant not found.');
        }

        $isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';

        try {
            (new ParticipantModel())->delete($participantId);

            Auth::flash(
                'success',
                $isArabic
                    ? 'تم حذف المشارك بنجاح.'
                    : 'Participant deleted successfully.'
            );

            $this->redirect('/participants');
        } catch (RuntimeException $e) {

            $message = match ($e->getMessage()) {
                'PARTICIPANT_HAS_ENROLLMENT_HISTORY' => $isArabic
                    ? 'لا يمكن حذف هذا المشارك لوجود سجل تسجيلات تدريبية. يمكنك إلغاء تفعيله بدلاً من ذلك.'
                    : 'This participant cannot be deleted because enrollment history exists. You can deactivate the participant instead.',

                'PARTICIPANT_HAS_PAYMENT_HISTORY' => $isArabic
                    ? 'لا يمكن حذف هذا المشارك لوجود سجل مدفوعات مرتبط به.'
                    : 'This participant cannot be deleted because payment history exists.',

                'Participant not found.' => $isArabic
                    ? 'المشارك غير موجود.'
                    : 'Participant not found.',

                default => $isArabic
                    ? 'تعذر حذف المشارك.'
                    : 'Unable to delete participant.',
            };

            Auth::flash('error', $message);

            $this->redirect('/participants/' . $participantId);
        }
    }

    /**
     * Deactivate participant.
     */
    public function deactivate(string $id): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(404, 'Participant not found.');
        }

        try {
            (new ParticipantModel())->deactivate($participantId);

            Auth::flash(
                'success',
                'Participant deactivated successfully.'
            );
        } catch (RuntimeException $e) {

            Auth::flash('error', $e->getMessage());
        }

        $this->redirect('/participants/' . $participantId);
    }


    /**
     * Activate participant.
     */
    public function activate(string $id): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(404, 'Participant not found.');
        }

        try {
            (new ParticipantModel())->activate($participantId);

            Auth::flash(
                'success',
                'Participant activated successfully.'
            );
        } catch (RuntimeException $e) {

            Auth::flash('error', $e->getMessage());
        }

        $this->redirect('/participants/' . $participantId);
    }

    /**
     * Display participant form with dropdown data.
     */
    private function showForm(
        ParticipantModel $model,
        array $participant,
        array $errors,
        string $pageTitle
    ): void {
        $this->view('participants/form', [
            'pageTitle' => $pageTitle,
            'participant' => $participant,
            'nationalities' => $model->activeNationalities(),
            'errors' => $errors,
            'csrfToken' => Auth::csrfToken(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
        ]);
    }

    /**
     * Collect submitted participant information.
     *
     * The participant number is never accepted from the form.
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
            'national_id' => trim(
                (string) ($_POST['national_id'] ?? '')
            ),
            'passport_number' => trim(
                (string) ($_POST['passport_number'] ?? '')
            ),
            'email' => trim(
                (string) ($_POST['email'] ?? '')
            ),
            'mobile' => trim(
                (string) ($_POST['mobile'] ?? '')
            ),
            'gender' => trim(
                (string) ($_POST['gender'] ?? '')
            ),
            'nationality_id' => trim(
                (string) ($_POST['nationality_id'] ?? '')
            ),
            'date_of_birth' => trim(
                (string) ($_POST['date_of_birth'] ?? '')
            ),
            'notes' => trim(
                (string) ($_POST['notes'] ?? '')
            ),
        ];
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
    private function translateValidationError(string $message): string
    {
        $translations = [

            'Participant gender is required.' => [
                'en' => 'Gender is required.',
                'ar' => 'يرجى تحديد جنس المشارك.',
            ],

            'Participant Arabic name is required.' => [
                'en' => 'Participant Arabic name is required.',
                'ar' => 'الاسم الكامل للمشارك باللغة العربية مطلوب.',
            ],

            'English name must not contain Arabic letters.' => [
                'en' => 'English name must not contain Arabic letters.',
                'ar' => ' يجب ألا يحتوي حقل الاسم باللغة الإنجليزية على أحرف عربية او العكس.',
            ],

            'Arabic name must not contain English letters.' => [
                'en' => 'Arabic name must not contain English letters.',
                'ar' => ' يجب ألا يحتوي حقل الاسم باللغة العربية على أحرف لاتينية او العكس.',
            ],

            'Invalid email address.' => [
                'en' => 'Invalid email address.',
                'ar' => 'البريد الإلكتروني غير صالح.',
            ],

            'Invalid gender value.' => [
                'en' => 'Invalid gender value. Select Male or Female.',
                'ar' => 'قيمة الجنس غير صالحة. اختر ذكر أو أنثى.',
            ],

            'Invalid date of birth.' => [
                'en' => 'Invalid date of birth.',
                'ar' => 'تاريخ الميلاد غير صالح.',
            ],

            'Invalid nationality.' => [
                'en' => 'Invalid nationality.',
                'ar' => 'الجنسية المحددة غير صالحة.',
            ],
        ];

        $language = $_SESSION['lang'] ?? 'en';

        return $translations[$message][$language]
            ?? $message;
    }

    /**
     * Upload and validate a participant photo.
     *
     * Returns a path relative to the public directory.
     */
    private function uploadParticipantPhoto(): ?string
    {
        if (
            !isset($_FILES['participant_photo']) ||
            $_FILES['participant_photo']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $file = $_FILES['participant_photo'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException(
                'Unable to upload participant photo.'
            );
        }

        // Maximum file size: 2 MB.
        if ((int) $file['size'] > 2 * 1024 * 1024) {
            throw new InvalidArgumentException(
                'Participant photo must not exceed 2 MB.'
            );
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            throw new InvalidArgumentException(
                'Invalid uploaded photo.'
            );
        }

        // Verify actual image MIME type.
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedTypes[$mimeType])) {
            throw new InvalidArgumentException(
                'Only JPG, PNG and WEBP photos are allowed.'
            );
        }

        // Verify that the file is a valid image.
        if (@getimagesize($file['tmp_name']) === false) {
            throw new InvalidArgumentException(
                'The uploaded file is not a valid image.'
            );
        }

        $uploadDirectory = dirname(__DIR__, 2)
            . '/public/uploads/participants';

        if (
            !is_dir($uploadDirectory) ||
            !is_writable($uploadDirectory)
        ) {
            throw new RuntimeException(
                'Participant photo upload directory is unavailable.'
            );
        }

        $filename = bin2hex(random_bytes(16))
            . '.'
            . $allowedTypes[$mimeType];

        $destination = $uploadDirectory . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException(
                'Unable to save participant photo.'
            );
        }

        return 'uploads/participants/' . $filename;
    }

    /**
     * Delete a previously stored participant photo.
     */
    private function deleteParticipantPhoto(?string $photoPath): void
    {
        if ($photoPath === null || $photoPath === '') {
            return;
        }

        // Only allow generated participant photo filenames.
        if (
            !preg_match(
                '#^uploads/participants/[a-f0-9]{32}\.(jpg|png|webp)$#',
                $photoPath
            )
        ) {
            return;
        }

        $filePath = dirname(__DIR__, 2)
            . '/public/'
            . $photoPath;

        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }
}
