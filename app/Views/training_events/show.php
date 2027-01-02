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
    dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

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
                class="btn btn-outline-secondary">
                <?= $isArabic
                    ? 'العودة إلى القائمة'
                    : 'Back to List' ?>
            </a>

            <a
                href="<?= $e($baseUrl) ?>/training-events/<?= $eventId ?>/edit"
                class="btn btn-primary">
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
            role="alert">

            <?= $e($flashMessage) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="<?= $isArabic ? 'إغلاق' : 'Close' ?>"></button>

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

    <!-- ==========================================
     EVENT INSTRUCTOR ASSIGNMENTS
========================================== -->

    <div class="card mb-4">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <strong>
                    <?= $isArabic
                        ? 'المدربون المكلفون بالفعالية'
                        : 'Assigned Instructors' ?>
                </strong>

                <span class="badge bg-primary">
                    <?= count($eventInstructors ?? []) ?>
                </span>

            </div>

        </div>

        <div class="card-body">

            <!-- ADD INSTRUCTOR FORM -->

            <?php if (!empty($availableInstructors)): ?>

                <div class="bg-light border rounded p-3 mb-4">

                    <h6 class="fw-bold mb-3">
                        <?= $isArabic
                            ? 'إسناد مدرب إلى الفعالية'
                            : 'Assign Instructor to Event' ?>
                    </h6>

                    <form method="POST"
                        id="instructorAssignmentForm"
                        action="<?= $e($baseUrl) ?>/training-events/<?= $eventId ?>/instructors"
                        data-conflict-url="<?= $e($baseUrl) ?>/training-events/<?= $eventId ?>/instructors/check-conflicts">

                        <input type="hidden"
                            name="_token"
                            value="<?= $e(Auth::csrfToken()) ?>">

                        <div class="row g-3">

                            <!-- INSTRUCTOR -->

                            <div class="col-md-6">

                                <label class="form-label">

                                    <?= $isArabic ? 'المدرب' : 'Instructor' ?>

                                    <span class="text-danger">*</span>

                                </label>

                                <select name="instructor_id"
                                    id="assignmentInstructorId"
                                    class="form-select"
                                    required>

                                    <option value="">

                                        <?= $isArabic
                                            ? 'اختر المدرب'
                                            : 'Select Instructor' ?>

                                    </option>

                                    <?php foreach ($availableInstructors as $available): ?>

                                        <?php
                                        $instructorName = $isArabic &&
                                            !empty($available['full_name_ar'])
                                            ? $available['full_name_ar']
                                            : (
                                                $available['full_name']
                                                ?: $available['full_name_ar']
                                            );
                                        ?>

                                        <option value="<?= (int) $available['instructor_id'] ?>">

                                            <?= $e($available['instructor_code']) ?>
                                            -
                                            <?= $e($instructorName) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <!-- Availability Conflict WARNING PANEL -->

                                <div id="instructorConflictWarning"
                                    class="mt-3"
                                    aria-live="polite">
                                </div>

                            </div>


                            <!-- ROLE -->

                            <div class="col-md-6">

                                <label class="form-label">

                                    <?= $isArabic ? 'الدور' : 'Role' ?>

                                </label>

                                <select name="role" class="form-select">

                                    <option value="LEAD">

                                        <?= $isArabic ? 'مدرب رئيسي' : 'Lead Instructor' ?>

                                    </option>

                                    <option value="SUPPORTING">

                                        <?= $isArabic ? 'مدرب مساعد' : 'Supporting Instructor' ?>

                                    </option>

                                    <option value="GUEST">

                                        <?= $isArabic ? 'محاضر ضيف' : 'Guest Instructor' ?>

                                    </option>

                                </select>

                            </div>


                            <!-- DAILY RATE -->

                            <div class="col-md-4">

                                <label class="form-label">

                                    <?= $isArabic
                                        ? 'الأجر اليومي'
                                        : 'Agreed Daily Rate' ?>

                                    <span class="text-danger">*</span>

                                </label>

                                <input type="number"
                                    name="agreed_daily_rate"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    required>

                            </div>


                            <!-- AGREED DAYS -->

                            <div class="col-md-4">

                                <label class="form-label">

                                    <?= $isArabic
                                        ? 'عدد الأيام'
                                        : 'Agreed Days' ?>

                                    <span class="text-danger">*</span>

                                </label>

                                <input type="number"
                                    name="agreed_days"
                                    class="form-control"
                                    min="0.01"
                                    step="0.01"
                                    required>

                            </div>


                            <!-- CURRENCY -->

                            <div class="col-md-4">

                                <label class="form-label">

                                    <?= $isArabic ? 'العملة' : 'Currency' ?>

                                </label>

                                <select name="currency_code"
                                    class="form-select"
                                    required>

                                    <?php foreach ($currencies ?? [] as $currency): ?>

                                        <option
                                            value="<?= $e($currency['currency_code']) ?>"
                                            <?= $currency['currency_code'] === 'USD'
                                                ? 'selected'
                                                : '' ?>>

                                            <?= $e($currency['currency_code']) ?>
                                            -
                                            <?= $e(
                                                $isArabic &&
                                                    !empty($currency['currency_name_ar'])
                                                    ? $currency['currency_name_ar']
                                                    : $currency['currency_name']
                                            ) ?>

                                        </option>

                                    <?php endforeach; ?>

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
                                        ? 'إسناد المدرب'
                                        : 'Assign Instructor' ?>

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            <?php endif; ?>


            <!-- CURRENT ASSIGNMENTS -->

            <?php if (!empty($eventInstructors)): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>
                                    <?= $isArabic ? 'المدرب' : 'Instructor' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'الدور' : 'Role' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'الأجر اليومي' : 'Daily Rate' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'الأيام' : 'Days' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'الإجمالي المتفق عليه' : 'Agreed Total' ?>
                                </th>

                                <th>
                                    <?= $isArabic ? 'الإجراءات' : 'Actions' ?>
                                </th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($eventInstructors as $assigned): ?>

                                <?php
                                $assignedName = $isArabic &&
                                    !empty($assigned['full_name_ar'])
                                    ? $assigned['full_name_ar']
                                    : (
                                        $assigned['full_name']
                                        ?: $assigned['full_name_ar']
                                    );
                                ?>

                                <tr>

                                    <td>

                                        <div class="fw-semibold">

                                            <?= $e($assignedName) ?>

                                        </div>

                                        <div class="small text-muted">

                                            <?= $e($assigned['instructor_code']) ?>

                                        </div>

                                        <?php if (!empty($assigned['mobile'])): ?>

                                            <div class="small text-muted">

                                                <?= $e($assigned['mobile']) ?>

                                            </div>

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <?php
                                        $roleLabels = [
                                            'LEAD' => $isArabic ? 'مدرب رئيسي' : 'Lead Instructor',
                                            'SUPPORTING' => $isArabic ? 'مدرب مساعد' : 'Supporting Instructor',
                                            'GUEST' => $isArabic ? 'محاضر ضيف' : 'Guest Instructor',
                                        ];

                                        $roleCode = strtoupper(trim((string) ($assigned['role'] ?? '')));
                                        ?>

                                        <?= $e($roleLabels[$roleCode] ?? $assigned['role'] ?? '—') ?>

                                    </td>


                                    <td>

                                        <?= $e(number_format(
                                            (float) $assigned['agreed_daily_rate'],
                                            2
                                        )) ?>

                                        <?= $e($assigned['currency_code']) ?>

                                    </td>


                                    <td>

                                        <?= $e($assigned['agreed_days']) ?>

                                    </td>


                                    <td class="fw-bold text-success">

                                        <?= $e(number_format(
                                            (float) $assigned['total_agreed_amount'],
                                            2
                                        )) ?>

                                        <?= $e($assigned['currency_code']) ?>

                                    </td>


                                    <td>

                                        <?php
                                        $assignmentId = (int) $assigned['event_instructor_id'];
                                        $editFormId = 'assignment-edit-' . $assignmentId;
                                        ?>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            onclick="document.getElementById('<?= $e($editFormId) ?>').classList.toggle('d-none')">

                                            <?= $isArabic ? 'تعديل' : 'Edit' ?>

                                        </button>

                                        <div id="<?= $e($editFormId) ?>"
                                            class="d-none mt-3"
                                            style="min-width:280px;">

                                            <form method="POST"
                                                action="<?= $e($baseUrl) ?>/training-events/<?= $eventId ?>/instructors/<?= $assignmentId ?>/update">

                                                <input type="hidden"
                                                    name="_token"
                                                    value="<?= $e(Auth::csrfToken()) ?>">

                                                <div class="mb-2">

                                                    <label class="form-label">

                                                        <?= $isArabic ? 'الدور' : 'Role' ?>

                                                    </label>

                                                    <select name="role" class="form-select form-select-sm">

                                                        <option value="LEAD"
                                                            <?= $assigned['role'] === 'LEAD' ? 'selected' : '' ?>>

                                                            <?= $isArabic ? 'مدرب رئيسي' : 'Lead Instructor' ?>

                                                        </option>

                                                        <option value="SUPPORTING"
                                                            <?= $assigned['role'] === 'SUPPORTING' ? 'selected' : '' ?>>

                                                            <?= $isArabic ? 'مدرب مساعد' : 'Supporting Instructor' ?>

                                                        </option>

                                                        <option value="GUEST"
                                                            <?= $assigned['role'] === 'GUEST' ? 'selected' : '' ?>>

                                                            <?= $isArabic ? 'محاضر ضيف' : 'Guest Instructor' ?>

                                                        </option>

                                                    </select>

                                                </div>


                                                <div class="mb-2">

                                                    <label class="form-label">

                                                        <?= $isArabic ? 'الأجر اليومي' : 'Daily Rate' ?>

                                                    </label>

                                                    <input type="number"
                                                        name="agreed_daily_rate"
                                                        class="form-control form-control-sm"
                                                        min="0"
                                                        step="0.01"
                                                        value="<?= $e($assigned['agreed_daily_rate']) ?>"
                                                        required>

                                                </div>


                                                <div class="mb-2">

                                                    <label class="form-label">

                                                        <?= $isArabic ? 'عدد الأيام' : 'Agreed Days' ?>

                                                    </label>

                                                    <input type="number"
                                                        name="agreed_days"
                                                        class="form-control form-control-sm"
                                                        min="0.01"
                                                        step="0.01"
                                                        value="<?= $e($assigned['agreed_days']) ?>"
                                                        required>

                                                </div>


                                                <div class="mb-2">

                                                    <label class="form-label">

                                                        <?= $isArabic ? 'العملة' : 'Currency' ?>

                                                    </label>

                                                    <select name="currency_code"
                                                        class="form-select form-select-sm"
                                                        required>

                                                        <?php foreach ($currencies ?? [] as $currency): ?>

                                                            <option
                                                                value="<?= $e($currency['currency_code']) ?>"
                                                                <?= $assigned['currency_code'] === $currency['currency_code']
                                                                    ? 'selected'
                                                                    : '' ?>>

                                                                <?= $e($currency['currency_code']) ?>

                                                            </option>

                                                        <?php endforeach; ?>

                                                    </select>

                                                </div>


                                                <div class="mb-2">

                                                    <label class="form-label">

                                                        <?= $isArabic ? 'ملاحظات' : 'Notes' ?>

                                                    </label>

                                                    <textarea name="notes"
                                                        class="form-control form-control-sm"
                                                        rows="2"><?= $e($assigned['notes'] ?? '') ?></textarea>

                                                </div>


                                                <div class="d-flex gap-2">

                                                    <button type="submit"
                                                        class="btn btn-sm btn-primary">

                                                        <?= $isArabic ? 'حفظ' : 'Save Changes' ?>

                                                    </button>

                                                    <button type="button"
                                                        class="btn btn-sm btn-secondary"
                                                        onclick="document.getElementById('<?= $e($editFormId) ?>').classList.add('d-none')">

                                                        <?= $isArabic ? 'إلغاء' : 'Cancel' ?>

                                                    </button>

                                                </div>

                                            </form>

                                        </div>
                                        <!-- Delete Instructor Assignment -->
                                        <form method="POST"
                                            action="<?= $e($baseUrl) ?>/training-events/<?= $eventId ?>/instructors/<?= $assignmentId ?>/delete"
                                            class="d-inline"
                                            onsubmit="return confirm(this.dataset.confirm);"
                                            data-confirm="<?= $e(
                                                                $isArabic
                                                                    ? 'هل أنت متأكد من حذف إسناد هذا المدرب؟ لا يمكن حذف الإسناد إذا كانت هناك اتفاقية أو مدفوعات مرتبطة به.'
                                                                    : 'Are you sure you want to remove this instructor assignment? Assignments with agreements or payments cannot be deleted.'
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

                    <p class="mb-1">

                        <?= $isArabic
                            ? 'لم يتم إسناد أي مدرب لهذه الفعالية حتى الآن.'
                            : 'No instructors have been assigned to this event yet.' ?>

                    </p>

                </div>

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


<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('instructorAssignmentForm');
    const instructorSelect = document.getElementById('assignmentInstructorId');
    const warningBox = document.getElementById('instructorConflictWarning');

    if (!form || !instructorSelect || !warningBox) return;

    const isArabic = <?= $isArabic ? 'true' : 'false' ?>;

    const csrfToken = <?= json_encode(
        Auth::csrfToken(),
        JSON_HEX_TAG | JSON_HEX_APOS |
        JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const conflictUrl = form.dataset.conflictUrl;

    let checking = false;
    let requestNumber = 0;
    let checkedInstructorId = '';
    let conflictDetected = false;
    let checkCompleted = false;

    function clearWarning() {
        warningBox.replaceChildren();
    }

    function addText(parent, tag, text, className = '') {
        const element = document.createElement(tag);
        element.textContent = text;

        if (className) {
            element.className = className;
        }

        parent.appendChild(element);
        return element;
    }

    function showPanel(message, type = 'info') {
        clearWarning();

        const alert = document.createElement('div');
        alert.className = 'alert alert-' + type + ' mb-0';

        const row = document.createElement('div');
        row.className = 'd-flex justify-content-between align-items-start gap-3';

        const content = document.createElement('div');
        content.className = 'flex-grow-1';
        content.textContent = message;

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'btn-close';
        closeButton.setAttribute(
            'aria-label',
            isArabic ? 'إغلاق' : 'Close'
        );

        closeButton.addEventListener('click', clearWarning);

        row.appendChild(content);
        row.appendChild(closeButton);
        alert.appendChild(row);
        warningBox.appendChild(alert);
    }

    function displayConflicts(data) {

        clearWarning();

        const hasEventConflicts =
            data.events && data.events.length > 0;

        const hasUnavailability =
            data.unavailability && data.unavailability.length > 0;

        if (!data.dates_available) {

            showPanel(
                isArabic
                    ? 'لا يمكن التحقق من التعارضات لأن تاريخ بداية أو نهاية الفعالية غير محدد.'
                    : 'Conflict checking is unavailable because the event start or end date is missing.',
                'warning'
            );

            return true;
        }

        if (!hasEventConflicts && !hasUnavailability) {

            showPanel(
                isArabic
                    ? 'لم يتم العثور على تعارضات في جدول المدرب. يمكنك متابعة الإسناد.'
                    : 'No scheduling conflicts were found. You can proceed with the assignment.',
                'success'
            );

            return false;
        }

        const alert = document.createElement('div');
        alert.className = 'alert alert-warning mb-0';

        const header = document.createElement('div');
        header.className =
            'd-flex justify-content-between align-items-start gap-3 mb-2';

        addText(
            header,
            'strong',
            isArabic
                ? 'تحذير: تم اكتشاف تعارض في الجدول'
                : 'Warning: Scheduling conflicts detected'
        );

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'btn-close';
        closeButton.setAttribute(
            'aria-label',
            isArabic ? 'إغلاق' : 'Close'
        );

        closeButton.addEventListener('click', clearWarning);

        header.appendChild(closeButton);
        alert.appendChild(header);

        if (hasEventConflicts) {

            addText(
                alert,
                'strong',
                isArabic
                    ? 'فعاليات تدريبية متعارضة:'
                    : 'Overlapping Training Events:'
            );

            const list = document.createElement('ul');
            list.className = 'mt-2';

            data.events.forEach(function (event) {

                const item = document.createElement('li');

                const courseName = isArabic
                    ? (event.course_title_ar || event.course_title || '')
                    : (event.course_title || event.course_title_ar || '');

                addText(
                    item,
                    'strong',
                    (event.event_number || '') + ' - ' + courseName
                );

                addText(
                    item,
                    'div',
                    (event.start_date || '') + ' — ' +
                    (event.end_date || ''),
                    'small text-muted'
                );

                list.appendChild(item);
            });

            alert.appendChild(list);
        }

        if (hasUnavailability) {

            addText(
                alert,
                'strong',
                isArabic
                    ? 'فترات عدم التوفر:'
                    : 'Unavailability Periods:'
            );

            const list = document.createElement('ul');
            list.className = 'mt-2';

            data.unavailability.forEach(function (period) {

                const item = document.createElement('li');

                addText(
                    item,
                    'strong',
                    (period.start_date || '') + ' — ' +
                    (period.end_date || '')
                );

                if (period.reason) {
                    addText(
                        item,
                        'div',
                        period.reason,
                        'small text-muted'
                    );
                }

                list.appendChild(item);
            });

            alert.appendChild(list);
        }

        addText(
            alert,
            'p',
            isArabic
                ? 'يرجى مراجعة التعارضات قبل متابعة إسناد المدرب.'
                : 'Please review these conflicts before proceeding.',
            'mt-3 mb-0'
        );

        warningBox.appendChild(alert);

        return true;
    }

    async function checkInstructor(instructorId) {

        const currentRequest = ++requestNumber;

        checkedInstructorId = '';
        checkCompleted = false;
        conflictDetected = false;

        if (!instructorId) {
            clearWarning();
            return;
        }

        checking = true;

        showPanel(
            isArabic
                ? 'جارٍ التحقق من جدول المدرب...'
                : 'Checking instructor schedule...',
            'info'
        );

        try {

            const formData = new FormData();

            formData.append('_token', csrfToken);
            formData.append('instructor_id', instructorId);

            const response = await fetch(conflictUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (currentRequest !== requestNumber) return;

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Conflict check failed.'
                );
            }

            conflictDetected = displayConflicts(result.data);

            checkedInstructorId = instructorId;
            checkCompleted = true;

        } catch (error) {

            if (currentRequest !== requestNumber) return;

            console.error(error);

            showPanel(
                isArabic
                    ? 'تعذر التحقق من جدول المدرب. يرجى المحاولة مرة أخرى.'
                    : 'Unable to check instructor availability. Please try again.',
                'danger'
            );

        } finally {

            if (currentRequest === requestNumber) {
                checking = false;
            }
        }
    }

    // CHECK IMMEDIATELY WHEN AN INSTRUCTOR IS SELECTED.
    instructorSelect.addEventListener('change', function () {
        checkInstructor(this.value);
    });

    // CHECK AGAIN BEFORE SUBMITTING IF NECESSARY.
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        const instructorId = instructorSelect.value;

        if (!instructorId) {
            instructorSelect.reportValidity();
            return;
        }

        if (checking) {

            showPanel(
                isArabic
                    ? 'يرجى الانتظار حتى ينتهي التحقق من جدول المدرب.'
                    : 'Please wait until the schedule check is complete.',
                'info'
            );

            return;
        }

        if (
            !checkCompleted ||
            checkedInstructorId !== instructorId
        ) {

            await checkInstructor(instructorId);

            // Staff reviews the result before submitting.
            return;
        }

    if (conflictDetected) {

    const confirmed = window.confirm(
        isArabic
            ? 'تم اكتشاف تعارض في جدول المدرب. هل تريد المتابعة رغم ذلك؟'
            : 'Scheduling conflicts were detected. Do you still want to proceed?'
    );

    if (!confirmed) return;

    // Tell the server that staff explicitly confirmed.
    let confirmationInput = form.querySelector(
        'input[name="confirm_conflicts"]'
    );

    if (!confirmationInput) {

        confirmationInput = document.createElement('input');

        confirmationInput.type = 'hidden';
        confirmationInput.name = 'confirm_conflicts';

        form.appendChild(confirmationInput);
    }

    confirmationInput.value = '1';

} else {

    // Remove any previous confirmation.
    const confirmationInput = form.querySelector(
        'input[name="confirm_conflicts"]'
    );

    if (confirmationInput) {
        confirmationInput.remove();
    }
}

form.submit();

    });

});
</script>
