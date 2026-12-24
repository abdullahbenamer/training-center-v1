<?php

declare(strict_types=1);

$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';

$pageTitle = $isArabic ? 'إدارة الطلبات' : 'Orders Management';

$h = static fn ($value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$filters = $filters ?? [];
$orders = $orders ?? [];
$customers = $customers ?? [];
$orderTypes = $orderTypes ?? [];
$statuses = $statuses ?? [];
$flash = $flash ?? null;

$baseUrl = rtrim(BASE_URL, '/');

$statusColors = [
    'NEW'         => 'primary',
    'IN PROGRESS' => 'info',
    'PENDING'     => 'warning',
    'COMPLETED'   => 'success',
    'CANCELLED'   => 'danger',
    'CLOSED'      => 'secondary',
];
?>

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="mb-1"><?= $h($pageTitle) ?></h3>
            <p class="text-muted mb-0">
                <?= $isArabic
                    ? 'عرض ومتابعة جميع الطلبات'
                    : 'View and manage all customer and internal requests.' ?>
            </p>
        </div>

        <a href="<?= $baseUrl ?>/orders/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            <?= $isArabic ? 'إضافة طلب جديد' : 'New Order' ?>
        </a>
    </div>

    <?php if (is_array($flash) && !empty($flash['message'])): ?>
        <div class="alert alert-<?= $h($flash['type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
            <?= $h($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="<?= $isArabic ? 'إغلاق' : 'Close' ?>"></button>
        </div>
    <?php endif; ?>

    <!-- FILTERS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <strong><?= $isArabic ? 'البحث والتصفية' : 'Search and Filters' ?></strong>
        </div>

        <div class="card-body">
            <form method="GET" action="<?= $baseUrl ?>/orders">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">
                            <?= $isArabic ? 'بحث' : 'Search' ?>
                        </label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="<?= $h($filters['search'] ?? '') ?>"
                            placeholder="<?= $isArabic
                                ? 'رقم الطلب أو الموضوع أو التفاصيل'
                                : 'Order number, subject or details' ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            <?= $isArabic ? 'العميل' : 'Customer' ?>
                        </label>
                        <select name="customer_id" class="form-select">
                            <option value="">
                                <?= $isArabic ? 'جميع العملاء' : 'All Customers' ?>
                            </option>

                            <?php foreach ($customers as $customer): ?>
                                <option
                                    value="<?= (int) $customer['customer_id'] ?>"
                                    <?= (string) ($filters['customer_id'] ?? '') ===
                                        (string) $customer['customer_id'] ? 'selected' : '' ?>
                                >
                                    <?= $h($isArabic && !empty($customer['customer_name_ar'])
                                        ? $customer['customer_name_ar']
                                        : $customer['customer_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">
                            <?= $isArabic ? 'نوع الطلب' : 'Order Type' ?>
                        </label>
                        <select name="order_type_id" class="form-select">
                            <option value="">
                                <?= $isArabic ? 'جميع الأنواع' : 'All Types' ?>
                            </option>

                            <?php foreach ($orderTypes as $type): ?>
                                <option
                                    value="<?= (int) $type['order_type_id'] ?>"
                                    <?= (string) ($filters['order_type_id'] ?? '') ===
                                        (string) $type['order_type_id'] ? 'selected' : '' ?>
                                >
                                    <?= $h($isArabic && !empty($type['order_type_name_ar'])
                                        ? $type['order_type_name_ar']
                                        : $type['order_type_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">
                            <?= $isArabic ? 'الحالة' : 'Status' ?>
                        </label>
                        <select name="order_status_id" class="form-select">
                            <option value="">
                                <?= $isArabic ? 'جميع الحالات' : 'All Statuses' ?>
                            </option>

                            <?php foreach ($statuses as $status): ?>
                                <option
                                    value="<?= (int) $status['order_status_id'] ?>"
                                    <?= (string) ($filters['order_status_id'] ?? '') ===
                                        (string) $status['order_status_id'] ? 'selected' : '' ?>
                                >
                                    <?= $h($isArabic && !empty($status['status_name_ar'])
                                        ? $status['status_name_ar']
                                        : $status['status_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                  <button type="submit" class="btn btn-primary w-100">
    <?= $isArabic ? 'بحث' : 'Search' ?> <i class="bi bi-search"></i>
                        </button>
                         
                    </div>

                </div>

                <div class="mt-3">
                    <a href="<?= $baseUrl ?>/orders" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        <?= $isArabic ? 'إعادة تعيين' : 'Reset Filters' ?>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- ORDERS TABLE -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <strong><?= $isArabic ? 'قائمة الطلبات' : 'Orders List' ?></strong>
            <span class="badge bg-secondary">
                <?= count($orders) ?> <?= $isArabic ? 'طلب' : 'orders' ?>
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><?= $isArabic ? 'رقم الطلب' : 'Order Number' ?></th>
                            <th><?= $isArabic ? 'تاريخ الطلب' : 'Request Date' ?></th>
                            <th><?= $isArabic ? 'العميل' : 'Customer' ?></th>
                            <th><?= $isArabic ? 'الموضوع' : 'Subject' ?></th>
                            <th><?= $isArabic ? 'نوع الطلب' : 'Order Type' ?></th>
                            <th><?= $isArabic ? 'الحالة' : 'Status' ?></th>
                            <th class="text-center"><?= $isArabic ? 'الإجراءات' : 'Actions' ?></th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                <?= $isArabic ? 'لا توجد طلبات لعرضها.' : 'No orders found.' ?>
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($orders as $order): ?>
                            <?php
                            $statusCode = strtoupper((string) ($order['status_code'] ?? ''));
                            $badgeColor = $statusColors[$statusCode] ?? 'secondary';
                            ?>

                            <tr>
                                <td class="fw-semibold">
                                    <?= $h($order['order_number']) ?>
                                </td>

                                <td><?= $h($order['request_date']) ?></td>

                                <td>
                                    <?php if (!empty($order['customer_id'])): ?>
                                        <?= $h($isArabic && !empty($order['customer_name_ar'])
                                            ? $order['customer_name_ar']
                                            : $order['customer_name']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">
                                            <?= $isArabic ? 'عمل داخلي' : 'Internal' ?>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td><?= $h($order['subject'] ?: '—') ?></td>

                                <td>
                                    <?= $h($isArabic && !empty($order['order_type_name_ar'])
                                        ? $order['order_type_name_ar']
                                        : $order['order_type_name']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= $h($badgeColor) ?>">
                                        <?= $h($isArabic && !empty($order['status_name_ar'])
                                            ? $order['status_name_ar']
                                            : $order['status_name']) ?>
                                    </span>
                                </td>

                                <td class="text-center text-nowrap">
                                   <a
    href="<?= $baseUrl ?>/orders/<?= (int) $order['order_id'] ?>"
    class="btn btn-sm btn-outline-primary"
>
    <?= $isArabic ? 'عرض' : 'View' ?>
                                        <i class="bi bi-eye"></i>
                                    </a>

                                   <a
    href="<?= $baseUrl ?>/orders/<?= (int) $order['order_id'] ?>/edit"
    class="btn btn-sm btn-outline-secondary"
>
    <?= $isArabic ? 'تعديل' : 'Edit' ?>
                                        <i class="bi bi-pencil"></i>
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