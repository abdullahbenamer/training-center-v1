<?php
declare(strict_types=1);

$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';
$baseUrl = rtrim(BASE_URL, '/');

$e = static fn($value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$quotationDateLabel = $isArabic ? 'تاريخ العرض' : 'Quotation Date';
$pageTitle = $isArabic ? 'عروض الأسعار' : 'Quotations';
$createLabel = $isArabic ? 'إنشاء عرض سعر' : 'Create Quotation';

$flashType = $flash['type'] ?? '';
$flashMessage = $flash['message'] ?? '';

$search = $filters['search'] ?? '';
$selectedCustomer = (string) ($filters['customer_id'] ?? '');
$selectedStatus = (string) ($filters['status_id'] ?? '');
?>

<div class="container-fluid py-3" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="mb-1">
                <?= $e($pageTitle) ?>
            </h3>
            <p class="text-muted mb-0">
                <?= $isArabic
                    ? 'إدارة ومتابعة عروض الأسعار'
                    : 'Create, manage, and track quotation documents.' ?>
            </p>
        </div>

        <a href="<?= $e($baseUrl) ?>/quotations/create" class="btn btn-primary">
            <?= $e($createLabel) ?>
        </a>
    </div>

    <?php if ($flashMessage !== ''): ?>
        <div class="alert alert-<?= $e($flashType ?: 'info') ?> alert-dismissible fade show" role="alert">
            <?= $e($flashMessage) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="<?= $isArabic ? 'إغلاق' : 'Close' ?>"></button>
        </div>
    <?php endif; ?>

    <!-- FILTERS -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= $e($baseUrl) ?>/quotations">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label for="search" class="form-label">
                            <?= $isArabic ? 'بحث' : 'Search' ?>
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="search"
                            name="search"
                            value="<?= $e($search) ?>"
                            placeholder="<?= $e(
                                $isArabic
                                    ? 'رقم العرض أو اسم العميل'
                                    : 'Quotation number or customer name'
                            ) ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label for="customer_id" class="form-label">
                            <?= $isArabic ? 'العميل' : 'Customer' ?>
                        </label>
                        <select class="form-select" id="customer_id" name="customer_id">
                            <option value="">
                                <?= $isArabic ? 'جميع العملاء' : 'All Customers' ?>
                            </option>

                            <?php foreach (($customers ?? []) as $customer): ?>
                                <?php
                                $customerId = (string) ($customer['customer_id'] ?? '');
                                $customerName = $isArabic
                                    ? ($customer['customer_name_ar'] ?? $customer['customer_name'] ?? '')
                                    : ($customer['customer_name'] ?? $customer['customer_name_ar'] ?? '');
                                ?>
                                <option
                                    value="<?= $e($customerId) ?>"
                                    <?= $selectedCustomer === $customerId ? 'selected' : '' ?>
                                >
                                    <?= $e($customerName) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="status_id" class="form-label">
                            <?= $isArabic ? 'الحالة' : 'Status' ?>
                        </label>
                        <select class="form-select" id="status_id" name="status_id">
                            <option value="">
                                <?= $isArabic ? 'جميع الحالات' : 'All Statuses' ?>
                            </option>

                            <?php foreach (($statuses ?? []) as $status): ?>
                                <?php
                                $statusId = (string) ($status['quotation_status_id'] ?? '');
                                $statusName = $isArabic
                                    ? ($status['status_name_ar'] ?? $status['status_name'] ?? '')
                                    : ($status['status_name'] ?? $status['status_name_ar'] ?? '');
                                ?>
                                <option
                                    value="<?= $e($statusId) ?>"
                                    <?= $selectedStatus === $statusId ? 'selected' : '' ?>
                                >
                                    <?= $e($statusName) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <?= $isArabic ? 'بحث' : 'Search' ?>
                        </button>

                        <a href="<?= $e($baseUrl) ?>/quotations" class="btn btn-outline-secondary">
                            <?= $isArabic ? 'إعادة' : 'Reset' ?>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- QUOTATIONS TABLE -->
    <div class="card">
        <div class="card-header bg-white py-3">
            <strong>
                <?= $isArabic ? 'قائمة عروض الأسعار' : 'Quotation List' ?>
            </strong>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><?= $isArabic ? 'رقم العرض' : 'Quotation No.' ?></th>
                            <th><?= $isArabic ? 'العميل' : 'Customer' ?></th>
                            <th><?= $isArabic ? 'تاريخ العرض' : 'Quotation Date' ?></th>
                            <th><?= $isArabic ? 'صالح حتى' : 'Valid Until' ?></th>
                            <th><?= $isArabic ? 'عدد الدورات' : 'Courses' ?></th>
                            <th><?= $isArabic ? 'الحالة' : 'Status' ?></th>
                            <th class="text-center"><?= $isArabic ? 'الإجراءات' : 'Actions' ?></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($quotations)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <?= $isArabic
                                        ? 'لا توجد عروض أسعار لعرضها.'
                                        : 'No quotations found.' ?>
                                </td>
                            </tr>
                        <?php else: ?>

                            <?php foreach ($quotations as $quotation): ?>
                                <?php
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

                                $courseCount = $quotation['course_count']
                                    ?? $quotation['courses_count']
                                    ?? 0;

                                $statusCode = strtoupper(
                                    (string) ($quotation['status_code'] ?? '')
                                );

                                $statusClass = match ($statusCode) {
                                    'ACCEPTED' => 'success',
                                    'REJECTED', 'CANCELLED', 'EXPIRED' => 'danger',
                                    'SENT' => 'primary',
                                    'REVISED' => 'warning',
                                    default => 'secondary',
                                };
                                ?>

                                <tr>
                                    <td>
                                        <strong><?= $e($quotation['quotation_number'] ?? '') ?></strong>
                                    </td>

                                    <td><?= $e($customerName) ?></td>

                                    <td><?= $e($quotation['quotation_date'] ?? '') ?></td>

                                    <td>
                                        <?= $e($quotation['valid_until'] ?? '—') ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-light text-dark">
                                            <?= $e($courseCount) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-<?= $e($statusClass) ?>">
                                            <?= $e($statusName ?: '—') ?>
                                        </span>
                                    </td>

                                    <td class="text-center text-nowrap">
                                        <a
                                            href="<?= $e($baseUrl) ?>/quotations/<?= $quotationId ?>"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            <?= $isArabic ? 'عرض' : 'View' ?>
                                        </a>

                                        <a
                                            href="<?= $e($baseUrl) ?>/quotations/<?= $quotationId ?>/edit"
                                            class="btn btn-sm btn-outline-secondary"
                                        >
                                            <?= $isArabic ? 'تعديل' : 'Edit' ?>
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
