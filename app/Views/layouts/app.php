<?php declare(strict_types=1);

$layoutUser = Auth::user() ?? [];

$isArabic = (
    $_SESSION['lang']
    ?? $layoutUser['preferred_language']
    ?? 'en'
) === 'ar';

$base = rtrim(BASE_URL, '/');

$displayName = $layoutUser['full_name']
    ?: ($layoutUser['username'] ?? 'User');

$layoutAvatar = Auth::avatarUrl(
    $layoutUser['avatar'] ?? null
);

$pageTitle = $title ?? APP_NAME;

// Determine the current application path.
$requestPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

$basePath = rtrim(
    parse_url(BASE_URL, PHP_URL_PATH) ?: '',
    '/'
);

if (
    $basePath !== '' &&
    str_starts_with($requestPath, $basePath)
) {
    $requestPath = substr($requestPath, strlen($basePath));
}

$requestPath = '/' . trim($requestPath, '/');

if ($requestPath === '//') {
    $requestPath = '/';
}

$isDashboard = $requestPath === '/';
$isAdminTest = $requestPath === '/admin-access-test';

// Navigation Side bar menu
$dashboardLabel = $isArabic ? 'لوحة التحكم' : 'Dashboard';
$adminTestLabel = $isArabic
    ? 'اختبار صلاحيات المدير'
    : 'Admin Access Test';

$menuItems = [
    [
        'url' => '/',
        'label_en' => 'Dashboard',
        'label_ar' => 'لوحة التحكم',
        'icon' => '⌂',
        'roles' => [],
    ],
    [
        'url' => '/orders',
        'label_en' => 'Orders',
        'label_ar' => 'الطلبات',
        'icon' => '▤',
        'roles' => [],
    ],
    [
        'url' => '/quotations',
        'label_en' => 'Quotations',
        'label_ar' => 'عروض الأسعار',
        'icon' => '▧',
        'roles' => [],
    ],
    [
        'url' => '/training-events',
        'label_en' => 'Training Events',
        'label_ar' => 'الفعاليات التدريبية',
        'icon' => '▦',
        'roles' => [],
    ],
    [
        'url' => '/training-groups',
        'label_en' => 'Training Groups',
        'label_ar' => 'المجموعات التدريبية',
        'icon' => '♧',
        'roles' => [],
    ],
    [
        'url' => '/participants',
        'label_en' => 'Participants',
        'label_ar' => 'المشاركون',
        'icon' => '♙',
        'roles' => [],
    ],
    [
        'url' => '/users',
        'label_en' => 'User Management',
        'label_ar' => 'إدارة المستخدمين',
        'icon' => '⚙',
        'roles' => ['ADMIN'],
    ],
    [
        'url' => '/admin-access-test',
        'label_en' => 'Admin Access Test',
        'label_ar' => 'اختبار صلاحيات المدير',
        'icon' => '✓',
        'roles' => ['ADMIN'],
    ],
];

$visibleMenuItems = [];

foreach ($menuItems as $item) {

    $allowed = empty($item['roles']);

    foreach ($item['roles'] as $role) {
        if (Auth::hasRole($role)) {
            $allowed = true;
            break;
        }
    }

    if ($allowed) {
        $visibleMenuItems[] = $item;
    }
}

function menuItemActive(string $url, string $currentPath): bool
{
    if ($url === '/') {
        return $currentPath === '/';
    }

    return $currentPath === $url ||
        str_starts_with($currentPath, $url . '/');
}


$mainMenuLabel = $isArabic ? 'القائمة الرئيسية' : 'MAIN MENU';
$systemName = $isArabic
    ? 'نظام إدارة مركز التدريب'
    : 'Training Center Management System';

$logoutLabel = $isArabic ? 'تسجيل الخروج' : 'Logout';
$footerRights = $isArabic
    ? 'جميع الحقوق محفوظة'
    : 'All rights reserved';
?>
<!doctype html>
<html
    lang="<?= $isArabic ? 'ar' : 'en' ?>"
    dir="<?= $isArabic ? 'rtl' : 'ltr' ?>"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
        |
        <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
    </title>

        <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Tajawal:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >
    
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="<?= $base ?>/assets/css/app.css"
        rel="stylesheet"
    >
</head>

<body class="app-body">

<div class="app-shell">

    <!-- DESKTOP SIDEBAR -->
    <aside class="app-sidebar d-none d-lg-flex flex-column">

        <a class="app-brand" href="<?= $base ?>/">
            <span class="app-brand-mark">TC</span>

            <span class="app-brand-name">
                <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </a>

        <div class="sidebar-caption">
            <?= $mainMenuLabel ?>
        </div>

        <nav class="nav flex-column app-nav">

          
<?php foreach ($visibleMenuItems as $item): ?>

    <?php
    $active = menuItemActive(
        $item['url'],
        $requestPath
    );
    ?>

    <a
        class="nav-link <?= $active ? 'active' : '' ?>"
        href="<?= $base . $item['url'] ?>"
        <?= $active ? 'aria-current="page"' : '' ?>
    >
        <span class="nav-symbol">
            <?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>
        </span>

        <span>
            <?= $isArabic ? $item['label_ar'] : $item['label_en'] ?>
        </span>
    </a>

<?php endforeach; ?>


        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-system-name">
                <?= $systemName ?>
            </div>

            <div class="sidebar-version">
                Version 1.0
            </div>
        </div>

    </aside>


    <!-- MAIN APPLICATION AREA -->
    <div class="app-main">

        <!-- TOPBAR -->
        <header class="app-topbar">

            <div class="topbar-left">

                <button
                    class="btn btn-outline-secondary mobile-menu-button d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#mobileSidebar"
                    aria-controls="mobileSidebar"
                    aria-label="Open navigation"
                >
                    ☰
                </button>

                <div class="topbar-heading">
                    <div class="topbar-title">
                        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="topbar-subtitle">
                        <?= $systemName ?>
                    </div>
                </div>

            </div>


            <div class="topbar-right">

                
<!-- LANGUAGE SELECTOR -->
<form
    method="post"
    action="<?= $base ?>/language"
    class="language-form"
>
    <input
        type="hidden"
        name="_csrf_token"
        value="<?= htmlspecialchars(
            Auth::csrfToken(),
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
    >

    <input
        type="hidden"
        name="return_url"
        value="<?= htmlspecialchars(
            $_SERVER['REQUEST_URI'] ?? '/',
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
    >

    <select
        name="language"
        class="form-select form-select-sm language-select"
        onchange="this.form.submit()"
        aria-label="Select language"
    >
        <option
            value="en"
            <?= !$isArabic ? 'selected' : '' ?>
        >
            English
        </option>

        <option
            value="ar"
            <?= $isArabic ? 'selected' : '' ?>
        >
            العربية
        </option>
    </select>
</form>



                <!-- USER INFORMATION -->
                <div class="topbar-user-info d-none d-sm-block">

                    <div class="user-display-name">
                        <?= htmlspecialchars(
                            $displayName,
                            ENT_QUOTES | ENT_SUBSTITUTE,
                            'UTF-8'
                        ) ?>
                    </div>

                    <div class="user-role">
                        <?= htmlspecialchars(
                            $isArabic
                                ? ($layoutUser['role_name_ar'] ?? '')
                                : ($layoutUser['role_name'] ?? ''),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </div>

                </div>


                <!-- USER AVATAR -->
                <img
                    src="<?= htmlspecialchars(
                        $layoutAvatar,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    alt="User avatar"
                    class="topbar-avatar"
                >


                <!-- LOGOUT -->
                <form
                    method="post"
                    action="<?= $base ?>/logout"
                    class="logout-form"
                >

                    <input
                        type="hidden"
                        name="_csrf_token"
                        value="<?= htmlspecialchars(
                            Auth::csrfToken(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                    <button
                        type="submit"
                        class="btn btn-sm btn-outline-danger"
                    >
                        <?= $logoutLabel ?>
                    </button>

                </form>

            </div>

        </header>


        <!-- PAGE CONTENT -->
        <main class="app-content">

            <div class="app-page-container">
                <?= $content ?>
            </div>

        </main>


        <!-- FOOTER -->
        <footer class="app-footer">

            <span>
                &copy; <?= date('Y') ?>
                <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
            </span>

            <span>
                <?= $footerRights ?>
            </span>

        </footer>

    </div>

</div>


<!-- MOBILE SIDEBAR -->
<div
    class="offcanvas offcanvas-start app-mobile-sidebar"
    tabindex="-1"
    id="mobileSidebar"
    aria-labelledby="mobileSidebarLabel"
>

    <div class="offcanvas-header">

        <h5
            class="offcanvas-title"
            id="mobileSidebarLabel"
        >
            <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
        </h5>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
        ></button>

    </div>


    <div class="offcanvas-body">

        <div class="sidebar-caption">
            <?= $mainMenuLabel ?>
        </div>

        <nav class="nav flex-column app-nav">

            
<?php foreach ($visibleMenuItems as $item): ?>

    <?php
    $active = menuItemActive(
        $item['url'],
        $requestPath
    );
    ?>

    <a
        class="nav-link <?= $active ? 'active' : '' ?>"
        href="<?= $base . $item['url'] ?>"
        <?= $active ? 'aria-current="page"' : '' ?>
    >
        <span class="nav-symbol">
            <?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>
        </span>

        <span>
            <?= $isArabic ? $item['label_ar'] : $item['label_en'] ?>
        </span>
    </a>

<?php endforeach; ?>


        </nav>

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

<script src="<?= $base ?>/assets/js/app.js"></script>

</body>
</html>
