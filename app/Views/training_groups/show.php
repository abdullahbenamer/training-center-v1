<?php
declare(strict_types=1);

$h = static function ($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$groupId = (int)($group['group_id'] ?? 0);

$language = $_SESSION['lang'] ?? 'en';
$isArabic = ($language === 'ar');
$dir = $isArabic ? 'rtl' : 'ltr';

$groupNumber = $group['group_number'] ?? '';
$groupName = $group['group_name'] ?? '';
$groupNameAr = $group['group_name_ar'] ?? '';

$customerId = $group['customer_id'] ?? null;
$isPublic = ($customerId === null || (int)$customerId === 0);

$customerName = $group['customer_name'] ?? '';
$customerNameAr = $group['customer_name_ar'] ?? '';

$eventNumber = $group['event_number'] ?? '';
$courseTitle = $group['course_title'] ?? '';
$courseTitleAr = $group['course_title_ar'] ?? '';

$startDate = $group['start_date'] ?? null;
$endDate = $group['end_date'] ?? null;

$venueName = $group['venue_name'] ?? '';
$venueNameAr = $group['venue_name_ar'] ?? '';

$expectedParticipants = (int)($group['expected_participants'] ?? 0);
$participantCount = (int)($group['participant_count'] ?? 0);

$fee = $group['agreed_fee_per_participant'] ?? null;
$currencyCode = $group['currency_code'] ?? '';
$currencySymbol = $group['currency_symbol'] ?? '';

$status = strtoupper((string)($group['status'] ?? 'ACTIVE'));

$notes = $group['notes'] ?? '';

$statusClasses = [
    'ACTIVE' => 'success',
    'COMPLETED' => 'primary',
    'CANCELLED' => 'danger',
];

$statusLabels = [
    'ACTIVE' => $isArabic ? 'نشطة' : 'Active',
    'COMPLETED' => $isArabic ? 'مكتملة' : 'Completed',
    'CANCELLED' => $isArabic ? 'ملغاة' : 'Cancelled',
];

$statusClass = $statusClasses[$status] ?? 'secondary';
$statusLabel = $statusLabels[$status] ?? $status;

$displayCourse = $isArabic && trim((string)$courseTitleAr) !== ''
    ? $courseTitleAr
    : $courseTitle;

$displayCustomer = $isArabic && trim((string)$customerNameAr) !== ''
    ? $customerNameAr
    : $customerName;

$displayVenue = $isArabic && trim((string)$venueNameAr) !== ''
    ? $venueNameAr
    : $venueName;

$displayGroupName = $isArabic && trim((string)$groupNameAr) !== ''
    ? $groupNameAr
    : $groupName;

$formattedFee = $fee !== null && $fee !== ''
    ? number_format((float)$fee, 2)
    : '—';

$feeDisplay = '—';

if ($fee !== null && $fee !== '') {
    $feeDisplay = trim(
        ($currencySymbol !== '' ? $currencySymbol . ' ' : '') .
        $formattedFee .
        ($currencyCode !== '' ? ' ' . $currencyCode : '')
    );
}

$dateFormat = static function ($date): string {
    if (empty($date)) {
        return '—';
    }

    $timestamp = strtotime((string)$date);

    return $timestamp !== false
        ? date('d M Y', $timestamp)
        : '—';
};

?>

<div class="container-fluid" dir="<?= $dir ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h4 class="mb-1">
                <?= $isArabic ? 'تفاصيل المجموعة التدريبية' : 'Training Group Details' ?>
            </h4>

            <div class="text-muted small">
                <?= $h($groupNumber) ?>
            </div>
        </div>

        <div class="d-flex gap-2">

            <a href="<?= BASE_URL ?>/training-groups"
               class="btn btn-outline-secondary">
                <?= $isArabic ? 'العودة إلى المجموعات' : 'Back to Groups' ?>
            </a>

            <a href="<?= BASE_URL ?>/training-groups/<?= $groupId ?>/edit"
               class="btn btn-primary">
                <?= $isArabic ? 'تعديل المجموعة' : 'Edit Group' ?>
            </a>
<a
    href="<?= BASE_URL ?>/training-groups/<?= (int) $group['group_id'] ?>/enrollments"
    class="btn btn-primary"
>
    <?= ($_SESSION['lang'] ?? 'en') === 'ar'
        ? 'إضافة المشاركين'
        : 'ADD PARTICIPANTS'
    ?>
</a>
        </div>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= $h($flash['type'] ?? 'info') ?> alert-dismissible fade show">

            <?= $h($flash['message'] ?? '') ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    <?php endif; ?>

    <!-- GROUP SUMMARY -->
    <div class="card mb-4">
        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'رقم المجموعة' : 'GROUP NUMBER' ?>
                    </div>

                    <h3 class="mb-2">
                        <?= $h($groupNumber) ?>
                    </h3>

                    <?php if (trim((string)$displayGroupName) !== ''): ?>
                        <div class="fs-5">
                            <?= $h($displayGroupName) ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-2">

                        <?php if ($isPublic): ?>
                            <span class="badge bg-info text-dark">
                                <?= $isArabic ? 'مجموعة عامة' : 'PUBLIC GROUP' ?>
                            </span>
                        <?php else: ?>
                            <span class="badge bg-primary">
                                <?= $isArabic ? 'مجموعة شركة' : 'CORPORATE GROUP' ?>
                            </span>
                        <?php endif; ?>

                        <span class="badge bg-<?= $statusClass ?>">
                            <?= $h($statusLabel) ?>
                        </span>

                    </div>

                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">

                    <div class="text-muted small">
                        <?= $isArabic ? 'عدد المشاركين' : 'PARTICIPANTS' ?>
                    </div>

                    <div class="display-6">
                        <?= $participantCount ?>
                        <span class="text-muted fs-5">
                            / <?= $expectedParticipants ?>
                        </span>
                    </div>

                    <div class="small text-muted">
                        <?= $isArabic ? 'الفعلي / المتوقع' : 'Actual / Expected' ?>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <div class="row">

        <!-- EVENT INFORMATION -->
        <div class="col-lg-7">

            <div class="card mb-4">

                <div class="card-header">
                    <strong>
                        <?= $isArabic ? 'معلومات الدورة والفعالية' : 'TRAINING EVENT INFORMATION' ?>
                    </strong>
                </div>

                <div class="card-body">

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">
                            <?= $isArabic ? 'رقم الفعالية' : 'Event Number' ?>
                        </div>

                        <div class="col-sm-8 fw-semibold">
                            <?= $h($eventNumber) ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">
                            <?= $isArabic ? 'الدورة التدريبية' : 'Training Course' ?>
                        </div>

                        <div class="col-sm-8 fw-bold text-primary">
                            <?= $h($displayCourse) ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">
                            <?= $isArabic ? 'تاريخ البداية' : 'Start Date' ?>
                        </div>

                        <div class="col-sm-8">
                            <?= $h($dateFormat($startDate)) ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">
                            <?= $isArabic ? 'تاريخ النهاية' : 'End Date' ?>
                        </div>

                        <div class="col-sm-8">
                            <?= $h($dateFormat($endDate)) ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-sm-4 text-muted">
                            <?= $isArabic ? 'مكان التدريب' : 'Venue' ?>
                        </div>

                        <div class="col-sm-8">
                            <?= $h(trim((string)$displayVenue) !== '' ? $displayVenue : '—') ?>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- CUSTOMER INFORMATION -->
        <div class="col-lg-5">

            <div class="card mb-4">

                <div class="card-header">
                    <strong>
                        <?= $isArabic ? 'معلومات العميل' : 'CUSTOMER INFORMATION' ?>
                    </strong>
                </div>

                <div class="card-body">

                    <?php if ($isPublic): ?>

                        <div class="text-center py-4">

                            <div class="fs-5 fw-semibold">
                                <?= $isArabic ? 'مشاركون أفراد' : 'Individual Participants' ?>
                            </div>

                            <div class="text-muted small mt-2">
                                <?= $isArabic
                                    ? 'هذه المجموعة مخصصة للمشاركين الأفراد وليست مرتبطة بشركة محددة.'
                                    : 'This group is intended for individual participants and is not associated with a specific company.' ?>
                            </div>

                        </div>

                    <?php else: ?>

                        <div class="mb-3">

                            <div class="text-muted small mb-1">
                                <?= $isArabic ? 'اسم الشركة / العميل' : 'Customer / Company Name' ?>
                            </div>

                            <div class="fs-5 fw-semibold">
                                <?= $h($displayCustomer) ?>
                            </div>

                        </div>

                        <hr>

                        <div class="mb-2">

                            <div class="text-muted small">
                                <?= $isArabic ? 'نوع المجموعة' : 'Group Type' ?>
                            </div>

                            <div>
                                <?= $isArabic ? 'مجموعة خاصة بشركة' : 'Corporate Group' ?>
                            </div>

                        </div>

                    <?php endif; ?>

                </div>
            </div>

            <!-- PRICING -->
            <div class="card mb-4">

                <div class="card-header">
                    <strong>
                        <?= $isArabic ? 'معلومات الرسوم' : 'PRICING INFORMATION' ?>
                    </strong>
                </div>

                <div class="card-body">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'الرسوم لكل مشارك' : 'Fee Per Participant' ?>
                    </div>

                    <div class="fs-4 fw-semibold">
                        <?= $h($feeDisplay) ?>
                    </div>

                    <?php if ($isPublic): ?>
                        <div class="small text-muted mt-2">
                            <?= $isArabic
                                ? 'الرسوم المعروضة هي الرسوم المخزنة لهذه المجموعة.'
                                : 'This is the fee stored for this public group.' ?>
                        </div>
                    <?php else: ?>
                        <div class="small text-muted mt-2">
                            <?= $isArabic
                                ? 'الرسوم المتفق عليها لهذه المجموعة.'
                                : 'Negotiated fee for this corporate group.' ?>
                        </div>
                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

    <!-- NOTES -->
    <div class="card mb-4">

        <div class="card-header">
            <strong>
                <?= $isArabic ? 'ملاحظات إضافية' : 'ADDITIONAL NOTES' ?>
            </strong>
        </div>

        <div class="card-body">

            <?php if (trim((string)$notes) !== ''): ?>

                <div style="white-space: pre-wrap;"><?= $h($notes) ?></div>

            <?php else: ?>

                <div class="text-muted">
                    <?= $isArabic ? 'لا توجد ملاحظات.' : 'No additional notes.' ?>
                </div>

            <?php endif; ?>

        </div>

    </div>

    <!-- FOOTER ACTIONS -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="<?= BASE_URL ?>/training-groups"
           class="btn btn-outline-secondary">
            <?= $isArabic ? 'العودة إلى المجموعات' : 'Back to Groups' ?>
        </a>

        <a href="<?= BASE_URL ?>/training-groups/<?= $groupId ?>/edit"
           class="btn btn-primary">
            <?= $isArabic ? 'تعديل المجموعة' : 'Edit Group' ?>
        </a>

    </div>

</div>
