<?php
declare(strict_types=1);

$user = $user ?? [];
$summary = $summary ?? [];

$isArabic = ($_SESSION['lang'] ?? $user['preferred_language'] ?? 'en') === 'ar';
$name = $user['full_name'] ?: ($user['username'] ?? '');

$e = static fn($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$base = rtrim(BASE_URL, '/');

$cards = [
    [
        'key' => 'orders',
        'title_en' => 'Orders',
        'title_ar' => 'الطلبات',
        'description_en' => 'Manage customer orders',
        'description_ar' => 'إدارة طلبات العملاء',
        'url' => '/orders',
        'icon' => '📋',
        'color' => 'primary',
    ],
    [
        'key' => 'quotations',
        'title_en' => 'Quotations',
        'title_ar' => 'عروض الأسعار',
        'description_en' => 'Manage quotations',
        'description_ar' => 'إدارة عروض الأسعار',
        'url' => '/quotations',
        'icon' => '📝',
        'color' => 'success',
    ],
    [
        'key' => 'events',
        'title_en' => 'Training Events',
        'title_ar' => 'الفعاليات التدريبية',
        'description_en' => 'Manage training events',
        'description_ar' => 'إدارة الفعاليات التدريبية',
        'url' => '/training-events',
        'icon' => '📅',
        'color' => 'info',
    ],
    [
        'key' => 'groups',
        'title_en' => 'Training Groups',
        'title_ar' => 'المجموعات التدريبية',
        'description_en' => 'Manage training groups',
        'description_ar' => 'إدارة المجموعات التدريبية',
        'url' => '/training-groups',
        'icon' => '👥',
        'color' => 'warning',
    ],
    [
        'key' => 'participants',
        'title_en' => 'Participants',
        'title_ar' => 'المشاركون',
        'description_en' => 'Manage participants',
        'description_ar' => 'إدارة بيانات المشاركين',
        'url' => '/participants',
        'icon' => '🎓',
        'color' => 'danger',
    ],
];
?>

<section class="mb-4">
    <h1 class="h3 fw-bold">
        <?= $isArabic ? 'لوحة التحكم' : 'Dashboard' ?>
    </h1>

    <p class="text-secondary mb-0">
        <?= $isArabic
            ? 'نظرة عامة على نظام إدارة مركز التدريب.'
            : 'Overview of your training center management system.' ?>
    </p>
</section>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h2 class="h4 mb-2">
            <?= $isArabic ? 'مرحباً، ' : 'Welcome, ' ?><?= $e($name) ?>
        </h2>

        <p class="text-secondary mb-2">
            <?= $isArabic
                ? 'تم تسجيل دخولك بنجاح.'
                : 'You are successfully signed in.' ?>
        </p>

        <p class="mb-0">
            <?= $isArabic ? 'الدور الوظيفي: ' : 'Role: ' ?>

            <strong><?= $e($user['role_name'] ?? '') ?></strong>

            <span class="text-secondary">
                (<?= $e($user['role_code'] ?? '') ?>)
            </span>
        </p>
    </div>
</div>

<section>
    <h2 class="h5 fw-bold mb-3">
        <?= $isArabic ? 'ملخص النظام' : 'System Summary' ?>
    </h2>

    <div class="row g-3">

        <?php foreach ($cards as $card): ?>

            <div class="col-12 col-sm-6 col-xl-4">

                <a
                    href="<?= $e($base . $card['url']) ?>"
                    class="text-decoration-none"
                >
                    <div class="card border-0 shadow-sm h-100 dashboard-summary-card">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-start">

                                <div>
                                    <div class="text-secondary small mb-2">
                                        <?= $isArabic
                                            ? $card['title_ar']
                                            : $card['title_en'] ?>
                                    </div>

                                    <div class="display-6 fw-bold text-dark">
                                        <?= number_format(
                                            (int) ($summary[$card['key']] ?? 0)
                                        ) ?>
                                    </div>
                                </div>

                                <div class="rounded-3 bg-<?= $card['color'] ?> bg-opacity-10
                                            text-<?= $card['color'] ?> p-3 fs-3">
                                    <?= $card['icon'] ?>
                                </div>

                            </div>

                            <div class="small text-secondary mt-3">
                                <?= $isArabic
                                    ? $card['description_ar']
                                    : $card['description_en'] ?>

                                <span class="ms-1">→</span>
                            </div>

                        </div>
                    </div>
                </a>

            </div>

        <?php endforeach; ?>

    </div>
</section>