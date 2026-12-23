<?php
declare(strict_types=1);
$user = $user ?? [];
$isArabic = ($_SESSION['lang'] ?? $user['preferred_language'] ?? 'en') === 'ar';
$name = $user['full_name'] ?: ($user['username'] ?? '');
?>
<section class="mb-4">
    <h1 class="h3 fw-bold"><?= $isArabic ? 'لوحة التحكم' : 'Dashboard' ?></h1>
    <p class="text-secondary mb-0"><?= $isArabic ? 'نظرة عامة على نظام إدارة مركز التدريب.' : 'Overview of your training center management system.' ?></p>
</section>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
    <h2 class="h4 mb-2"><?= $isArabic ? 'مرحباً، ' : 'Welcome, ' ?><?= htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
    <p class="text-secondary mb-2"><?= $isArabic ? 'تم تسجيل دخولك بنجاح.' : 'You are successfully signed in.' ?></p>
    <p class="mb-0"><?= $isArabic ? 'الدور الوظيفي: ' : 'Role: ' ?><strong><?= htmlspecialchars($user['role_name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong> <span class="text-secondary">(<?= htmlspecialchars($user['role_code'] ?? '', ENT_QUOTES, 'UTF-8') ?>)</span></p>
</div></div>
