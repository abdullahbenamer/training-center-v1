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
];

$gender = $participant['gender'] ?? '';
$genderLabel = $genderLabels[strtoupper((string) $gender)] ?? $gender;

$baseUrl = rtrim(BASE_URL, '/');

$photoPath = trim(
    (string) ($participant['photo_path'] ?? '')
);

$photoUrl = $photoPath !== ''
    ? $baseUrl . '/' . $photoPath
    : '';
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

            <!-- Delete a participant -->
             <form method="POST"
      action="<?= $baseUrl ?>/participants/<?= $participantId ?>/delete"
      onsubmit="return confirm('<?= $isArabic
          ? 'هل أنت متأكد من حذف هذا المشارك نهائياً؟ لا يمكن التراجع عن هذه العملية.'
          : 'Are you sure you want to permanently delete this participant? This action cannot be undone.' ?>');">

    <input type="hidden"
           name="_token"
           value="<?= $e(Auth::csrfToken()) ?>">

    <button type="submit" class="btn btn-danger">
        <i class="bi bi-trash"></i>
        <?= $isArabic ? 'حذف نهائي' : 'Delete Permanently' ?>
    </button>

</form>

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

    <div class="card-body">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <!-- PARTICIPANT PHOTO AND NAME -->
            <div class="d-flex align-items-center gap-3">

                <?php if ($photoUrl !== ''): ?>

                    <img
                        src="<?= $e($photoUrl) ?>"
                        alt="<?= $isArabic ? 'صورة المشارك' : 'Participant Photo' ?>"
                        class="rounded border"
                        style="
                            width: 90px;
                            height: 105px;
                            object-fit: cover;
                        "
                    >

                <?php else: ?>

                    <?php
$placeholderGender = strtoupper(
    (string) ($participant['gender'] ?? '')
);
?>

<div
    class="rounded border bg-light d-flex align-items-center justify-content-center"
    style="width: 90px; height: 105px;"
>
    <?php if ($placeholderGender === 'FEMALE'): ?>

        <!-- FEMALE PLACEHOLDER -->
        <svg xmlns="http://www.w3.org/2000/svg"
             width="55" height="65"
             viewBox="0 0 64 64"
             fill="none"
              stroke="#ff00b8"
            
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M15 29C12 8 52 4 51 29L48 45H16Z"/>
            <circle cx="32" cy="25" r="12" fill="#f1f5f9"/>
            <path d="M10 59C11 44 20 39 32 39S53 44 54 59"/>

        </svg>

    <?php elseif ($placeholderGender === 'MALE'): ?>

        <!-- MALE PLACEHOLDER -->
        <svg xmlns="http://www.w3.org/2000/svg"
             width="55" height="65"
             viewBox="0 0 64 64"
             fill="none"
              stroke="#94a3b8"
          
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">

            <circle cx="32" cy="21" r="12"/>
            <path d="M10 59C11 45 20 37 32 37S53 45 54 59"/>

        </svg>

    <?php else: ?>

        <!-- NEUTRAL PLACEHOLDER -->
        <svg xmlns="http://www.w3.org/2000/svg"
             width="55" height="65"
             viewBox="0 0 64 64"
             fill="none"
             stroke="#94a3b8"
            stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">

            <circle cx="32" cy="20" r="12"/>
            <path d="M10 58C10 45 19 37 32 37S54 45 54 58"/>

        </svg>

    <?php endif; ?>
</div>

                <?php endif; ?>

                <div>

                    <h5 class="mb-1">
                        <?= $e($fullName ?: ($isArabic ? 'بدون اسم' : 'Unnamed Participant')) ?>
                    </h5>

                    <div class="text-muted small">
                        <?= $e($participantCode) ?>
                    </div>

                </div>

            </div>

            <!-- PARTICIPANT STATUS AND ACTIONS -->
            <div class="d-flex flex-wrap align-items-center gap-3">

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

                        <button type="submit"
                                class="btn btn-outline-danger btn-sm">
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

                        <button type="submit"
                                class="btn btn-outline-success btn-sm">
                            <?= $isArabic ? 'تفعيل' : 'Activate' ?>
                        </button>

                    </form>

                <?php endif; ?>

            </div>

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

    <?php
    $enrollmentHistory = $enrollmentHistory ?? [];

    $statusLabels = [
        'ENROLLED' => $isArabic ? 'مسجل' : 'Enrolled',
        'WITHDRAWN' => $isArabic ? 'منسحب' : 'Withdrawn',
        'COMPLETED' => $isArabic ? 'مكتمل' : 'Completed',
        'CANCELLED' => $isArabic ? 'ملغي' : 'Cancelled',
    ];
    ?>

    <div class="card shadow-sm">

        <div class="card-header bg-light d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="bi bi-journal-check me-2"></i>
                <?= $isArabic ? 'سجل الدورات التدريبية' : 'Training Enrollment History' ?>
            </h5>

            <span class="badge bg-primary">
                <?= count($enrollmentHistory) ?>
                <?= $isArabic ? 'تسجيل' : 'Enrollments' ?>
            </span>

        </div>

        <div class="card-body">

            <?php if (empty($enrollmentHistory)): ?>

                <div class="text-center text-muted py-4">
                    <i class="bi bi-journal-x fs-2 d-block mb-2"></i>

                    <?= $isArabic
                        ? 'لا يوجد سجل تسجيلات تدريبية لهذا المشارك.'
                        : 'No training enrollment history found for this participant.' ?>
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th><?= $isArabic ? 'الدورة التدريبية' : 'Training Course' ?></th>
                                <th><?= $isArabic ? 'رقم الفعالية' : 'Event No.' ?></th>
                                <th><?= $isArabic ? 'المجموعة' : 'Group' ?></th>
                                <th><?= $isArabic ? 'الجهة' : 'Customer' ?></th>
                                <th><?= $isArabic ? 'تاريخ البداية' : 'Start Date' ?></th>
                                <th><?= $isArabic ? 'تاريخ النهاية' : 'End Date' ?></th>
                                <th><?= $isArabic ? 'رسوم التسجيل' : 'Agreed Fee' ?></th>
                                <th><?= $isArabic ? 'الحالة' : 'Status' ?></th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($enrollmentHistory as $history): ?>

                                <?php
                                $courseName = $isArabic
                                    ? ($history['course_title_ar'] ?: $history['course_title'])
                                    : ($history['course_title'] ?: $history['course_title_ar']);

                                $groupName = $isArabic
                                    ? ($history['group_name_ar'] ?: $history['group_name'])
                                    : ($history['group_name'] ?: $history['group_name_ar']);

                                $customerName = $isArabic
                                    ? ($history['customer_name_ar'] ?: $history['customer_name'])
                                    : ($history['customer_name'] ?: $history['customer_name_ar']);

                                $status = strtoupper(
                                    (string) $history['enrollment_status']
                                );

                                $statusClass = match ($status) {
                                    'ENROLLED' => 'success',
                                    'COMPLETED' => 'primary',
                                    'WITHDRAWN' => 'warning',
                                    'CANCELLED' => 'danger',
                                    default => 'secondary',
                                };

                                $statusLabel = $statusLabels[$status] ?? $status;
                                ?>

                                <tr>

                                    <td class="fw-semibold">
                                        <?= $e($courseName ?: '—') ?>
                                    </td>

                                    <td>
                                        <?= $e($history['event_number']) ?>
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            <?= $e($history['group_number']) ?>
                                        </div>

                                        <?php if (!empty($groupName)): ?>
                                            <small class="text-muted">
                                                <?= $e($groupName) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $e($customerName ?: ($isArabic ? 'أفراد' : 'Individual')) ?>
                                    </td>

                                    <td>
                                        <?= $e($history['start_date'] ?: '—') ?>
                                    </td>

                                    <td>
                                        <?= $e($history['end_date'] ?: '—') ?>
                                    </td>

                                    <td class="text-nowrap">
                                        <?= number_format(
                                            (float) ($history['agreed_fee'] ?? 0),
                                            2
                                        ) ?>

                                        <?= $e($history['currency_symbol'] ?: $history['currency_code'] ?: '') ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-<?= $statusClass ?>">
                                            <?= $e($statusLabel) ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


    </div>

</div>