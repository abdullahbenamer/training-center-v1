
<?php
$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';
$e = static fn($value): string => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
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
    <div class="d-flex gap-2">
        <a class="btn btn-sm btn-outline-light" href="<?= BASE_URL ?>/">
            <?= $isArabic ? 'الرئيسية' : 'Dashboard' ?>
        </a>
        <form method="post" action="<?= BASE_URL ?>/logout" class="m-0">
            <input type="hidden" name="_token" value="<?= $e($csrfToken) ?>">
            <button class="btn btn-sm btn-outline-warning" type="submit">
                <?= $isArabic ? 'خروج' : 'Sign Out' ?>
            </button>
        </form>
    </div>
</nav>

<main class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 text-uppercase mb-1">
                <?= $isArabic ? 'إدارة المستخدمين' : 'User Management' ?>
            </h1>
            <p class="text-secondary mb-0">
                <?= $isArabic
                    ? 'إنشاء حسابات النظام وتعديلها وتعطيلها.'
                    : 'Create, update and deactivate application accounts.' ?>
            </p>
        </div>

        <a class="btn btn-primary" href="<?= BASE_URL ?>/users/create">
            <?= $isArabic ? 'إضافة مستخدم' : 'Add User' ?>
        </a>
    </div>

    <?php if (!empty($flash)): ?>
        <?php
        $alertTypes = [
            'success' => 'success',
            'error' => 'danger',
            'warning' => 'warning',
            'info' => 'info',
        ];
        $alertType = $alertTypes[$flash['type'] ?? 'info'] ?? 'info';
        ?>
        <div class="alert alert-<?= $alertType ?> alert-dismissible fade show" role="alert">
            <?= $e($flash['message'] ?? '') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th><?= $isArabic ? 'المستخدم' : 'User' ?></th>
                        <th><?= $isArabic ? 'اسم المستخدم' : 'Username' ?></th>
                        <th><?= $isArabic ? 'البريد الإلكتروني' : 'Email' ?></th>
                        <th><?= $isArabic ? 'الدور' : 'Role' ?></th>
                        <th><?= $isArabic ? 'الحالة' : 'Status' ?></th>
                        <th class="text-end"><?= $isArabic ? 'الإجراءات' : 'Actions' ?></th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img
                                    src="<?= $e(Auth::avatarUrl($user['avatar'] ?? null)) ?>"
                                    alt=""
                                    width="38"
                                    height="38"
                                    class="rounded-circle object-fit-cover"
                                >
                                <div>
                                    <div class="fw-semibold"><?= $e($user['full_name']) ?></div>
                                    <?php if (!empty($user['full_name_ar'])): ?>
                                        <small class="text-secondary">
                                            <?= $e($user['full_name_ar']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>

                        <td><?= $e($user['username']) ?></td>
                        <td><?= $e($user['email'] ?: '—') ?></td>

                        <td>
                            <span class="badge text-bg-secondary">
                                <?= $e(
                                    $isArabic && !empty($user['role_name_ar'])
                                        ? $user['role_name_ar']
                                        : $user['role_name']
                                ) ?>
                            </span>
                        </td>

                        <td>
                            <?php if ((int)$user['is_active'] === 1): ?>
                                <span class="badge text-bg-success">
                                    <?= $isArabic ? 'نشط' : 'Active' ?>
                                </span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">
                                    <?= $isArabic ? 'معطل' : 'Inactive' ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="text-end text-nowrap">
                            <a
                                class="btn btn-sm btn-outline-primary"
                                href="<?= BASE_URL ?>/users/<?= (int)$user['user_id'] ?>/edit"
                            >
                                <?= $isArabic ? 'تعديل' : 'Edit' ?>
                            </a>

                            <?php if (
                                (int)$user['user_id'] !== (int)$currentUser['user_id']
                                && (int)$user['is_active'] === 1
                            ): ?>
                                <form
                                    method="post"
                                    action="<?= BASE_URL ?>/users/<?= (int)$user['user_id'] ?>/deactivate"
                                    class="d-inline"
                                    onsubmit="return confirm('Deactivate this account?')"
                                >
                                    <input type="hidden" name="_token" value="<?= $e($csrfToken) ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        <?= $isArabic ? 'تعطيل' : 'Deactivate' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            <?= $isArabic ? 'لا يوجد مستخدمون.' : 'No users found.' ?>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
