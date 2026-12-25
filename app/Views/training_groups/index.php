<?php
declare(strict_types=1);

$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$baseUrl = rtrim(BASE_URL, '/');

$filters = $filters ?? [];
$groups = $groups ?? [];
$events = $events ?? [];

$search = (string) ($filters['search'] ?? '');
$selectedEvent = (int) ($filters['event_id'] ?? 0);
$selectedType = (string) ($filters['group_type'] ?? '');
$selectedStatus = (string) ($filters['status'] ?? '');

$flashMessage = '';
$flashType = 'info';

if (is_array($flash ?? null)) {
    $flashMessage = (string) ($flash['message'] ?? '');
    $flashType = (string) ($flash['type'] ?? 'info');
}

$statusLabels = [
    'ACTIVE' => $isArabic ? 'نشطة' : 'Active',
    'COMPLETED' => $isArabic ? 'مكتملة' : 'Completed',
    'CANCELLED' => $isArabic ? 'ملغاة' : 'Cancelled'
];

$statusColors = [
    'ACTIVE' => 'success',
    'COMPLETED' => 'primary',
    'CANCELLED' => 'danger'
];
?>

<div class="container-fluid py-3"
     dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h3 class="mb-1">
                <?= $isArabic ? 'المجموعات التدريبية' : 'Training Groups' ?>
            </h3>

            <p class="text-muted mb-0">
                <?= $isArabic
                    ? 'إدارة المجموعات والمشاركين حسب الفعالية التدريبية'
                    : 'Manage training groups by training event.' ?>
            </p>
        </div>

        <a href="<?= $e($baseUrl) ?>/training-groups/create"
           class="btn btn-primary">

            <?= $isArabic ? 'إنشاء مجموعة جديدة' : 'Create New Group' ?>

        </a>

    </div>


    <!-- FLASH MESSAGE -->
    <?php if ($flashMessage !== ''): ?>

        <div class="alert alert-<?= $e($flashType) ?> alert-dismissible fade show"
             role="alert">

            <?= $e($flashMessage) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

        </div>

    <?php endif; ?>


    <!-- SEARCH AND FILTERS -->
    <div class="card mb-4">

        <div class="card-body">

            <form method="GET"
                  action="<?= $e($baseUrl) ?>/training-groups">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-4 col-md-6">

                        <label class="form-label">
                            <?= $isArabic ? 'بحث' : 'Search' ?>
                        </label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="<?= $e($search) ?>"
                               placeholder="<?= $isArabic
                                   ? 'رقم المجموعة أو الاسم أو العميل...'
                                   : 'Group number, name, customer...' ?>">

                    </div>


                    <div class="col-lg-3 col-md-6">

                        <label class="form-label">
                            <?= $isArabic ? 'الفعالية التدريبية' : 'Training Event' ?>
                        </label>

                        <select name="event_id" class="form-select">

                            <option value="">
                                <?= $isArabic ? 'جميع الفعاليات' : 'All Events' ?>
                            </option>

                            <?php foreach ($events as $event): ?>

                                <option value="<?= (int) $event['event_id'] ?>"
                                    <?= $selectedEvent === (int) $event['event_id']
                                        ? 'selected'
                                        : '' ?>>

                                    <?= $e($event['event_number']) ?>
                                    -
                                    <?= $e(
                                        $isArabic
                                            ? ($event['course_title_ar'] ?: $event['course_title'])
                                            : ($event['course_title'] ?: $event['course_title_ar'])
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="col-lg-2 col-md-4">

                        <label class="form-label">
                            <?= $isArabic ? 'نوع المجموعة' : 'Group Type' ?>
                        </label>

                        <select name="group_type" class="form-select">

                            <option value="">
                                <?= $isArabic ? 'الكل' : 'All Types' ?>
                            </option>

                            <option value="CORPORATE"
                                <?= $selectedType === 'CORPORATE' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'شركات' : 'Corporate' ?>

                            </option>

                            <option value="PUBLIC"
                                <?= $selectedType === 'PUBLIC' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'أفراد / عامة' : 'Public / Individuals' ?>

                            </option>

                        </select>

                    </div>


                    <div class="col-lg-2 col-md-4">

                        <label class="form-label">
                            <?= $isArabic ? 'الحالة' : 'Status' ?>
                        </label>

                        <select name="status" class="form-select">

                            <option value="">
                                <?= $isArabic ? 'جميع الحالات' : 'All Statuses' ?>
                            </option>

                            <option value="ACTIVE"
                                <?= $selectedStatus === 'ACTIVE' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'نشطة' : 'Active' ?>

                            </option>

                            <option value="COMPLETED"
                                <?= $selectedStatus === 'COMPLETED' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'مكتملة' : 'Completed' ?>

                            </option>

                            <option value="CANCELLED"
                                <?= $selectedStatus === 'CANCELLED' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'ملغاة' : 'Cancelled' ?>

                            </option>

                        </select>

                    </div>


                    <div class="col-lg-1 col-md-4 d-grid">

                        <button type="submit" class="btn btn-primary">
                            <?= $isArabic ? 'بحث' : 'Search' ?>
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- GROUPS TABLE -->
    <div class="card">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'قائمة المجموعات' : 'Groups List' ?>
            </strong>

            <span class="text-muted ms-2">
                (<?= count($groups) ?>)
            </span>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>
                                <?= $isArabic ? 'رقم المجموعة' : 'Group Number' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'اسم المجموعة' : 'Group Name' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الفعالية / الدورة' : 'Event / Course' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'العميل' : 'Customer' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'النوع' : 'Type' ?>
                            </th>

                            <th class="text-center">
                                <?= $isArabic ? 'المشاركون' : 'Participants' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'رسوم الفرد' : 'Fee Per Participant' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الحالة' : 'Status' ?>
                            </th>

                            <th class="text-center">
                                <?= $isArabic ? 'الإجراءات' : 'Actions' ?>
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if (empty($groups)): ?>

                            <tr>

                                <td colspan="9" class="text-center py-5">

                                    <p class="text-muted mb-2">
                                        <?= $isArabic
                                            ? 'لا توجد مجموعات تدريبية.'
                                            : 'No training groups found.' ?>
                                    </p>

                                    <a href="<?= $e($baseUrl) ?>/training-groups/create"
                                       class="btn btn-sm btn-primary">

                                        <?= $isArabic
                                            ? 'إنشاء مجموعة'
                                            : 'Create Group' ?>

                                    </a>

                                </td>

                            </tr>

                        <?php else: ?>

                            <?php foreach ($groups as $group): ?>

                                <?php
                                $groupId = (int) $group['group_id'];

                                $isPublic = $group['customer_id'] === null;

                                $groupName = $isArabic
                                    ? (
                                        $group['group_name_ar']
                                        ?: $group['group_name']
                                    )
                                    : (
                                        $group['group_name']
                                        ?: $group['group_name_ar']
                                    );

                                $courseTitle = $isArabic
                                    ? (
                                        $group['course_title_ar']
                                        ?: $group['course_title']
                                    )
                                    : (
                                        $group['course_title']
                                        ?: $group['course_title_ar']
                                    );

                                $customerName = $isArabic
                                    ? (
                                        $group['customer_name_ar']
                                        ?: $group['customer_name']
                                    )
                                    : (
                                        $group['customer_name']
                                        ?: $group['customer_name_ar']
                                    );

                                $status = strtoupper(
                                    (string) $group['status']
                                );

                                $statusLabel = $statusLabels[$status] ?? $status;

                                $statusColor = $statusColors[$status] ?? 'secondary';

                                $fee = $group['agreed_fee_per_participant'] ?? null;

                                $currency = $group['currency_symbol']
                                    ?: $group['currency_code']
                                    ?: '';
                                ?>

                                <tr>

                                    <td class="fw-semibold">
                                        <?= $e($group['group_number']) ?>
                                    </td>


                                    <td>
                                        <?= $e($groupName ?: '—') ?>
                                    </td>


                                    <td>

                                        <div class="fw-semibold">
                                            <?= $e($group['event_number']) ?>
                                        </div>

                                        <small class="text-muted">
                                            <?= $e($courseTitle ?: '—') ?>
                                        </small>

                                    </td>


                                    <td>
                                        <?= $isPublic
                                            ? '—'
                                            : $e($customerName ?: '—') ?>
                                    </td>


                                    <td>

                                        <?php if ($isPublic): ?>

                                            <span class="badge bg-info text-dark">
                                                <?= $isArabic ? 'عامة' : 'Public' ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                <?= $isArabic ? 'شركة' : 'Corporate' ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <td class="text-center">

                                        <?= (int) $group['participant_count'] ?>

                                        <?php if ($group['expected_participants'] !== null): ?>

                                            <small class="text-muted">
                                                / <?= (int) $group['expected_participants'] ?>
                                            </small>

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <?php if ($fee !== null): ?>

                                            <?= $e(number_format((float) $fee, 2)) ?>
                                            <?= $e($currency) ?>

                                        <?php else: ?>

                                            —

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <span class="badge bg-<?= $e($statusColor) ?>">
                                            <?= $e($statusLabel) ?>
                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-1">

                                            <a href="<?= $e($baseUrl) ?>/training-groups/<?= $groupId ?>"
                                               class="btn btn-sm btn-outline-primary">

                                                <?= $isArabic ? 'عرض' : 'View' ?>

                                            </a>

                                            <a href="<?= $e($baseUrl) ?>/training-groups/<?= $groupId ?>/edit"
                                               class="btn btn-sm btn-outline-secondary">

                                                <?= $isArabic ? 'تعديل' : 'Edit' ?>

                                            </a>

                                        </div>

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
