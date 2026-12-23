<?php
declare(strict_types=1);
$layoutUser = Auth::user() ?? [];
$isArabic = ($_SESSION['lang'] ?? $layoutUser['preferred_language'] ?? 'en') === 'ar';
$base = rtrim(BASE_URL, '/');
$displayName = $layoutUser['full_name'] ?: ($layoutUser['username'] ?? 'User');
$layoutAvatar = Auth::avatarUrl($layoutUser['avatar'] ?? null);
?>
<!doctype html>
<html lang="<?= $isArabic ? 'ar' : 'en' ?>" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? APP_NAME, ENT_QUOTES, 'UTF-8') ?> | <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base ?>/assets/css/app.css" rel="stylesheet">
</head>
<body class="app-body">
<div class="app-shell">
    <aside class="app-sidebar d-none d-lg-flex flex-column">
        <a class="app-brand" href="<?= $base ?>/"><span class="app-brand-mark">TC</span><span><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></span></a>
        <div class="sidebar-caption"><?= $isArabic ? 'القائمة الرئيسية' : 'MAIN MENU' ?></div>
        <nav class="nav flex-column app-nav">
            <a class="nav-link active" href="<?= $base ?>/"><span class="nav-symbol">⌂</span><?= $isArabic ? 'لوحة التحكم' : 'Dashboard' ?></a>
            <?php if (Auth::hasRole('ADMIN')): ?><a class="nav-link" href="<?= $base ?>/admin-access-test"><span class="nav-symbol">✓</span><?= $isArabic ? 'اختبار صلاحيات المدير' : 'Admin Access Test' ?></a><?php endif; ?>
        </nav>
        <div class="sidebar-bottom"><div class="small text-white-50"><?= $isArabic ? 'نظام إدارة مركز التدريب' : 'Training Center Management' ?></div><div class="small text-white-50">Version 1.0</div></div>
    </aside>
    <div class="app-main">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Open navigation">☰</button>
                <div><div class="topbar-title"><?= htmlspecialchars($title ?? APP_NAME, ENT_QUOTES, 'UTF-8') ?></div><div class="topbar-subtitle"><?= $isArabic ? 'نظام إدارة مركز التدريب' : 'Training Center Management System' ?></div></div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <form method="post" action="<?= $base ?>/language" class="m-0">
                    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(Auth::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <select name="language"
                            class="form-select form-select-sm"
                            onchange="this.form.submit()"
                            aria-label="Select language">
                        <option value="en" <?= !$isArabic ? 'selected' : '' ?>>English</option>
                        <option value="ar" <?= $isArabic ? 'selected' : '' ?>>العربية</option>
                    </select>
                </form>
                <div class="text-end d-none d-sm-block"><div class="user-display-name"><?= htmlspecialchars($displayName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div><div class="user-role"><?= htmlspecialchars($layoutUser['role_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></div>
                <img src="<?= htmlspecialchars($layoutAvatar, ENT_QUOTES, 'UTF-8') ?>" alt="User avatar" class="topbar-avatar">
                <form method="post" action="<?= $base ?>/logout" class="m-0"><input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(Auth::csrfToken(), ENT_QUOTES, 'UTF-8') ?>"><button type="submit" class="btn btn-sm btn-outline-danger"><?= $isArabic ? 'خروج' : 'Logout' ?></button></form>
            </div>
        </header>
        <main class="app-content"><?= $content ?></main>
        <footer class="app-footer"><span>&copy; <?= date('Y') ?> <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></span><span><?= $isArabic ? 'جميع الحقوق محفوظة' : 'All rights reserved' ?></span></footer>
    </div>
</div>
<div class="offcanvas offcanvas-start app-mobile-sidebar" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header"><h5 class="offcanvas-title" id="mobileSidebarLabel"><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
    <div class="offcanvas-body"><nav class="nav flex-column app-nav">
        <a class="nav-link active" href="<?= $base ?>/"><span class="nav-symbol">⌂</span><?= $isArabic ? 'لوحة التحكم' : 'Dashboard' ?></a>
        <?php if (Auth::hasRole('ADMIN')): ?><a class="nav-link" href="<?= $base ?>/admin-access-test"><span class="nav-symbol">✓</span><?= $isArabic ? 'اختبار صلاحيات المدير' : 'Admin Access Test' ?></a><?php endif; ?>
    </nav></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="<?= $base ?>/assets/js/app.js"></script>
</body></html>
