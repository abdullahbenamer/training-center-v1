<?php declare(strict_types=1);

final class UserModel extends Model
{
    /**
     * Find an active user by username.
     * Used by the authentication system.
     */
    public function findActiveForLogin(string $username): ?array
    {
        $sql = "
            SELECT
                u.user_id,
                u.role_id,
                u.username,
                u.email,
                u.password_hash,
                u.full_name,
                u.full_name_ar,
                u.mobile,
                u.avatar,
                u.preferred_language,
                u.is_active,
                r.role_code,
                r.role_name,
                r.role_name_ar
            FROM users AS u
            INNER JOIN roles AS r ON r.role_id = u.role_id
            WHERE u.username = :username
              AND u.is_active = 1
              AND r.is_active = 1
            LIMIT 1
        ";

        return $this->fetchOne($sql, [
            'username' => $username
        ]);
    }

    /**
     * Update the last successful login timestamp.
     */
    public function updateLastLogin(int $userId): void
    {
        $this->execute(
            'UPDATE users
             SET last_login_at = NOW()
             WHERE user_id = :user_id',
            ['user_id' => $userId]
        );
    }

    /**
     * Save the user's preferred interface language.
     */
    public function updatePreferredLanguage(
        int $userId,
        string $language
    ): void {
        $this->execute(
            'UPDATE users
             SET preferred_language = :language
             WHERE user_id = :user_id',
            [
                'language' => $language,
                'user_id' => $userId,
            ]
        );
    }

    /**
     * Retrieve all users with their role information.
     */
    public function all(): array
    {
        $sql = "
            SELECT
                u.user_id,
                u.role_id,
                u.username,
                u.email,
                u.full_name,
                u.full_name_ar,
                u.mobile,
                u.avatar,
                u.preferred_language,
                u.is_active,
                u.last_login_at,
                u.created_at,
                r.role_code,
                r.role_name,
                r.role_name_ar
            FROM users AS u
            INNER JOIN roles AS r ON r.role_id = u.role_id
            ORDER BY u.user_id DESC
        ";

        return $this->fetchAll($sql);
    }

    /**
     * Find a user by ID.
     */
    public function find(int $userId): ?array
    {
        $sql = "
            SELECT
                u.user_id,
                u.role_id,
                u.username,
                u.email,
                u.full_name,
                u.full_name_ar,
                u.mobile,
                u.avatar,
                u.preferred_language,
                u.is_active,
                u.last_login_at,
                u.created_at,
                u.updated_at,
                r.role_code,
                r.role_name,
                r.role_name_ar
            FROM users AS u
            INNER JOIN roles AS r ON r.role_id = u.role_id
            WHERE u.user_id = :user_id
            LIMIT 1
        ";

        return $this->fetchOne($sql, [
            'user_id' => $userId
        ]);
    }

    /**
     * Retrieve active roles for the user form.
     */
    public function activeRoles(): array
    {
        $sql = "
            SELECT
                role_id,
                role_code,
                role_name,
                role_name_ar
            FROM roles
            WHERE is_active = 1
            ORDER BY role_name ASC
        ";

        return $this->fetchAll($sql);
    }

    /**
     * Create a new user.
     *
     * The controller must provide a password_hash generated
     * using PHP password_hash().
     */
    public function create(array $data): int
    {
        $sql = "
            INSERT INTO users (
                role_id,
                username,
                email,
                password_hash,
                full_name,
                full_name_ar,
                mobile,
                avatar,
                preferred_language,
                is_active
            ) VALUES (
                :role_id,
                :username,
                :email,
                :password_hash,
                :full_name,
                :full_name_ar,
                :mobile,
                :avatar,
                :preferred_language,
                1
            )
        ";

        $this->execute($sql, [
            'role_id' => (int) $data['role_id'],
            'username' => $data['username'],
            'email' => $data['email'] ?: null,
            'password_hash' => $data['password_hash'],
            'full_name' => $data['full_name'],
            'full_name_ar' => $data['full_name_ar'] ?: null,
            'mobile' => $data['mobile'] ?: null,
            'avatar' => $data['avatar']
                ?? 'public/assets/images/default-avatar.svg',
            'preferred_language' => $data['preferred_language'] ?? 'en',
        ]);

        return $this->lastInsertId();
    }

    /**
     * Update user information.
     *
     * If password_hash is empty or absent, the existing
     * password remains unchanged.
     */
    public function update(int $userId, array $data): bool
    {
        $params = [
            'role_id' => (int) $data['role_id'],
            'username' => $data['username'],
            'email' => $data['email'] ?: null,
            'full_name' => $data['full_name'],
            'full_name_ar' => $data['full_name_ar'] ?: null,
            'mobile' => $data['mobile'] ?: null,
            'is_active' => (int) ($data['is_active'] ?? 1),
            'avatar' => $data['avatar']
                ?? 'public/assets/images/default-avatar.svg',
            'preferred_language' => $data['preferred_language'] ?? 'en',
            'user_id' => $userId,
        ];

        if (!empty($data['password_hash'])) {
            $sql = "
                UPDATE users SET
                    role_id = :role_id,
                    username = :username,
                    email = :email,
                    password_hash = :password_hash,
                    full_name = :full_name,
                    full_name_ar = :full_name_ar,
                    mobile = :mobile,
                    avatar = :avatar,
                    preferred_language = :preferred_language,
                     is_active = :is_active
                WHERE user_id = :user_id
            ";

            $params['password_hash'] = $data['password_hash'];
        } else {
            $sql = "
                UPDATE users SET
                    role_id = :role_id,
                    username = :username,
                    email = :email,
                    full_name = :full_name,
                    full_name_ar = :full_name_ar,
                    mobile = :mobile,
                    avatar = :avatar,
                    preferred_language = :preferred_language,
                     is_active = :is_active
                WHERE user_id = :user_id
            ";
        }

        return $this->execute($sql, $params) >= 0;
    }

    /**
     * Deactivate a user without deleting the database record.
     */
    public function deactivate(int $userId): bool
    {
        return $this->execute(
            'UPDATE users
             SET is_active = 0
             WHERE user_id = :user_id
               AND is_active = 1',
            ['user_id' => $userId]
        ) > 0;
    }

    /**
     * Count active administrator accounts.
     */
    public function countAdministrators(): int
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM users AS u
            INNER JOIN roles AS r ON r.role_id = u.role_id
            WHERE u.is_active = 1
              AND r.is_active = 1
              AND r.role_code = 'ADMIN'
        ";

        $result = $this->fetchOne($sql);

        return (int) ($result['total'] ?? 0);
    }
}
