<?php

declare(strict_types=1);

final class ParticipantController extends Controller
{
    /**
     * Display participants.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new ParticipantModel();

        $filters = [
            'search' => trim(
                (string) ($_GET['search'] ?? '')
            ),

            'status' => strtoupper(trim(
                (string) ($_GET['status'] ?? '')
            ))
        ];

        $this->view('participants/index', [
            'participants' => $model->all($filters),
            'filters' => $filters,
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
        ]);
    }


    /**
     * Display participant creation form.
     */
    public function create(): void
    {
        Auth::requireLogin();

        $model = new ParticipantModel();

        $participant = [
            'full_name' => '',
            'full_name_ar' => '',
            'national_id' => '',
            'passport_number' => '',
            'email' => '',
            'mobile' => '',
            'gender' => '',
            'nationality_id' => '',
            'date_of_birth' => '',
            'notes' => ''
        ];

        $this->showForm(
            $model,
            $participant,
            [],
            'Create Participant'
        );
    }


    /**
     * Store a new participant.
     */
    public function store(): void
    {
        Auth::requireLogin();

        $this->checkCsrf();

        $model = new ParticipantModel();

        $result = $this->validatedInput();

        if (!empty($result['errors'])) {
            $this->showForm(
                $model,
                $result['values'],
                $result['errors'],
                'Create Participant'
            );

            return;
        }

        try {
            $participantId = $model->create(
                $result['values']
            );

            Auth::flash(
                'success',
                'Participant created successfully.'
            );

            $this->redirect(
                '/participants/' . $participantId
            );
        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $result['errors']['general'] =
                    'The participant could not be created. The participant code or another unique value may already exist.';

                $this->showForm(
                    $model,
                    $result['values'],
                    $result['errors'],
                    'Create Participant'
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
                'Create Participant'
            );
        }
    }


    /**
     * Display participant details.
     */
    public function show(string $id): void
    {
        Auth::requireLogin();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $model = new ParticipantModel();

        $participant = $model->find($participantId);

        if (!$participant) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $this->view('participants/show', [
            'participant' => $participant,
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user()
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
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $model = new ParticipantModel();

        $participant = $model->find($participantId);

        if (!$participant) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $this->showForm(
            $model,
            $participant,
            [],
            'Edit Participant'
        );
    }


    /**
     * Update an existing participant.
     */
    public function update(string $id): void
    {
        Auth::requireLogin();

        $this->checkCsrf();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $model = new ParticipantModel();

        $existing = $model->find($participantId);

        if (!$existing) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $result = $this->validatedInput();

        if (!empty($result['errors'])) {
            $this->showForm(
                $model,
                array_merge(
                    $existing,
                    $result['values']
                ),
                $result['errors'],
                'Edit Participant'
            );

            return;
        }

        try {
            $model->update(
                $participantId,
                $result['values']
            );

            Auth::flash(
                'success',
                'Participant updated successfully.'
            );

            $this->redirect(
                '/participants/' . $participantId
            );
        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $result['errors']['general'] =
                    'The participant could not be updated because a unique value already exists.';

                $this->showForm(
                    $model,
                    array_merge(
                        $existing,
                        $result['values']
                    ),
                    $result['errors'],
                    'Edit Participant'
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
                'Edit Participant'
            );
        }
    }


    /**
     * Deactivate a participant.
     */
    public function deactivate(string $id): void
    {
        Auth::requireLogin();

        $this->checkCsrf();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $model = new ParticipantModel();

        if (!$model->find($participantId)) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $model->deactivate($participantId);

        Auth::flash(
            'success',
            'Participant deactivated successfully.'
        );

        $this->redirect('/participants');
    }


    /**
     * Reactivate a participant.
     */
    public function activate(string $id): void
    {
        Auth::requireLogin();

        $this->checkCsrf();

        $participantId = (int) $id;

        if ($participantId <= 0) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $model = new ParticipantModel();

        if (!$model->find($participantId)) {
            $this->abort(
                404,
                'Participant not found.'
            );
        }

        $model->activate($participantId);

        Auth::flash(
            'success',
            'Participant activated successfully.'
        );

        $this->redirect('/participants');
    }


    /**
     * Read and validate submitted participant data.
     */
    private function validatedInput(): array
    {
        $nationalityId = trim(
            (string) ($_POST['nationality_id'] ?? '')
        );

        $values = [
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

            'gender' => strtoupper(trim(
                (string) ($_POST['gender'] ?? '')
            )),

            'nationality_id' => $nationalityId,

            'date_of_birth' => trim(
                (string) ($_POST['date_of_birth'] ?? '')
            ),

            'notes' => trim(
                (string) ($_POST['notes'] ?? '')
            )
        ];

        $errors = [];

        if ($values['full_name'] === '') {
            $errors['full_name'] =
                'Participant name is required.';
        }

        if (
            $values['email'] !== '' &&
            !filter_var(
                $values['email'],
                FILTER_VALIDATE_EMAIL
            )
        ) {
            $errors['email'] =
                'Please enter a valid email address.';
        }

        if (
            $values['gender'] !== '' &&
            !in_array(
                $values['gender'],
                ['MALE', 'FEMALE', 'OTHER'],
                true
            )
        ) {
            $errors['gender'] =
                'Please select a valid gender.';
        }

        if (
            $values['nationality_id'] !== '' &&
            (
                !ctype_digit($values['nationality_id']) ||
                (int) $values['nationality_id'] <= 0
            )
        ) {
            $errors['nationality_id'] =
                'Please select a valid nationality.';
        }

        if ($values['date_of_birth'] !== '') {
            $date = DateTime::createFromFormat(
                'Y-m-d',
                $values['date_of_birth']
            );

            if (
                !$date ||
                $date->format('Y-m-d') !== $values['date_of_birth']
            ) {
                $errors['date_of_birth'] =
                    'Please enter a valid date of birth.';
            }
        }

        return [
            'values' => $values,
            'errors' => $errors
        ];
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
