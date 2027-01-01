<?php

declare(strict_types=1);

/**
 * Instructor Profile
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

$instructorId = (int) ($instructor['instructor_id'] ?? 0);

$fullName = $isArabic
    ? (
        $instructor['full_name_ar']
        ?: $instructor['full_name']
    )
    : (
        $instructor['full_name']
        ?: $instructor['full_name_ar']
    );

$isActive = (int) ($instructor['is_active'] ?? 0) === 1;

?>

<div class="container-fluid py-3"
    dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- HEADER -->
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">

                <?= $isArabic ? 'الملف الشخصي للمدرب' : 'Instructor Profile' ?>

            </h3>

            <div class="text-muted small">
                <?= $e($instructor['instructor_code'] ?? '') ?>
            </div>
        </div>

        <div class="d-flex gap-2">

            <a href="<?= $baseUrl ?>/instructors"
                class="btn btn-outline-secondary">

                <?= $isArabic ? 'العودة' : 'Back' ?>

            </a>

            <a href="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/edit"
                class="btn btn-primary">

                <?= $isArabic ? 'تعديل البيانات' : 'Edit Profile' ?>

            </a>

        </div>

    </div>


    <!-- PROFILE SUMMARY -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <div class="row align-items-center g-3">

                <div class="col-auto">

                    <div class="rounded-circle bg-light border
                                d-flex align-items-center justify-content-center"
                        style="width:100px;height:100px;">

                        <svg width="55"
                            height="65"
                            viewBox="0 0 64 64"
                            fill="none"
                            stroke="#94a3b8"
                            stroke-width="2"
                            stroke-linecap="round">

                            <circle cx="32" cy="20" r="12" />

                            <path d="M10 58C10 45 19 37 32 37S54 45 54 58" />

                        </svg>

                    </div>

                </div>

                <div class="col">

                    <h4 class="fw-bold mb-1">
                        <?= $e($fullName) ?>
                    </h4>

                    <?php if (
                        !empty($instructor['full_name_ar']) &&
                        !empty($instructor['full_name'])
                    ): ?>

                        <div class="text-muted mb-2">
                            <?= $e($isArabic
                                ? $instructor['full_name']
                                : $instructor['full_name_ar']) ?>
                        </div>

                    <?php endif; ?>

                    <span class="badge <?= $isActive
                                            ? 'bg-success'
                                            : 'bg-secondary' ?>">

                        <?= $isActive
                            ? ($isArabic ? 'نشط' : 'Active')
                            : ($isArabic ? 'غير نشط' : 'Inactive') ?>

                    </span>

                </div>

            </div>

        </div>

    </div>


    <div class="row g-4">

        <!-- PERSONAL INFORMATION -->
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">

                    <h5 class="fw-bold mb-0">

                        <?= $isArabic ? 'البيانات الشخصية' : 'Personal Information' ?>

                    </h5>

                </div>

                <div class="card-body">

                    <?php
                    $personalFields = [
                        [
                            'label' => $isArabic ? 'البريد الإلكتروني' : 'Email',
                            'value' => $instructor['email'] ?? ''
                        ],
                        [
                            'label' => $isArabic ? 'الهاتف المحمول' : 'Mobile',
                            'value' => $instructor['mobile'] ?? ''
                        ],
                        [
                            'label' => $isArabic ? 'الهاتف الثابت' : 'Telephone',
                            'value' => $instructor['telephone'] ?? ''
                        ],
                        [
                            'label' => $isArabic ? 'الجنسية' : 'Nationality',
                            'value' => $isArabic
                                ? ($instructor['nationality_name_ar'] ?? '')
                                : ($instructor['nationality_name'] ?? '')
                        ],
                        [
                            'label' => $isArabic ? 'الدولة' : 'Country',
                            'value' => $isArabic
                                ? ($instructor['country_name_ar'] ?? '')
                                : ($instructor['country_name'] ?? '')
                        ],
                        [
                            'label' => $isArabic ? 'المدينة' : 'City',
                            'value' => $instructor['city'] ?? ''
                        ],
                        [
                            'label' => $isArabic ? 'العنوان' : 'Address',
                            'value' => $instructor['address'] ?? ''
                        ],
                    ];
                    ?>

                    <?php foreach ($personalFields as $field): ?>

                        <div class="mb-3">

                            <div class="text-muted small mb-1">
                                <?= $e($field['label']) ?>
                            </div>

                            <div class="fw-semibold">
                                <?= $field['value'] !== ''
                                    ? $e($field['value'])
                                    : '<span class="text-muted">—</span>' ?>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>


        <!-- PROFESSIONAL INFORMATION -->
        <div class="col-lg-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">

                    <h5 class="fw-bold mb-0">

                        <?= $isArabic
                            ? 'البيانات المهنية'
                            : 'Professional Information' ?>

                    </h5>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <div class="fw-semibold mb-2">

                            <?= $isArabic
                                ? 'النبذة المهنية'
                                : 'Professional Biography' ?>

                        </div>

                        <div class="text-muted"
                            style="white-space:pre-line;">

                            <?php
                            $bio = $isArabic
                                ? (
                                    $instructor['bio_ar']
                                    ?: $instructor['bio']
                                )
                                : (
                                    $instructor['bio']
                                    ?: $instructor['bio_ar']
                                );
                            ?>

                            <?= $bio !== ''
                                ? $e($bio)
                                : ($isArabic
                                    ? 'لا توجد نبذة مهنية.'
                                    : 'No professional biography provided.') ?>

                        </div>

                    </div>

                    <hr>

                    <!-- COURSES PROVIDED -->
                    <div class="mb-3">

                        <div class="fw-semibold mb-2">

                            <?= $isArabic
                                ? 'الدورات التي يقدمها'
                                : 'Courses Provided' ?>

                        </div>

                        <?php if (!empty($courses)): ?>

                            <div class="d-flex flex-wrap gap-2">

                                <?php foreach ($courses as $course): ?>

                                    <?php
                                    $courseName = $isArabic &&
                                        !empty($course['course_title_ar'])
                                        ? $course['course_title_ar']
                                        : $course['course_title'];
                                    ?>

                                    <span class="badge bg-primary-subtle text-primary border p-2">

                                        <?= $e($courseName) ?>

                                    </span>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <div class="text-muted small">

                                <?= $isArabic
                                    ? 'لم يتم ربط أي دورات بهذا المدرب.'
                                    : 'No courses associated with this instructor.' ?>

                            </div>

                        <?php endif; ?>

                    </div>

                    <hr>

                    <!-- PROFESSIONAL SPECIALIZATIONS -->
                    <div class="mb-3">

                        <div class="fw-semibold mb-2">

                            <?= $isArabic
                                ? 'التخصصات المهنية'
                                : 'Professional Specializations' ?>

                        </div>

                        <?php if (!empty($specializations)): ?>

                            <div class="d-flex flex-wrap gap-2">

                                <?php foreach ($specializations as $specialization): ?>

                                    <?php
                                    $specializationName = $isArabic &&
                                        !empty($specialization['specialization_name_ar'])
                                        ? $specialization['specialization_name_ar']
                                        : $specialization['specialization_name'];
                                    ?>

                                    <span class="badge bg-info-subtle text-info-emphasis border p-2">

                                        <?= $e($specializationName) ?>

                                    </span>

                                <?php endforeach; ?>

                            </div>

                        <?php else: ?>

                            <div class="text-muted small">

                                <?= $isArabic
                                    ? 'لم يتم تحديد تخصصات مهنية.'
                                    : 'No professional specializations assigned.' ?>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- INTERNAL NOTES -->
    <?php if (!empty($instructor['notes'])): ?>

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">

                    <h5 class="fw-bold mb-0">

                        <?= $isArabic ? 'ملاحظات داخلية' : 'Internal Notes' ?>

                    </h5>

                </div>

                <div class="card-body"
                    style="white-space:pre-line;">

                    <?= $e($instructor['notes']) ?>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>

</div>