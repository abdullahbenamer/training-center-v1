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

$participants = $participants ?? [];
$filters = $filters ?? [];
$flash = $flash ?? null;

$search = (string) ($filters['search'] ?? '');
$status = (string) ($filters['status'] ?? '');

?>

<div class="container-fluid py-3"
    dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h3 class="mb-1">
                <?= $isArabic ? 'المشاركون' : 'Participants' ?>
            </h3>

            <p class="text-muted mb-0">
                <?= $isArabic
                    ? 'إدارة بيانات المشاركين وسجلاتهم'
                    : 'Manage participant records and personal information.' ?>
            </p>
        </div>

        <a href="<?= $e($baseUrl) ?>/participants/create"
            class="btn btn-primary">

            <span class="me-1">+</span>

            <?= $isArabic ? 'إضافة مشارك جديد' : 'Add Participant' ?>

        </a>

    </div>


    <!-- FLASH MESSAGE -->
    <?php if (is_array($flash) && !empty($flash['message'])): ?>

        <?php
        $flashType = $flash['type'] ?? 'info';

        $alertType = $flashType === 'error'
            ? 'danger'
            : $flashType;
        ?>

        <div class="alert alert-<?= $e($alertType) ?> alert-dismissible fade show"
            role="alert">

            <?= $e($flash['message']) ?>

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>

        </div>

    <?php endif; ?>


    <!-- SEARCH AND FILTER -->
    <div class="card mb-4">

        <div class="card-body">

            <form method="GET"
                action="<?= $e($baseUrl) ?>/participants">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-7">

                        <label for="search" class="form-label">
                            <?= $isArabic ? 'البحث عن مشارك' : 'Search Participants' ?>
                        </label>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            class="form-control"
                            value="<?= $e($search) ?>"
                            placeholder="<?= $isArabic
                                                ? 'الرقم، الاسم، الرقم الوطني، جواز السفر، الهاتف أو البريد'
                                                : 'Number, name, national ID, passport, phone or email' ?>">

                    </div>


                    <div class="col-lg-3">

                        <label for="status" class="form-label">
                            <?= $isArabic ? 'الحالة' : 'Status' ?>
                        </label>

                        <select id="status"
                            name="status"
                            class="form-select">

                            <option value="">
                                <?= $isArabic ? 'جميع المشاركين' : 'All Participants' ?>
                            </option>

                            <option value="active"
                                <?= $status === 'active' ? 'selected' : '' ?>>
                                <?= $isArabic ? 'نشط' : 'Active' ?>
                            </option>

                            <option value="inactive"
                                <?= $status === 'inactive' ? 'selected' : '' ?>>
                                <?= $isArabic ? 'غير نشط' : 'Inactive' ?>
                            </option>

                        </select>

                    </div>


                    <div class="col-lg-2">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                class="btn btn-primary flex-grow-1">

                                <?= $isArabic ? 'بحث' : 'Search' ?>

                            </button>

                            <a href="<?= $e($baseUrl) ?>/participants"
                                class="btn btn-outline-secondary">

                                <?= $isArabic ? 'مسح' : 'Reset' ?>

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- PARTICIPANTS TABLE -->
    <div class="card">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <strong>
                    <?= $isArabic ? 'قائمة المشاركين' : 'Participants List' ?>
                </strong>

                <span class="badge bg-secondary">
                    <?= count($participants) ?>
                    <?= $isArabic ? 'مشارك' : 'Records' ?>
                </span>

            </div>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>
                                <?= $isArabic ? 'رقم المشارك' : 'Participant No.' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الاسم' : 'Name' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الجنسية' : 'Nationality' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الهاتف' : 'Mobile' ?>
                            </th>

                            <th class="text-center">
                                <?= $isArabic ? 'الدورات' : 'Enrollments' ?>
                            </th>

                            <th class="text-center">
                                <?= $isArabic ? 'الحالة' : 'Status' ?>
                            </th>

                            <th class="text-end">
                                <?= $isArabic ? 'الإجراءات' : 'Actions' ?>
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if (empty($participants)): ?>

                            <tr>

                                <td colspan="7"
                                    class="text-center py-5 text-muted">

                                    <div class="mb-2">
                                        <span style="font-size: 2rem;">👤</span>
                                    </div>

                                    <div class="fw-semibold">
                                        <?= $isArabic
                                            ? 'لا توجد سجلات للمشاركين'
                                            : 'No participants found.' ?>
                                    </div>

                                    <small>
                                        <?= $isArabic
                                            ? 'يمكنك إضافة مشارك جديد أو تعديل معايير البحث.'
                                            : 'Add a participant or change your search criteria.' ?>
                                    </small>

                                </td>

                            </tr>

                        <?php else: ?>

                            <?php foreach ($participants as $participant): ?>

                                <?php
                               
                                $participantId = (int) $participant['participant_id'];

                                $nameAr = trim((string) ($participant['full_name_ar'] ?? ''));

                                $nameEn = trim((string) ($participant['full_name'] ?? ''));

                                $nationality = $isArabic
                                    ? (
                                        $participant['nationality_name_ar']
                                        ?: $participant['nationality_name']
                                    )
                                    : (
                                        $participant['nationality_name']
                                        ?: $participant['nationality_name_ar']
                                    );

                                $isActive = (int) $participant['is_active'] === 1;
                                ?>

                                <tr>

                                    <!-- PARTICIPANT NUMBER -->
                                    <td>

                                        <a href="<?= $e($baseUrl) ?>/participants/<?= $participantId ?>"
                                            class="fw-semibold text-primary">

                                            <?= $e($participant['participant_code']) ?>

                                        </a>

                                    </td>


                                    <!-- NAME -->
                                    <td>
                                        <div class="participant-name-ar">
                                            <?= $e($nameAr) ?>
                                        </div>

                                        <?php if ($nameEn !== ''): ?>
                                            <div class="participant-name-en">
                                                <?= $e($nameEn) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <!-- NATIONALITY -->
                                    <td>
                                        <?= $e($nationality ?: '—') ?>
                                    </td>


                                    <!-- MOBILE -->
                                    <td>
                                        <?= $e($participant['mobile'] ?: '—') ?>
                                    </td>


                                    <!-- ENROLLMENTS -->
                                    <td class="text-center">

                                        <span class="badge bg-light text-dark border">
                                            <?= (int) $participant['enrollment_count'] ?>
                                        </span>

                                    </td>


                                    <!-- STATUS -->
                                    <td class="text-center">

                                        <?php if ($isActive): ?>

                                            <span class="badge bg-success">
                                                <?= $isArabic ? 'نشط' : 'Active' ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                <?= $isArabic ? 'غير نشط' : 'Inactive' ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <td class="text-nowrap">

                                        <!-- VIEW -->
                                        <a href="<?= BASE_URL ?>/participants/<?= (int) $participant['participant_id'] ?>"
                                            class="btn btn-sm btn-outline-info">
                                            <?= $isArabic ? 'عرض' : 'View' ?>
                                        </a>

                                        <!-- EDIT -->
                                        <a href="<?= BASE_URL ?>/participants/<?= (int) $participant['participant_id'] ?>/edit"
                                            class="btn btn-sm btn-outline-primary">
                                            <?= $isArabic ? 'تعديل' : 'Edit' ?>
                                        </a>

                                        <?php if ((int) $participant['is_active'] === 1): ?>

                                            <!-- DEACTIVATE -->
                                            <form method="POST"
                                                action="<?= BASE_URL ?>/participants/<?= (int) $participant['participant_id'] ?>/deactivate"
                                                class="d-inline"
                                                onsubmit="return confirm('<?= $isArabic ? 'هل تريد إيقاف هذا المتدرب؟' : 'Deactivate this participant?' ?>');">

                                                <input type="hidden"
                                                    name="_token"
                                                    value="<?= $e(Auth::csrfToken()) ?>">

                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <?= $isArabic ? 'إيقاف' : 'Deactivate' ?>
                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <!-- ACTIVATE -->
                                            <form method="POST"
                                                action="<?= BASE_URL ?>/participants/<?= (int) $participant['participant_id'] ?>/activate"
                                                class="d-inline">

                                                <input type="hidden"
                                                    name="_token"
                                                    value="<?= $e(Auth::csrfToken()) ?>">

                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    <?= $isArabic ? 'تفعيل' : 'Activate' ?>
                                                </button>

                                            </form>

                                        <?php endif; ?>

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