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
}
