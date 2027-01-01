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


    <!-- ==========================================
     QUALIFICATIONS MANAGEMENT
========================================== -->

    <div class="col-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <div class="d-flex justify-content-between
                        align-items-center">

                    <h5 class="fw-bold mb-0">

                        <?= $isArabic
                            ? 'المؤهلات العلمية والشهادات المهنية'
                            : 'Academic Qualifications & Professional Certificates' ?>

                    </h5>

                    <span class="badge bg-primary">

                        <?= count($qualifications ?? []) ?>

                    </span>

                </div>

            </div>


            <div class="card-body">

                <!-- ADD QUALIFICATION FORM -->

                <div class="border rounded p-3 mb-4 bg-light">

                    <h6 class="fw-bold mb-3">

                        <?= $isArabic
                            ? 'إضافة مؤهل جديد'
                            : 'Add New Qualification' ?>

                    </h6>

                    <form method="POST"
                        action="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/qualifications">

                        <input type="hidden"
                            name="_token"
                            value="<?= $e(Auth::csrfToken()) ?>">

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">

                                    <?= $isArabic
                                        ? 'المؤهل العلمي / الشهادة'
                                        : 'Qualification / Certificate' ?>

                                    *

                                </label>

                                <input type="text"
                                    name="qualification"
                                    class="form-control"
                                    maxlength="255"
                                    required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">

                                    <?= $isArabic ? 'التخصص الدقيق' : 'Major / Field of Study' ?>

                                </label>

                                <input type="text"
                                    name="major"
                                    class="form-control"
                                    maxlength="255">

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">

                                    <?= $isArabic ? 'الجامعة / المؤسسة' : 'Institution' ?>

                                </label>

                                <input type="text"
                                    name="institution"
                                    class="form-control"
                                    maxlength="255">

                            </div>


                            <div class="col-md-3">

                                <label class="form-label">

                                    <?= $isArabic ? 'الدولة' : 'Country' ?>

                                </label>

                                <select name="country_id"
                                    class="form-select">

                                    <option value="">

                                        <?= $isArabic
                                            ? 'اختر الدولة'
                                            : 'Select Country' ?>

                                    </option>

                                    <?php foreach ($countries ?? [] as $country): ?>

                                        <option value="<?= (int) $country['country_id'] ?>">

                                            <?= $e(
                                                $isArabic &&
                                                    !empty($country['country_name_ar'])
                                                    ? $country['country_name_ar']
                                                    : $country['country_name']
                                            ) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <div class="col-md-3">

                                <label class="form-label">

                                    <?= $isArabic ? 'سنة التخرج' : 'Graduation Year' ?>

                                </label>

                                <input type="number"
                                    name="graduation_year"
                                    class="form-control"
                                    min="1900"
                                    max="<?= (int) date('Y') + 10 ?>">

                            </div>


                            <div class="col-12">

                                <label class="form-label">

                                    <?= $isArabic ? 'ملاحظات' : 'Notes' ?>

                                </label>

                                <textarea name="notes"
                                    class="form-control"
                                    rows="2"></textarea>

                            </div>


                            <div class="col-12">

                                <button type="submit"
                                    class="btn btn-primary">

                                    <?= $isArabic
                                        ? 'إضافة المؤهل'
                                        : 'Add Qualification' ?>

                                </button>

                            </div>

                        </div>

                    </form>

                </div>


                <!-- EXISTING QUALIFICATIONS -->

                <?php if (!empty($qualifications)): ?>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th>
                                        <?= $isArabic ? 'المؤهل' : 'Qualification' ?>
                                    </th>

                                    <th>
                                        <?= $isArabic ? 'التخصص' : 'Major' ?>
                                    </th>

                                    <th>
                                        <?= $isArabic ? 'المؤسسة' : 'Institution' ?>
                                    </th>

                                    <th>
                                        <?= $isArabic ? 'الدولة' : 'Country' ?>
                                    </th>

                                    <th>
                                        <?= $isArabic ? 'السنة' : 'Year' ?>
                                    </th>

                                    <th>
                                        <?= $isArabic ? 'الإجراءات' : 'Actions' ?>
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($qualifications as $qualification): ?>

                                    <?php
                                    $qualificationId = (int) $qualification['instructor_qualification_id'];

                                    $editId = 'qualification-edit-' . $qualificationId;
                                    ?>

                                    <tr>

                                        <td class="fw-semibold">

                                            <?= $e($qualification['qualification']) ?>

                                        </td>

                                        <td>

                                            <?= $e($qualification['major'] ?? '—') ?>

                                        </td>

                                        <td>

                                            <?= $e($qualification['institution'] ?? '—') ?>

                                        </td>

                                        <td>

                                            <?= $e(
                                                $isArabic &&
                                                    !empty($qualification['country_name_ar'])
                                                    ? $qualification['country_name_ar']
                                                    : ($qualification['country_name'] ?? '—')
                                            ) ?>

                                        </td>

                                        <td>

                                            <?= $e($qualification['graduation_year'] ?? '—') ?>

                                        </td>

                                        <td>

                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                onclick="document.getElementById('<?= $e($editId) ?>').classList.toggle('d-none')">

                                                <?= $isArabic ? 'تعديل' : 'Edit' ?>

                                            </button>


                                            <form method="POST"
                                                action="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/qualifications/<?= $qualificationId ?>/delete"
                                                class="d-inline"
                                                onsubmit="return confirm(this.dataset.confirm);"
                                                data-confirm="<?= $e(
                                                                    $isArabic
                                                                        ? 'هل تريد بالتأكيد حذف هذا المؤهل؟'
                                                                        : 'Are you sure you want to delete this qualification?'
                                                                ) ?>">

                                                <input type="hidden"
                                                    name="_token"
                                                    value="<?= $e(Auth::csrfToken()) ?>">

                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">

                                                    <?= $isArabic ? 'حذف' : 'Delete' ?>

                                                </button>

                                            </form>

                                        </td>

                                    </tr>


                                    <!-- INLINE EDIT FORM -->

                                    <tr id="<?= $e($editId) ?>"
                                        class="d-none">

                                        <td colspan="6">

                                            <form method="POST"
                                                action="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/qualifications/<?= $qualificationId ?>/update">

                                                <input type="hidden"
                                                    name="_token"
                                                    value="<?= $e(Auth::csrfToken()) ?>">

                                                <div class="row g-2">

                                                    <div class="col-md-6">

                                                        <label class="form-label">

                                                            <?= $isArabic
                                                                ? 'المؤهل'
                                                                : 'Qualification' ?>

                                                        </label>

                                                        <input type="text"
                                                            name="qualification"
                                                            class="form-control"
                                                            value="<?= $e($qualification['qualification']) ?>"
                                                            maxlength="255"
                                                            required>

                                                    </div>


                                                    <div class="col-md-6">

                                                        <label class="form-label">

                                                            <?= $isArabic ? 'التخصص' : 'Major' ?>

                                                        </label>

                                                        <input type="text"
                                                            name="major"
                                                            class="form-control"
                                                            value="<?= $e($qualification['major'] ?? '') ?>">

                                                    </div>


                                                    <div class="col-md-6">

                                                        <label class="form-label">

                                                            <?= $isArabic ? 'المؤسسة' : 'Institution' ?>

                                                        </label>

                                                        <input type="text"
                                                            name="institution"
                                                            class="form-control"
                                                            value="<?= $e($qualification['institution'] ?? '') ?>">

                                                    </div>


                                                    <div class="col-md-3">

                                                        <label class="form-label">

                                                            <?= $isArabic ? 'الدولة' : 'Country' ?>

                                                        </label>

                                                        <select name="country_id"
                                                            class="form-select">

                                                            <option value="">

                                                                <?= $isArabic
                                                                    ? 'اختر الدولة'
                                                                    : 'Select Country' ?>

                                                            </option>

                                                            <?php foreach ($countries ?? [] as $country): ?>

                                                                <option
                                                                    value="<?= (int) $country['country_id'] ?>"
                                                                    <?= (string) ($qualification['country_id'] ?? '') === (string) $country['country_id']
                                                                        ? 'selected'
                                                                        : '' ?>>

                                                                    <?= $e(
                                                                        $isArabic &&
                                                                            !empty($country['country_name_ar'])
                                                                            ? $country['country_name_ar']
                                                                            : $country['country_name']
                                                                    ) ?>

                                                                </option>

                                                            <?php endforeach; ?>

                                                        </select>

                                                    </div>


                                                    <div class="col-md-3">

                                                        <label class="form-label">

                                                            <?= $isArabic ? 'سنة التخرج' : 'Graduation Year' ?>

                                                        </label>

                                                        <input type="number"
                                                            name="graduation_year"
                                                            class="form-control"
                                                            min="1900"
                                                            max="<?= (int) date('Y') + 10 ?>"
                                                            value="<?= $e($qualification['graduation_year'] ?? '') ?>">

                                                    </div>


                                                    <div class="col-12">

                                                        <label class="form-label">

                                                            <?= $isArabic ? 'ملاحظات' : 'Notes' ?>

                                                        </label>

                                                        <textarea name="notes"
                                                            class="form-control"
                                                            rows="2"><?= $e($qualification['notes'] ?? '') ?></textarea>

                                                    </div>


                                                    <div class="col-12 d-flex gap-2">

                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm">

                                                            <?= $isArabic ? 'حفظ التعديلات' : 'Save Changes' ?>

                                                        </button>

                                                        <button type="button"
                                                            class="btn btn-secondary btn-sm"
                                                            onclick="document.getElementById('<?= $e($editId) ?>').classList.add('d-none')">

                                                            <?= $isArabic ? 'إلغاء' : 'Cancel' ?>

                                                        </button>

                                                    </div>

                                                </div>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <div class="text-muted text-center py-4">

                        <?= $isArabic
                            ? 'لا توجد مؤهلات مسجلة لهذا المدرب.'
                            : 'No qualifications have been registered for this instructor.' ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- ==========================================
     PROFESSIONAL EXPERIENCE MANAGEMENT
========================================== -->

    <div class="col-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <h5 class="fw-bold mb-0">

                        <?= $isArabic
                            ? 'الخبرات المهنية والوظيفية'
                            : 'Professional Experience' ?>

                    </h5>

                    <span class="badge bg-primary">

                        <?= count($experience ?? []) ?>

                    </span>

                </div>

            </div>

            <div class="card-body">

                <!-- ADD EXPERIENCE FORM -->

                <div class="border rounded p-3 mb-4 bg-light">

                    <h6 class="fw-bold mb-3">

                        <?= $isArabic
                            ? 'إضافة خبرة مهنية'
                            : 'Add Professional Experience' ?>

                    </h6>

                    <form method="POST"
                        action="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/experience">

                        <input type="hidden"
                            name="_token"
                            value="<?= $e(Auth::csrfToken()) ?>">

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">

                                    <?= $isArabic
                                        ? 'اسم المؤسسة / الشركة'
                                        : 'Organization / Company' ?> *

                                </label>

                                <input type="text"
                                    name="organization_name"
                                    class="form-control"
                                    maxlength="255"
                                    required>

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">

                                    <?= $isArabic
                                        ? 'المسمى الوظيفي'
                                        : 'Position / Job Title' ?>

                                </label>

                                <input type="text"
                                    name="position"
                                    class="form-control"
                                    maxlength="255">

                            </div>

                            <div class="col-md-4">

                                <label class="form-label">

                                    <?= $isArabic ? 'تاريخ البداية' : 'Start Date' ?>

                                </label>

                                <input type="date"
                                    name="start_date"
                                    class="form-control">

                            </div>

                            <div class="col-md-4">

                                <label class="form-label">

                                    <?= $isArabic ? 'تاريخ النهاية' : 'End Date' ?>

                                </label>

                                <input type="date"
                                    name="end_date"
                                    class="form-control experience-end-date">

                            </div>

                            <div class="col-md-4 d-flex align-items-end">

                                <div class="form-check mb-2">

                                    <input type="checkbox"
                                        name="is_current"
                                        value="1"
                                        class="form-check-input experience-current">

                                    <label class="form-check-label">

                                        <?= $isArabic
                                            ? 'أعمل هنا حالياً'
                                            : 'Currently working here' ?>

                                    </label>

                                </div>

                            </div>

                            <div class="col-12">

                                <label class="form-label">

                                    <?= $isArabic
                                        ? 'وصف المسؤوليات والإنجازات'
                                        : 'Responsibilities and Achievements' ?>

                                </label>

                                <textarea name="description"
                                    class="form-control"
                                    rows="3"></textarea>

                            </div>

                            <div class="col-12">

                                <button type="submit"
                                    class="btn btn-primary">

                                    <?= $isArabic
                                        ? 'إضافة الخبرة'
                                        : 'Add Experience' ?>

                                </button>

                            </div>

                        </div>

                    </form>

                </div>


                <!-- EXPERIENCE RECORDS -->

                <?php if (!empty($experience)): ?>

                    <div class="row g-3">

                        <?php foreach ($experience as $record): ?>

                            <?php
                            $experienceId = (int) $record['experience_id'];
                            $editId = 'experience-edit-' . $experienceId;
                            $isCurrent = (int) $record['is_current'] === 1;
                            ?>

                            <div class="col-12">

                                <div class="border rounded p-3">

                                    <div class="d-flex flex-wrap justify-content-between gap-2">

                                        <div>

                                            <h6 class="fw-bold mb-1">

                                                <?= $e($record['position'] ?: (
                                                    $isArabic ? 'منصب غير محدد' : 'Position not specified'
                                                )) ?>

                                            </h6>

                                            <div class="fw-semibold text-primary">

                                                <?= $e($record['organization_name']) ?>

                                            </div>

                                            <div class="small text-muted mt-2">

                                                <?= $e($record['start_date'] ?: '—') ?>

                                                <span class="mx-1">–</span>

                                                <?php if ($isCurrent): ?>

                                                    <?= $isArabic
                                                        ? 'حتى الآن'
                                                        : 'Present' ?>

                                                <?php else: ?>

                                                    <?= $e($record['end_date'] ?: '—') ?>

                                                <?php endif; ?>

                                            </div>

                                        </div>

                                        <div class="d-flex align-items-start gap-2">

                                            <?php if ($isCurrent): ?>

                                                <span class="badge bg-success">

                                                    <?= $isArabic
                                                        ? 'وظيفة حالية'
                                                        : 'Current Position' ?>

                                                </span>

                                            <?php endif; ?>

                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                onclick="document.getElementById('<?= $e($editId) ?>').classList.toggle('d-none')">

                                                <?= $isArabic ? 'تعديل' : 'Edit' ?>

                                            </button>

                                            <form method="POST"
                                                action="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/experience/<?= $experienceId ?>/delete"
                                                class="d-inline"
                                                onsubmit="return confirm(this.dataset.confirm);"
                                                data-confirm="<?= $e(
                                                                    $isArabic
                                                                        ? 'هل أنت متأكد من حذف سجل الخبرة؟'
                                                                        : 'Are you sure you want to delete this experience record?'
                                                                ) ?>">

                                                <input type="hidden"
                                                    name="_token"
                                                    value="<?= $e(Auth::csrfToken()) ?>">

                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">

                                                    <?= $isArabic ? 'حذف' : 'Delete' ?>

                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                    <?php if (!empty($record['description'])): ?>

                                        <hr>

                                        <div style="white-space:pre-line;">

                                            <?= $e($record['description']) ?>

                                        </div>

                                    <?php endif; ?>


                                    <!-- EDIT EXPERIENCE FORM -->

                                    <div id="<?= $e($editId) ?>"
                                        class="d-none border-top mt-3 pt-3">

                                        <form method="POST"
                                            action="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/experience/<?= $experienceId ?>/update">

                                            <input type="hidden"
                                                name="_token"
                                                value="<?= $e(Auth::csrfToken()) ?>">

                                            <div class="row g-3">

                                                <div class="col-md-6">

                                                    <label class="form-label">

                                                        <?= $isArabic
                                                            ? 'المؤسسة / الشركة'
                                                            : 'Organization / Company' ?>

                                                    </label>

                                                    <input type="text"
                                                        name="organization_name"
                                                        class="form-control"
                                                        maxlength="255"
                                                        value="<?= $e($record['organization_name']) ?>"
                                                        required>

                                                </div>

                                                <div class="col-md-6">

                                                    <label class="form-label">

                                                        <?= $isArabic
                                                            ? 'المسمى الوظيفي'
                                                            : 'Position' ?>

                                                    </label>

                                                    <input type="text"
                                                        name="position"
                                                        class="form-control"
                                                        value="<?= $e($record['position'] ?? '') ?>">

                                                </div>

                                                <div class="col-md-4">

                                                    <label class="form-label">

                                                        <?= $isArabic ? 'تاريخ البداية' : 'Start Date' ?>

                                                    </label>

                                                    <input type="date"
                                                        name="start_date"
                                                        class="form-control"
                                                        value="<?= $e($record['start_date'] ?? '') ?>">

                                                </div>

                                                <div class="col-md-4">

                                                    <label class="form-label">

                                                        <?= $isArabic ? 'تاريخ النهاية' : 'End Date' ?>

                                                    </label>

                                                    <input type="date"
                                                        name="end_date"
                                                        class="form-control experience-end-date"
                                                        value="<?= $e($record['end_date'] ?? '') ?>">

                                                </div>

                                                <div class="col-md-4 d-flex align-items-end">

                                                    <div class="form-check mb-2">

                                                        <input type="checkbox"
                                                            name="is_current"
                                                            value="1"
                                                            class="form-check-input experience-current"
                                                            <?= $isCurrent ? 'checked' : '' ?>>

                                                        <label class="form-check-label">

                                                            <?= $isArabic
                                                                ? 'أعمل هنا حالياً'
                                                                : 'Currently working here' ?>

                                                        </label>

                                                    </div>

                                                </div>

                                                <div class="col-12">

                                                    <label class="form-label">

                                                        <?= $isArabic
                                                            ? 'الوصف'
                                                            : 'Description' ?>

                                                    </label>

                                                    <textarea name="description"
                                                        class="form-control"
                                                        rows="3"><?= $e($record['description'] ?? '') ?></textarea>

                                                </div>

                                                <div class="col-12 d-flex gap-2">

                                                    <button type="submit"
                                                        class="btn btn-primary btn-sm">

                                                        <?= $isArabic
                                                            ? 'حفظ التعديلات'
                                                            : 'Save Changes' ?>

                                                    </button>

                                                    <button type="button"
                                                        class="btn btn-secondary btn-sm"
                                                        onclick="document.getElementById('<?= $e($editId) ?>').classList.add('d-none')">

                                                        <?= $isArabic ? 'إلغاء' : 'Cancel' ?>

                                                    </button>

                                                </div>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="text-muted text-center py-4">

                        <?= $isArabic
                            ? 'لا توجد خبرات مهنية مسجلة لهذا المدرب.'
                            : 'No professional experience has been registered for this instructor.' ?>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.experience-current').forEach(function(checkbox) {

                function updateEndDate() {

                    const form = checkbox.closest('form');

                    if (!form) {
                        return;
                    }

                    const endDate = form.querySelector('.experience-end-date');

                    if (!endDate) {
                        return;
                    }

                    endDate.disabled = checkbox.checked;

                    if (checkbox.checked) {
                        endDate.value = '';
                    }

                }

                checkbox.addEventListener('change', updateEndDate);

                updateEndDate();

            });

        });
    </script>



<!-- ==========================================
     INSTRUCTOR AVAILABILITY MANAGEMENT
========================================== -->

<div class="col-12">

    <div class="card border-0 shadow-sm mb-4">

        <!-- HEADER -->

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="fw-bold mb-0">

                    <?= $isArabic
                        ? 'فترات عدم توفر المدرب'
                        : 'Instructor Unavailability' ?>

                </h5>

                <span class="badge bg-warning text-dark">

                    <?= count($unavailability ?? []) ?>

                </span>

            </div>

        </div>


        <div class="card-body">

            <!-- ADD UNAVAILABILITY FORM -->

            <div class="border rounded p-3 mb-4 bg-light">

                <h6 class="fw-bold mb-3">

                    <?= $isArabic
                        ? 'تسجيل فترة عدم توفر جديدة'
                        : 'Record Unavailability Period' ?>

                </h6>


                <form method="POST"
                      action="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/unavailability">

                    <input type="hidden"
                           name="_token"
                           value="<?= $e(Auth::csrfToken()) ?>">

                    <div class="row g-3">

                        <!-- START DATE -->

                        <div class="col-md-4">

                            <label class="form-label">

                                <?= $isArabic
                                    ? 'تاريخ البداية'
                                    : 'Start Date' ?>

                                <span class="text-danger">*</span>

                            </label>

                            <input type="date"
                                   name="start_date"
                                   class="form-control"
                                   required>

                        </div>


                        <!-- END DATE -->

                        <div class="col-md-4">

                            <label class="form-label">

                                <?= $isArabic
                                    ? 'تاريخ النهاية'
                                    : 'End Date' ?>

                                <span class="text-danger">*</span>

                            </label>

                            <input type="date"
                                   name="end_date"
                                   class="form-control"
                                   required>

                        </div>


                        <!-- REASON -->

                        <div class="col-md-4">

                            <label class="form-label">

                                <?= $isArabic ? 'السبب' : 'Reason' ?>

                            </label>

                            <select name="reason"
                                    class="form-select">

                                <option value="">

                                    <?= $isArabic
                                        ? 'اختر السبب'
                                        : 'Select Reason' ?>

                                </option>

                                <option value="Annual Leave">
                                    <?= $isArabic ? 'إجازة سنوية' : 'Annual Leave' ?>
                                </option>

                                <option value="Personal">
                                    <?= $isArabic ? 'ظروف شخصية' : 'Personal' ?>
                                </option>

                                <option value="Other Employment">
                                    <?= $isArabic ? 'عمل آخر' : 'Other Employment' ?>
                                </option>

                                <option value="Other">
                                    <?= $isArabic ? 'أسباب أخرى' : 'Other' ?>
                                </option>

                            </select>

                        </div>


                        <!-- NOTES -->

                        <div class="col-12">

                            <label class="form-label">

                                <?= $isArabic ? 'ملاحظات' : 'Notes' ?>

                            </label>

                            <textarea name="notes"
                                      class="form-control"
                                      rows="2"></textarea>

                        </div>


                        <!-- SUBMIT -->

                        <div class="col-12">

                            <button type="submit"
                                    class="btn btn-primary">

                                <?= $isArabic
                                    ? 'تسجيل فترة عدم التوفر'
                                    : 'Add Unavailability Period' ?>

                            </button>

                        </div>

                    </div>

                </form>

            </div>


            <!-- EXISTING UNAVAILABILITY RECORDS -->

            <?php if (!empty($unavailability)): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>
                                    <?= $isArabic ? 'من تاريخ' : 'Start Date' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'إلى تاريخ' : 'End Date' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'السبب' : 'Reason' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'ملاحظات' : 'Notes' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'الإجراءات' : 'Actions' ?>
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($unavailability as $record): ?>

                                <?php
                                $unavailabilityId =
                                    (int) $record['unavailability_id'];

                                $reasonLabels = [
                                    'Annual Leave' => $isArabic
                                        ? 'إجازة سنوية'
                                        : 'Annual Leave',

                                    'Personal' => $isArabic
                                        ? 'ظروف شخصية'
                                        : 'Personal',

                                    'Other Employment' => $isArabic
                                        ? 'عمل آخر'
                                        : 'Other Employment',

                                    'Other' => $isArabic
                                        ? 'أسباب أخرى'
                                        : 'Other',
                                ];

                                $reason = trim(
                                    (string) ($record['reason'] ?? '')
                                );
                                ?>

                                <tr>

                                    <td class="fw-semibold">

                                        <?= $e($record['start_date']) ?>

                                    </td>


                                    <td class="fw-semibold">

                                        <?= $e($record['end_date']) ?>

                                    </td>


                                    <td>

                                        <?= $e(
                                            $reasonLabels[$reason]
                                            ?? ($reason !== '' ? $reason : '—')
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= $e($record['notes'] ?: '—') ?>

                                    </td>


                                    <td>

                                        <form method="POST"
                                              action="<?= $baseUrl ?>/instructors/<?= $instructorId ?>/unavailability/<?= $unavailabilityId ?>/delete"
                                              onsubmit="return confirm(this.dataset.confirm);"
                                              data-confirm="<?= $e(
                                                  $isArabic
                                                      ? 'هل أنت متأكد من حذف فترة عدم التوفر هذه؟'
                                                      : 'Are you sure you want to delete this unavailability period?'
                                              ) ?>">

                                            <input type="hidden"
                                                   name="_token"
                                                   value="<?= $e(Auth::csrfToken()) ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">

                                                <?= $isArabic ? 'حذف' : 'Delete' ?>

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="text-center text-muted py-4">

                    <?= $isArabic
                        ? 'لا توجد فترات عدم توفر مسجلة لهذا المدرب.'
                        : 'No unavailability periods have been recorded for this instructor.' ?>

                </div>

            <?php endif; ?>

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