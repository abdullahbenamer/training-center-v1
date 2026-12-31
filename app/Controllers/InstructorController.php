<?php
declare(strict_types=1);

/**
 * Instructor Controller
 *
 * Handles instructor directory and search operations.
 */
final class InstructorController extends Controller
{
    /**
     * Display instructor directory with search and filters.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new InstructorModel();

        // Collect search filters.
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

        // Validate status filter.
        if (
            !in_array(
                $filters['status'],
                ['active', 'inactive', 'all'],
                true
            )
        ) {
            $filters['status'] = 'active';
        }

        // Normalize optional filter IDs.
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

            'specializations' =>
                $model->activeSpecializations(),

            'flash' => Auth::pullFlash(),

            'currentUser' => Auth::user(),
        ]);
    }
}
