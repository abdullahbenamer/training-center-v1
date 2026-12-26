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

$pageTitle = $pageTitle ?? (
    $isEdit ? 'Edit Participant' : 'Create Participant'
);

$formAction = $isEdit
    ? $baseUrl . '/participants/' . (int) $participant['participant_id'] . '/update'
    : $baseUrl . '/participants';

$flashMessage = '';
$flashType = 'info';

if (is_array($flash ?? null)) {
    $flashMessage = (string) ($flash['message'] ?? '');
    $flashType = (string) ($flash['type'] ?? 'info');
}

$selectedNationality = (string) (
    $participant['nationality_id'] ?? ''
);

$gender = strtoupper(
    (string) ($participant['gender'] ?? '')
);
?>

<div class="container-fluid py-3"
     dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h3 class="mb-1">
                <?= $e($isArabic
                    ? ($isEdit ? 'تعديل بيانات المشارك' : 'إضافة مشارك جديد')
                    : $pageTitle) ?>
            </h3>

            <p class="text-muted mb-0">
                <?= $isArabic
                    ? 'البيانات الشخصية الأساسية للمشارك'
                    : 'Enter the participant personal information.' ?>
            </p>
        </div>

        <a href="<?= $e($baseUrl) ?>/participants"
           class="btn btn-outline-secondary">

            <?= $isArabic ? 'العودة إلى المشاركين' : 'Back to Participants' ?>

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


    <!-- GENERAL ERROR -->
    <?php if (!empty($errors['general'])): ?>

        <div class="alert alert-danger">
            <?= $e($errors['general']) ?>
        </div>

    <?php endif; ?>


    <div class="card">

        <div class="card-header bg-white py-3">

            <strong>
                <?= $isArabic ? 'المعلومات الشخصية' : 'Personal Information' ?>
            </strong>

        </div>


        <div class="card-body">

            <form method="POST"
                  action="<?= $e($formAction) ?>">

                <input type="hidden"
                       name="_token"
                       value="<?= $e($csrfToken ?? Auth::csrfToken()) ?>">


                <!-- PARTICIPANT CODE -->
                <div class="row g-3 mb-3">

                    <div class="col-md-6">

                        <label for="participant_code" class="form-label">
                            <?= $isArabic ? 'رقم المشارك' : 'Participant Code' ?>
                            <small class="text-muted">
                                (<?= $isArabic ? 'اختياري' : 'Optional' ?>)
                            </small>
                        </label>

                        <input type="text"
                               id="participant_code"
                               name="participant_code"
                               class="form-control <?= isset($errors['participant_code']) ? 'is-invalid' : '' ?>"
                               value="<?= $e($participant['participant_code'] ?? '') ?>"
                               maxlength="50">

                        <?php if (isset($errors['participant_code'])): ?>

                            <div class="invalid-feedback">
                                <?= $e($errors['participant_code']) ?>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>


                <hr class="my-4">


                <!-- NAMES -->
                <h6 class="mb-3">
                    <?= $isArabic ? 'الاسم' : 'Names' ?>
                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label for="full_name" class="form-label">
                            <?= $isArabic ? 'الاسم باللغة الإنجليزية' : 'Full Name (English)' ?>
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               id="full_name"
                               name="full_name"
                               class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                               value="<?= $e($participant['full_name'] ?? '') ?>"
                               maxlength="255"
                               required>

                        <?php if (isset($errors['full_name'])): ?>

                            <div class="invalid-feedback">
                                <?= $e($errors['full_name']) ?>
                            </div>

                        <?php endif; ?>

                    </div>


                    <div class="col-md-6">

                        <label for="full_name_ar" class="form-label">
                            <?= $isArabic ? 'الاسم باللغة العربية' : 'Full Name (Arabic)' ?>
                        </label>

                        <input type="text"
                               id="full_name_ar"
                               name="full_name_ar"
                               class="form-control"
                               dir="rtl"
                               value="<?= $e($participant['full_name_ar'] ?? '') ?>"
                               maxlength="255">

                    </div>

                </div>


                <hr class="my-4">


                <!-- IDENTIFICATION -->
                <h6 class="mb-3">
                    <?= $isArabic ? 'بيانات الهوية' : 'Identification' ?>
                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label for="national_id" class="form-label">
                            <?= $isArabic ? 'الرقم الوطني' : 'National ID' ?>
                        </label>

                        <input type="text"
                               id="national_id"
                               name="national_id"
                               class="form-control"
                               value="<?= $e($participant['national_id'] ?? '') ?>"
                               maxlength="100">

                    </div>


                    <div class="col-md-6">

                        <label for="passport_number" class="form-label">
                            <?= $isArabic ? 'رقم جواز السفر' : 'Passport Number' ?>
                        </label>

                        <input type="text"
                               id="passport_number"
                               name="passport_number"
                               class="form-control"
                               value="<?= $e($participant['passport_number'] ?? '') ?>"
                               maxlength="100">

                    </div>

                </div>


                <hr class="my-4">


                <!-- CONTACT INFORMATION -->
                <h6 class="mb-3">
                    <?= $isArabic ? 'معلومات الاتصال' : 'Contact Information' ?>
                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label for="email" class="form-label">
                            <?= $isArabic ? 'البريد الإلكتروني' : 'Email Address' ?>
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                               value="<?= $e($participant['email'] ?? '') ?>"
                               maxlength="255">

                        <?php if (isset($errors['email'])): ?>

                            <div class="invalid-feedback">
                                <?= $e($errors['email']) ?>
                            </div>

                        <?php endif; ?>

                    </div>


                    <div class="col-md-6">

                        <label for="mobile" class="form-label">
                            <?= $isArabic ? 'رقم الهاتف المحمول' : 'Mobile Number' ?>
                        </label>

                        <input type="text"
                               id="mobile"
                               name="mobile"
                               class="form-control"
                               value="<?= $e($participant['mobile'] ?? '') ?>"
                               maxlength="50">

                    </div>

                </div>


                <hr class="my-4">


                <!-- PERSONAL DETAILS -->
                <h6 class="mb-3">
                    <?= $isArabic ? 'بيانات إضافية' : 'Additional Details' ?>
                </h6>

                <div class="row g-3 mb-4">

                    <div class="col-md-4">

                        <label for="gender" class="form-label">
                            <?= $isArabic ? 'الجنس' : 'Gender' ?>
                        </label>

                        <select id="gender"
                                name="gender"
                                class="form-select <?= isset($errors['gender']) ? 'is-invalid' : '' ?>">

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

                            <option value="OTHER"
                                <?= $gender === 'OTHER' ? 'selected' : '' ?>>

                                <?= $isArabic ? 'آخر' : 'Other' ?>

                            </option>

                        </select>

                        <?php if (isset($errors['gender'])): ?>

                            <div class="invalid-feedback">
                                <?= $e($errors['gender']) ?>
                            </div>

                        <?php endif; ?>

                    </div>


                    <div class="col-md-4">

                        <label for="nationality_id" class="form-label">
                            <?= $isArabic ? 'الجنسية' : 'Nationality' ?>
                        </label>

                        <select id="nationality_id"
                                name="nationality_id"
                                class="form-select <?= isset($errors['nationality_id']) ? 'is-invalid' : '' ?>">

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

                                <option value="<?= (int) $nationality['nationality_id'] ?>"
                                    <?= $selectedNationality === (string) $nationality['nationality_id']
                                        ? 'selected'
                                        : '' ?>>

                                    <?= $e($nationalityName) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (isset($errors['nationality_id'])): ?>

                            <div class="invalid-feedback">
                                <?= $e($errors['nationality_id']) ?>
                            </div>

                        <?php endif; ?>

                    </div>


                    <div class="col-md-4">

                        <label for="date_of_birth" class="form-label">
                            <?= $isArabic ? 'تاريخ الميلاد' : 'Date of Birth' ?>
                        </label>

                        <input type="date"
                               id="date_of_birth"
                               name="date_of_birth"
                               class="form-control <?= isset($errors['date_of_birth']) ? 'is-invalid' : '' ?>"
                               value="<?= $e($participant['date_of_birth'] ?? '') ?>">

                        <?php if (isset($errors['date_of_birth'])): ?>

                            <div class="invalid-feedback">
                                <?= $e($errors['date_of_birth']) ?>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>


                <hr class="my-4">


                <!-- NOTES -->
                <div class="mb-4">

                    <label for="notes" class="form-label">
                        <?= $isArabic ? 'ملاحظات' : 'Notes' ?>
                    </label>

                    <textarea id="notes"
                              name="notes"
                              class="form-control"
                              rows="3"><?= $e($participant['notes'] ?? '') ?></textarea>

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
