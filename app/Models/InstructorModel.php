<?php
declare(strict_types=1);

/**
 * Instructor Model
 *
 * Handles instructor profiles, directory searches,
 * course associations and professional information.
 */
final class InstructorModel extends Model
{
    /**
     * Retrieve instructors with search and filters.
     *
     * Search includes:
     * - Instructor names and contact information
     * - Professional biography
     * - Qualifications
     * - Specializations
     * - Associated courses
     * - Professional experience
     */
    public function all(array $filters = []): array
    {
        $sql = "
            SELECT
                i.*,

                (
                    SELECT COUNT(*)
                    FROM instructor_courses ic
                    WHERE ic.instructor_id = i.instructor_id
                ) AS course_count,

                (
                    SELECT GROUP_CONCAT(
                        DISTINCT tc.course_title
                        ORDER BY tc.course_title
                        SEPARATOR ', '
                    )
                    FROM instructor_courses ic
                    INNER JOIN training_courses tc
                        ON tc.course_id = ic.course_id
                    WHERE ic.instructor_id = i.instructor_id
                ) AS course_titles,

                (
                    SELECT GROUP_CONCAT(
                        DISTINCT iq.qualification
                        ORDER BY iq.qualification
                        SEPARATOR ', '
                    )
                    FROM instructor_qualifications iq
                    WHERE iq.instructor_id = i.instructor_id
                ) AS qualifications,

                (
                    SELECT GROUP_CONCAT(
                        DISTINCT s.specialization_name
                        ORDER BY s.specialization_name
                        SEPARATOR ', '
                    )
                    FROM instructor_specializations ins
                    INNER JOIN specializations s
                        ON s.specialization_id = ins.specialization_id
                    WHERE ins.instructor_id = i.instructor_id
                ) AS specialization_names

            FROM instructors i

            WHERE 1 = 1
        ";

        $params = [];

        // SEARCH
        $search = trim(
            (string) ($filters['search'] ?? '')
        );

        if ($search !== '') {

            $searchValue = '%' . $search . '%';

            $sql .= "
                AND (
                    i.instructor_code LIKE :search_code
                    OR i.full_name LIKE :search_name
                    OR i.full_name_ar LIKE :search_name_ar
                    OR i.email LIKE :search_email
                    OR i.mobile LIKE :search_mobile
                    OR i.telephone LIKE :search_telephone
                    OR i.bio LIKE :search_bio
                    OR i.bio_ar LIKE :search_bio_ar

                    OR EXISTS (
                        SELECT 1
                        FROM instructor_courses ic
                        INNER JOIN training_courses tc
                            ON tc.course_id = ic.course_id
                        WHERE ic.instructor_id = i.instructor_id
                        AND (
                            tc.course_title LIKE :search_course
                            OR tc.course_title_ar LIKE :search_course_ar
                        )
                    )

                    OR EXISTS (
                        SELECT 1
                        FROM instructor_qualifications iq
                        WHERE iq.instructor_id = i.instructor_id
                        AND (
                            iq.qualification LIKE :search_qualification
                            OR iq.major LIKE :search_major
                            OR iq.institution LIKE :search_institution
                        )
                    )

                    OR EXISTS (
                        SELECT 1
                        FROM instructor_specializations ins
                        INNER JOIN specializations s
                            ON s.specialization_id = ins.specialization_id
                        WHERE ins.instructor_id = i.instructor_id
                        AND (
                            s.specialization_name LIKE :search_specialization
                            OR s.specialization_name_ar LIKE :search_specialization_ar
                        )
                    )

                    OR EXISTS (
                        SELECT 1
                        FROM instructor_experience ie
                        WHERE ie.instructor_id = i.instructor_id
                        AND (
                            ie.organization_name LIKE :search_organization
                            OR ie.position LIKE :search_position
                            OR ie.description LIKE :search_experience
                        )
                    )
                )
            ";

            $params['search_code'] = $searchValue;
            $params['search_name'] = $searchValue;
            $params['search_name_ar'] = $searchValue;
            $params['search_email'] = $searchValue;
            $params['search_mobile'] = $searchValue;
            $params['search_telephone'] = $searchValue;
            $params['search_bio'] = $searchValue;
            $params['search_bio_ar'] = $searchValue;

            $params['search_course'] = $searchValue;
            $params['search_course_ar'] = $searchValue;

            $params['search_qualification'] = $searchValue;
            $params['search_major'] = $searchValue;
            $params['search_institution'] = $searchValue;

            $params['search_specialization'] = $searchValue;
            $params['search_specialization_ar'] = $searchValue;

            $params['search_organization'] = $searchValue;
            $params['search_position'] = $searchValue;
            $params['search_experience'] = $searchValue;
        }

        // STATUS FILTER
        $status = $filters['status'] ?? '';

        if ($status === 'active') {
            $sql .= " AND i.is_active = 1";
        } elseif ($status === 'inactive') {
            $sql .= " AND i.is_active = 0";
        }

        // COURSE FILTER
        if (!empty($filters['course_id'])) {

            $sql .= "
                AND EXISTS (
                    SELECT 1
                    FROM instructor_courses ic
                    WHERE ic.instructor_id = i.instructor_id
                    AND ic.course_id = :course_id
                )
            ";

            $params['course_id'] = (int) $filters['course_id'];
        }

        // SPECIALIZATION FILTER
        if (!empty($filters['specialization_id'])) {

            $sql .= "
                AND EXISTS (
                    SELECT 1
                    FROM instructor_specializations ins
                    WHERE ins.instructor_id = i.instructor_id
                    AND ins.specialization_id = :specialization_id
                )
            ";

            $params['specialization_id'] =
                (int) $filters['specialization_id'];
        }

        $sql .= "
            ORDER BY
                i.full_name ASC,
                i.instructor_id DESC
        ";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Find one instructor by ID.
     */
    public function find(int $instructorId): ?array
    {
        if ($instructorId <= 0) {
            return null;
        }

        return $this->fetchOne("
            SELECT
                i.*,

                n.nationality_name,
                n.nationality_name_ar,

                c.country_name,
                c.country_name_ar,

                (
                    SELECT GROUP_CONCAT(
                        DISTINCT tc.course_title
                        ORDER BY tc.course_title
                        SEPARATOR ', '
                    )
                    FROM instructor_courses ic
                    INNER JOIN training_courses tc
                        ON tc.course_id = ic.course_id
                    WHERE ic.instructor_id = i.instructor_id
                ) AS course_titles

            FROM instructors i

            LEFT JOIN nationalities n
                ON n.nationality_id = i.nationality_id

            LEFT JOIN countries c
                ON c.country_id = i.country_id

            WHERE i.instructor_id = :instructor_id

            LIMIT 1
        ", [
            'instructor_id' => $instructorId
        ]);
    }

    /**
     * Retrieve active courses for course association.
     */
    public function activeCourses(): array
    {
        return $this->fetchAll("
            SELECT
                course_id,
                course_title,
                course_title_ar

            FROM training_courses

            WHERE is_active = 1

            ORDER BY course_title ASC
        ");
    }

    /**
     * Retrieve active specializations.
     */
    public function activeSpecializations(): array
    {
        return $this->fetchAll("
            SELECT
                specialization_id,
                specialization_name,
                specialization_name_ar

            FROM specializations

            WHERE is_active = 1

            ORDER BY specialization_name ASC
        ");
    }

    /**
 * Retrieve active nationalities.
 */
public function activeNationalities(): array
{
    return $this->fetchAll("
        SELECT
            nationality_id,
            nationality_name,
            nationality_name_ar,
            country_id
        FROM nationalities
        WHERE is_active = 1
        ORDER BY nationality_name ASC
    ");
}

/**
 * Retrieve active countries.
 */
public function activeCountries(): array
{
    return $this->fetchAll("
        SELECT
            country_id,
            country_name,
            country_name_ar,
            country_code,
            phone_code
        FROM countries
        WHERE is_active = 1
        ORDER BY country_name ASC
    ");
}

/**
 * Retrieve course IDs associated with an instructor.
 */
public function instructorCourseIds(int $instructorId): array
{
    return array_map(
        'intval',
        array_column(
            $this->fetchAll("
                SELECT course_id
                FROM instructor_courses
                WHERE instructor_id = :instructor_id
            ", [
                'instructor_id' => $instructorId
            ]),
            'course_id'
        )
    );
}

/**
 * Retrieve specialization IDs associated with an instructor.
 */
public function instructorSpecializationIds(
    int $instructorId
): array {
    return array_map(
        'intval',
        array_column(
            $this->fetchAll("
                SELECT specialization_id
                FROM instructor_specializations
                WHERE instructor_id = :instructor_id
            ", [
                'instructor_id' => $instructorId
            ]),
            'specialization_id'
        )
    );
}

/**
 * Validate instructor personal information.
 */
private function validateInstructorData(array $data): array
{
    $fullName = trim(
        (string) ($data['full_name'] ?? '')
    );

    $fullNameAr = trim(
        (string) ($data['full_name_ar'] ?? '')
    );

    if ($fullName === '' && $fullNameAr === '') {
        throw new InvalidArgumentException(
            'At least one instructor name is required.'
        );
    }

    $email = trim(
        (string) ($data['email'] ?? '')
    );

    if (
        $email !== '' &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        throw new InvalidArgumentException(
            'Invalid email address.'
        );
    }

    $nationalityId = $data['nationality_id'] ?? null;
    $countryId = $data['country_id'] ?? null;

    return [
        'full_name' => $fullName !== '' ? $fullName : null,
        'full_name_ar' => $fullNameAr !== '' ? $fullNameAr : null,
        'email' => $email !== '' ? $email : null,

        'mobile' => $this->nullableInstructorValue(
            $data['mobile'] ?? null
        ),

        'telephone' => $this->nullableInstructorValue(
            $data['telephone'] ?? null
        ),

        'nationality_id' => $nationalityId !== ''
            && $nationalityId !== null
                ? (int) $nationalityId
                : null,

        'city' => $this->nullableInstructorValue(
            $data['city'] ?? null
        ),

        'country_id' => $countryId !== ''
            && $countryId !== null
                ? (int) $countryId
                : null,

        'address' => $this->nullableInstructorValue(
            $data['address'] ?? null
        ),

        'bio' => $this->nullableInstructorValue(
            $data['bio'] ?? null
        ),

        'bio_ar' => $this->nullableInstructorValue(
            $data['bio_ar'] ?? null
        ),

        'notes' => $this->nullableInstructorValue(
            $data['notes'] ?? null
        ),
    ];
}

/**
 * Convert empty values to NULL.
 */
private function nullableInstructorValue(mixed $value): ?string
{
    $value = trim((string) ($value ?? ''));

    return $value === '' ? null : $value;
}

/**
 * Create an instructor profile.
 */
public function create(array $data): int
{
    $data = $this->validateInstructorData($data);

    return $this->transaction(function (PDO $db) use ($data): int {

        $stmt = $db->prepare("
            INSERT INTO instructors (
                full_name,
                full_name_ar,
                email,
                mobile,
                telephone,
                nationality_id,
                city,
                country_id,
                address,
                bio,
                bio_ar,
                notes,
                is_active
            ) VALUES (
                :full_name,
                :full_name_ar,
                :email,
                :mobile,
                :telephone,
                :nationality_id,
                :city,
                :country_id,
                :address,
                :bio,
                :bio_ar,
                :notes,
                1
            )
        ");

        $stmt->execute($data);

        return (int) $db->lastInsertId();
    });
}

/**
 * Update instructor personal information.
 */
public function update(int $instructorId, array $data): void
{
    if ($instructorId <= 0) {
        throw new InvalidArgumentException(
            'Invalid instructor ID.'
        );
    }

    $data = $this->validateInstructorData($data);

    $data['instructor_id'] = $instructorId;

    $stmt = $this->db->prepare("
        UPDATE instructors SET
            full_name = :full_name,
            full_name_ar = :full_name_ar,
            email = :email,
            mobile = :mobile,
            telephone = :telephone,
            nationality_id = :nationality_id,
            city = :city,
            country_id = :country_id,
            address = :address,
            bio = :bio,
            bio_ar = :bio_ar,
            notes = :notes
        WHERE instructor_id = :instructor_id
    ");

    $stmt->execute($data);

    if (
        $stmt->rowCount() === 0 &&
        !$this->find($instructorId)
    ) {
        throw new RuntimeException(
            'Instructor not found.'
        );
    }
}

/**
 * Validate selected course IDs.
 */
private function validateCourseIds(array $courseIds): array
{
    $courseIds = array_values(array_unique(
        array_filter(
            array_map('intval', $courseIds),
            static fn($id) => $id > 0
        )
    ));

    if (empty($courseIds)) {
        return [];
    }

    $placeholders = implode(
        ',',
        array_fill(0, count($courseIds), '?')
    );

    $stmt = $this->db->prepare("
        SELECT course_id
        FROM training_courses
        WHERE is_active = 1
        AND course_id IN ($placeholders)
    ");

    $stmt->execute($courseIds);

    $validIds = array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );

    if (count($validIds) !== count($courseIds)) {
        throw new InvalidArgumentException(
            'One or more selected courses are invalid or inactive.'
        );
    }

    return $validIds;
}

/**
 * Validate selected specialization IDs.
 */
private function validateSpecializationIds(
    array $specializationIds
): array {
    $specializationIds = array_values(array_unique(
        array_filter(
            array_map('intval', $specializationIds),
            static fn($id) => $id > 0
        )
    ));

    if (empty($specializationIds)) {
        return [];
    }

    $placeholders = implode(
        ',',
        array_fill(0, count($specializationIds), '?')
    );

    $stmt = $this->db->prepare("
        SELECT specialization_id
        FROM specializations
        WHERE is_active = 1
        AND specialization_id IN ($placeholders)
    ");

    $stmt->execute($specializationIds);

    $validIds = array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );

    if (count($validIds) !== count($specializationIds)) {
        throw new InvalidArgumentException(
            'One or more selected specializations are invalid or inactive.'
        );
    }

    return $validIds;
}

/**
 * Synchronize instructor courses and specializations.
 *
 * Existing associations not included in the submitted
 * selections will be removed.
 */
private function saveAssociations(
    PDO $db,
    int $instructorId,
    array $courseIds,
    array $specializationIds
): void {

    // Remove existing course associations.
    $stmt = $db->prepare("
        DELETE FROM instructor_courses
        WHERE instructor_id = :instructor_id
    ");

    $stmt->execute([
        'instructor_id' => $instructorId
    ]);

    // Insert selected courses.
    if (!empty($courseIds)) {

        $stmt = $db->prepare("
            INSERT INTO instructor_courses (
                instructor_id,
                course_id
            ) VALUES (
                :instructor_id,
                :course_id
            )
        ");

        foreach ($courseIds as $courseId) {
            $stmt->execute([
                'instructor_id' => $instructorId,
                'course_id' => $courseId
            ]);
        }
    }

    // Remove existing specialization associations.
    $stmt = $db->prepare("
        DELETE FROM instructor_specializations
        WHERE instructor_id = :instructor_id
    ");

    $stmt->execute([
        'instructor_id' => $instructorId
    ]);

    // Insert selected specializations.
    if (!empty($specializationIds)) {

        $stmt = $db->prepare("
            INSERT INTO instructor_specializations (
                instructor_id,
                specialization_id
            ) VALUES (
                :instructor_id,
                :specialization_id
            )
        ");

        foreach ($specializationIds as $specializationId) {
            $stmt->execute([
                'instructor_id' => $instructorId,
                'specialization_id' => $specializationId
            ]);
        }
    }
}

/**
 * Create instructor and save course/specialization associations.
 */
public function createWithAssociations(
    array $data,
    array $courseIds,
    array $specializationIds
): int {

    $data = $this->validateInstructorData($data);

    $courseIds = $this->validateCourseIds($courseIds);

    $specializationIds =
        $this->validateSpecializationIds($specializationIds);

    return $this->transaction(function (PDO $db) use (
        $data,
        $courseIds,
        $specializationIds
    ): int {

        $stmt = $db->prepare("
            INSERT INTO instructors (
                full_name,
                full_name_ar,
                email,
                mobile,
                telephone,
                nationality_id,
                city,
                country_id,
                address,
                bio,
                bio_ar,
                notes,
                is_active
            ) VALUES (
                :full_name,
                :full_name_ar,
                :email,
                :mobile,
                :telephone,
                :nationality_id,
                :city,
                :country_id,
                :address,
                :bio,
                :bio_ar,
                :notes,
                1
            )
        ");

        $stmt->execute($data);

        $instructorId = (int) $db->lastInsertId();

        $this->saveAssociations(
            $db,
            $instructorId,
            $courseIds,
            $specializationIds
        );

        return $instructorId;
    });
}


/**
 * Update instructor and synchronize associations.
 */
public function updateWithAssociations(
    int $instructorId,
    array $data,
    array $courseIds,
    array $specializationIds
): void {

    $courseIds = $this->validateCourseIds($courseIds);

    $specializationIds =
        $this->validateSpecializationIds($specializationIds);

    $this->transaction(function (PDO $db) use (
        $instructorId,
        $data,
        $courseIds,
        $specializationIds
    ): void {

        $this->update($instructorId, $data);

        $this->saveAssociations(
            $db,
            $instructorId,
            $courseIds,
            $specializationIds
        );
    });
}

/**
 * Retrieve instructor specializations.
 */
public function instructorSpecializations(
    int $instructorId
): array {
    return $this->fetchAll("
        SELECT
            s.specialization_id,
            s.specialization_name,
            s.specialization_name_ar
        FROM instructor_specializations ins
        INNER JOIN specializations s
            ON s.specialization_id = ins.specialization_id
        WHERE ins.instructor_id = :instructor_id
        ORDER BY s.specialization_name ASC
    ", [
        'instructor_id' => $instructorId
    ]);
}

/**
 * Retrieve courses associated with an instructor.
 * Returns both English and Arabic course titles.
 */
public function instructorCourses(int $instructorId): array
{
    return $this->fetchAll("
        SELECT
            tc.course_id,
            tc.course_title,
            tc.course_title_ar
        FROM instructor_courses ic
        INNER JOIN training_courses tc
            ON tc.course_id = ic.course_id
        WHERE ic.instructor_id = :instructor_id
        ORDER BY tc.course_title ASC
    ", [
        'instructor_id' => $instructorId
    ]);
}


/**
 * Retrieve all qualifications belonging to an instructor.
 */
public function qualifications(int $instructorId): array
{
    return $this->fetchAll("
        SELECT
            iq.*,
            c.country_name,
            c.country_name_ar
        FROM instructor_qualifications iq
        LEFT JOIN countries c
            ON c.country_id = iq.country_id
        WHERE iq.instructor_id = :instructor_id
        ORDER BY
            iq.graduation_year DESC,
            iq.instructor_qualification_id DESC
    ", [
        'instructor_id' => $instructorId
    ]);
}

/**
 * Validate qualification information.
 */
private function validateQualificationData(array $data): array
{
    $qualification = trim(
        (string) ($data['qualification'] ?? '')
    );

    if ($qualification === '') {
        throw new InvalidArgumentException(
            'Qualification is required.'
        );
    }

    $graduationYear = trim(
        (string) ($data['graduation_year'] ?? '')
    );

    if (
        $graduationYear !== '' &&
        (
            !preg_match('/^\d{4}$/', $graduationYear) ||
            (int) $graduationYear < 1900 ||
            (int) $graduationYear > (int) date('Y') + 10
        )
    ) {
        throw new InvalidArgumentException(
            'Invalid graduation year.'
        );
    }

    $countryId = $data['country_id'] ?? '';

    return [
        'qualification' => $qualification,

        'major' => $this->nullableInstructorValue(
            $data['major'] ?? null
        ),

        'institution' => $this->nullableInstructorValue(
            $data['institution'] ?? null
        ),

        'country_id' => $countryId !== ''
            ? (int) $countryId
            : null,

        'graduation_year' => $graduationYear !== ''
            ? (int) $graduationYear
            : null,

        'notes' => $this->nullableInstructorValue(
            $data['notes'] ?? null
        ),
    ];
}

/**
 * Add a qualification to an instructor.
 */
public function addQualification(
    int $instructorId,
    array $data
): int {
    if (!$this->find($instructorId)) {
        throw new RuntimeException(
            'Instructor not found.'
        );
    }

    $data = $this->validateQualificationData($data);

    $stmt = $this->db->prepare("
        INSERT INTO instructor_qualifications (
            instructor_id,
            qualification,
            major,
            institution,
            country_id,
            graduation_year,
            notes
        ) VALUES (
            :instructor_id,
            :qualification,
            :major,
            :institution,
            :country_id,
            :graduation_year,
            :notes
        )
    ");

    $stmt->execute([
        'instructor_id' => $instructorId,
        ...$data
    ]);

    return (int) $this->db->lastInsertId();
}

/**
 * Update an existing instructor qualification.
 */
public function updateQualification(
    int $instructorId,
    int $qualificationId,
    array $data
): void {
    if ($instructorId <= 0 || $qualificationId <= 0) {
        throw new InvalidArgumentException(
            'Invalid qualification information.'
        );
    }

    $data = $this->validateQualificationData($data);

    $stmt = $this->db->prepare("
        UPDATE instructor_qualifications SET
            qualification = :qualification,
            major = :major,
            institution = :institution,
            country_id = :country_id,
            graduation_year = :graduation_year,
            notes = :notes
        WHERE instructor_qualification_id = :qualification_id
          AND instructor_id = :instructor_id
    ");

    $stmt->execute([
        'qualification' => $data['qualification'],
        'major' => $data['major'],
        'institution' => $data['institution'],
        'country_id' => $data['country_id'],
        'graduation_year' => $data['graduation_year'],
        'notes' => $data['notes'],
        'qualification_id' => $qualificationId,
        'instructor_id' => $instructorId,
    ]);

    if (
        $stmt->rowCount() === 0 &&
        !$this->fetchOne("
            SELECT instructor_qualification_id
            FROM instructor_qualifications
            WHERE instructor_qualification_id = :qualification_id
              AND instructor_id = :instructor_id
        ", [
            'qualification_id' => $qualificationId,
            'instructor_id' => $instructorId,
        ])
    ) {
        throw new RuntimeException(
            'Qualification not found.'
        );
    }
}

/**
 * Delete an instructor qualification.
 */
public function deleteQualification(
    int $instructorId,
    int $qualificationId
): void {
    if ($instructorId <= 0 || $qualificationId <= 0) {
        throw new InvalidArgumentException(
            'Invalid qualification information.'
        );
    }

    $stmt = $this->db->prepare("
        DELETE FROM instructor_qualifications
        WHERE instructor_qualification_id = :qualification_id
          AND instructor_id = :instructor_id
    ");

    $stmt->execute([
        'qualification_id' => $qualificationId,
        'instructor_id' => $instructorId,
    ]);

    if ($stmt->rowCount() === 0) {
        throw new RuntimeException(
            'Qualification not found.'
        );
    }
}

/**
 * Retrieve professional experience records for an instructor.
 */
public function experience(int $instructorId): array
{
    return $this->fetchAll("
        SELECT *
        FROM instructor_experience
        WHERE instructor_id = :instructor_id
        ORDER BY
            is_current DESC,
            start_date DESC,
            experience_id DESC
    ", [
        'instructor_id' => $instructorId
    ]);
}


/**
 * Validate professional experience information.
 */
private function validateExperienceData(array $data): array
{
    $organizationName = trim(
        (string) ($data['organization_name'] ?? '')
    );

    if ($organizationName === '') {
        throw new InvalidArgumentException(
            'Organization name is required.'
        );
    }

    $position = trim(
        (string) ($data['position'] ?? '')
    );

    $startDate = trim(
        (string) ($data['start_date'] ?? '')
    );

    $endDate = trim(
        (string) ($data['end_date'] ?? '')
    );

    $isCurrent = !empty($data['is_current']) ? 1 : 0;

    if ($startDate !== '') {
        $date = DateTime::createFromFormat('!Y-m-d', $startDate);

        if (!$date || $date->format('Y-m-d') !== $startDate) {
            throw new InvalidArgumentException(
                'Invalid experience start date.'
            );
        }
    }

    if ($isCurrent === 1) {
        $endDate = '';
    }

    if ($endDate !== '') {
        $date = DateTime::createFromFormat('!Y-m-d', $endDate);

        if (!$date || $date->format('Y-m-d') !== $endDate) {
            throw new InvalidArgumentException(
                'Invalid experience end date.'
            );
        }
    }

    if (
        $startDate !== '' &&
        $endDate !== '' &&
        $endDate < $startDate
    ) {
        throw new InvalidArgumentException(
            'Experience end date cannot be earlier than start date.'
        );
    }

    return [
        'organization_name' => $organizationName,
        'position' => $position !== '' ? $position : null,
        'start_date' => $startDate !== '' ? $startDate : null,
        'end_date' => $endDate !== '' ? $endDate : null,
        'is_current' => $isCurrent,
        'description' => $this->nullableInstructorValue(
            $data['description'] ?? null
        ),
    ];
}

/**
 * Add professional experience to an instructor.
 */
public function addExperience(
    int $instructorId,
    array $data
): int {
    if (!$this->find($instructorId)) {
        throw new RuntimeException(
            'Instructor not found.'
        );
    }

    $data = $this->validateExperienceData($data);

    $stmt = $this->db->prepare("
        INSERT INTO instructor_experience (
            instructor_id,
            organization_name,
            position,
            start_date,
            end_date,
            is_current,
            description
        ) VALUES (
            :instructor_id,
            :organization_name,
            :position,
            :start_date,
            :end_date,
            :is_current,
            :description
        )
    ");

    $stmt->execute([
        'instructor_id' => $instructorId,
        ...$data
    ]);

    return (int) $this->db->lastInsertId();
}

/**
 * Update an instructor experience record.
 */
public function updateExperience(
    int $instructorId,
    int $experienceId,
    array $data
): void {
    if ($instructorId <= 0 || $experienceId <= 0) {
        throw new InvalidArgumentException(
            'Invalid experience information.'
        );
    }

    $data = $this->validateExperienceData($data);

    $stmt = $this->db->prepare("
        UPDATE instructor_experience SET
            organization_name = :organization_name,
            position = :position,
            start_date = :start_date,
            end_date = :end_date,
            is_current = :is_current,
            description = :description
        WHERE experience_id = :experience_id
          AND instructor_id = :instructor_id
    ");

    $stmt->execute([
        'organization_name' => $data['organization_name'],
        'position' => $data['position'],
        'start_date' => $data['start_date'],
        'end_date' => $data['end_date'],
        'is_current' => $data['is_current'],
        'description' => $data['description'],
        'experience_id' => $experienceId,
        'instructor_id' => $instructorId,
    ]);

    if (
        $stmt->rowCount() === 0 &&
        !$this->fetchOne("
            SELECT experience_id
            FROM instructor_experience
            WHERE experience_id = :experience_id
              AND instructor_id = :instructor_id
        ", [
            'experience_id' => $experienceId,
            'instructor_id' => $instructorId,
        ])
    ) {
        throw new RuntimeException(
            'Experience record not found.'
        );
    }
}

/**
 * Delete an instructor experience record.
 */
public function deleteExperience(
    int $instructorId,
    int $experienceId
): void {
    if ($instructorId <= 0 || $experienceId <= 0) {
        throw new InvalidArgumentException(
            'Invalid experience information.'
        );
    }

    $stmt = $this->db->prepare("
        DELETE FROM instructor_experience
        WHERE experience_id = :experience_id
          AND instructor_id = :instructor_id
    ");

    $stmt->execute([
        'experience_id' => $experienceId,
        'instructor_id' => $instructorId,
    ]);

    if ($stmt->rowCount() === 0) {
        throw new RuntimeException(
            'Experience record not found.'
        );
    }
}

/**
 * Retrieve instructor unavailability periods.
 */
public function unavailability(int $instructorId): array
{
    if ($instructorId <= 0) {
        return [];
    }

    return $this->fetchAll("
        SELECT *
        FROM instructor_unavailability
        WHERE instructor_id = :instructor_id
        ORDER BY start_date DESC, unavailability_id DESC
    ", [
        'instructor_id' => $instructorId
    ]);
}

/**
 * Add an instructor unavailability period.
 */
public function addUnavailability(
    int $instructorId,
    array $data,
    ?int $createdBy = null
): int {

    if ($instructorId <= 0 || !$this->find($instructorId)) {
        throw new RuntimeException('Instructor not found.');
    }

    $startDate = trim((string) ($data['start_date'] ?? ''));
    $endDate = trim((string) ($data['end_date'] ?? ''));

    $reason = trim((string) ($data['reason'] ?? ''));
    $notes = trim((string) ($data['notes'] ?? ''));

    $start = DateTime::createFromFormat('!Y-m-d', $startDate);
    $end = DateTime::createFromFormat('!Y-m-d', $endDate);

    if (!$start || $start->format('Y-m-d') !== $startDate) {
        throw new InvalidArgumentException('Invalid start date.');
    }

    if (!$end || $end->format('Y-m-d') !== $endDate) {
        throw new InvalidArgumentException('Invalid end date.');
    }

    if ($endDate < $startDate) {
        throw new InvalidArgumentException(
            'End date cannot be earlier than start date.'
        );
    }

    if (strlen($reason) > 255) {
        throw new InvalidArgumentException(
            'Reason cannot exceed 255 characters.'
        );
    }

    $stmt = $this->db->prepare("
        INSERT INTO instructor_unavailability (
            instructor_id,
            start_date,
            end_date,
            reason,
            notes,
            created_by
        ) VALUES (
            :instructor_id,
            :start_date,
            :end_date,
            :reason,
            :notes,
            :created_by
        )
    ");

    $stmt->execute([
        'instructor_id' => $instructorId,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'reason' => $reason !== '' ? $reason : null,
        'notes' => $notes !== '' ? $notes : null,
        'created_by' => $createdBy
    ]);

    return (int) $this->db->lastInsertId();
}

/**
 * Delete an instructor unavailability period.
 */
public function deleteUnavailability(
    int $instructorId,
    int $unavailabilityId
): void {

    if ($instructorId <= 0 || $unavailabilityId <= 0) {
        throw new InvalidArgumentException(
            'Invalid unavailability record.'
        );
    }

    $stmt = $this->db->prepare("
        DELETE FROM instructor_unavailability
        WHERE unavailability_id = :unavailability_id
          AND instructor_id = :instructor_id
    ");

    $stmt->execute([
        'unavailability_id' => $unavailabilityId,
        'instructor_id' => $instructorId
    ]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException(
            'Unavailability record not found.'
        );
    }
}
}
