
<?php
$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';
$isEdit = !empty($user['user_id']);

$e = static fn($value): string => htmlspecialchars(
    (string)($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$action = $isEdit
    ? BASE_URL . '/users/' . (int)$user['user_id'] . '/update'
    : BASE_URL . '/users';
?>
<!doctype html>
<html lang="<?= $isArabic ? 'ar' : 'en' ?>" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="<?= BASE_URL ?>/"><?= $e(APP_NAME) ?></a>
    <a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>/users">
        <?= $isArabic ? 'العودة للمستخدمين' : 'Back to Users' ?>
    </a>
</nav>

<main class="container py-4" style="max-width:760px">

    <h1 class="h3 text-uppercase mb-4">
        <?= $isArabic
            ? ($isEdit ? 'تعديل مستخدم' : 'إضافة مستخدم')
            : $e($title) ?>
    </h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= $e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form
        method="post"
        enctype="multipart/form-data"
        action="<?= $e($action) ?>"
        class="card border-0 shadow-sm"
    >
        <div class="card-body p-4">

            <input type="hidden" name="_token" value="<?= $e($csrfToken) ?>">

            <!-- USERNAME -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic ? 'اسم المستخدم' : 'Username' ?>
                </label>
                <input
                    type="text"
                    class="form-control"
                    name="username"
                    maxlength="100"
                    required
                    autocomplete="username"
                    value="<?= $e($user['username'] ?? '') ?>"
                >
                <div class="form-text">
                    <?= $isArabic
                        ? 'أحرف إنجليزية وأرقام ونقطة وشرطة سفلية وشرطة مسموحة.'
                        : 'Letters, numbers, dots, underscores and hyphens are allowed.' ?>
                </div>
            </div>

            <!-- FULL NAME -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic ? 'الاسم الكامل بالإنجليزية' : 'Full Name' ?>
                </label>
                <input
                    type="text"
                    class="form-control"
                    name="full_name"
                    maxlength="255"
                    required
                    value="<?= $e($user['full_name'] ?? '') ?>"
                >
            </div>

            <!-- ARABIC FULL NAME -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic ? 'الاسم الكامل بالعربية' : 'Full Name (Arabic)' ?>
                </label>
                <input
                    type="text"
                    class="form-control"
                    name="full_name_ar"
                    maxlength="255"
                    dir="rtl"
                    value="<?= $e($user['full_name_ar'] ?? '') ?>"
                >
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic ? 'البريد الإلكتروني' : 'Email Address' ?>
                </label>
                <input
                    type="email"
                    class="form-control"
                    name="email"
                    maxlength="255"
                    autocomplete="email"
                    value="<?= $e($user['email'] ?? '') ?>"
                >
            </div>

            <!-- MOBILE -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic ? 'رقم الهاتف' : 'Mobile Number' ?>
                </label>
                <input
                    type="text"
                    class="form-control"
                    name="mobile"
                    maxlength="50"
                    value="<?= $e($user['mobile'] ?? '') ?>"
                >
            </div>

            <!-- ROLE -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic ? 'الدور الوظيفي' : 'Role' ?>
                </label>

                <select class="form-select" name="role_id" required>
                    <option value="">
                        <?= $isArabic ? 'اختر الدور' : 'Select a role' ?>
                    </option>

                    <?php foreach ($roles as $role): ?>
                        <option
                            value="<?= (int)$role['role_id'] ?>"
                            <?= (int)($user['role_id'] ?? 0) === (int)$role['role_id']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= $e(
                                $isArabic && !empty($role['role_name_ar'])
                                    ? $role['role_name_ar']
                                    : $role['role_name']
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic
                        ? ($isEdit ? 'كلمة مرور جديدة (اختياري)' : 'كلمة المرور')
                        : ($isEdit ? 'New Password (Optional)' : 'Password') ?>
                </label>

                <input
                    type="password"
                    class="form-control"
                    name="password"
                    minlength="10"
                    <?= $isEdit ? '' : 'required' ?>
                    autocomplete="new-password"
                >

                <div class="form-text">
                    <?= $isArabic
                        ? '10 أحرف على الأقل. اتركه فارغاً عند التعديل للاحتفاظ بكلمة المرور الحالية.'
                        : 'At least 10 characters. Leave blank when editing to keep the current password.' ?>
                </div>
            </div>

            <!-- AVATAR -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic ? 'الصورة الشخصية' : 'Avatar' ?>
                </label>

                <?php if (!empty($user['avatar'])): ?>
                    <div class="mb-2">
                        <img
                            src="<?= $e(Auth::avatarUrl($user['avatar'])) ?>"
                            alt="Current avatar"
                            width="72"
                            height="72"
                            class="rounded-circle object-fit-cover"
                        >
                    </div>
                <?php endif; ?>

                <input
                    type="file"
                    class="form-control"
                    name="avatar"
                    accept="image/jpeg,image/png,image/webp"
                >

                <div class="form-text">
                    <?= $isArabic
                        ? 'اختياري: JPG أو PNG أو WEBP، بحد أقصى 2 ميجابايت.'
                        : 'Optional: JPG, PNG or WEBP; maximum 2 MB.' ?>
                </div>
            </div>

            <!-- PREFERRED LANGUAGE -->
            <div class="mb-3">
                <label class="form-label">
                    <?= $isArabic ? 'لغة الواجهة المفضلة' : 'Preferred Interface Language' ?>
                </label>

                <select class="form-select" name="preferred_language">
                    <option value="en"
                        <?= ($user['preferred_language'] ?? 'en') === 'en' ? 'selected' : '' ?>>
                        English
                    </option>
                    <option value="ar"
                        <?= ($user['preferred_language'] ?? 'en') === 'ar' ? 'selected' : '' ?>>
                        العربية
                    </option>
                </select>
            </div>

            <!-- ACTIVE STATUS -->
            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="is_active"
                    id="is_active"
                    value="1"
                    <?= !isset($user['is_active']) || (int)$user['is_active'] === 1
                        ? 'checked'
                        : '' ?>
                >
                <label class="form-check-label" for="is_active">
                    <?= $isArabic ? 'حساب نشط' : 'Active Account' ?>
                </label>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    <?= $isArabic ? 'حفظ' : 'Save User' ?>
                </button>

                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/users">
                    <?= $isArabic ? 'إلغاء' : 'Cancel' ?>
                </a>
            </div>

        </div>
    </form>
</main>

</body>
</html>
