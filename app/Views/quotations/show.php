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

</div>
