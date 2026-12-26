<?php
declare(strict_types=1);

$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';
$dir = $isArabic ? 'rtl' : 'ltr';

$e = static fn($value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$participantId = (int) ($participant['participant_id'] ?? 0);
$participantCode = $participant['participant_code'] ?? '';
$isActive = (int) ($participant['is_active'] ?? 0) === 1;

$fullName = $isArabic
    ? ($participant['full_name_ar'] ?: $participant['full_name'])
    : ($participant['full_name'] ?: $participant['full_name_ar']);

$nationality = $isArabic
    ? ($participant['nationality_name_ar'] ?: $participant['nationality_name'])
    : ($participant['nationality_name'] ?: $participant['nationality_name_ar']);

$country = $isArabic
    ? ($participant['country_name_ar'] ?: $participant['country_name'])
    : ($participant['country_name'] ?: $participant['country_name_ar']);

$genderLabels = [
    'MALE' => $isArabic ? 'ذكر' : 'Male',
    'FEMALE' => $isArabic ? 'أنثى' : 'Female',
    'OTHER' => $isArabic ? 'آخر' : 'Other',
];

$gender = $participant['gender'] ?? '';
$genderLabel = $genderLabels[strtoupper((string) $gender)] ?? $gender;

$baseUrl = rtrim(BASE_URL, '/');
?>

<div class="container-fluid py-3" dir="<?= $dir ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h3 class="mb-1">
                <?= $isArabic ? 'بيانات المتدرب' : 'Participant Details' ?>
            </h3>

            <div class="text-muted">
                <?= $isArabic ? 'الرقم التعريفي:' : 'Participant Code:' ?>
                <strong><?= $e($participantCode) ?></strong>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">

            <a href="<?= $baseUrl ?>/participants"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left"></i>
                <?= $isArabic ? 'قائمة المتدربين' : 'Back to Participants' ?>

            </a>

            <a href="<?= $baseUrl ?>/participants/<?= $participantId ?>/edit"
               class="btn btn-primary">

                <i class="bi bi-pencil-square"></i>
                <?= $isArabic ? 'تعديل البيانات' : 'Edit Participant' ?>

            </a>

        </div>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if (!empty($flash)): ?>
        <?php
        $alertType = match ($flash['type'] ?? 'info') {
            'success' => 'success',
            'error' => 'danger',
            'warning' => 'warning',
            default => 'info',
        };
        ?>

        <div class="alert alert-<?= $alertType ?> alert-dismissible fade show">
            <?= $e($flash['message'] ?? '') ?>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- PARTICIPANT STATUS -->
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h5 class="mb-1">
                    <?= $e($fullName ?: ($isArabic ? 'بدون اسم' : 'Unnamed Participant')) ?>
                </h5>

                <div class="text-muted small">
                    <?= $e($participantCode) ?>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">

                <?php if ($isActive): ?>

                    <span class="badge bg-success fs-6">
                        <?= $isArabic ? 'نشط' : 'Active' ?>
                    </span>

                    <form method="POST"
                          action="<?= $baseUrl ?>/participants/<?= $participantId ?>/deactivate"
                          onsubmit="return confirm('<?= $isArabic ? 'هل أنت متأكد من إيقاف هذا المتدرب؟' : 'Are you sure you want to deactivate this participant?' ?>');">

                        <input type="hidden"
                               name="_token"
                               value="<?= $e(Auth::csrfToken()) ?>">

                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <?= $isArabic ? 'إيقاف' : 'Deactivate' ?>
                        </button>

                    </form>

                <?php else: ?>

                    <span class="badge bg-secondary fs-6">
                        <?= $isArabic ? 'غير نشط' : 'Inactive' ?>
                    </span>

                    <form method="POST"
                          action="<?= $baseUrl ?>/participants/<?= $participantId ?>/activate">

                        <input type="hidden"
                               name="_token"
                               value="<?= $e(Auth::csrfToken()) ?>">

                        <button type="submit" class="btn btn-outline-success btn-sm">
                            <?= $isArabic ? 'تفعيل' : 'Activate' ?>
                        </button>

                    </form>

                <?php endif; ?>

            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- PERSONAL INFORMATION -->
        <div class="col-lg-6">

            <div class="card shadow-sm h-100">

                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-person me-2"></i>
                        <?= $isArabic ? 'المعلومات الشخصية' : 'Personal Information' ?>
                    </h5>
                </div>

                <div class="card-body">

                    <table class="table table-borderless mb-0">

                        <tr>
                            <th width="40%">
                                <?= $isArabic ? 'الاسم بالإنجليزية' : 'English Name' ?>
                            </th>
                            <td><?= $e($participant['full_name']) ?: '—' ?></td>
                        </tr>

                        <tr>
                            <th>
                                <?= $isArabic ? 'الاسم بالعربية' : 'Arabic Name' ?>
                            </th>
                            <td><?= $e($participant['full_name_ar']) ?: '—' ?></td>
                        </tr>

                        <tr>
                            <th>
                                <?= $isArabic ? 'الجنس' : 'Gender' ?>
                            </th>
                            <td><?= $e($genderLabel) ?: '—' ?></td>
                        </tr>

                        <tr>
                            <th>
                                <?= $isArabic ? 'تاريخ الميلاد' : 'Date of Birth' ?>
                            </th>
                            <td><?= $e($participant['date_of_birth']) ?: '—' ?></td>
                        </tr>

                        <tr>
                            <th>
                                <?= $isArabic ? 'الجنسية' : 'Nationality' ?>
                            </th>
                            <td><?= $e($nationality) ?: '—' ?></td>
                        </tr>

                        <tr>
                            <th>
                                <?= $isArabic ? 'الدولة' : 'Country' ?>
                            </th>
                            <td><?= $e($country) ?: '—' ?></td>
                        </tr>

                    </table>

                </div>
            </div>
        </div>

        <!-- IDENTIFICATION AND CONTACT -->
        <div class="col-lg-6">

            <div class="card shadow-sm h-100">

                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-card-text me-2"></i>
                        <?= $isArabic ? 'بيانات الهوية والاتصال' : 'Identification & Contact' ?>
                    </h5>
                </div>

                <div class="card-body">

                    <table class="table table-borderless mb-0">

                        <tr>
                            <th width="40%">
                                <?= $isArabic ? 'الرقم الوطني' : 'National ID' ?>
                            </th>
                            <td><?= $e($participant['national_id']) ?: '—' ?></td>
                        </tr>

                        <tr>
                            <th>
                                <?= $isArabic ? 'رقم جواز السفر' : 'Passport Number' ?>
                            </th>
                            <td><?= $e($participant['passport_number']) ?: '—' ?></td>
                        </tr>

                        <tr>
                            <th>
                                <?= $isArabic ? 'البريد الإلكتروني' : 'Email' ?>
                            </th>
                            <td>
                                <?php if (!empty($participant['email'])): ?>
                                    <a href="mailto:<?= $e($participant['email']) ?>">
                                        <?= $e($participant['email']) ?>
                                    </a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>

                        <tr>
                            <th>
                                <?= $isArabic ? 'رقم الهاتف' : 'Mobile' ?>
                            </th>
                            <td><?= $e($participant['mobile']) ?: '—' ?></td>
                        </tr>

                    </table>

                </div>
            </div>
        </div>

        <!-- NOTES -->
        <div class="col-12">

            <div class="card shadow-sm">

                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-sticky me-2"></i>
                        <?= $isArabic ? 'ملاحظات' : 'Notes' ?>
                    </h5>
                </div>

                <div class="card-body">
                    <?= !empty($participant['notes'])
                        ? nl2br($e($participant['notes']))
                        : '<span class="text-muted">—</span>' ?>
                </div>

            </div>
        </div>

        <!-- ENROLLMENT HISTORY -->
        <div class="col-12">

            <div class="card shadow-sm">

                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-journal-check me-2"></i>
                        <?= $isArabic ? 'سجل الدورات التدريبية' : 'Training Enrollment History' ?>
                    </h5>
                </div>

                <div class="card-body">

                    <div class="text-muted">
                        <?= $isArabic
                            ? 'سيظهر سجل الدورات والمجموعات التدريبية هنا بعد استكمال وحدة تسجيل المتدربين في المجموعات.'
                            : 'Training events, groups, and enrollment details will appear here once the group enrollment module is implemented.' ?>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>