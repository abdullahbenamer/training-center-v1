<?php
declare(strict_types=1);

/**
 * Quotation create/edit form.
 *
 * Expected variables:
 * $pageTitle
 * $quotation
 * $courses
 * $customers
 * $contacts
 * $quotationOrders
 * $activeCourses
 * $venues
 * $statuses
 * $errors
 */

$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';

$quotationId = (int) ($quotation['quotation_id'] ?? 0);
$isEdit = $quotationId > 0;

$baseUrl = rtrim(BASE_URL, '/');

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$selected = static function ($current, $expected): string {
    return (string) $current === (string) $expected
        ? 'selected'
        : '';
};

$labels = [
    'title' => $isArabic ? 'بيانات عرض السعر' : 'Quotation Information',
    'customer' => $isArabic ? 'العميل' : 'Customer',
    'contact' => $isArabic ? 'جهة الاتصال' : 'Contact Person',
    'order' => $isArabic ? 'الطلب المرتبط' : 'Related Order',
    'date' => $isArabic ? 'تاريخ عرض السعر' : 'Quotation Date',
    'status' => $isArabic ? 'الحالة' : 'Status',
    'valid_until' => $isArabic ? 'صالح حتى' : 'Valid Until',
    'notes' => $isArabic ? 'ملاحظات' : 'Notes',
    'courses' => $isArabic ? 'الدورات التدريبية' : 'Training Courses',
    'add_course' => $isArabic ? 'إضافة دورة' : 'Add Course',
    'course' => $isArabic ? 'الدورة التدريبية' : 'Training Course',
    'duration' => $isArabic ? 'المدة' : 'Duration',
    'duration_unit' => $isArabic ? 'وحدة المدة' : 'Duration Unit',
    'trainees' => $isArabic ? 'عدد المتدربين' : 'Number of Trainees',
    'venue' => $isArabic ? 'مكان تنفيذ الدورة' : 'Course Venue',
    'introduction' => $isArabic ? 'مقدمة الدورة' : 'Course Introduction',
    'objectives' => $isArabic ? 'أهداف الدورة' : 'Objectives',
    'audience' => $isArabic ? 'الفئة المستهدفة' : 'Target Audience',
    'outlines' => $isArabic ? 'محاور الدورة' : 'Course Outlines',
    'english' => 'English',
    'arabic' => 'العربية',
    'remove' => $isArabic ? 'حذف الدورة' : 'Remove Course',
    'save' => $isEdit
        ? ($isArabic ? 'حفظ التعديلات' : 'Save Changes')
        : ($isArabic ? 'إنشاء عرض السعر' : 'Create Quotation'),
    'cancel' => $isArabic ? 'إلغاء' : 'Cancel',
    'select_customer' => $isArabic ? 'اختر العميل' : 'Select Customer',
    'select_contact' => $isArabic ? 'اختر جهة الاتصال' : 'Select Contact',
    'select_order' => $isArabic ? 'اختر الطلب' : 'Select Order',
    'select_status' => $isArabic ? 'اختر الحالة' : 'Select Status',
    'select_course' => $isArabic ? 'اختر الدورة' : 'Select Course',
    'select_venue' => $isArabic ? 'اختر المكان' : 'Select Venue',
    'no_contact' => $isArabic ? 'لا توجد جهات اتصال' : 'No contacts available',
    'no_order' => $isArabic ? 'لا توجد طلبات مرتبطة' : 'No related orders',
    'no_venue' => $isArabic ? 'غير محدد' : 'Not specified',
    'loading' => $isArabic ? 'جاري تحميل البيانات...' : 'Loading course details...',
    'autofill' => $isArabic
        ? 'تم تحميل بيانات الدورة الأساسية. يمكنك تعديلها.'
        : 'Master course content loaded. You can edit it.',
    'autofill_error' => $isArabic
        ? 'تعذر تحميل بيانات الدورة.'
        : 'Could not load course details.',
    'empty_courses' => $isArabic
        ? 'يرجى إضافة دورة تدريبية واحدة على الأقل.'
        : 'Please add at least one course.',
    'duration_hours' => $isArabic ? 'ساعات' : 'Hours',
    'duration_days' => $isArabic ? 'أيام' : 'Days',
    'duration_weeks' => $isArabic ? 'أسابيع' : 'Weeks',
    'duration_months' => $isArabic ? 'أشهر' : 'Months'
];

$courseUnits = [
    'HOURS' => $labels['duration_hours'],
    'DAYS' => $labels['duration_days'],
    'WEEKS' => $labels['duration_weeks'],
    'MONTHS' => $labels['duration_months']
];

$defaultCourse = [
    'course_id' => '',
    'duration' => 1,
    'duration_unit' => 'DAYS',
    'number_of_trainees' => '',
    'venue_id' => '',
    'course_introduction' => '',
    'course_introduction_ar' => '',
    'objectives' => '',
    'objectives_ar' => '',
    'target_audience' => '',
    'target_audience_ar' => '',
    'course_outlines' => '',
    'course_outlines_ar' => ''
];

if (empty($courses) || !is_array($courses)) {
    $courses = [$defaultCourse];
}

$formAction = $isEdit
    ? $baseUrl . '/quotations/' . $quotationId . '/update'
    : $baseUrl . '/quotations';

$courseDetailsUrl = $baseUrl . '/quotations/course/';

$contactsUrl = $baseUrl . '/quotations/customer/';
$ordersUrl = $baseUrl . '/quotations/customer/';

?>

<div class="container-fluid py-3"
     dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h4 class="mb-1">
                <?= $e($pageTitle ?? $labels['title']) ?>
            </h4>

            <div class="text-muted small">
                <?= $isEdit
                    ? $e($quotation['quotation_number'] ?? '')
                    : ($isArabic
                        ? 'إنشاء عرض سعر جديد'
                        : 'Create a new quotation') ?>
            </div>
        </div>

        <a href="<?= $e($baseUrl) ?>/quotations"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>
            <?= $labels['cancel'] ?>
        </a>

    </div>


    <!-- GENERAL ERRORS -->
    <?php if (!empty($errors)): ?>

        <?php
        $generalErrors = [];

        foreach ($errors as $key => $message) {
            if (
                $key === 'general' ||
                $key === 'courses' ||
                str_starts_with((string) $key, 'course_') ||
                str_starts_with((string) $key, 'duration_') ||
                str_starts_with((string) $key, 'duration_unit_') ||
                str_starts_with((string) $key, 'trainees_') ||
                str_starts_with((string) $key, 'venue_')
            ) {
                $generalErrors[] = $message;
            }
        }
        ?>

        <div class="alert alert-danger">
            <strong>
                <?= $isArabic
                    ? 'يرجى مراجعة الأخطاء التالية:'
                    : 'Please review the following errors:' ?>
            </strong>

            <ul class="mb-0 mt-2">
                <?php foreach ($generalErrors as $message): ?>
                    <li><?= $e($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php endif; ?>


    <form method="POST"
          action="<?= $e($formAction) ?>"
          id="quotationForm"
          data-course-details-url="<?= $e($courseDetailsUrl) ?>"
          data-contacts-url="<?= $e($contactsUrl) ?>"
          data-orders-url="<?= $e($ordersUrl) ?>"
          novalidate>

        <input type="hidden"
               name="_token"
               value="<?= $e(Auth::csrfToken()) ?>">


        <!-- QUOTATION HEADER -->
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-body-tertiary">
                <h5 class="mb-0">
                    <?= $labels['title'] ?>
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <!-- CUSTOMER -->
                    <div class="col-md-6">

                        <label for="customer_id" class="form-label">
                            <?= $labels['customer'] ?>
                            <span class="text-danger">*</span>
                        </label>

                        <select name="customer_id"
                                id="customer_id"
                                class="form-select <?= isset($errors['customer_id']) ? 'is-invalid' : '' ?>"
                                required>

                            <option value="">
                                <?= $labels['select_customer'] ?>
                            </option>

                            <?php foreach ($customers as $customer): ?>

                                <?php
                                $customerName = $isArabic
                                    ? ($customer['customer_name_ar'] ?: $customer['customer_name'])
                                    : $customer['customer_name'];
                                ?>

                                <option value="<?= (int) $customer['customer_id'] ?>"
                                    <?= $selected(
                                        $quotation['customer_id'] ?? '',
                                        $customer['customer_id']
                                    ) ?>>

                                    <?= $e($customerName) ?>
                                    <?php if (!empty($customer['customer_code'])): ?>
                                        (<?= $e($customer['customer_code']) ?>)
                                    <?php endif; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (isset($errors['customer_id'])): ?>
                            <div class="invalid-feedback">
                                <?= $e($errors['customer_id']) ?>
                            </div>
                        <?php endif; ?>

                    </div>


                    <!-- CONTACT -->
                    <div class="col-md-6">

                        <label for="contact_id" class="form-label">
                            <?= $labels['contact'] ?>
                        </label>

                        <select name="contact_id"
                                id="contact_id"
                                class="form-select <?= isset($errors['contact_id']) ? 'is-invalid' : '' ?>">

                            <option value="">
                                <?= $labels['select_contact'] ?>
                            </option>

                            <?php foreach ($contacts as $contact): ?>

                                <?php
                                $contactName = $isArabic
                                    ? ($contact['full_name_ar'] ?: $contact['full_name'])
                                    : $contact['full_name'];
                                ?>

                                <option value="<?= (int) $contact['contact_id'] ?>"
                                    <?= $selected(
                                        $quotation['contact_id'] ?? '',
                                        $contact['contact_id']
                                    ) ?>>

                                    <?= $e($contactName) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (isset($errors['contact_id'])): ?>
                            <div class="invalid-feedback">
                                <?= $e($errors['contact_id']) ?>
                            </div>
                        <?php endif; ?>

                    </div>


                    <!-- RELATED ORDER -->
                    <div class="col-md-6">

                        <label for="order_id" class="form-label">
                            <?= $labels['order'] ?>
                        </label>

                        <select name="order_id"
                                id="order_id"
                                class="form-select <?= isset($errors['order_id']) ? 'is-invalid' : '' ?>">

                            <option value="">
                                <?= $labels['select_order'] ?>
                            </option>

                            <?php foreach ($quotationOrders as $order): ?>

                                <option value="<?= (int) $order['order_id'] ?>"
                                    <?= $selected(
                                        $quotation['order_id'] ?? '',
                                        $order['order_id']
                                    ) ?>>

                                    <?= $e($order['order_number']) ?>
                                    -
                                    <?= $e($order['subject'] ?? '') ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (isset($errors['order_id'])): ?>
                            <div class="invalid-feedback">
                                <?= $e($errors['order_id']) ?>
                            </div>
                        <?php endif; ?>

                    </div>


                    <!-- QUOTATION DATE -->
                    <div class="col-md-3">

                        <label for="quotation_date" class="form-label">
                            <?= $labels['date'] ?>
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="quotation_date"
                               id="quotation_date"
                               class="form-control <?= isset($errors['quotation_date']) ? 'is-invalid' : '' ?>"
                               value="<?= $e($quotation['quotation_date'] ?? date('Y-m-d')) ?>"
                               required>

                        <?php if (isset($errors['quotation_date'])): ?>
                            <div class="invalid-feedback">
                                <?= $e($errors['quotation_date']) ?>
                            </div>
                        <?php endif; ?>

                    </div>


                    <!-- VALID UNTIL -->
                    <div class="col-md-3">

                        <label for="valid_until" class="form-label">
                            <?= $labels['valid_until'] ?>
                        </label>

                        <input type="date"
                               name="valid_until"
                               id="valid_until"
                               class="form-control <?= isset($errors['valid_until']) ? 'is-invalid' : '' ?>"
                               value="<?= $e($quotation['valid_until'] ?? '') ?>">

                        <?php if (isset($errors['valid_until'])): ?>
                            <div class="invalid-feedback">
                                <?= $e($errors['valid_until']) ?>
                            </div>
                        <?php endif; ?>

                    </div>


                    <!-- STATUS -->
                    <div class="col-md-6">

                        <label for="quotation_status_id" class="form-label">
                            <?= $labels['status'] ?>
                            <span class="text-danger">*</span>
                        </label>

                        <select name="quotation_status_id"
                                id="quotation_status_id"
                                class="form-select <?= isset($errors['quotation_status_id']) ? 'is-invalid' : '' ?>"
                                required>

                            <option value="">
                                <?= $labels['select_status'] ?>
                            </option>

                            <?php foreach ($statuses as $status): ?>

                                <?php
                                $statusName = $isArabic
                                    ? ($status['status_name_ar'] ?: $status['status_name'])
                                    : $status['status_name'];
                                ?>

                                <option value="<?= (int) $status['quotation_status_id'] ?>"
                                    <?= $selected(
                                        $quotation['quotation_status_id'] ?? '',
                                        $status['quotation_status_id']
                                    ) ?>>

                                    <?= $e($statusName) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (isset($errors['quotation_status_id'])): ?>
                            <div class="invalid-feedback">
                                <?= $e($errors['quotation_status_id']) ?>
                            </div>
                        <?php endif; ?>

                    </div>


                    <!-- NOTES -->
                    <div class="col-12">

                        <label for="notes" class="form-label">
                            <?= $labels['notes'] ?>
                        </label>

                        <textarea name="notes"
                                  id="notes"
                                  rows="3"
                                  class="form-control"><?= $e($quotation['notes'] ?? '') ?></textarea>

                    </div>

                </div>

            </div>
        </div>


        <!-- COURSE ITEMS -->
        <div class="card shadow-sm mb-4">

            <div class="card-header bg-body-tertiary d-flex justify-content-between align-items-center flex-wrap gap-2">

                <h5 class="mb-0">
                    <?= $labels['courses'] ?>
                </h5>

                <button type="button"
                        class="btn btn-sm btn-primary"
                        id="addCourseBtn">

                    <i class="bi bi-plus-lg"></i>
                    <?= $labels['add_course'] ?>

                </button>

            </div>

            <div class="card-body">

                <div id="courseItems">

                    <?php foreach ($courses as $index => $course): ?>

                        <?php
                        $course = array_merge($defaultCourse, $course);

                        $courseTitle = '';

                        foreach ($activeCourses as $activeCourse) {
                            if (
                                (int) $activeCourse['course_id'] ===
                                (int) $course['course_id']
                            ) {
                                $courseTitle = $isArabic
                                    ? ($activeCourse['course_title_ar'] ?: $activeCourse['course_title'])
                                    : $activeCourse['course_title'];
                                break;
                            }
                        }
                        ?>

                        <div class="course-item border rounded p-3 mb-4"
                             data-index="<?= (int) $index ?>">

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <h6 class="course-heading mb-0">
                                    <?= $isArabic ? 'الدورة' : 'Course' ?>
                                    <?= (int) $index + 1 ?>
                                </h6>

                                <button type="button"
                                        class="btn btn-sm btn-outline-danger remove-course-btn">

                                    <i class="bi bi-trash"></i>
                                    <?= $labels['remove'] ?>

                                </button>

                            </div>


                            <!-- COURSE, DURATION, TRAINEES, VENUE -->
                            <div class="row g-3 mb-4">

                                <div class="col-lg-6">

                                    <label class="form-label">
                                        <?= $labels['course'] ?>
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select class="form-select course-select"
                                            name="courses[<?= (int) $index ?>][course_id]"
                                            required>

                                        <option value="">
                                            <?= $labels['select_course'] ?>
                                        </option>

                                        <?php foreach ($activeCourses as $activeCourse): ?>

                                            <?php
                                            $name = $isArabic
                                                ? ($activeCourse['course_title_ar'] ?: $activeCourse['course_title'])
                                                : $activeCourse['course_title'];
                                            ?>

                                            <option value="<?= (int) $activeCourse['course_id'] ?>"
                                                <?= $selected(
                                                    $course['course_id'],
                                                    $activeCourse['course_id']
                                                ) ?>>

                                                <?= $e($name) ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <div class="col-md-4 col-lg-2">

                                    <label class="form-label">
                                        <?= $labels['duration'] ?>
                                    </label>

                                    <input type="number"
                                           min="1"
                                           name="courses[<?= (int) $index ?>][duration]"
                                           class="form-control"
                                           value="<?= $e($course['duration']) ?>"
                                           required>

                                </div>


                                <div class="col-md-4 col-lg-2">

                                    <label class="form-label">
                                        <?= $labels['duration_unit'] ?>
                                    </label>

                                    <select name="courses[<?= (int) $index ?>][duration_unit]"
                                            class="form-select">

                                        <?php foreach ($courseUnits as $unit => $unitName): ?>

                                            <option value="<?= $e($unit) ?>"
                                                <?= $selected($course['duration_unit'], $unit) ?>>

                                                <?= $e($unitName) ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>


                                <div class="col-md-4 col-lg-2">

                                    <label class="form-label">
                                        <?= $labels['trainees'] ?>
                                    </label>

                                    <input type="number"
                                           min="1"
                                           name="courses[<?= (int) $index ?>][number_of_trainees]"
                                           class="form-control"
                                           value="<?= $e($course['number_of_trainees']) ?>">

                                </div>


                                <div class="col-md-6">

                                    <label class="form-label">
                                        <?= $labels['venue'] ?>
                                    </label>

                                    <select name="courses[<?= (int) $index ?>][venue_id]"
                                            class="form-select">

                                        <option value="">
                                            <?= $labels['select_venue'] ?>
                                        </option>

                                        <?php foreach ($venues as $venue): ?>

                                            <?php
                                            $venueName = $isArabic
                                                ? ($venue['venue_name_ar'] ?: $venue['venue_name'])
                                                : $venue['venue_name'];
                                            ?>

                                            <option value="<?= (int) $venue['venue_id'] ?>"
                                                <?= $selected(
                                                    $course['venue_id'],
                                                    $venue['venue_id']
                                                ) ?>>

                                                <?= $e($venueName) ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                            </div>


                            <!-- COURSE CONTENT -->
                            <div class="course-content border-top pt-3">

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                                    <h6 class="mb-0">
                                        <?= $isArabic
                                            ? 'محتوى البرنامج التدريبي'
                                            : 'Training Programme Content' ?>
                                    </h6>

                                    <span class="small text-muted autofill-message"
                                          aria-live="polite"></span>

                                </div>


                                <!-- INTRODUCTION -->
                                <div class="mb-4">

                                    <label class="form-label fw-semibold">
                                        <?= $labels['introduction'] ?>
                                    </label>

                                    <div class="row g-3">

                                        <div class="col-md-6">

                                            <label class="form-label small text-muted">
                                                <?= $labels['english'] ?>
                                            </label>

                                            <textarea
                                                name="courses[<?= (int) $index ?>][course_introduction]"
                                                class="form-control"
                                                rows="3"><?= $e($course['course_introduction']) ?></textarea>

                                        </div>

                                        <div class="col-md-6">

                                            <label class="form-label small text-muted">
                                                <?= $labels['arabic'] ?>
                                            </label>

                                            <textarea
                                                name="courses[<?= (int) $index ?>][course_introduction_ar]"
                                                class="form-control"
                                                rows="3"
                                                dir="rtl"><?= $e($course['course_introduction_ar']) ?></textarea>

                                        </div>

                                    </div>

                                </div>


                                <!-- OBJECTIVES -->
                                <div class="mb-4">

                                    <label class="form-label fw-semibold">
                                        <?= $labels['objectives'] ?>
                                    </label>

                                    <div class="row g-3">

                                        <div class="col-md-6">

                                            <label class="form-label small text-muted">
                                                <?= $labels['english'] ?>
                                            </label>

                                            <textarea
                                                name="courses[<?= (int) $index ?>][objectives]"
                                                class="form-control"
                                                rows="3"><?= $e($course['objectives']) ?></textarea>

                                        </div>

                                        <div class="col-md-6">

                                            <label class="form-label small text-muted">
                                                <?= $labels['arabic'] ?>
                                            </label>

                                            <textarea
                                                name="courses[<?= (int) $index ?>][objectives_ar]"
                                                class="form-control"
                                                rows="3"
                                                dir="rtl"><?= $e($course['objectives_ar']) ?></textarea>

                                        </div>

                                    </div>

                                </div>


                                <!-- TARGET AUDIENCE -->
                                <div class="mb-4">

                                    <label class="form-label fw-semibold">
                                        <?= $labels['audience'] ?>
                                    </label>

                                    <div class="row g-3">

                                        <div class="col-md-6">

                                            <label class="form-label small text-muted">
                                                <?= $labels['english'] ?>
                                            </label>

                                            <textarea
                                                name="courses[<?= (int) $index ?>][target_audience]"
                                                class="form-control"
                                                rows="3"><?= $e($course['target_audience']) ?></textarea>

                                        </div>

                                        <div class="col-md-6">

                                            <label class="form-label small text-muted">
                                                <?= $labels['arabic'] ?>
                                            </label>

                                            <textarea
                                                name="courses[<?= (int) $index ?>][target_audience_ar]"
                                                class="form-control"
                                                rows="3"
                                                dir="rtl"><?= $e($course['target_audience_ar']) ?></textarea>

                                        </div>

                                    </div>

                                </div>


                                <!-- COURSE OUTLINES -->
                                <div class="mb-2">

                                    <label class="form-label fw-semibold">
                                        <?= $labels['outlines'] ?>
                                    </label>

                                    <div class="row g-3">

                                        <div class="col-md-6">

                                            <label class="form-label small text-muted">
                                                <?= $labels['english'] ?>
                                            </label>

                                            <textarea
                                                name="courses[<?= (int) $index ?>][course_outlines]"
                                                class="form-control"
                                                rows="5"><?= $e($course['course_outlines']) ?></textarea>

                                        </div>

                                        <div class="col-md-6">

                                            <label class="form-label small text-muted">
                                                <?= $labels['arabic'] ?>
                                            </label>

                                            <textarea
                                                name="courses[<?= (int) $index ?>][course_outlines_ar]"
                                                class="form-control"
                                                rows="5"
                                                dir="rtl"><?= $e($course['course_outlines_ar']) ?></textarea>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>
        </div>


        <!-- FORM ACTIONS -->
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="<?= $e($baseUrl) ?>/quotations"
               class="btn btn-outline-secondary">

                <?= $labels['cancel'] ?>

            </a>

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-check-lg"></i>
                <?= $labels['save'] ?>

            </button>

        </div>

    </form>

</div>


<!-- COURSE ITEM TEMPLATE -->
<template id="courseItemTemplate">

    <div class="course-item border rounded p-3 mb-4"
         data-index="__INDEX__">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h6 class="course-heading mb-0"></h6>

            <button type="button"
                    class="btn btn-sm btn-outline-danger remove-course-btn">

                <i class="bi bi-trash"></i>
                <?= $labels['remove'] ?>

            </button>

        </div>


        <div class="row g-3 mb-4">

            <div class="col-lg-6">

                <label class="form-label">
                    <?= $labels['course'] ?>
                    <span class="text-danger">*</span>
                </label>

                <select class="form-select course-select"
                        name="courses[__INDEX__][course_id]"
                        required>

                    <option value="">
                        <?= $labels['select_course'] ?>
                    </option>

                    <?php foreach ($activeCourses as $activeCourse): ?>

                        <?php
                        $name = $isArabic
                            ? ($activeCourse['course_title_ar'] ?: $activeCourse['course_title'])
                            : $activeCourse['course_title'];
                        ?>

                        <option value="<?= (int) $activeCourse['course_id'] ?>">
                            <?= $e($name) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="col-md-4 col-lg-2">

                <label class="form-label">
                    <?= $labels['duration'] ?>
                </label>

                <input type="number"
                       min="1"
                       name="courses[__INDEX__][duration]"
                       class="form-control"
                       value="1"
                       required>

            </div>


            <div class="col-md-4 col-lg-2">

                <label class="form-label">
                    <?= $labels['duration_unit'] ?>
                </label>

                <select name="courses[__INDEX__][duration_unit]"
                        class="form-select">

                    <?php foreach ($courseUnits as $unit => $unitName): ?>

                        <option value="<?= $e($unit) ?>"
                            <?= $unit === 'DAYS' ? 'selected' : '' ?>>

                            <?= $e($unitName) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="col-md-4 col-lg-2">

                <label class="form-label">
                    <?= $labels['trainees'] ?>
                </label>

                <input type="number"
                       min="1"
                       name="courses[__INDEX__][number_of_trainees]"
                       class="form-control"
                       value="">

            </div>


            <div class="col-md-6">

                <label class="form-label">
                    <?= $labels['venue'] ?>
                </label>

                <select name="courses[__INDEX__][venue_id]"
                        class="form-select">

                    <option value="">
                        <?= $labels['select_venue'] ?>
                    </option>

                    <?php foreach ($venues as $venue): ?>

                        <?php
                        $venueName = $isArabic
                            ? ($venue['venue_name_ar'] ?: $venue['venue_name'])
                            : $venue['venue_name'];
                        ?>

                        <option value="<?= (int) $venue['venue_id'] ?>">
                            <?= $e($venueName) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>


        <div class="course-content border-top pt-3">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <h6 class="mb-0">
                    <?= $isArabic
                        ? 'محتوى البرنامج التدريبي'
                        : 'Training Programme Content' ?>
                </h6>

                <span class="small text-muted autofill-message"
                      aria-live="polite"></span>

            </div>


            <?php
            $contentSections = [
                [
                    'key' => 'course_introduction',
                    'arabic_key' => 'course_introduction_ar',
                    'label' => $labels['introduction'],
                    'rows' => 3
                ],
                [
                    'key' => 'objectives',
                    'arabic_key' => 'objectives_ar',
                    'label' => $labels['objectives'],
                    'rows' => 3
                ],
                [
                    'key' => 'target_audience',
                    'arabic_key' => 'target_audience_ar',
                    'label' => $labels['audience'],
                    'rows' => 3
                ],
                [
                    'key' => 'course_outlines',
                    'arabic_key' => 'course_outlines_ar',
                    'label' => $labels['outlines'],
                    'rows' => 5
                ]
            ];
            ?>

            <?php foreach ($contentSections as $section): ?>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        <?= $section['label'] ?>
                    </label>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label small text-muted">
                                <?= $labels['english'] ?>
                            </label>

                            <textarea
                                name="courses[__INDEX__][<?= $e($section['key']) ?>]"
                                class="form-control"
                                rows="<?= (int) $section['rows'] ?>"></textarea>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label small text-muted">
                                <?= $labels['arabic'] ?>
                            </label>

                            <textarea
                                name="courses[__INDEX__][<?= $e($section['arabic_key']) ?>]"
                                class="form-control"
                                rows="<?= (int) $section['rows'] ?>"
                                dir="rtl"></textarea>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</template>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('quotationForm');

    if (!form) {
        return;
    }

    const courseContainer = document.getElementById('courseItems');
    const template = document.getElementById('courseItemTemplate');
    const addCourseBtn = document.getElementById('addCourseBtn');

    const customerSelect = document.getElementById('customer_id');
    const contactSelect = document.getElementById('contact_id');
    const orderSelect = document.getElementById('order_id');

    const courseDetailsUrl = form.dataset.courseDetailsUrl;
    const contactsUrl = form.dataset.contactsUrl;
    const ordersUrl = form.dataset.ordersUrl;

    let nextCourseIndex = Math.max(
        -1,
        ...Array.from(courseContainer.querySelectorAll('.course-item'))
            .map(item => Number(item.dataset.index) || 0)
    ) + 1;


    /**
     * Update course headings.
     */
    function updateCourseHeadings() {

        const items = courseContainer.querySelectorAll('.course-item');

        items.forEach(function (item, position) {

            const heading = item.querySelector('.course-heading');

            if (heading) {
                heading.textContent =
                    <?= json_encode($isArabic ? 'الدورة ' : 'Course ') ?> +
                    (position + 1);
            }

            const removeButton = item.querySelector('.remove-course-btn');

            if (removeButton) {
                removeButton.disabled = items.length <= 1;
            }

        });
    }


    /**
     * Add a new course section.
     */
    function addCourse() {

        const index = nextCourseIndex++;

        const html = template.innerHTML.replace(
            /__INDEX__/g,
            String(index)
        );

        courseContainer.insertAdjacentHTML('beforeend', html);

        updateCourseHeadings();

        const newItem = courseContainer.lastElementChild;

        const select = newItem.querySelector('.course-select');

        if (select) {
            select.focus();
        }
    }


    /**
     * Remove a course section.
     */
    courseContainer.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-course-btn');

        if (!button) {
            return;
        }

        const items = courseContainer.querySelectorAll('.course-item');

        if (items.length <= 1) {
            return;
        }

        const item = button.closest('.course-item');

        if (item) {
            item.remove();
        }

        updateCourseHeadings();
    });


    /**
     * Add course button.
     */
    addCourseBtn.addEventListener('click', addCourse);


    /**
     * Load master course information when a course is selected.
     *
     * Only empty fields are populated, so existing user edits
     * are not overwritten when the same course is selected again.
     */
    courseContainer.addEventListener('change', async function (event) {

        const select = event.target.closest('.course-select');

        if (!select) {
            return;
        }

        const item = select.closest('.course-item');

        if (!item) {
            return;
        }

        const courseId = select.value;

        if (!courseId) {
            return;
        }

        const message = item.querySelector('.autofill-message');

        const setMessage = function (text, isError = false) {

            if (!message) {
                return;
            }

            message.textContent = text;
            message.classList.toggle('text-danger', isError);
            message.classList.toggle('text-success', !isError);

        };

        setMessage(
            <?= json_encode($labels['loading']) ?>
        );

        try {

            const response = await fetch(
                courseDetailsUrl + encodeURIComponent(courseId) + '/details',
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success || !result.course) {
                throw new Error(
                    result.message || 'Unable to retrieve course details.'
                );
            }

            const course = result.course;

            const fields = {
                course_introduction: course.description,
                course_introduction_ar: course.description_ar,
                objectives: course.objectives,
                objectives_ar: course.objectives_ar,
                target_audience: course.target_audience,
                target_audience_ar: course.target_audience_ar,
                course_outlines: course.course_outlines,
                course_outlines_ar: course.course_outlines_ar
            };

            Object.entries(fields).forEach(function ([field, value]) {

                const input = item.querySelector(
                    '[name$="[' + field + ']"]'
                );

                if (
                    input &&
                    input.value.trim() === '' &&
                    value !== null &&
                    value !== undefined
                ) {
                    input.value = value;
                }

            });

            setMessage(
                <?= json_encode($labels['autofill']) ?>
            );

        } catch (error) {

            console.error('Course autofill error:', error);

            setMessage(
                <?= json_encode($labels['autofill_error']) ?>,
                true
            );

        }

    });


    /**
     * Populate a select element.
     */
    function populateSelect(select, items, valueField, textCallback, placeholder) {

        select.innerHTML = '';

        const emptyOption = document.createElement('option');

        emptyOption.value = '';
        emptyOption.textContent = placeholder;

        select.appendChild(emptyOption);

        items.forEach(function (item) {

            const option = document.createElement('option');

            option.value = item[valueField];
            option.textContent = textCallback(item);

            select.appendChild(option);

        });

    }


    /**
     * Load customer contacts and related orders.
     */
    async function loadCustomerData(customerId) {

        populateSelect(
            contactSelect,
            [],
            'contact_id',
            () => '',
            <?= json_encode($labels['select_contact']) ?>
        );

        populateSelect(
            orderSelect,
            [],
            'order_id',
            () => '',
            <?= json_encode($labels['select_order']) ?>
        );

        if (!customerId) {
            return;
        }

        try {

            const [contactsResponse, ordersResponse] = await Promise.all([

                fetch(
                    contactsUrl + encodeURIComponent(customerId) + '/contacts',
                    {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    }
                ),

                fetch(
                    ordersUrl + encodeURIComponent(customerId) + '/orders',
                    {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    }
                )

            ]);

            if (!contactsResponse.ok || !ordersResponse.ok) {
                throw new Error('Could not load customer information.');
            }

            const contactsResult = await contactsResponse.json();
            const ordersResult = await ordersResponse.json();

            if (!contactsResult.success || !ordersResult.success) {
                throw new Error('Could not load customer information.');
            }

            const contacts = contactsResult.contacts || [];
            const orders = ordersResult.orders || [];

            populateSelect(
                contactSelect,
                contacts,
                'contact_id',
                function (contact) {

                    return <?= json_encode($isArabic) ?>
                        ? (contact.full_name_ar || contact.full_name)
                        : contact.full_name;

                },
                <?= json_encode($labels['select_contact']) ?>
            );

            populateSelect(
                orderSelect,
                orders,
                'order_id',
                function (order) {

                    return order.order_number +
                        (order.subject ? ' - ' + order.subject : '');

                },
                <?= json_encode($labels['select_order']) ?>
            );

            if (contacts.length === 0) {
                contactSelect.options[0].textContent =
                    <?= json_encode($labels['no_contact']) ?>;
            }

            if (orders.length === 0) {
                orderSelect.options[0].textContent =
                    <?= json_encode($labels['no_order']) ?>;
            }

        } catch (error) {

            console.error('Customer data loading error:', error);

        }

    }


    /**
     * Customer selection event.
     */
    customerSelect.addEventListener('change', function () {
        loadCustomerData(this.value);
    });


    /**
     * Initialize course headings.
     */
    updateCourseHeadings();


    /**
     * Check that at least one course item is selected.
     */
    form.addEventListener('submit', function (event) {

        const items = courseContainer.querySelectorAll('.course-item');

        let hasSelectedCourse = false;

        items.forEach(function (item) {

            const select = item.querySelector('.course-select');

            if (select && select.value !== '') {
                hasSelectedCourse = true;
            }

        });

        if (!hasSelectedCourse) {

            event.preventDefault();

            alert(
                <?= json_encode($labels['empty_courses']) ?>
            );

        }

    });

});
</script>
