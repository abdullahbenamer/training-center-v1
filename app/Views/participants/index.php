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
$participants = $participants ?? [];

$search = (string) ($filters['search'] ?? '');
$selectedStatus = (string) ($filters['status'] ?? '');

$flashMessage = '';
$flashType = 'info';

if (is_array($flash ?? null)) {
    $flashMessage = (string) ($flash['message'] ?? '');
    $flashType = (string) ($flash['type'] ?? 'info');
}
?>

<div class="container-fluid py-3"
     dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h3 class="mb-1">
                <?= $isArabic ? 'المشاركون' : 'Participants' ?>
            </h3>

            <p class="text-muted mb-0">
                <?= $isArabic
                    ? 'إدارة البيانات الشخصية للمشاركين في الدورات التدريبية'
                    : 'Manage participant personal information.' ?>
            </p>
        </div>

        <a href="<?= $e($baseUrl) ?>/participants/create"
           class="btn btn-primary">

            <?= $isArabic ? 'إضافة مشارك جديد' : 'Add New Participant' ?>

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
                  action="<?= $e($baseUrl) ?>/participants">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-9 col-md-8">

                        <label class="form-label">
                            <?= $isArabic ? 'بحث' : 'Search' ?>
                        </label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="<?= $e($search) ?>"
                               placeholder="<?= $isArabic
                                   ? 'الاسم أو رقم المشارك أو الرقم الوطني أو جواز السفر أو الهاتف أو البريد الإلكتروني...'
                                   : 'Name, participant code, national ID, passport, mobile or email...' ?>">

                    </div>


                    <div class="col-lg-2 col-md-2">

                        <label class="form-label">
                            <?= $isArabic ? 'الحالة' : 'Status' ?>
                        </label>

                        <select name="status" class="form-select">

                            <option value="">
                                <?= $isArabic ? 'جميع الحالات' : 'All Statuses' ?>
                            </option>

                            <option value="ACTIVE"
                                <?= $selectedStatus === 'ACTIVE' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'نشط' : 'Active' ?>

                            </option>

                            <option value="INACTIVE"
                                <?= $selectedStatus === 'INACTIVE' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'غير نشط' : 'Inactive' ?>

                            </option>

                        </select>

                    </div>


                    <div class="col-lg-1 col-md-2 d-grid">

                        <button type="submit" class="btn btn-primary">
                            <?= $isArabic ? 'بحث' : 'Search' ?>
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- PARTICIPANTS TABLE -->
    <div class="card">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'قائمة المشاركين' : 'Participants List' ?>
            </strong>

            <span class="text-muted ms-2">
                (<?= count($participants) ?>)
            </span>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>
                                <?= $isArabic ? 'رقم المشارك' : 'Participant Code' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الاسم' : 'Full Name' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الرقم الوطني' : 'National ID' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'جواز السفر' : 'Passport' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الجنسية' : 'Nationality' ?>
                            </th>

                            <th>
                                <?= $isArabic ? 'الهاتف' : 'Mobile' ?>
                            </th>

                            <th class="text-center">
                                <?= $isArabic ? 'عدد التسجيلات' : 'Enrollments' ?>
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

                        <?php if (empty($participants)): ?>

                            <tr>

                                <td colspan="9" class="text-center py-5">

                                    <p class="text-muted mb-2">
                                        <?= $isArabic
                                            ? 'لا توجد بيانات للمشاركين.'
                                            : 'No participants found.' ?>
                                    </p>

                                    <a href="<?= $e($baseUrl) ?>/participants/create"
                                       class="btn btn-sm btn-primary">

                                        <?= $isArabic
                                            ? 'إضافة مشارك'
                                            : 'Add Participant' ?>

                                    </a>

                                </td>

                            </tr>

                        <?php else: ?>

                            <?php foreach ($participants as $participant): ?>

                                <?php
                                $participantId = (int) $participant['participant_id'];

                                $fullName = $isArabic
                                    ? (
                                        $participant['full_name_ar']
                                        ?: $participant['full_name']
                                    )
                                    : (
                                        $participant['full_name']
                                        ?: $participant['full_name_ar']
                                    );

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

                                    <td class="fw-semibold">
                                        <?= $e($participant['participant_code'] ?: '—') ?>
                                    </td>


                                    <td>
                                        <?= $e($fullName ?: '—') ?>
                                    </td>


                                    <td>
                                        <?= $e($participant['national_id'] ?: '—') ?>
                                    </td>


                                    <td>
                                        <?= $e($participant['passport_number'] ?: '—') ?>
                                    </td>


                                    <td>
                                        <?= $e($nationality ?: '—') ?>
                                    </td>


                                    <td>
                                        <?= $e($participant['mobile'] ?: '—') ?>
                                    </td>


                                    <td class="text-center">
                                        <?= (int) $participant['enrollment_count'] ?>
                                    </td>


                                    <td>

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


                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-1 flex-wrap">

                                            <a href="<?= $e($baseUrl) ?>/participants/<?= $participantId ?>"
                                               class="btn btn-sm btn-outline-primary">

                                                <?= $isArabic ? 'عرض' : 'View' ?>

                                            </a>


                                            <a href="<?= $e($baseUrl) ?>/participants/<?= $participantId ?>/edit"
                                               class="btn btn-sm btn-outline-secondary">

                                                <?= $isArabic ? 'تعديل' : 'Edit' ?>

                                            </a>


                                            <?php if ($isActive): ?>

                                                <form method="POST"
                                                      action="<?= $e($baseUrl) ?>/participants/<?= $participantId ?>/deactivate"
                                                      onsubmit="return confirm('<?= $isArabic
                                                          ? 'هل أنت متأكد من إلغاء تنشيط هذا المشارك؟'
                                                          : 'Are you sure you want to deactivate this participant?' ?>');">

                                                    <input type="hidden"
                                                           name="_token"
                                                           value="<?= $e(Auth::csrfToken()) ?>">

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger">

                                                        <?= $isArabic ? 'تعطيل' : 'Deactivate' ?>

                                                    </button>

                                                </form>

                                            <?php else: ?>

                                                <form method="POST"
                                                      action="<?= $e($baseUrl) ?>/participants/<?= $participantId ?>/activate"
                                                      onsubmit="return confirm('<?= $isArabic
                                                          ? 'هل تريد إعادة تنشيط هذا المشارك؟'
                                                          : 'Do you want to reactivate this participant?' ?>');">

                                                    <input type="hidden"
                                                           name="_token"
                                                           value="<?= $e(Auth::csrfToken()) ?>">

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-success">

                                                        <?= $isArabic ? 'تنشيط' : 'Activate' ?>

                                                    </button>

                                                </form>

                                            <?php endif; ?>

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
