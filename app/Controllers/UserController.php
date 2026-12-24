<?php
declare(strict_types=1);

final class UserController extends Controller
{
    private function adminOnly(): void
    {
        Auth::requireRole('ADMIN');
    }

    /**
     * Display all users.
     */
    public function index(): void
    {
        $this->adminOnly();

        $model = new UserModel();

        $this->view('users/index', [
            'title' => 'User Management',
            'users' => $model->all(),
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Display the create-user form.
     */
    public function create(): void
    {
        $this->adminOnly();

        $this->view('users/form', [
            'title' => 'Create User',
            'user' => [
                'preferred_language' => 'en',
                'is_active' => 1,
            ],
            'roles' => (new UserModel())->activeRoles(),
            'errors' => [],
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Store a new user.
     */
    public function store(): void
    {
        $this->adminOnly();
        $this->checkCsrf();

        $model = new UserModel();
        $data = $this->validatedInput(true);

        if (!empty($data['errors'])) {
            $this->showFormErrors(
                'Create User',
                $data['values'],
                $data['errors'],
                $model
            );
            return;
        }

        $this->processAvatarUpload($data['values'], $data['errors']);

        if (!empty($data['errors'])) {
            $this->showFormErrors(
                'Create User',
                $data['values'],
                $data['errors'],
                $model
            );
            return;
        }

        $data['values']['password_hash'] = password_hash(
            $data['values']['password'],
            PASSWORD_DEFAULT
        );

        unset($data['values']['password']);

        try {
            $model->create($data['values']);

            Auth::flash('success', 'User account created successfully.');
            $this->redirect('/users');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['errors'][] =
                    'The username or email address is already in use.';

                $this->showFormErrors(
                    'Create User',
                    $data['values'],
                    $data['errors'],
                    $model
                );
                return;
            }

            throw $e;
        }
    }

    /**
     * Display the edit-user form.
     */
    public function edit(string $id): void
    {
        $this->adminOnly();

        $model = new UserModel();
        $user = $model->find((int)$id);

        if (!$user) {
            $this->abort(404, 'User not found.');
        }

        $this->view('users/form', [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => $model->activeRoles(),
            'errors' => [],
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Update an existing user.
     */
    public function update(string $id): void
    {
        $this->adminOnly();
        $this->checkCsrf();

        $id = (int)$id;

        $model = new UserModel();
        $existing = $model->find($id);

        if (!$existing) {
            $this->abort(404, 'User not found.');
        }

        $data = $this->validatedInput(false);

        if (!empty($data['errors'])) {
            $this->showFormErrors(
                'Edit User',
                array_merge($existing, $data['values']),
                $data['errors'],
                $model
            );
            return;
        }

        $current = Auth::user();

        // Prevent the administrator from removing their own access.
        if ((int)$current['user_id'] === $id) {
            $selectedRole = $this->findRoleById(
                $model->activeRoles(),
                (int)$data['values']['role_id']
            );

            if (
                (int)$data['values']['is_active'] !== 1 ||
                !$selectedRole ||
                $selectedRole['role_code'] !== 'ADMIN'
            ) {
                $data['errors'][] =
                    'You cannot deactivate yourself or remove your own ADMIN role.';

                $this->showFormErrors(
                    'Edit User',
                    array_merge($existing, $data['values']),
                    $data['errors'],
                    $model
                );
                return;
            }
        }

        // Protect the last active administrator.
        $selectedRole = $this->findRoleById(
            $model->activeRoles(),
            (int)$data['values']['role_id']
        );

        $removingAdminAccess =
            $existing['role_code'] === 'ADMIN' &&
            (int)$existing['is_active'] === 1 &&
            (
                (int)$data['values']['is_active'] !== 1 ||
                !$selectedRole ||
                $selectedRole['role_code'] !== 'ADMIN'
            );

        if (
            $removingAdminAccess &&
            $model->countAdministrators() <= 1
        ) {
            $data['errors'][] =
                'At least one active administrator must remain.';

            $this->showFormErrors(
                'Edit User',
                array_merge($existing, $data['values']),
                $data['errors'],
                $model
            );
            return;
        }

        // Keep the existing avatar unless a new one is uploaded.
        $data['values']['avatar'] = $existing['avatar'];

        $this->processAvatarUpload(
            $data['values'],
            $data['errors']
        );

        if (!empty($data['errors'])) {
            $this->showFormErrors(
                'Edit User',
                array_merge($existing, $data['values']),
                $data['errors'],
                $model
            );
            return;
        }

        // Hash a new password only when one was submitted.
        if ($data['values']['password'] !== '') {
            $data['values']['password_hash'] = password_hash(
                $data['values']['password'],
                PASSWORD_DEFAULT
            );
        } else {
            $data['values']['password_hash'] = null;
        }

        unset($data['values']['password']);

        try {
            $model->update($id, $data['values']);

            Auth::flash('success', 'User account updated successfully.');
            $this->redirect('/users');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $data['errors'][] =
                    'The username or email address is already in use.';

                $this->showFormErrors(
                    'Edit User',
                    array_merge($existing, $data['values']),
                    $data['errors'],
                    $model
                );
                return;
            }

            throw $e;
        }
    }

    /**
     * Deactivate a user account.
     */
    public function deactivate(string $id): void
    {
        $this->adminOnly();
        $this->checkCsrf();

        $id = (int)$id;
        $current = Auth::user();

        if ((int)$current['user_id'] === $id) {
            Auth::flash(
                'error',
                'You cannot deactivate your own account.'
            );
            $this->redirect('/users');
        }

        $model = new UserModel();
        $target = $model->find($id);

        if (!$target) {
            $this->abort(404, 'User not found.');
        }

        if (
            $target['role_code'] === 'ADMIN' &&
            (int)$target['is_active'] === 1 &&
            $model->countAdministrators() <= 1
        ) {
            Auth::flash(
                'error',
                'At least one active administrator must remain.'
            );
            $this->redirect('/users');
        }

        $model->deactivate($id);

        Auth::flash('success', 'User account deactivated.');
        $this->redirect('/users');
    }

    /**
     * Validate and normalize submitted form data.
     */
    private function validatedInput(bool $requirePassword): array
    {
        $values = [
            'username' => trim((string)($_POST['username'] ?? '')),
            'full_name' => trim((string)($_POST['full_name'] ?? '')),
            'full_name_ar' => trim((string)($_POST['full_name_ar'] ?? '')),
            'email' => trim((string)($_POST['email'] ?? '')),
            'mobile' => trim((string)($_POST['mobile'] ?? '')),
            'role_id' => (int)($_POST['role_id'] ?? 0),
            'password' => (string)($_POST['password'] ?? ''),
            'preferred_language' =>
                (string)($_POST['preferred_language'] ?? 'en'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        $errors = [];

        if (
            $values['username'] === '' ||
            strlen($values['username']) > 100
        ) {
            $errors[] =
                'Username is required and must not exceed 100 characters.';
        } elseif (
            !preg_match('/^[A-Za-z0-9._-]+$/', $values['username'])
        ) {
            $errors[] =
                'Username may contain letters, numbers, dots, underscores and hyphens only.';
        }

        if (
            $values['full_name'] === '' ||
            mb_strlen($values['full_name']) > 255
        ) {
            $errors[] =
                'Full name is required and must not exceed 255 characters.';
        }

        if (mb_strlen($values['full_name_ar']) > 255) {
            $errors[] =
                'Arabic full name must not exceed 255 characters.';
        }

        if (
            $values['email'] !== '' &&
            (
                !filter_var($values['email'], FILTER_VALIDATE_EMAIL) ||
                strlen($values['email']) > 255
            )
        ) {
            $errors[] = 'Enter a valid email address.';
        }

        if (strlen($values['mobile']) > 50) {
            $errors[] =
                'Mobile number must not exceed 50 characters.';
        }

        if ($values['role_id'] <= 0) {
            $errors[] = 'Select a valid user role.';
        }

        if (!in_array(
            $values['preferred_language'],
            ['en', 'ar'],
            true
        )) {
            $errors[] = 'Select a valid interface language.';
        }

        if (
            $requirePassword &&
            strlen($values['password']) < 4
        ) {
            $errors[] =
                'Password must contain at least 4 characters.';
        } elseif (
            $values['password'] !== '' &&
            strlen($values['password']) < 4
        ) {
            $errors[] =
                'A new password must contain at least 4 characters.';
        }

        return [
            'values' => $values,
            'errors' => $errors,
        ];
    }

    /**
     * Verify that the submitted role ID belongs to an active role.
     */
    private function findRoleById(array $roles, int $roleId): ?array
    {
        foreach ($roles as $role) {
            if ((int)$role['role_id'] === $roleId) {
                return $role;
            }
        }

        return null;
    }

    /**
     * Handle avatar uploads.
     *
     * If no file is uploaded, the existing avatar is preserved.
     */
    private function processAvatarUpload(
        array &$values,
        array &$errors
    ): void {
        if (
            !isset($_FILES['avatar']) ||
            $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            if (empty($values['avatar'])) {
                $values['avatar'] = 'assets/images/default-avatar.svg';
            }

            return;
        }

        $file = $_FILES['avatar'];

        if (
            $file['error'] !== UPLOAD_ERR_OK ||
            !is_uploaded_file($file['tmp_name'])
        ) {
            $errors[] =
                'Avatar upload failed. Please choose the image again.';
            return;
        }

        if ((int)$file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Avatar image must not exceed 2 MB.';
            return;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($extensions[$mime])) {
            $errors[] =
                'Avatar must be a JPG, PNG or WEBP image.';
            return;
        }

        $directory = PUBLIC_PATH . '/uploads/avatars';

        if (
            !is_dir($directory) &&
            !mkdir($directory, 0755, true) &&
            !is_dir($directory)
        ) {
            $errors[] =
                'Avatar storage directory could not be created.';
            return;
        }

        $filename = bin2hex(random_bytes(16)) .
            '.' . $extensions[$mime];

        if (!move_uploaded_file(
            $file['tmp_name'],
            $directory . '/' . $filename
        )) {
            $errors[] = 'Avatar image could not be saved.';
            return;
        }

        $values['avatar'] = 'uploads/avatars/' . $filename;
    }

    /**
     * Display the form again with validation errors.
     */
    private function showFormErrors(
        string $title,
        array $user,
        array $errors,
        UserModel $model
    ): void {
        $this->view('users/form', [
            'title' => $title,
            'user' => $user,
            'roles' => $model->activeRoles(),
            'errors' => $errors,
            'csrfToken' => Auth::csrfToken(),
        ]);
    }

    /**
     * Verify the submitted CSRF token.
     */
    private function checkCsrf(): void
    {
        if (!Auth::verifyCsrf($_POST['_token'] ?? null)) {
            $this->abort(419, 'Invalid security token.');
        }
    }
}
