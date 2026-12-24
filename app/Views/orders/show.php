<?php

declare(strict_types=1);

$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';

$h = static fn ($value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$order = $order ?? [];
$flash = $flash ?? null;

$baseUrl = rtrim(BASE_URL, '/');

$statusCode = strtoupper((string) ($order['status_code'] ?? ''));

$statusColors = [
    'NEW'         => 'primary',
    'IN PROGRESS' => 'info',
    'PENDING'     => 'warning',
    'COMPLETED'   => 'success',
    'CANCELLED'   => 'danger',
    'CLOSED'      => 'secondary',
];

$badgeColor = $statusColors[$statusCode] ?? 'secondary';

$customerName = !empty($order['customer_id'])
    ? ($isArabic && !empty($order['customer_name_ar'])
        ? $order['customer_name_ar']
        : $order['customer_name'])
    : ($isArabic ? 'عمل داخلي' : 'Internal Work');

$contactName = $isArabic && !empty($order['contact_name_ar'])
    ? $order['contact_name_ar']
    : ($order['contact_name'] ?? '');

$typeName = $isArabic && !empty($order['order_type_name_ar'])
    ? $order['order_type_name_ar']
    : ($order['order_type_name'] ?? '');

$statusName = $isArabic && !empty($order['status_name_ar'])
    ? $order['status_name_ar']
    : ($order['status_name'] ?? '');

$assignedName = $isArabic && !empty($order['assigned_name_ar'])
    ? $order['assigned_name_ar']
    : ($order['assigned_name'] ?? '');
?>

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="mb-1">
                <?= $isArabic ? 'تفاصيل الطلب' : 'Order Details' ?>
            </h3>

            <p class="text-muted mb-0">
                <?= $h($order['order_number'] ?? '') ?>
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= $baseUrl ?>/orders" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                <?= $isArabic ? 'قائمة الطلبات' : 'Orders List' ?>
            </a>

            <a href="<?= $baseUrl ?>/orders/<?= (int) ($order['order_id'] ?? 0) ?>/edit ?>"
               class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i>
                <?= $isArabic ? 'تعديل الطلب' : 'Edit Order' ?>
            </a>
        </div>
    </div>

    <?php if (is_array($flash) && !empty($flash['message'])): ?>
        <div class="alert alert-<?= $h($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
            <?= $h($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="<?= $isArabic ? 'إغلاق' : 'Close' ?>"></button>
        </div>
    <?php endif; ?>

    <!-- ORDER SUMMARY -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center g-3">

                <div class="col-md-4">
                    <div class="text-muted small">
                        <?= $isArabic ? 'رقم الطلب' : 'Order Number' ?>
                    </div>
                    <h4 class="mb-0"><?= $h($order['order_number'] ?? '') ?></h4>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">
                        <?= $isArabic ? 'حالة الطلب' : 'Order Status' ?>
                    </div>
                    <span class="badge bg-<?= $h($badgeColor) ?> fs-6">
                        <?= $h($statusName) ?>
                    </span>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">
                        <?= $isArabic ? 'تاريخ الطلب' : 'Request Date' ?>
                    </div>
                    <strong><?= $h($order['request_date'] ?? '') ?></strong>
                </div>

            </div>
        </div>
    </div>

    <!-- CUSTOMER INFORMATION -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <strong><?= $isArabic ? 'العميل وجهة الاتصال' : 'Customer and Contact' ?></strong>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'العميل' : 'Customer' ?>
                    </div>
                    <div class="fw-semibold"><?= $h($customerName) ?></div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'جهة الاتصال' : 'Contact Person' ?>
                    </div>
                    <div class="fw-semibold">
                        <?= $h($contactName !== '' ? $contactName : '—') ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- REQUEST INFORMATION -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <strong><?= $isArabic ? 'معلومات الطلب' : 'Request Information' ?></strong>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'نوع الطلب' : 'Order Type' ?>
                    </div>
                    <div class="fw-semibold"><?= $h($typeName) ?></div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'مصدر الطلب' : 'Request Source' ?>
                    </div>
                    <div><?= $h($order['source'] ?: '—') ?></div>
                </div>

                <div class="col-12">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'موضوع الطلب' : 'Subject' ?>
                    </div>
                    <div class="fw-semibold"><?= $h($order['subject'] ?: '—') ?></div>
                </div>

                <div class="col-12">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'تفاصيل الطلب' : 'Request Details' ?>
                    </div>
                    <div class="border rounded p-3 bg-light"
                         style="white-space: pre-wrap;"><?= $h($order['request_details'] ?: '—') ?></div>
                </div>

            </div>
        </div>
    </div>

    <!-- ASSIGNMENT AND NOTES -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <strong><?= $isArabic ? 'المتابعة والملاحظات' : 'Assignment and Notes' ?></strong>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'الموظف المسؤول' : 'Assigned To' ?>
                    </div>
                    <div><?= $h($assignedName !== '' ? $assignedName : '—') ?></div>
                </div>

                <div class="col-12">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'ملاحظات داخلية' : 'Internal Notes' ?>
                    </div>
                    <div class="border rounded p-3 bg-light"
                         style="white-space: pre-wrap;"><?= $h($order['notes'] ?: '—') ?></div>
                </div>

            </div>
        </div>
    </div>

    <!-- RECORD INFORMATION -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <strong><?= $isArabic ? 'معلومات السجل' : 'Record Information' ?></strong>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'تاريخ الإنشاء' : 'Created At' ?>
                    </div>
                    <?= $h($order['created_at'] ?? '—') ?>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'آخر تحديث' : 'Last Updated' ?>
                    </div>
                    <?= $h($order['updated_at'] ?? '—') ?>
                </div>

            </div>
        </div>
    </div>

</div>