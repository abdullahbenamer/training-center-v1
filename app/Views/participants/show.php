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

$participant = $participant ?? [];

$participantId = (int) ($participant['participant_id'] ?? 0);

$isActive = (int) ($participant['is_active'] ?? 0) === 1;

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

$countryName = $isArabic
    ? (
        $participant['country_name_ar']
        ?: $participant['country_name']
    )
    : (
        $participant['country_name']
        ?: $participant['country_name_ar']
    );

$genderLabels = [
    'MALE' => $isArabic ? 'ذكر' : 'Male',
    'FEMALE' => $isArabic ? 'أنثى' : 'Female',
    'OTHER' => $isArabic ? 'آخر' : 'Other'
];

$gender = strtoupper(
    (string) ($participant['gender'] ?? '')
);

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
                <?= $isArabic ? 'ملف المشارك' : 'Participant Profile' ?>
            </h3>

            <p class="text-muted mb-0">
                <?= $e($fullName ?: '—') ?>
            </p>

        </div>


        <div class="d-flex flex-wrap gap-2">

            <a href="<?= $e($baseUrl) ?>/participants"
               class="btn btn-outline-secondary">

                <?= $isArabic ? 'العودة إلى المشاركين' : 'Back to Participants' ?>

            </a>


            <a href="<?= $e($baseUrl) ?>/participants/<?= $participantId ?>/edit"
               class="btn btn-primary">

                <?= $isArabic ? 'تعديل البيانات' : 'Edit Participant' ?>

            </a>

        </div>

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


    <!-- PARTICIPANT SUMMARY -->
    <div class="card mb-4">

        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>

                    <h4 class="mb-1">
                        <?= $e($fullName ?: '—') ?>
                    </h4>

                    <div class="text-muted">
                        <?= $isArabic ? 'رقم المشارك: ' : 'Participant Code: ' ?>
                        <?= $e($participant['participant_code'] ?: '—') ?>
                    </div>

                </div>


                <div>

                    <?php if ($isActive): ?>

                        <span class="badge bg-success fs-6">
                            <?= $isArabic ? 'نشط' : 'Active' ?>
                        </span>

                    <?php else: ?>

                        <span class="badge bg-secondary fs-6">
                            <?= $isArabic ? 'غير نشط' : 'Inactive' ?>
                        </span>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>


    <!-- PERSONAL INFORMATION -->
    <div class="card mb-4">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'المعلومات الشخصية' : 'Personal Information' ?>
            </strong>

        </div>


        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'الاسم باللغة الإنجليزية' : 'Full Name (English)' ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($participant['full_name'] ?: '—') ?>
                    </div>

                </div>


                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'الاسم باللغة العربية' : 'Full Name (Arabic)' ?>
                    </div>

                    <div class="fw-semibold" dir="rtl">
                        <?= $e($participant['full_name_ar'] ?: '—') ?>
                    </div>

                </div>


                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'الجنس' : 'Gender' ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($genderLabels[$gender] ?? '—') ?>
                    </div>

                </div>


                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'تاريخ الميلاد' : 'Date of Birth' ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($participant['date_of_birth'] ?: '—') ?>
                    </div>

                </div>


                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'الجنسية' : 'Nationality' ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($nationality ?: '—') ?>
                    </div>

                </div>


                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'الدولة' : 'Country' ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($countryName ?: '—') ?>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- IDENTIFICATION -->
    <div class="card mb-4">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'بيانات الهوية' : 'Identification Information' ?>
            </strong>

        </div>


        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'الرقم الوطني' : 'National ID' ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($participant['national_id'] ?: '—') ?>
                    </div>

                </div>


                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'رقم جواز السفر' : 'Passport Number' ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($participant['passport_number'] ?: '—') ?>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- CONTACT INFORMATION -->
    <div class="card mb-4">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'معلومات الاتصال' : 'Contact Information' ?>
            </strong>

        </div>


        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'البريد الإلكتروني' : 'Email Address' ?>
                    </div>

                    <div class="fw-semibold">
                        <?php if (!empty($participant['email'])): ?>

                            <a href="mailto:<?= $e($participant['email']) ?>">
                                <?= $e($participant['email']) ?>
                            </a>

                        <?php else: ?>

                            —

                        <?php endif; ?>
                    </div>

                </div>


                <div class="col-md-6">

                    <div class="text-muted small mb-1">
                        <?= $isArabic ? 'رقم الهاتف المحمول' : 'Mobile Number' ?>
                    </div>

                    <div class="fw-semibold">
                        <?php if (!empty($participant['mobile'])): ?>

                            <a href="tel:<?= $e($participant['mobile']) ?>">
                                <?= $e($participant['mobile']) ?>
                            </a>

                        <?php else: ?>

                            —

                        <?php endif; ?>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- NOTES -->
    <?php if (!empty($participant['notes'])): ?>

        <div class="card mb-4">

            <div class="card-header bg-white py-3">

                <strong>
                    <?= $isArabic ? 'ملاحظات' : 'Notes' ?>
                </strong>

            </div>


            <div class="card-body">

                <div style="white-space: pre-wrap;"><?= $e($participant['notes']) ?></div>

            </div>

        </div>

    <?php endif; ?>


    <!-- ENROLLMENT HISTORY PLACEHOLDER -->
    <div class="card mb-4">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'سجل التسجيل في الدورات التدريبية' : 'Training Enrollment History' ?>
            </strong>

        </div>


        <div class="card-body text-center py-4">

            <p class="text-muted mb-0">

                <?= $isArabic
                    ? 'سيظهر هنا سجل الدورات والمجموعات التي شارك فيها هذا المتدرب بعد تنفيذ إدارة التسجيل.'
                    : 'The participant training and group enrollment history will appear here once enrollment management is implemented.' ?>

            </p>

        </div>

    </div>


    <!-- BOTTOM ACTIONS -->
    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="<?= $e($baseUrl) ?>/participants/<?= $participantId ?>/edit"
           class="btn btn-primary">

            <?= $isArabic ? 'تعديل البيانات' : 'Edit Participant' ?>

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
                        class="btn btn-outline-danger">

                    <?= $isArabic ? 'تعطيل المشارك' : 'Deactivate Participant' ?>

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
                        class="btn btn-outline-success">

                    <?= $isArabic ? 'تنشيط المشارك' : 'Activate Participant' ?>

                </button>

            </form>

        <?php endif; ?>

    </div>

</div>
