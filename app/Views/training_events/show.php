<?php
declare(strict_types=1);

/**
 * Training Event Details
 *
 * Expected variables:
 * - $event
 * - $flash
 * - $currentUser
 */

$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$baseUrl = rtrim(BASE_URL, '/');

$eventId = (int) ($event['event_id'] ?? 0);

$eventNumber = $event['event_number'] ?? '';

$courseTitle = $isArabic
    ? (
        $event['course_title_ar']
        ?? $event['course_title']
        ?? ''
    )
    : (
        $event['course_title']
        ?? $event['course_title_ar']
        ?? ''
    );

$quotationNumber = $event['quotation_number'] ?? '';

$customerName = $isArabic
    ? (
        $event['customer_name_ar']
        ?? $event['customer_name']
        ?? ''
    )
    : (
        $event['customer_name']
        ?? $event['customer_name_ar']
        ?? ''
    );

$venueName = $isArabic
    ? (
        $event['venue_name_ar']
        ?? $event['venue_name']
        ?? ''
    )
    : (
        $event['venue_name']
        ?? $event['venue_name_ar']
        ?? ''
    );

$eventSource = !empty($event['quotation_course_id'])
    ? 'QUOTATION'
    : 'DIRECT';

$sourceLabel = $eventSource === 'QUOTATION'
    ? ($isArabic ? 'مرتبط بعرض سعر' : 'Quotation Based')
    : ($isArabic ? 'مباشر' : 'Direct');

$status = strtoupper(
    (string) ($event['status'] ?? 'PLANNED')
);

$statusLabels = [
    'PLANNED' => $isArabic ? 'مخطط' : 'Planned',
    'CONFIRMED' => $isArabic ? 'مؤكد' : 'Confirmed',
    'IN_PROGRESS' => $isArabic ? 'قيد التنفيذ' : 'In Progress',
    'COMPLETED' => $isArabic ? 'مكتمل' : 'Completed',
    'CANCELLED' => $isArabic ? 'ملغي' : 'Cancelled',
];

$statusColors = [
    'PLANNED' => 'secondary',
    'CONFIRMED' => 'primary',
    'IN_PROGRESS' => 'warning',
    'COMPLETED' => 'success',
    'CANCELLED' => 'danger',
];

$statusLabel = $statusLabels[$status]
    ?? $status;

$statusColor = $statusColors[$status]
    ?? 'secondary';

$flashMessage = '';
$flashType = 'info';

if (is_array($flash ?? null)) {
    $flashMessage = (string) ($flash['message'] ?? '');
    $flashType = (string) ($flash['type'] ?? 'info');
}

$currencyCode = $event['public_currency_code'] ?? '';

$currencySymbol = $event['currency_symbol']
    ?? $currencyCode;

$fee = $event['public_fee_per_participant'] ?? null;

?>

<div
    class="container-fluid py-3"
    dir="<?= $isArabic ? 'rtl' : 'ltr' ?>"
>

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h3 class="mb-1">
                <?= $isArabic
                    ? 'تفاصيل الفعالية التدريبية'
                    : 'Training Event Details' ?>
            </h3>

            <p class="text-muted mb-0">
                <?= $e($eventNumber) ?>
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            <a
                href="<?= $e($baseUrl) ?>/training-events"
                class="btn btn-outline-secondary"
            >
                <?= $isArabic
                    ? 'العودة إلى القائمة'
                    : 'Back to List' ?>
            </a>

            <a
                href="<?= $e($baseUrl) ?>/training-events/<?= $eventId ?>/edit"
                class="btn btn-primary"
            >
                <?= $isArabic
                    ? 'تعديل الفعالية'
                    : 'Edit Event' ?>
            </a>

        </div>

    </div>


    <!-- FLASH MESSAGE -->
    <?php if ($flashMessage !== ''): ?>

        <div
            class="alert alert-<?= $e($flashType) ?> alert-dismissible fade show"
            role="alert"
        >

            <?= $e($flashMessage) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="<?= $isArabic ? 'إغلاق' : 'Close' ?>"
            ></button>

        </div>

    <?php endif; ?>


    <!-- EVENT INFORMATION -->
    <div class="card mb-4">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic
                    ? 'المعلومات الأساسية'
                    : 'Event Information' ?>
            </strong>

        </div>

        <div class="card-body">

            <div class="row g-4">

                <!-- EVENT NUMBER -->
                <div class="col-md-4">

                    <label class="form-label text-muted">
                        <?= $isArabic
                            ? 'رقم الفعالية'
                            : 'Event Number' ?>
                    </label>

                    <div class="fw-semibold">
                        <?= $e($eventNumber) ?>
                    </div>

                </div>


                <!-- COURSE -->
                <div class="col-md-8">

                    <label class="form-label text-muted">
                        <?= $isArabic
                            ? 'الدورة التدريبية'
                            : 'Training Course' ?>
                    </label>

                    <div class="fw-semibold">
                        <?= $e($courseTitle) ?>
                    </div>

                </div>


                <!-- SOURCE -->
                <div class="col-md-4">

                    <label class="form-label text-muted">
                        <?= $isArabic
                            ? 'مصدر الفعالية'
                            : 'Event Source' ?>
                    </label>

                    <div>
                        <span class="badge bg-info text-dark">
                            <?= $e($sourceLabel) ?>
                        </span>
                    </div>

                </div>


                <!-- STATUS -->
                <div class="col-md-4">

                    <label class="form-label text-muted">
                        <?= $isArabic
                            ? 'الحالة'
                            : 'Status' ?>
                    </label>

                    <div>
                        <span class="badge bg-<?= $e($statusColor) ?>">
                            <?= $e($statusLabel) ?>
                        </span>
                    </div>

                </div>


                <!-- QUOTATION -->
                <?php if ($eventSource === 'QUOTATION'): ?>

                    <div class="col-md-4">

                        <label class="form-label text-muted">
                            <?= $isArabic
                                ? 'رقم عرض السعر'
                                : 'Quotation Number' ?>
                        </label>

                        <div class="fw-semibold">
                            <?= $e($quotationNumber ?: '—') ?>
                        </div>

                    </div>


                    <!-- CUSTOMER -->
                    <div class="col-md-4">

                        <label class="form-label text-muted">
                            <?= $isArabic
                                ? 'العميل'
                                : 'Customer' ?>
                        </label>

                        <div>
                            <?= $e($customerName ?: '—') ?>
                        </div>

                    </div>

                <?php endif; ?>


                <!-- START DATE -->
                <div class="col-md-4">

                    <label class="form-label text-muted">
                        <?= $isArabic
                            ? 'تاريخ البداية'
                            : 'Start Date' ?>
                    </label>

                    <div>
                        <?= $e($event['start_date'] ?: '—') ?>
                    </div>

                </div>


                <!-- END DATE -->
                <div class="col-md-4">

                    <label class="form-label text-muted">
                        <?= $isArabic
                            ? 'تاريخ النهاية'
                            : 'End Date' ?>
                    </label>

                    <div>
                        <?= $e($event['end_date'] ?: '—') ?>
                    </div>

                </div>


                <!-- VENUE -->
                <div class="col-md-4">

                    <label class="form-label text-muted">
                        <?= $isArabic
                            ? 'مكان التدريب'
                            : 'Training Venue' ?>
                    </label>

                    <div>
                        <?= $e($venueName ?: '—') ?>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- PUBLIC PRICING -->
    <div class="card mb-4">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic
                    ? 'رسوم المشاركة العامة'
                    : 'Public Participation Fee' ?>
            </strong>

        </div>

        <div class="card-body">

            <?php if ($fee !== null && $fee !== ''): ?>

                <div class="row">

                    <div class="col-md-4">

                        <label class="form-label text-muted">
                            <?= $isArabic
                                ? 'الرسوم لكل مشارك'
                                : 'Fee Per Participant' ?>
                        </label>

                        <div class="fs-4 fw-semibold">
                            <?= $e(number_format((float) $fee, 2)) ?>
                            <?= $e($currencySymbol) ?>
                        </div>

                    </div>

                    <div class="col-md-4">

                        <label class="form-label text-muted">
                            <?= $isArabic
                                ? 'العملة'
                                : 'Currency' ?>
                        </label>

                        <div class="fw-semibold">
                            <?= $e($currencyCode ?: '—') ?>
                        </div>

                    </div>

                </div>

            <?php else: ?>

                <p class="text-muted mb-0">
                    <?= $isArabic
                        ? 'لم يتم تحديد رسوم المشاركة العامة.'
                        : 'No public participation fee has been specified.' ?>
                </p>

            <?php endif; ?>

        </div>

    </div>


    <!-- NOTES -->
    <?php if (!empty($event['notes'])): ?>

        <div class="card mb-4">

            <div class="card-header bg-white py-3">

                <strong>
                    <?= $isArabic
                        ? 'ملاحظات'
                        : 'Notes' ?>
                </strong>

            </div>

            <div class="card-body">

                <?= nl2br($e($event['notes'])) ?>

            </div>

        </div>

    <?php endif; ?>


</div>
