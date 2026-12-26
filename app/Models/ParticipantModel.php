<?php
declare(strict_types=1);

class ParticipantModel extends Model
{
    /**
     * Return participants with optional search and status filters.
     */
    public function all(array $filters = []): array
    {
        $sql = "
            SELECT
                p.participant_id,
                p.participant_code,
                p.full_name,
                p.full_name_ar,
                p.national_id,
                p.passport_number,
                p.email,
                p.mobile,
                p.gender,
                p.date_of_birth,
                p.is_active,
                p.created_at,
                n.nationality_name,
                n.nationality_name_ar,
                COUNT(pe.enrollment_id) AS enrollment_count
            FROM participants p
            LEFT JOIN nationalities n
                ON n.nationality_id = p.nationality_id
            LEFT JOIN participant_enrollments pe
                ON pe.participant_id = p.participant_id
        ";

        $conditions = [];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = "(
                p.participant_code LIKE :search_code
                OR p.full_name LIKE :search_name
                OR p.full_name_ar LIKE :search_name_ar
                OR p.national_id LIKE :search_national_id
                OR p.passport_number LIKE :search_passport
                OR p.mobile LIKE :search_mobile
                OR p.email LIKE :search_email
            )";

            $search = '%' . trim((string) $filters['search']) . '%';

            $params['search_code'] = $search;
            $params['search_name'] = $search;
            $params['search_name_ar'] = $search;
            $params['search_national_id'] = $search;
            $params['search_passport'] = $search;
            $params['search_mobile'] = $search;
            $params['search_email'] = $search;
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            if ($filters['status'] === 'ACTIVE') {
                $conditions[] = 'p.is_active = 1';
            } elseif ($filters['status'] === 'INACTIVE') {
                $conditions[] = 'p.is_active = 0';
            }
        }

        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= "
            GROUP BY
                p.participant_id,
                p.participant_code,
                p.full_name,
                p.full_name_ar,
                p.national_id,
                p.passport_number,
                p.email,
                p.mobile,
                p.gender,
                p.date_of_birth,
                p.is_active,
                p.created_at,
                n.nationality_name,
                n.nationality_name_ar
            ORDER BY p.participant_id DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Find one participant by ID.
     */
    public function find(int $participantId): ?array
    {
        $sql = "
            SELECT
                p.*,
                n.nationality_name,
                n.nationality_name_ar,
                c.country_name,
                c.country_name_ar
            FROM participants p
            LEFT JOIN nationalities n
                ON n.nationality_id = p.nationality_id
            LEFT JOIN countries c
                ON c.country_id = n.country_id
            WHERE p.participant_id = :participant_id
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'participant_id' => $participantId
        ]);

        $participant = $stmt->fetch(PDO::FETCH_ASSOC);

        return $participant ?: null;
    }


    /**
     * Return active nationalities for participant forms.
     */
    public function activeNationalities(): array
    {
        $sql = "
            SELECT
                n.nationality_id,
                n.nationality_name,
                n.nationality_name_ar,
                c.country_name,
                c.country_name_ar
            FROM nationalities n
            LEFT JOIN countries c
                ON c.country_id = n.country_id
            WHERE n.is_active = 1
            ORDER BY n.nationality_name ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Create a participant and generate a permanent participant code.
     *
     * The participant code is based on the auto-increment participant_id.
     */
    public function create(array $data): int
    {
        $data = $this->validateData($data);

        try {
            $this->db->beginTransaction();

            $sql = "
                INSERT INTO participants (
                    participant_code,
                    full_name,
                    full_name_ar,
                    national_id,
                    passport_number,
                    email,
                    mobile,
                    gender,
                    nationality_id,
                    date_of_birth,
                    notes,
                    is_active
                ) VALUES (
                    NULL,
                    :full_name,
                    :full_name_ar,
                    :national_id,
                    :passport_number,
                    :email,
                    :mobile,
                    :gender,
                    :nationality_id,
                    :date_of_birth,
                    :notes,
                    1
                )
            ";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($data);

            $participantId = (int) $this->db->lastInsertId();

            if ($participantId <= 0) {
                throw new RuntimeException(
                    'Could not generate participant ID.'
                );
            }

            $participantCode = 'P-' . str_pad(
                (string) $participantId,
                6,
                '0',
                STR_PAD_LEFT
            );

            $updateSql = "
                UPDATE participants
                SET participant_code = :participant_code
                WHERE participant_id = :participant_id
            ";

            $updateStmt = $this->db->prepare($updateSql);

            $updateStmt->execute([
                'participant_code' => $participantCode,
                'participant_id' => $participantId
            ]);

            $this->db->commit();

            return $participantId;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }


    /**
     * Update a participant's personal information.
     *
     * Participant code is permanent and cannot be changed here.
     */
    public function update(int $participantId, array $data): bool
    {
        $data = $this->validateData($data);

        $data['participant_id'] = $participantId;

        $sql = "
            UPDATE participants SET
                full_name = :full_name,
                full_name_ar = :full_name_ar,
                national_id = :national_id,
                passport_number = :passport_number,
                email = :email,
                mobile = :mobile,
                gender = :gender,
                nationality_id = :nationality_id,
                date_of_birth = :date_of_birth,
                notes = :notes
            WHERE participant_id = :participant_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }


    /**
     * Deactivate a participant instead of deleting the record.
     */
    public function deactivate(int $participantId): bool
    {
        $sql = "
            UPDATE participants
            SET is_active = 0
            WHERE participant_id = :participant_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'participant_id' => $participantId
        ]);
    }


    /**
     * Reactivate a previously deactivated participant.
     */
    public function activate(int $participantId): bool
    {
        $sql = "
            UPDATE participants
            SET is_active = 1
            WHERE participant_id = :participant_id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'participant_id' => $participantId
        ]);
    }


    /**
     * Validate and normalize participant input.
     */
    private function validateData(array $data): array
    {
        $fullName = trim((string) ($data['full_name'] ?? ''));

        if ($fullName === '') {
            throw new InvalidArgumentException(
                'Participant name is required.'
            );
        }

        $email = trim((string) ($data['email'] ?? ''));

        if (
            $email !== '' &&
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new InvalidArgumentException(
                'Please enter a valid email address.'
            );
        }

        $gender = strtoupper(
            trim((string) ($data['gender'] ?? ''))
        );

        if ($gender === '') {
            $gender = null;
        }

        if (
            $gender !== null &&
            !in_array($gender, ['MALE', 'FEMALE', 'OTHER'], true)
        ) {
            throw new InvalidArgumentException(
                'Please select a valid gender.'
            );
        }

        $dateOfBirth = trim(
            (string) ($data['date_of_birth'] ?? '')
        );

        if ($dateOfBirth !== '') {
            $date = DateTime::createFromFormat(
                'Y-m-d',
                $dateOfBirth
            );

            if (
                !$date ||
                $date->format('Y-m-d') !== $dateOfBirth
            ) {
                throw new InvalidArgumentException(
                    'Please enter a valid date of birth.'
                );
            }
        } else {
            $dateOfBirth = null;
        }

        $nationalityId = $data['nationality_id'] ?? null;

        if (
            $nationalityId === '' ||
            $nationalityId === 0 ||
            $nationalityId === '0'
        ) {
            $nationalityId = null;

        } elseif ($nationalityId !== null) {

            $nationalityId = filter_var(
                $nationalityId,
                FILTER_VALIDATE_INT
            );

            if ($nationalityId === false || $nationalityId <= 0) {
                throw new InvalidArgumentException(
                    'Please select a valid nationality.'
                );
            }
        }

        return [
            'full_name' => $fullName,

            'full_name_ar' => $this->nullableString(
                $data['full_name_ar'] ?? null
            ),

            'national_id' => $this->nullableString(
                $data['national_id'] ?? null
            ),

            'passport_number' => $this->nullableString(
                $data['passport_number'] ?? null
            ),

            'email' => $email !== '' ? $email : null,

            'mobile' => $this->nullableString(
                $data['mobile'] ?? null
            ),

            'gender' => $gender,

            'nationality_id' => $nationalityId,

            'date_of_birth' => $dateOfBirth,

            'notes' => $this->nullableString(
                $data['notes'] ?? null
            )
        ];
    }


    /**
     * Convert empty strings to NULL.
     */
    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
