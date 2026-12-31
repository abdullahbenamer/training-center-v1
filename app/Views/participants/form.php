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
$nationalities = $nationalities ?? [];
$errors = $errors ?? [];

$isEdit = !empty($participant['participant_id']);

$participantId = (int) ($participant['participant_id'] ?? 0);

$participantCode = $participant['participant_code'] ?? '';

$photoPath = trim(
    (string) ($participant['photo_path'] ?? '')
);

$photoUrl = $photoPath !== ''
    ? $baseUrl . '/' . $photoPath
    : '';

$pageTitle = $pageTitle ?? (
    $isEdit ? 'Edit Participant' : 'Create Participant'
);

$formAction = $isEdit
    ? $baseUrl . '/participants/' . $participantId . '/update'
    : $baseUrl . '/participants';

$selectedNationality = (string) (
    $participant['nationality_id'] ?? ''
);

$gender = strtoupper(
    (string) ($participant['gender'] ?? '')
);

$flash = $flash ?? null;

?>

<div class="container-fluid py-3"
     dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>

            <h3 class="mb-1">

                <?= $isArabic
                    ? ($isEdit ? 'تعديل بيانات المشارك' : 'إضافة مشارك جديد')
                    : ($isEdit ? 'Edit Participant' : 'Create Participant') ?>

            </h3>

            <p class="text-muted mb-0">

                <?= $isArabic
                    ? 'إدارة البيانات الشخصية للمشارك'
                    : 'Enter and manage participant personal information.' ?>

            </p>

        </div>


        <a href="<?= $e($baseUrl) ?>/participants"
           class="btn btn-outline-secondary">

            <?= $isArabic ? 'العودة إلى المشاركين' : 'Back to Participants' ?>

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


    <!-- GENERAL ERROR -->
    <?php if (!empty($errors['general'])): ?>

        <div class="alert alert-danger">

            <?= $e($errors['general']) ?>

        </div>

    <?php endif; ?>


    <!-- PARTICIPANT FORM -->
    <div class="card">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'المعلومات الشخصية' : 'Personal Information' ?>
            </strong>

        </div>


        <div class="card-body">

            <form method="POST"
      action="<?= $e($formAction) ?>"
      enctype="multipart/form-data">

                <!-- CSRF -->
                <input type="hidden"
                       name="_token"
                       value="<?= $e($csrfToken ?? Auth::csrfToken()) ?>">


                <!-- PARTICIPANT NUMBER -->
                <div class="mb-4">

                    <label class="form-label">

                        <?= $isArabic ? 'رقم المشارك' : 'Participant Number' ?>

                    </label>

                    <?php if ($isEdit): ?>

                        <input
                            type="text"
                            class="form-control bg-light"
                            value="<?= $e($participantCode) ?>"
                            readonly
                        >

                    <?php else: ?>

                        <div class="form-control bg-light text-muted">

                            <?= $isArabic
                                ? 'سيتم إنشاء رقم المشارك تلقائياً بعد الحفظ'
                                : 'Automatically generated after saving' ?>

                        </div>

                    <?php endif; ?>

                </div>

<!-- PARTICIPANT PHOTO -->
<div class="mb-4">

    <h6 class="fw-bold mb-3">
        <?= $isArabic ? 'الصورة الشخصية' : 'Participant Photo' ?>
    </h6>

    <div class="row g-3 align-items-center">

        <?php if ($photoUrl !== ''): ?>

    <div class="col-auto">

        <img
            src="<?= $e($photoUrl) ?>"
            alt="<?= $isArabic ? 'الصورة الشخصية' : 'Participant Photo' ?>"
            class="rounded border"
            style="width: 130px; height: 150px; object-fit: cover;"
        >

    </div>

<?php endif; ?>

        <div class="col-md-6">

            <label for="participant_photo" class="form-label">

                <?= $isArabic ? 'اختيار صورة' : 'Choose Photo' ?>

            </label>

            <input
                type="file"
                id="participant_photo"
                name="participant_photo"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <div class="form-text">

                <?= $isArabic
                    ? 'الصيغ المسموحة: JPG و PNG و WEBP. الحد الأقصى 2 ميجابايت.'
                    : 'Allowed formats: JPG, PNG and WEBP. Maximum size: 2 MB.' ?>

            </div>

            <!-- Remove current photo -->
             <?php if ($photoUrl !== ''): ?>

    <div class="form-check mt-3">

        <input
            type="checkbox"
            class="form-check-input"
            id="remove_photo"
            name="remove_photo"
            value="1"
        >

        <label class="form-check-label text-danger"
               for="remove_photo">

            <?= $isArabic
                ? 'حذف الصورة الحالية'
                : 'Remove current photo' ?>

        </label>

    </div>

<?php endif; ?>

            <?php if ($photoUrl !== ''): ?>

                <div class="form-text text-success mt-2">

                    <?= $isArabic
                        ? 'اترك الحقل فارغاً للاحتفاظ بالصورة الحالية.'
                        : 'Leave empty to keep the current photo.' ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>
                <hr class="my-4">


                <!-- NAMES -->
                <h6 class="fw-bold mb-3">

                    <?= $isArabic ? 'الاسم' : 'Names' ?>

                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label for="full_name" class="form-label">

                           <?= $isArabic ? 'الاسم باللغة الإنجليزية' : 'Full Name (English)' ?>
<span class="text-muted small">(<?= $isArabic ? 'اختياري' : 'Optional' ?>)</span>

                                                    </label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                            value="<?= $e($participant['full_name'] ?? '') ?>"
                            maxlength="255"
                        >

                        <?php if (isset($errors['full_name'])): ?>

                            <div class="invalid-feedback">
                                <?= $e($errors['full_name']) ?>
                            </div>

                        <?php endif; ?>

                    </div>


                    <div class="col-md-6">

                        <label for="full_name_ar" class="form-label">

                          <?= $isArabic ? 'الاسم باللغة العربية' : 'Full Name (Arabic)' ?>
<span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            id="full_name_ar"
                            name="full_name_ar"
                            class="form-control"
                            dir="rtl"
                            value="<?= $e($participant['full_name_ar'] ?? '') ?>"
                            maxlength="255"
                            required
                        >

                    </div>

                </div>


                <hr class="my-4">


                <!-- IDENTIFICATION -->
                <h6 class="fw-bold mb-3">

                    <?= $isArabic ? 'بيانات الهوية' : 'Identification' ?>

                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label for="national_id" class="form-label">

                            <?= $isArabic ? 'الرقم الوطني' : 'National ID' ?>

                        </label>

                        <input
                            type="text"
                            id="national_id"
                            name="national_id"
                            class="form-control"
                            value="<?= $e($participant['national_id'] ?? '') ?>"
                            maxlength="100"
                        >

                    </div>


                    <div class="col-md-6">

                        <label for="passport_number" class="form-label">

                            <?= $isArabic ? 'رقم جواز السفر' : 'Passport Number' ?>

                        </label>

                        <input
                            type="text"
                            id="passport_number"
                            name="passport_number"
                            class="form-control"
                            value="<?= $e($participant['passport_number'] ?? '') ?>"
                            maxlength="100"
                        >

                    </div>

                </div>


                <hr class="my-4">


                <!-- CONTACT INFORMATION -->
                <h6 class="fw-bold mb-3">

                    <?= $isArabic ? 'معلومات الاتصال' : 'Contact Information' ?>

                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label for="email" class="form-label">

                            <?= $isArabic ? 'البريد الإلكتروني' : 'Email Address' ?>

                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="<?= $e($participant['email'] ?? '') ?>"
                            maxlength="255"
                        >

                    </div>


                    <div class="col-md-6">

                        <label for="mobile" class="form-label">

                            <?= $isArabic ? 'رقم الهاتف المحمول' : 'Mobile Number' ?>

                        </label>

                        <input
                            type="text"
                            id="mobile"
                            name="mobile"
                            class="form-control"
                            value="<?= $e($participant['mobile'] ?? '') ?>"
                            maxlength="50"
                        >

                    </div>

                </div>


                <hr class="my-4">


                <!-- ADDITIONAL DETAILS -->
                <h6 class="fw-bold mb-3">

                    <?= $isArabic ? 'بيانات إضافية' : 'Additional Details' ?>

                </h6>

                <div class="row g-3 mb-4">

                    <!-- GENDER -->
                    <div class="col-md-4">

                        <label for="gender" class="form-label">
    <?= $isArabic ? 'الجنس' : 'Gender' ?>
    <span class="text-danger">*</span>
</label>

                        <select id="gender"
                                name="gender"
                                class="form-select"
                                required>

                            <option value="">

                                <?= $isArabic ? 'اختر الجنس' : 'Select Gender' ?>

                            </option>

                            <option value="MALE"
                                <?= $gender === 'MALE' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'ذكر' : 'Male' ?>

                            </option>

                            <option value="FEMALE"
                                <?= $gender === 'FEMALE' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'أنثى' : 'Female' ?>

                            </option>

                           
                        </select>

                    </div>


                    <!-- NATIONALITY -->
                    <div class="col-md-4">

                        <label for="nationality_id" class="form-label">

                            <?= $isArabic ? 'الجنسية' : 'Nationality' ?>

                        </label>

                        <select
                            id="nationality_id"
                            name="nationality_id"
                            class="form-select"
                        >

                            <option value="">

                                <?= $isArabic ? 'اختر الجنسية' : 'Select Nationality' ?>

                            </option>

                            <?php foreach ($nationalities as $nationality): ?>

                                <?php
                                $nationalityName = $isArabic
                                    ? (
                                        $nationality['nationality_name_ar']
                                        ?: $nationality['nationality_name']
                                    )
                                    : (
                                        $nationality['nationality_name']
                                        ?: $nationality['nationality_name_ar']
                                    );
                                ?>

                                <option
                                    value="<?= (int) $nationality['nationality_id'] ?>"
                                    <?= $selectedNationality === (string) $nationality['nationality_id']
                                        ? 'selected'
                                        : '' ?>
                                >

                                    <?= $e($nationalityName) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- DATE OF BIRTH -->
                    <div class="col-md-4">

                        <label for="date_of_birth" class="form-label">

                            <?= $isArabic ? 'تاريخ الميلاد' : 'Date of Birth' ?>

                        </label>

                        <input
                            type="date"
                            id="date_of_birth"
                            name="date_of_birth"
                            class="form-control"
                            value="<?= $e($participant['date_of_birth'] ?? '') ?>"
                        >

                    </div>

                </div>


                <hr class="my-4">


                <!-- NOTES -->
                <div class="mb-4">

                    <label for="notes" class="form-label">

                        <?= $isArabic ? 'ملاحظات' : 'Notes' ?>

                    </label>

                    <textarea
                        id="notes"
                        name="notes"
                        class="form-control"
                        rows="4"
                    ><?= $e($participant['notes'] ?? '') ?></textarea>

                </div>


                <!-- FORM ACTIONS -->
                <div class="d-flex flex-wrap gap-2">

                    <button type="submit" class="btn btn-primary">

                        <?= $isArabic
                            ? ($isEdit ? 'حفظ التعديلات' : 'حفظ المشارك')
                            : ($isEdit ? 'Save Changes' : 'Save Participant') ?>

                    </button>


                    <a href="<?= $e($baseUrl) ?>/participants"
                       class="btn btn-outline-secondary">

                        <?= $isArabic ? 'إلغاء' : 'Cancel' ?>

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const isArabic = document.documentElement.lang === 'ar'
        || document.body.dir === 'rtl';

    const requiredMessage = isArabic
        ? 'هذا الحقل مطلوب.'
        : 'Please fill out this field.';

    document.querySelectorAll('input[required], select[required], textarea[required]')
        .forEach(function (field) {

            field.addEventListener('invalid', function () {
                if (!field.validity.valueMissing) {
                    return;
                }

                field.setCustomValidity(requiredMessage);
            });

            field.addEventListener('input', function () {
                field.setCustomValidity('');
            });

            field.addEventListener('change', function () {
                field.setCustomValidity('');
            });
        });

});
</script>