<?php
declare(strict_types=1);

$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';
$baseUrl = rtrim(BASE_URL, '/');

$e = static fn($value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$quotationId = (int) ($quotation['quotation_id'] ?? 0);

// Index the latest acceptance decision by quotation course item.
$acceptanceByCourse = [];

foreach ($courseAcceptanceStatus ?? [] as $acceptanceStatus) {
    $acceptanceByCourse[
        (int) $acceptanceStatus['quotation_course_id']
    ] = $acceptanceStatus;
}

$acceptanceHistory = $acceptanceHistory ?? [];

$customerName = $isArabic
    ? (
        $quotation['customer_name_ar']
        ?? $quotation['customer_name']
        ?? ''
    )
    : (
        $quotation['customer_name']
        ?? $quotation['customer_name_ar']
        ?? ''
    );

$contactName = $isArabic
    ? (
        $quotation['contact_name_ar']
        ?? $quotation['contact_name']
        ?? ''
    )
    : (
        $quotation['contact_name']
        ?? $quotation['contact_name_ar']
        ?? ''
    );

$statusName = $isArabic
    ? (
        $quotation['status_name_ar']
        ?? $quotation['status_name']
        ?? ''
    )
    : (
        $quotation['status_name']
        ?? $quotation['status_name_ar']
        ?? ''
    );

$flashType = $flash['type'] ?? '';
$flashMessage = $flash['message'] ?? '';

$durationUnits = [
    'HOURS' => $isArabic ? 'ساعة' : 'Hours',
    'DAYS' => $isArabic ? 'يوم' : 'Days',
    'WEEKS' => $isArabic ? 'أسبوع' : 'Weeks',
    'MONTHS' => $isArabic ? 'شهر' : 'Months',
];

$courseFields = [
    [
        'en' => 'Course Introduction',
        'ar' => 'مقدمة الدورة',
        'field' => 'course_introduction',
        'arabic_field' => 'course_introduction_ar',
    ],
    [
        'en' => 'Objectives',
        'ar' => 'الأهداف',
        'field' => 'objectives',
        'arabic_field' => 'objectives_ar',
    ],
    [
        'en' => 'Target Audience',
        'ar' => 'الفئة المستهدفة',
        'field' => 'target_audience',
        'arabic_field' => 'target_audience_ar',
    ],
    [
        'en' => 'Course Outlines',
        'ar' => 'محاور الدورة',
        'field' => 'course_outlines',
        'arabic_field' => 'course_outlines_ar',
    ],
];
?>

<div class="container-fluid py-3" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="mb-1">
                <?= $isArabic ? 'تفاصيل عرض السعر' : 'Quotation Details' ?>
            </h3>

            <p class="text-muted mb-0">
                <?= $e($quotation['quotation_number'] ?? '') ?>
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a
                href="<?= $e($baseUrl) ?>/quotations"
                class="btn btn-outline-secondary"
            >
                <?= $isArabic ? 'العودة إلى القائمة' : 'Back to List' ?>
            </a>

            <a
                href="<?= $e($baseUrl) ?>/quotations/<?= $quotationId ?>/edit"
                class="btn btn-primary"
            >
                <?= $isArabic ? 'تعديل العرض' : 'Edit Quotation' ?>
            </a>
        </div>
    </div>

    <?php if ($flashMessage !== ''): ?>
        <div class="alert alert-<?= $e($flashType ?: 'info') ?> alert-dismissible fade show" role="alert">
            <?= $e($flashMessage) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="<?= $isArabic ? 'إغلاق' : 'Close' ?>"></button>
        </div>
    <?php endif; ?>

    <!-- QUOTATION INFORMATION -->
    <div class="card mb-4">
        <div class="card-header bg-white py-3">
            <strong>
                <?= $isArabic ? 'معلومات عرض السعر' : 'Quotation Information' ?>
            </strong>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label text-muted">
                        <?= $isArabic ? 'رقم العرض' : 'Quotation Number' ?>
                    </label>
                    <div class="fw-semibold">
                        <?= $e($quotation['quotation_number'] ?? '') ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-muted">
                        <?= $isArabic ? 'العميل' : 'Customer' ?>
                    </label>
                    <div class="fw-semibold">
                        <?= $e($customerName) ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-muted">
                        <?= $isArabic ? 'الشخص المسؤول' : 'Contact Person' ?>
                    </label>
                    <div>
                        <?= $e($contactName ?: '—') ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-muted">
                        <?= $isArabic ? 'تاريخ العرض' : 'Quotation Date' ?>
                    </label>
                    <div>
                        <?= $e($quotation['quotation_date'] ?? '—') ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-muted">
                        <?= $isArabic ? 'صالح حتى' : 'Valid Until' ?>
                    </label>
                    <div>
                        <?= $e($quotation['valid_until'] ?? '—') ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-muted">
                        <?= $isArabic ? 'الحالة' : 'Status' ?>
                    </label>
                    <div>
                        <span class="badge bg-secondary">
                            <?= $e($statusName ?: '—') ?>
                        </span>
                    </div>
                </div>

                <?php if (!empty($quotation['order_number'])): ?>
                    <div class="col-md-4">
                        <label class="form-label text-muted">
                            <?= $isArabic ? 'رقم الطلب' : 'Related Order' ?>
                        </label>
                        <div>
                            <?= $e($quotation['order_number']) ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($quotation['notes'])): ?>
                    <div class="col-12">
                        <label class="form-label text-muted">
                            <?= $isArabic ? 'ملاحظات' : 'Notes' ?>
                        </label>
                        <div class="border rounded p-3">
                            <?= nl2br($e($quotation['notes'])) ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- COURSE ITEMS -->
    <div class="mb-3">
        <h4>
            <?= $isArabic ? 'الدورات التدريبية المدرجة' : 'Quotation Course Items' ?>
        </h4>
        <p class="text-muted mb-0">
            <?= $isArabic
                ? 'تفاصيل الدورات والمحتوى المعتمد في هذا العرض.'
                : 'Course details and content saved as part of this quotation.' ?>
        </p>
    </div>

    <?php if (empty($quotation['courses'])): ?>

        <div class="alert alert-info">
            <?= $isArabic
                ? 'لا توجد دورات مرتبطة بهذا العرض.'
                : 'No course items are associated with this quotation.' ?>
        </div>

    <?php else: ?>

        <?php foreach ($quotation['courses'] as $index => $course): ?>
            <?php
            $courseTitle = $isArabic
                ? (
                    $course['course_title_ar']
                    ?? $course['course_title']
                    ?? ''
                )
                : (
                    $course['course_title']
                    ?? $course['course_title_ar']
                    ?? ''
                );

            $duration = (int) ($course['duration'] ?? 0);
            $durationUnit = strtoupper(
                (string) ($course['duration_unit'] ?? 'DAYS')
            );

            $durationLabel = $durationUnits[$durationUnit] ?? $durationUnit;

            $venueName = $isArabic
                ? (
                    $course['venue_name_ar']
                    ?? $course['venue_name']
                    ?? ''
                )
                : (
                    $course['venue_name']
                    ?? $course['venue_name_ar']
                    ?? ''
                );
            ?>

            <div class="card mb-4">

                <div class="card-header bg-light py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <strong>
                            <?= $isArabic ? 'الدورة رقم' : 'Course Item' ?>
                            <?= $e($index + 1) ?>:
                            <?= $e($courseTitle) ?>
                        </strong>

                        <span class="badge bg-primary">
                            <?= $e($duration) ?>
                            <?= $e($durationLabel) ?>
                        </span>
                    </div>
                </div>

                <div class="card-body">

                    <!-- COURSE SUMMARY -->
                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <label class="form-label text-muted">
                                <?= $isArabic ? 'مدة الدورة' : 'Duration' ?>
                            </label>
                            <div class="fw-semibold">
                                <?= $e($duration) ?>
                                <?= $e($durationLabel) ?>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted">
                                <?= $isArabic ? 'العدد المتوقع للمتدربين' : 'Expected Participants' ?>
                            </label>
                            <div class="fw-semibold">
                                <?= $e($course['number_of_trainees'] ?? '—') ?>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted">
                                <?= $isArabic ? 'مكان التدريب المقترح' : 'Proposed Venue' ?>
                            </label>
                            <div class="fw-semibold">
                                <?= $e($venueName ?: '—') ?>
                            </div>
                        </div>

                    </div>

                    <hr>

                    <!-- BILINGUAL COURSE CONTENT -->
                    <?php foreach ($courseFields as $field): ?>
                        <?php
                        $content = $isArabic
                            ? (
                                $course[$field['arabic_field']]
                                ?? $course[$field['field']]
                                ?? ''
                            )
                            : (
                                $course[$field['field']]
                                ?? $course[$field['arabic_field']]
                                ?? ''
                            );
                        ?>

                        <?php if (trim((string) $content) !== ''): ?>
                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">
                                    <?= $isArabic ? $e($field['ar']) : $e($field['en']) ?>
                                </h6>

                                <div class="border rounded p-3 bg-white"
                                     style="white-space: pre-wrap;">
                                    <?= $e($content) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <!-- BOTTOM ACTIONS -->
    <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
        <a
            href="<?= $e($baseUrl) ?>/quotations"
            class="btn btn-outline-secondary"
        >
            <?= $isArabic ? 'العودة إلى القائمة' : 'Back to List' ?>
        </a>

        <a
            href="<?= $e($baseUrl) ?>/quotations/<?= $quotationId ?>/edit"
            class="btn btn-primary"
        >
            <?= $isArabic ? 'تعديل العرض' : 'Edit Quotation' ?>
        </a>
    </div>


    <!-- CUSTOMER ACCEPTANCE -->
    <div class="card mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <?= $isArabic
                    ? 'تسجيل موافقة العميل'
                    : 'Record Customer Acceptance' ?>
            </h5>
        </div>

        <div class="card-body">

            <p class="text-muted">
                <?= $isArabic
                    ? 'حدد الدورات التي تريد تسجيل قرار العميل بشأنها. يمكنك تسجيل قرار لكل دورة بشكل مستقل.'
                    : 'Select the courses for which you want to record a customer decision. Each course can have an independent decision.' ?>
            </p>

            <form
                method="POST"
                action="<?= $e($baseUrl) ?>/quotations/<?= $quotationId ?>/acceptance"
            >

                <input
                    type="hidden"
                    name="_token"
                    value="<?= $e(Auth::csrfToken()) ?>"
                >

                <div class="row g-3 mb-4">

                    <div class="col-md-4">
                        <label class="form-label">
                            <?= $isArabic ? 'تاريخ الموافقة' : 'Acceptance Date' ?>
                        </label>

                        <input
                            type="date"
                            name="acceptance_date"
                            class="form-control"
                            value="<?= $e(date('Y-m-d')) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <?= $isArabic ? 'قناة الموافقة' : 'Acceptance Channel' ?>
                        </label>

                        <select
                            name="acceptance_channel"
                            id="acceptanceChannel"
                            class="form-select"
                            required
                        >
                            <option value="MANUAL">
                                <?= $isArabic ? 'تسجيل يدوي' : 'Manual Recording' ?>
                            </option>

                            <option value="PORTAL">
                                <?= $isArabic ? 'بوابة العميل' : 'Customer Portal' ?>
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <?= $isArabic ? 'طريقة الموافقة' : 'Acceptance Method' ?>
                        </label>

                        <select
                            name="acceptance_method"
                            id="acceptanceMethod"
                            class="form-select"
                            required
                        >
                            <option value="EMAIL">Email</option>
                            <option value="SIGNED_DOCUMENT">
                                <?= $isArabic ? 'مستند موقع' : 'Signed Document' ?>
                            </option>
                            <option value="PURCHASE_ORDER">
                                <?= $isArabic ? 'أمر شراء' : 'Purchase Order' ?>
                            </option>
                            <option value="PORTAL">
                                <?= $isArabic ? 'بوابة العميل' : 'Customer Portal' ?>
                            </option>
                            <option value="OTHER">
                                <?= $isArabic ? 'أخرى' : 'Other' ?>
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            <?= $isArabic ? 'اسم الشخص الذي وافق' : 'Accepted By' ?>
                        </label>

                        <input
                            type="text"
                            name="accepted_by_name"
                            class="form-control"
                            maxlength="150"
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            <?= $isArabic ? 'البريد الإلكتروني' : 'Email Address' ?>
                        </label>

                        <input
                            type="email"
                            name="accepted_by_email"
                            class="form-control"
                            maxlength="150"
                        >
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            <?= $isArabic ? 'مرجع العميل' : 'Customer Reference' ?>
                        </label>

                        <input
                            type="text"
                            name="customer_reference"
                            class="form-control"
                            maxlength="150"
                            placeholder="<?= $isArabic
                                ? 'مثال: رقم أمر الشراء'
                                : 'e.g. Purchase Order Number' ?>"
                        >
                    </div>

                </div>

                <h6 class="fw-bold mb-3">
                    <?= $isArabic
                        ? 'قرارات الدورات التدريبية'
                        : 'Course Decisions' ?>
                </h6>

                <div class="table-responsive mb-4">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>
                                    <?= $isArabic ? 'الدورة' : 'Course' ?>
                                </th>

                                <th style="width: 220px;">
                                    <?= $isArabic ? 'القرار' : 'Decision' ?>
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($quotation['courses'] as $index => $course): ?>

                            <?php
                            $courseItemId = (int) $course['quotation_course_id'];

                            $latestDecision = $acceptanceByCourse[$courseItemId]['decision']
                                ?? null;

                            $courseTitle = $isArabic
                                ? (
                                    $course['course_title_ar']
                                    ?? $course['course_title']
                                    ?? ''
                                )
                                : (
                                    $course['course_title']
                                    ?? $course['course_title_ar']
                                    ?? ''
                                );
                            ?>

                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        <?= $e($courseTitle) ?>
                                    </div>

                                    <?php if ($latestDecision): ?>
                                        <small class="text-muted">
                                            <?= $isArabic
                                                ? 'القرار السابق: '
                                                : 'Latest decision: ' ?>

                                            <?= $e($latestDecision) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td>

                                    <input
                                        type="hidden"
                                        name="items[<?= $index ?>][quotation_course_id]"
                                        value="<?= $courseItemId ?>"
                                    >

                                    <?php if ($latestDecision === 'ACCEPTED'): ?>

                                        <span class="badge bg-success">
                                            <?= $isArabic ? 'مقبولة' : 'Accepted' ?>
                                        </span>

                                    <?php else: ?>

                                        <select
                                            name="items[<?= $index ?>][decision]"
                                            class="form-select acceptance-decision"
                                        >
                                            <option value="">
                                                <?= $isArabic
                                                    ? '— اختر القرار —'
                                                    : '— Select Decision —' ?>
                                            </option>

                                            <option value="ACCEPTED">
                                                <?= $isArabic ? 'مقبولة' : 'Accepted' ?>
                                            </option>

                                            <option value="REJECTED">
                                                <?= $isArabic ? 'مرفوضة' : 'Rejected' ?>
                                            </option>

                                            <option value="POSTPONED">
                                                <?= $isArabic ? 'مؤجلة' : 'Postponed' ?>
                                            </option>
                                        </select>

                                    <?php endif; ?>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <div class="mb-3">
                    <label class="form-label">
                        <?= $isArabic ? 'ملاحظات' : 'Notes' ?>
                    </label>

                    <textarea
                        name="notes"
                        class="form-control"
                        rows="3"
                    ></textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    <?= $isArabic
                        ? 'حفظ قرارات العميل'
                        : 'Save Customer Decisions' ?>
                </button>

            </form>

        </div>
    </div>


    <!-- ACCEPTANCE HISTORY -->
    <div class="card mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <?= $isArabic
                    ? 'سجل موافقات العميل'
                    : 'Customer Acceptance History' ?>
            </h5>
        </div>

        <div class="card-body">

            <?php if (empty($acceptanceHistory)): ?>

                <div class="alert alert-info mb-0">
                    <?= $isArabic
                        ? 'لم يتم تسجيل أي موافقات حتى الآن.'
                        : 'No acceptance records have been recorded yet.' ?>
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th><?= $isArabic ? 'التاريخ' : 'Date' ?></th>
                                <th><?= $isArabic ? 'الدورة' : 'Course' ?></th>
                                <th><?= $isArabic ? 'القرار' : 'Decision' ?></th>
                                <th><?= $isArabic ? 'الطريقة' : 'Method' ?></th>
                                <th><?= $isArabic ? 'الشخص المسؤول' : 'Accepted By' ?></th>
                                <th><?= $isArabic ? 'مرجع العميل' : 'Customer Reference' ?></th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($acceptanceHistory as $history): ?>

                            <?php
                            $historyCourseTitle = $isArabic
                                ? (
                                    $history['course_title_ar']
                                    ?? $history['course_title']
                                    ?? ''
                                )
                                : (
                                    $history['course_title']
                                    ?? $history['course_title_ar']
                                    ?? ''
                                );

                            $decisionClass = match ($history['decision']) {
                                'ACCEPTED' => 'success',
                                'REJECTED' => 'danger',
                                'POSTPONED' => 'warning',
                                default => 'secondary'
                            };
                            ?>

                            <tr>
                                <td>
                                    <?= $e($history['acceptance_date']) ?>
                                </td>

                                <td>
                                    <?= $e($historyCourseTitle) ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= $decisionClass ?>">
                                        <?= $e($history['decision']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= $e($history['acceptance_method']) ?>
                                </td>

                                <td>
                                    <?= $e($history['accepted_by_name'] ?: '—') ?>
                                </td>

                                <td>
                                    <?= $e($history['customer_reference'] ?: '—') ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const channel = document.getElementById('acceptanceChannel');
    const method = document.getElementById('acceptanceMethod');

    if (!channel || !method) {
        return;
    }

    function synchronizeMethod() {
        if (channel.value === 'PORTAL') {
            method.value = 'PORTAL';
            method.disabled = true;
        } else {
            method.disabled = false;

            if (method.value === 'PORTAL') {
                method.value = 'EMAIL';
            }
        }
    }

    channel.addEventListener('change', synchronizeMethod);

    synchronizeMethod();
});
</script>

</div>
