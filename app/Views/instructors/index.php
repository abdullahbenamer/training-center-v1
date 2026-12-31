<?php
declare(strict_types=1);

/**
 * Instructor Directory
 */

$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';

$baseUrl = rtrim(BASE_URL, '/');

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$search = (string) ($filters['search'] ?? '');
$status = (string) ($filters['status'] ?? 'active');

$selectedCourse = (int) ($filters['course_id'] ?? 0);

$selectedSpecialization = (int) (
    $filters['specialization_id'] ?? 0
);

$totalInstructors = count($instructors);

?>

<div class="container-fluid py-3"
     dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between
                align-items-center mb-4 gap-3">

        <div>

            <h3 class="fw-bold mb-1">

                <?= $isArabic
                    ? 'دليل المدربين والمحاضرين'
                    : 'Instructor Directory' ?>

            </h3>

            <div class="text-muted small">

                <?= $isArabic
                    ? 'البحث وإدارة بيانات المدربين والمحاضرين'
                    : 'Search and manage instructor profiles' ?>

            </div>

        </div>

        <a href="<?= $baseUrl ?>/instructors/create"
           class="btn btn-primary">

            <?= $isArabic
                ? '+ إضافة مدرب'
                : '+ Add Instructor' ?>

        </a>

    </div>


    <!-- SEARCH AND FILTERS -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                  action="<?= $baseUrl ?>/instructors">

                <div class="row g-3">

                    <!-- SEARCH -->
                    <div class="col-lg-6">

                        <label class="form-label fw-semibold">

                            <?= $isArabic
                                ? 'البحث'
                                : 'Search' ?>

                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="<?= $e($search) ?>"
                            placeholder="<?= $isArabic
                                ? 'الاسم أو الدورة أو المؤهل أو التخصص...'
                                : 'Name, course, qualification or specialization...' ?>"
                        >

                    </div>


                    <!-- COURSE -->
                    <div class="col-md-4 col-lg-2">

                        <label class="form-label fw-semibold">

                            <?= $isArabic
                                ? 'الدورة التدريبية'
                                : 'Course' ?>

                        </label>

                        <select name="course_id"
                                class="form-select">

                            <option value="0">

                                <?= $isArabic
                                    ? 'جميع الدورات'
                                    : 'All Courses' ?>

                            </option>

                            <?php foreach ($courses as $course): ?>

                                <option
                                    value="<?= (int) $course['course_id'] ?>"
                                    <?= $selectedCourse === (int) $course['course_id']
                                        ? 'selected'
                                        : '' ?>
                                >

                                    <?= $e(
                                        $isArabic &&
                                        !empty($course['course_title_ar'])
                                            ? $course['course_title_ar']
                                            : $course['course_title']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- SPECIALIZATION -->
                    <div class="col-md-4 col-lg-2">

                        <label class="form-label fw-semibold">

                            <?= $isArabic
                                ? 'التخصص'
                                : 'Specialization' ?>

                        </label>

                        <select name="specialization_id"
                                class="form-select">

                            <option value="0">

                                <?= $isArabic
                                    ? 'جميع التخصصات'
                                    : 'All Specializations' ?>

                            </option>

                            <?php foreach ($specializations as $specialization): ?>

                                <option
                                    value="<?= (int) $specialization['specialization_id'] ?>"
                                    <?= $selectedSpecialization === (int) $specialization['specialization_id']
                                        ? 'selected'
                                        : '' ?>
                                >

                                    <?= $e(
                                        $isArabic &&
                                        !empty($specialization['specialization_name_ar'])
                                            ? $specialization['specialization_name_ar']
                                            : $specialization['specialization_name']
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- STATUS -->
                    <div class="col-md-4 col-lg-2">

                        <label class="form-label fw-semibold">

                            <?= $isArabic
                                ? 'الحالة'
                                : 'Status' ?>

                        </label>

                        <select name="status"
                                class="form-select">

                            <option value="active"
                                <?= $status === 'active' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'نشط' : 'Active' ?>

                            </option>

                            <option value="inactive"
                                <?= $status === 'inactive' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'غير نشط' : 'Inactive' ?>

                            </option>

                            <option value="all"
                                <?= $status === 'all' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'الكل' : 'All' ?>

                            </option>

                        </select>

                    </div>


                    <!-- BUTTONS -->
                    <div class="col-12 d-flex gap-2">

                        <button type="submit"
                                class="btn btn-primary">

                            <?= $isArabic
                                ? 'بحث'
                                : 'Search' ?>

                        </button>

                        <a href="<?= $baseUrl ?>/instructors"
                           class="btn btn-outline-secondary">

                            <?= $isArabic
                                ? 'إعادة تعيين'
                                : 'Reset' ?>

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- RESULTS HEADER -->
    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <h5 class="fw-bold mb-0">

            <?= $isArabic
                ? 'نتائج البحث'
                : 'Search Results' ?>

        </h5>

        <span class="badge bg-primary">

            <?= $totalInstructors ?>

            <?= $isArabic
                ? 'مدرب'
                : 'Instructors' ?>

        </span>

    </div>


    <!-- INSTRUCTOR CARDS -->
    <?php if (empty($instructors)): ?>

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center py-5">

                <h5 class="text-muted">

                    <?= $isArabic
                        ? 'لم يتم العثور على مدربين.'
                        : 'No instructors found.' ?>

                </h5>

                <p class="text-muted mb-0">

                    <?= $isArabic
                        ? 'جرّب تغيير كلمات البحث أو عوامل التصفية.'
                        : 'Try changing your search terms or filters.' ?>

                </p>

            </div>

        </div>

    <?php else: ?>

        <div class="row g-3">

            <?php foreach ($instructors as $instructor): ?>

                <?php

                $instructorId = (int) $instructor['instructor_id'];

                $fullName = $isArabic
                    ? (
                        $instructor['full_name_ar']
                        ?: $instructor['full_name']
                    )
                    : (
                        $instructor['full_name']
                        ?: $instructor['full_name_ar']
                    );

                $isActive = (int) $instructor['is_active'] === 1;

                $courseCount = (int) (
                    $instructor['course_count'] ?? 0
                );

                $courseTitles = array_filter(
                    array_map(
                        'trim',
                        explode(
                            ',',
                            (string) ($instructor['course_titles'] ?? '')
                        )
                    )
                );

                ?>

                <div class="col-12 col-md-6 col-xl-4">

                    <div class="card h-100 border-0 shadow-sm">

                        <div class="card-body">

                            <div class="d-flex gap-3">

                                <!-- PLACEHOLDER PHOTO -->
                                <div
                                    class="rounded border bg-light
                                           d-flex align-items-center
                                           justify-content-center flex-shrink-0"
                                    style="width:75px;height:85px;"
                                >

                                    <svg
                                        width="42"
                                        height="50"
                                        viewBox="0 0 64 64"
                                        fill="none"
                                        stroke="#94a3b8"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                    >

                                        <circle cx="32" cy="20" r="12"/>

                                        <path d="M10 58C10 45 19 37 32 37S54 45 54 58"/>

                                    </svg>

                                </div>


                                <!-- BASIC INFORMATION -->
                                <div class="flex-grow-1 min-w-0">

                                    <h6 class="fw-bold mb-1">

                                        <?= $e($fullName) ?>

                                    </h6>

                                    <div class="text-muted small mb-2">

                                        <?= $e(
                                            $instructor['instructor_code']
                                        ) ?>

                                    </div>

                                    <?php if (!empty($instructor['email'])): ?>

                                        <div class="small text-muted">

                                            <?= $e($instructor['email']) ?>

                                        </div>

                                    <?php endif; ?>

                                    <?php if (!empty($instructor['mobile'])): ?>

                                        <div class="small text-muted">

                                            <?= $e($instructor['mobile']) ?>

                                        </div>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <hr class="my-3">


                            <!-- COURSES -->
                            <div class="mb-3">

                                <div class="small fw-semibold mb-2">

                                    <?= $isArabic
                                        ? 'الدورات التي يقدمها'
                                        : 'Courses Provided' ?>

                                    <span class="text-muted">

                                        (<?= $courseCount ?>)

                                    </span>

                                </div>

                                <?php if (!empty($courseTitles)): ?>

                                    <div class="d-flex flex-wrap gap-1">

                                        <?php foreach (
                                            array_slice($courseTitles, 0, 5)
                                            as $courseTitle
                                        ): ?>

                                            <span class="badge bg-light text-dark border">

                                                <?= $e($courseTitle) ?>

                                            </span>

                                        <?php endforeach; ?>

                                        <?php if ($courseCount > 5): ?>

                                            <span class="badge bg-secondary">

                                                +<?= $courseCount - 5 ?>

                                            </span>

                                        <?php endif; ?>

                                    </div>

                                <?php else: ?>

                                    <span class="text-muted small">

                                        <?= $isArabic
                                            ? 'لم يتم تحديد دورات بعد'
                                            : 'No courses assigned yet' ?>

                                    </span>

                                <?php endif; ?>

                            </div>


                            <!-- QUALIFICATION -->
                            <?php if (!empty($instructor['qualifications'])): ?>

                                <div class="small text-muted mb-3">

                                    <strong>
                                        <?= $isArabic
                                            ? 'المؤهلات:'
                                            : 'Qualifications:' ?>
                                    </strong>

                                    <?= $e($instructor['qualifications']) ?>

                                </div>

                            <?php endif; ?>


                            <!-- FOOTER -->
                            <div class="d-flex justify-content-between
                                        align-items-center">

                                <?php if ($isActive): ?>

                                    <span class="badge bg-success">

                                        <?= $isArabic ? 'نشط' : 'Active' ?>

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">

                                        <?= $isArabic ? 'غير نشط' : 'Inactive' ?>

                                    </span>

                                <?php endif; ?>


                                <a
                                    href="<?= $baseUrl ?>/instructors/<?= $instructorId ?>"
                                    class="btn btn-sm btn-outline-primary"
                                >

                                    <?= $isArabic
                                        ? 'عرض الملف'
                                        : 'View Profile' ?>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>
