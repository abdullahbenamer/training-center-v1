<?php
declare(strict_types=1);

$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';
$direction = $isArabic ? 'rtl' : 'ltr';

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$baseUrl = rtrim(BASE_URL, '/');

$labels = [
    'title' => $isArabic ? 'إدارة الفعاليات التدريبية' : 'TRAINING EVENTS',
    'subtitle' => $isArabic
        ? 'إدارة الدورات والفعاليات التدريبية'
        : 'Manage scheduled training events.',
    'create' => $isArabic ? 'إضافة فعالية' : 'CREATE EVENT',
    'search' => $isArabic ? 'بحث' : 'Search',
    'search_placeholder' => $isArabic
        ? 'رقم الفعالية أو اسم الدورة أو العميل...'
        : 'Event number, course, quotation, or customer...',
    'course' => $isArabic ? 'الدورة التدريبية' : 'Training Course',
    'all_courses' => $isArabic ? 'جميع الدورات' : 'All Courses',
    'status' => $isArabic ? 'الحالة' : 'Status',
    'all_statuses' => $isArabic ? 'جميع الحالات' : 'All Statuses',
    'filter' => $isArabic ? 'تصفية' : 'FILTER',
    'reset' => $isArabic ? 'إعادة' : 'RESET',
    'event_number' => $isArabic ? 'رقم الفعالية' : 'Event Number',
    'course_title' => $isArabic ? 'الدورة' : 'Course',
    'customer' => $isArabic ? 'العميل' : 'Customer',
    'dates' => $isArabic ? 'التاريخ' : 'Dates',
    'venue' => $isArabic ? 'المكان' : 'Venue',
    'fee' => $isArabic ? 'الرسوم العامة' : 'Public Fee',
    'actions' => $isArabic ? 'الإجراءات' : 'Actions',
    'view' => $isArabic ? 'عرض' : 'VIEW',
    'edit' => $isArabic ? 'تعديل' : 'EDIT',
    'no_events' => $isArabic
        ? 'لا توجد فعاليات تدريبية لعرضها.'
        : 'No training events found.',
    'direct' => $isArabic ? 'مباشر' : 'Direct',
    'quotation' => $isArabic ? 'عرض سعر' : 'Quotation',
    'not_set' => $isArabic ? 'غير محدد' : 'Not set',
    'statuses' => [
        'PLANNED' => $isArabic ? 'مخطط لها' : 'Planned',
        'CONFIRMED' => $isArabic ? 'مؤكدة' : 'Confirmed',
        'IN_PROGRESS' => $isArabic ? 'قيد التنفيذ' : 'In Progress',
        'COMPLETED' => $isArabic ? 'مكتملة' : 'Completed',
        'CANCELLED' => $isArabic ? 'ملغاة' : 'Cancelled'
    ]
];

$statusClasses = [
    'PLANNED' => 'bg-secondary',
    'CONFIRMED' => 'bg-primary',
    'IN_PROGRESS' => 'bg-info text-dark',
    'COMPLETED' => 'bg-success',
    'CANCELLED' => 'bg-danger'
];

$formatDate = static function ($date): string {
    if (empty($date)) {
        return '—';
    }

    $timestamp = strtotime((string) $date);

    return $timestamp !== false
        ? date('d M Y', $timestamp)
        : '—';
};

?>

<div class="container-fluid py-3" dir="<?= $direction ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="mb-1">
                <?= $escape($labels['title']) ?>
            </h4>

            <p class="text-muted mb-0">
                <?= $escape($labels['subtitle']) ?>
            </p>
        </div>

        <a
            href="<?= $escape($baseUrl) ?>/training-events/create"
            class="btn btn-primary"
        >
            <i class="bi bi-plus-circle me-1"></i>
            <?= $escape($labels['create']) ?>
        </a>

    </div>


    <!-- FLASH MESSAGE -->
    <?php if (!empty($flash)): ?>

        <div class="alert alert-<?= $escape($flash['type'] ?? 'info') ?> alert-dismissible fade show"
             role="alert">

            <?= $escape($flash['message'] ?? '') ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>

        </div>

    <?php endif; ?>


    <!-- SEARCH AND FILTERS -->
    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <form
                method="GET"
                action="<?= $escape($baseUrl) ?>/training-events"
            >

                <div class="row g-3 align-items-end">

                    <!-- SEARCH -->
                    <div class="col-lg-5 col-md-6">

                        <label class="form-label">
                            <?= $escape($labels['search']) ?>
                        </label>

                        <input
                            type="search"
                            name="search"
                            class="form-control"
                            value="<?= $escape($filters['search'] ?? '') ?>"
                            placeholder="<?= $escape($labels['search_placeholder']) ?>"
                        >

                    </div>


                    <!-- COURSE FILTER -->
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">
                            <?= $escape($labels['course']) ?>
                        </label>

                        <select
                            name="course_id"
                            class="form-select"
                        >

                            <option value="0">
                                <?= $escape($labels['all_courses']) ?>
                            </option>

                            <?php foreach ($courses as $course): ?>

                                <option
                                    value="<?= (int) $course['course_id'] ?>"
                                    <?= (int) ($filters['course_id'] ?? 0) ===
                                        (int) $course['course_id']
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= $escape(
                                        $isArabic && !empty($course['course_title_ar'])
                                            ? $course['course_title_ar']
                                            : $course['course_title']
                                    ) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- STATUS FILTER -->
                    <div class="col-lg-2 col-md-6">

                        <label class="form-label">
                            <?= $escape($labels['status']) ?>
                        </label>

                        <select
                            name="status"
                            class="form-select"
                        >

                            <option value="">
                                <?= $escape($labels['all_statuses']) ?>
                            </option>

                            <?php foreach ($labels['statuses'] as $code => $name): ?>

                                <option
                                    value="<?= $escape($code) ?>"
                                    <?= ($filters['status'] ?? '') === $code
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= $escape($name) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- BUTTONS -->
                    <div class="col-lg-2 col-md-6 d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-primary flex-grow-1"
                        >
                            <?= $escape($labels['filter']) ?>
                        </button>

                       <a
    href="<?= $escape($baseUrl) ?>/training-events"
    class="btn btn-outline-secondary text-nowrap"
    title="<?= $escape($labels['reset']) ?>"
>
    <?= $escape($labels['reset']) ?>
</a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- EVENTS TABLE -->
    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'قائمة الفعاليات' : 'EVENTS LIST' ?>
            </strong>

            <span class="badge bg-secondary ms-2">
                <?= count($events) ?>
            </span>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th><?= $escape($labels['event_number']) ?></th>

                            <th><?= $escape($labels['course_title']) ?></th>

                            <th><?= $escape($labels['customer']) ?></th>

                            <th><?= $escape($labels['dates']) ?></th>

                            <th><?= $escape($labels['venue']) ?></th>

                            <th><?= $escape($labels['fee']) ?></th>

                            <th><?= $escape($labels['status']) ?></th>

                            <th class="text-center">
                                <?= $escape($labels['actions']) ?>
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if (empty($events)): ?>

                            <tr>

                                <td
                                    colspan="8"
                                    class="text-center py-5 text-muted"
                                >

                                    <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>

                                    <?= $escape($labels['no_events']) ?>

                                </td>

                            </tr>

                        <?php else: ?>

                            <?php foreach ($events as $event): ?>

                                <?php
                                $status = strtoupper(
                                    (string) ($event['status'] ?? 'PLANNED')
                                );

                                $statusClass = $statusClasses[$status]
                                    ?? 'bg-secondary';

                                $statusName = $labels['statuses'][$status]
                                    ?? $status;

                                $courseTitle = (
                                    $isArabic &&
                                    !empty($event['course_title_ar'])
                                )
                                    ? $event['course_title_ar']
                                    : $event['course_title'];

                                $customerName = (
                                    $isArabic &&
                                    !empty($event['customer_name_ar'])
                                )
                                    ? $event['customer_name_ar']
                                    : ($event['customer_name'] ?? '');

                                $venueName = (
                                    $isArabic &&
                                    !empty($event['venue_name_ar'])
                                )
                                    ? $event['venue_name_ar']
                                    : ($event['venue_name'] ?? '');

                                $fee = $event['public_fee_per_participant'] ?? null;

                                $currencySymbol = $event['currency_symbol'] ?? '';
                                ?>

                                <tr>

                                    <!-- EVENT NUMBER -->
                                    <td>

                                        <a
                                            href="<?= $escape($baseUrl) ?>/training-events/<?= (int) $event['event_id'] ?>"
                                            class="fw-semibold text-decoration-none"
                                        >
                                            <?= $escape($event['event_number']) ?>
                                        </a>

                                        <div class="small text-muted">
                                            <?= !empty($event['quotation_course_id'])
                                                ? $escape($labels['quotation'])
                                                : $escape($labels['direct']) ?>
                                        </div>

                                    </td>


                                    <!-- COURSE -->
                                    <td>
                                        <span class="fw-medium">
                                            <?= $escape($courseTitle) ?>
                                        </span>
                                    </td>


                                    <!-- CUSTOMER -->
                                    <td>

                                        <?php if (!empty($customerName)): ?>

                                            <?= $escape($customerName) ?>

                                            <?php if (!empty($event['quotation_number'])): ?>

                                                <div class="small text-muted">
                                                    <?= $escape($event['quotation_number']) ?>
                                                </div>

                                            <?php endif; ?>

                                        <?php else: ?>

                                            <span class="text-muted">—</span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- DATES -->
                                    <td class="text-nowrap">

                                        <div>
                                            <?= $escape($formatDate($event['start_date'])) ?>
                                        </div>

                                        <?php if (!empty($event['end_date'])): ?>

                                            <div class="small text-muted">
                                                <?= $isArabic ? 'إلى' : 'To' ?>
                                                <?= $escape($formatDate($event['end_date'])) ?>
                                            </div>

                                        <?php endif; ?>

                                    </td>


                                    <!-- VENUE -->
                                    <td>
                                        <?= $escape(
                                            $venueName !== ''
                                                ? $venueName
                                                : '—'
                                        ) ?>
                                    </td>


                                    <!-- PUBLIC FEE -->
                                    <td class="text-nowrap">

                                        <?php if ($fee !== null && $fee !== ''): ?>

                                            <?= number_format((float) $fee, 2) ?>

                                            <?= $escape($currencySymbol ?: $event['public_currency_code']) ?>

                                        <?php else: ?>

                                            <span class="text-muted">—</span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- STATUS -->
                                    <td>

                                        <span class="badge <?= $escape($statusClass) ?>">
                                            <?= $escape($statusName) ?>
                                        </span>

                                    </td>


                                    <!-- ACTIONS -->
                                    <td class="text-center text-nowrap">

                                        <a
                                            href="<?= $escape($baseUrl) ?>/training-events/<?= (int) $event['event_id'] ?>"
                                            class="btn btn-sm btn-outline-primary"
                                            title="<?= $escape($labels['view']) ?>"
                                        >
                                            <?= $escape($labels['view']) ?>
                                        </a>

                                        <a
                                            href="<?= $escape($baseUrl) ?>/training-events/<?= (int) $event['event_id'] ?>/edit"
                                            class="btn btn-sm btn-outline-secondary"
                                            title="<?= $escape($labels['edit']) ?>"
                                        >
                                            <?= $escape($labels['edit']) ?>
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
