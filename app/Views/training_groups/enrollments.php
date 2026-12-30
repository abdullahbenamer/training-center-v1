<?php

declare(strict_types=1);

/**
 * Training Group Enrollment Management
 *
 * Expected variables:
 * $group
 * $participants
 * $csrfToken
 * $message
 * $errors
 * $postedRows
 */

$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';
$dir = $isArabic ? 'rtl' : 'ltr';

/*
|--------------------------------------------------------------------------
| TRANSLATIONS
|--------------------------------------------------------------------------
*/

$tr = [
    'page_title' => 'GROUP ENROLLMENTS',
    'page_description' => 'Manage participants enrolled in this training group.',
    'back_group' => 'Back to Group',

    'group_information' => 'TRAINING GROUP INFORMATION',
    'group_number' => 'Group Number',
    'event_number' => 'Event Number',
    'course' => 'Training Course',
    'customer' => 'Customer',
    'individual_public' => 'Individual / Public',
    'agreed_fee' => 'Agreed Fee / Participant',
    'group_status' => 'Group Status',
    'enrolled_count' => 'Enrolled Participants',

    'current_participants' => 'CURRENT PARTICIPANTS',
    'no_participants' => 'No participants have been enrolled in this group yet.',

    'add_participants' => 'ADD PARTICIPANTS TO THIS GROUP',

    'select_existing' => '1. SELECT AN EXISTING PARTICIPANT',
    'search_label' => 'Search by name, code, ID, passport, email or mobile',
    'search_placeholder' => 'Enter at least 2 characters...',
    'search_help' => 'Select a matching participant to add them to the enrollment list.',
    'searching' => 'Searching...',
    'no_matches' => 'No matching participants found.',
    'search_error' => 'Unable to search participants. Please try again.',
    'selected' => 'SELECTED PARTICIPANTS',

    'paste_names' => '2. PASTE MULTIPLE PARTICIPANT NAMES',
    'paste_label' => 'Paste names separated by new lines, commas or semicolons.',
    'paste_placeholder' => "محمد علي\nأحمد عمر\nسالم إبراهيم",
    'paste_help' => 'Each name will be treated as a new participant. Existing participants should be selected using the search above.',

    'manual_entry' => '3. ENTER PARTICIPANTS MANUALLY',
    'participant_name' => 'Participant',
    'add_row' => '+ Add Row',

    'arabic_name' => 'Arabic Full Name',
    'english_name' => 'English Full Name',

    'full_name_ar_placeholder' => 'Enter Arabic full name',
    'full_name_placeholder' => 'Enter English full name',
    'personal_information' => 'PERSONAL INFORMATION',
    'employment_information' => 'EMPLOYMENT INFORMATION',
    'national_id' => 'National ID',
    'passport_number' => 'Passport Number',
    'email' => 'Email',
    'mobile' => 'Mobile',
    'gender' => 'Gender',
    'male' => 'Male',
    'female' => 'Female',
    'nationality' => 'Nationality',
    'select_nationality' => 'Select Nationality',
    'date_of_birth' => 'Date of Birth',
    'personal_notes' => 'Personal Notes',
    'employee_number' => 'Employee Number',
    'position' => 'Position',
    'department' => 'Department',
    'required' => 'Required',
    'optional' => 'Optional',
    'action' => 'Action',
    'remove' => 'Remove',
    'save' => 'Save Enrollments',
    'cancel' => 'Cancel',
    'participant_code' => 'Participant Code',
    'status' => 'Status',
    'code' => 'Code',
    'please_review' => 'Please review the following:',
    'enrollment_success' => 'Enrollment completed.',
    'new_participants' => 'New participants',
    'existing_reused' => 'Existing participants reused',
    'successful_enrollments' => 'Successful enrollments',
    'not_specified' => 'Not specified',
    'duplicate_review' => 'POSSIBLE DUPLICATES — REVIEW REQUIRED',
    'duplicate_database' => 'A participant with a similar name already exists.',
    'duplicate_submission' => 'A similar name appears more than once in this submission.',
    'possible_match' => 'POSSIBLE EXISTING PARTICIPANT',
    'confirm_different' => 'I confirm this is a different person and should be created as a new participant.',
    'select_existing_instruction' => 'If this is the same person, remove this entry and select the existing participant using the search above.',
    'checking_duplicates' => 'Checking participant names...',
    'continue_after_review' => 'Please review and confirm all possible duplicates before saving.',
    'duplicate_check_error' => 'Unable to complete the duplicate check. Please try again.',
    'use_existing' => 'Use This Existing Participant',
    'already_enrolled_same_group' => 'This participant is already enrolled in this group.',
    'already_enrolled_other_group' => 'This participant is already enrolled in group :group_number in the same training event.',
    'total_records' => 'Total Enrollment Records',
    'active_enrollments' => 'Currently Enrolled',
    'withdrawn' => 'Withdrawn',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
    'enrolled' => 'Enrolled',
    'withdraw' => 'Withdraw',
    'confirm_withdraw' => 'Are you sure you want to withdraw this participant?',

];

if ($isArabic) {
    $tr = array_replace($tr, [

        'arabic_name' => 'الاسم الكامل باللغة العربية',
        'english_name' => 'الاسم الكامل باللغة الإنجليزية',
        'full_name_ar_placeholder' => 'أدخل الاسم الكامل باللغة العربية',
        'full_name_placeholder' => 'أدخل الاسم باللغة الإنجليزية',
        'personal_information' => 'البيانات الشخصية',
        'employment_information' => 'البيانات الوظيفية',
        'national_id' => 'الرقم الوطني',
        'passport_number' => 'رقم جواز السفر',
        'email' => 'البريد الإلكتروني',
        'mobile' => 'رقم الهاتف',
        'gender' => 'الجنس',
        'male' => 'ذكر',
        'female' => 'أنثى',
        'nationality' => 'الجنسية',
        'select_nationality' => 'اختر الجنسية',
        'date_of_birth' => 'تاريخ الميلاد',
        'personal_notes' => 'ملاحظات شخصية',
        'employee_number' => 'الرقم الوظيفي',
        'position' => 'المسمى الوظيفي',
        'department' => 'القسم',
        'required' => 'مطلوب',
        'optional' => 'اختياري',
        'page_title' => 'تسجيل المشاركين في المجموعات',
        'page_description' => 'إدارة المشاركين المسجلين في هذه المجموعة التدريبية.',
        'back_group' => 'العودة إلى المجموعة',

        'group_information' => 'معلومات المجموعة التدريبية',
        'group_number' => 'رقم المجموعة',
        'event_number' => 'رقم الحدث التدريبي',
        'course' => 'الدورة التدريبية',
        'customer' => 'العميل',
        'individual_public' => 'أفراد / تسجيل عام',
        'agreed_fee' => 'الرسوم المتفق عليها لكل مشارك',
        'group_status' => 'حالة المجموعة',
        'enrolled_count' => 'عدد المشاركين المسجلين',

        'current_participants' => 'المشاركون المسجلون حالياً',
        'no_participants' => 'لا يوجد مشاركون مسجلون في هذه المجموعة حتى الآن.',

        'add_participants' => 'إضافة مشاركين إلى هذه المجموعة',

        'select_existing' => '1. اختيار مشارك موجود',
        'search_label' => 'البحث بالاسم أو الرمز أو الرقم الوطني أو جواز السفر أو البريد الإلكتروني أو الهاتف',
        'search_placeholder' => 'أدخل حرفين على الأقل...',
        'search_help' => 'اختر المشارك المطابق لإضافته إلى قائمة التسجيل.',
        'searching' => 'جارٍ البحث...',
        'no_matches' => 'لم يتم العثور على مشاركين مطابقين.',
        'search_error' => 'تعذر البحث عن المشاركين. يرجى المحاولة مرة أخرى.',
        'selected' => 'المشاركون الذين تم اختيارهم',

        'paste_names' => '2. لصق أسماء عدة مشاركين',
        'paste_label' => 'الصق الأسماء وافصل بينها بأسطر جديدة أو فواصل أو فواصل منقوطة.',
        'paste_placeholder' => "أحمد علي\nمحمد عمر\nسالم إبراهيم",
        'paste_help' => 'سيتم التعامل مع كل اسم باعتباره مشاركاً جديداً. لاختيار مشارك موجود، استخدم خاصية البحث أعلاه.',

        'manual_entry' => '3. إدخال بيانات المشاركين يدوياً',
        'add_row' => '+ إضافة صف',
        'participant_name' => 'اسم المشارك',

        'action' => 'الإجراء',
        'remove' => 'حذف',

        'save' => 'حفظ التسجيلات',
        'cancel' => 'إلغاء',

        'participant_code' => 'رمز المشارك',
        'status' => 'الحالة',
        'code' => 'الرمز',

        'please_review' => 'يرجى مراجعة الأخطاء التالية:',
        'enrollment_success' => 'تمت عملية التسجيل بنجاح.',
        'new_participants' => 'المشاركون الجدد',
        'existing_reused' => 'المشاركون الموجودون الذين تمت إعادة استخدام سجلاتهم',
        'successful_enrollments' => 'التسجيلات الناجحة',
        'not_specified' => 'غير محدد',
        'duplicate_review' => 'أسماء متشابهة محتملة — تتطلب المراجعة',
        'duplicate_database' => 'يوجد مشارك مسجل مسبقاً باسم مشابه.',
        'duplicate_submission' => 'ظهر اسم مشابه أكثر من مرة في هذه العملية.',
        'possible_match' => 'مشارك موجود محتمل',
        'confirm_different' => 'أؤكد أن هذا شخص مختلف ويجب إنشاء سجل جديد له.',
        'select_existing_instruction' => 'إذا كان هذا هو الشخص نفسه، احذف هذا الإدخال واختر المشارك الموجود باستخدام خاصية البحث أعلاه.',
        'checking_duplicates' => 'جارٍ التحقق من أسماء المشاركين...',
        'continue_after_review' => 'يرجى مراجعة جميع الأسماء المتشابهة وتأكيدها قبل الحفظ.',
        'duplicate_check_error' => 'تعذر إكمال التحقق من الأسماء المتشابهة. حاول مرة أخرى.',
        'use_existing' => 'استخدام سجل هذا المشارك',
        'already_enrolled_same_group' => 'هذا المشارك مسجل بالفعل في هذه المجموعة.',
        'already_enrolled_other_group' => 'هذا المشارك مسجل بالفعل في المجموعة :group_number ضمن نفس الدورة التدريبية.',
        'total_records' => 'إجمالي التسجيلات',
        'active_enrollments' => 'المسجلون فعليا حالياً',
        'withdrawn' => 'منسحب',
        'completed' => 'مكتمل',
        'cancelled' => 'ملغي',
        'enrolled' => 'مسجل',
        'withdraw' => 'انسحاب',
        'confirm_withdraw' => 'هل أنت متأكد من رغبتك في انسحاب هذا المتدرب؟',
    ]);
}

/*
|--------------------------------------------------------------------------
| HELPERS AND GROUP DATA
|--------------------------------------------------------------------------
*/

$e = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$groupId = (int) ($group['group_id'] ?? 0);

$groupNumber = $group['group_number'] ?? '';
$eventNumber = $group['event_number'] ?? '';

$courseName = $group['course_title']
    ?? $group['course_name']
    ?? '';

$customerName = $group['customer_name']
    ?? $tr['individual_public'];

$fee = $group['agreed_fee'] ?? '';
$currency = $group['currency_code'] ?? '';

$groupStatus = $group['group_status']
    ?? $group['status']
    ?? '';

$participants = $participants ?? [];
$errors = $errors ?? [];

$totalEnrollmentRecords = count($participants);

$currentEnrollmentCount = count(array_filter(
    $participants,
    static fn(array $participant): bool =>
    strtoupper((string) ($participant['enrollment_status'] ?? '')) === 'ENROLLED'
));

$nationalities = $nationalities ?? [];

$isCorporateGroup = !empty($group['customer_id']);

$baseUrl = rtrim(BASE_URL, '/');

$searchUrl = $baseUrl . '/participants/search';
$groupUrl = $baseUrl . '/training-groups/' . $groupId;
$enrollmentUrl = $groupUrl . '/enrollments';

?>

<div class="container-fluid py-3"
    dir="<?= $dir ?>"
    lang="<?= $isArabic ? 'ar' : 'en' ?>">

    <!-- PAGE HEADER -->

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>
            <h3 class="mb-1">
                <?= $e($tr['page_title']) ?>
            </h3>

            <div class="text-muted">
                <?= $e($tr['page_description']) ?>
            </div>
        </div>

        <a href="<?= $e($groupUrl) ?>"
            class="btn btn-outline-secondary">

            <?= $e($tr['back_group']) ?>

        </a>

    </div>


    <!-- GROUP INFORMATION -->

    <div class="card shadow-sm mb-4">

        <div class="card-header fw-semibold">
            <?= $e($tr['group_information']) ?>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-3">
                    <div class="text-muted small">
                        <?= $e($tr['group_number']) ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($groupNumber) ?>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">
                        <?= $e($tr['event_number']) ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($eventNumber) ?>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">
                        <?= $e($tr['course']) ?>
                    </div>

                    <div class="fw-bold text-primary">
                        <?= $e(
                            $isArabic
                                ? ($group['course_title_ar'] ?: $group['course_title'])
                                : $group['course_title']
                        ) ?>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">
                        <?= $e($tr['customer']) ?>
                    </div>

                    <div class="fw-semibold">
                        <?php
                        $customerDisplayName = $isArabic
                            ? ($group['customer_name_ar'] ?: $group['customer_name'])
                            : $group['customer_name'];
                        ?>

                        <?= $e($customerDisplayName ?: $tr['individual_public']) ?>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">
                        <?= $e($tr['agreed_fee']) ?>
                    </div>

                    <div class="fw-semibold">

                        <?php if ($fee !== ''): ?>

                            <?= $e(number_format((float) $fee, 2) . ' ' . $currency) ?>

                        <?php else: ?>

                            <?= $e($tr['not_specified']) ?>

                        <?php endif; ?>

                    </div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">
                        <?= $e($tr['group_status']) ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $e($groupStatus) ?>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="text-muted small">
                        <?= $e($tr['total_records']) ?>
                    </div>

                    <div class="fw-semibold">
                        <?= $totalEnrollmentRecords ?>
                    </div>

                    <div class="small text-success mt-1">
                        <?= $e($tr['active_enrollments']) ?>:
                        <?= $currentEnrollmentCount ?>
                    </div>
                </div>

            </div>

        </div>
    </div>


    <!-- SUCCESS MESSAGE -->

    <?php if (!empty($message)): ?>

        <div class="alert alert-success alert-dismissible fade show">

            <?= $e($message) ?>

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>

        </div>

    <?php endif; ?>


    <!-- VALIDATION ERRORS -->

    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <strong>
                <?= $e($tr['please_review']) ?>
            </strong>

            <ul class="mb-0 mt-2">

                <?php foreach ($errors as $error): ?>

                    <li><?= $e($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <!-- CURRENT PARTICIPANTS -->

    <div class="card shadow-sm mb-4">

        <div class="card-header d-flex justify-content-between align-items-center">

            <span class="fw-semibold">
                <?= $e($tr['current_participants']) ?>
            </span>

            <span class="badge bg-primary">
                <?= count($participants) ?>
            </span>

        </div>

        <div class="card-body p-0">

            <?php if (empty($participants)): ?>

                <div class="text-center text-muted py-4">
                    <?= $e($tr['no_participants']) ?>
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover table-striped mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th><?= $e($tr['participant_code']) ?></th>
                                <th><?= $e($tr['participant_name']) ?></th>
                                <th><?= $e($tr['employee_number']) ?></th>
                                <th><?= $e($tr['position']) ?></th>
                                <th><?= $e($tr['department']) ?></th>
                                <th><?= $e($tr['status']) ?></th>
                                <th class="text-center">
                                    <?= $e($tr['actions'] ?? 'Actions') ?>
                                </th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($participants as $index => $participant): ?>

                                <tr>

                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= $e($participant['participant_code'] ?? '') ?>
                                    </td>

                                    <td>
                                        <div class="participant-name-ar">
                                            <?= $e($participant['full_name_ar'] ?? '') ?>
                                        </div>

                                        <?php if (!empty($participant['full_name'])): ?>
                                            <div class="participant-name-en">
                                                <?= $e($participant['full_name']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $e($participant['employee_number'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= $e($participant['position'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= $e($participant['department'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?php
                                        $enrollmentStatus = strtoupper(
                                            (string) ($participant['enrollment_status'] ?? '')
                                        );

                                        $statusClass = match ($enrollmentStatus) {
                                            'ENROLLED'  => 'success',
                                            'WITHDRAWN' => 'warning',
                                            'COMPLETED' => 'primary',
                                            'CANCELLED' => 'danger',
                                            default     => 'secondary',
                                        };

                                        $statusLabel = match ($enrollmentStatus) {
                                            'ENROLLED'  => $tr['enrolled'],
                                            'WITHDRAWN' => $tr['withdrawn'],
                                            'COMPLETED' => $tr['completed'],
                                            'CANCELLED' => $tr['cancelled'],
                                            default     => $enrollmentStatus,
                                        };
                                        ?>

                                        <span class="badge bg-<?= $e($statusClass) ?>">
                                            <?= $e($statusLabel) ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <?php if ($enrollmentStatus === 'ENROLLED'): ?>

                                            <form
                                                method="POST"
                                                action="<?= BASE_URL ?>/training-groups/<?= (int) $group['group_id'] ?>/enrollments/<?= (int) $participant['enrollment_id'] ?>/withdraw"
                                                class="d-inline"
                                                onsubmit="return confirm(<?= htmlspecialchars(
                                                                                json_encode(
                                                                                    $tr['confirm_withdraw'],
                                                                                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                                                                                ),
                                                                                ENT_QUOTES,
                                                                                'UTF-8'
                                                                            ) ?>);">
                                                <input
                                                    type="hidden"
                                                    name="_token"
                                                    value="<?= $e(Auth::csrfToken()) ?>">

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-warning">
                                                    <?= $e($tr['withdraw']) ?>
                                                </button>
                                            </form>

                                        <?php else: ?>

                                            <span class="text-muted">—</span>

                                        <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>
    </div>


    <!-- ADD PARTICIPANTS -->

    <div class="card shadow-sm">

        <div class="card-header fw-semibold">
            <?= $e($tr['add_participants']) ?>
        </div>

        <div class="card-body">

            <form method="POST"
                action="<?= $e($enrollmentUrl) ?>"
                id="enrollmentForm">

                <input type="hidden"
                    name="_token"
                    value="<?= $e($csrfToken) ?>">


                <!-- EXISTING PARTICIPANT SEARCH -->

                <section class="mb-4">

                    <h5 class="mb-3">
                        <?= $e($tr['select_existing']) ?>
                    </h5>

                    <div class="row g-2 align-items-end">

                        <div class="col-md-8">

                            <label for="participantSearch"
                                class="form-label">

                                <?= $e($tr['search_label']) ?>

                            </label>

                            <input type="search"
                                id="participantSearch"
                                class="form-control"
                                placeholder="<?= $e($tr['search_placeholder']) ?>"
                                autocomplete="off">

                        </div>

                        <div class="col-md-4">

                            <div class="form-text">
                                <?= $e($tr['search_help']) ?>
                            </div>

                        </div>

                    </div>

                    <div id="participantSearchResults"
                        class="list-group mt-2">
                    </div>

                    <div id="selectedParticipants"
                        class="mt-3">
                    </div>

                </section>


                <hr>


                <!-- PASTE NAMES -->

                <section class="mb-4">

                    <h5 class="mb-3">
                        <?= $e($tr['paste_names']) ?>
                    </h5>

                    <label for="pastedNames"
                        class="form-label">

                        <?= $e($tr['paste_label']) ?>

                    </label>

                    <textarea name="pasted_names"
                        id="pastedNames"
                        class="form-control"
                        rows="5"
                        placeholder="<?= $e($tr['paste_placeholder']) ?>"></textarea>

                    <div class="form-text">
                        <?= $e($tr['paste_help']) ?>
                    </div>

                </section>


                <hr>
                <!-- MANUAL PARTICIPANT ENTRY -->

                <section class="mb-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                        <h5 class="mb-0">
                            <?= $e($tr['manual_entry']) ?>
                        </h5>

                        <button type="button"
                            class="btn btn-sm btn-outline-primary"
                            id="addParticipantRow">

                            <?= $e($tr['add_row']) ?>

                        </button>

                    </div>

                    <div class="alert alert-info small">
                        <strong><?= $e($tr['arabic_name']) ?> *</strong>
                        — <?= $e($tr['required']) ?>
                        |
                        <?= $e($tr['english_name']) ?>
                        — <?= $e($tr['optional']) ?>
                    </div>

                    <div id="participantGridBody">

                        <!-- FIRST PARTICIPANT ROW -->

                        <div class="card mb-3 participant-entry">

                            <div class="card-header d-flex justify-content-between align-items-center">

                                <strong class="participant-row-title">
                                    <?= $e($tr['participant_name']) ?> 1
                                </strong>

                                <button type="button"
                                    class="btn btn-sm btn-outline-danger remove-row">

                                    <?= $e($tr['remove']) ?>

                                </button>

                            </div>

                            <div class="card-body">

                                <div class="row g-3">

                                    <div class="col-md-6">

                                        <label class="form-label">
                                            <?= $e($tr['arabic_name']) ?> *
                                        </label>

                                        <input type="text"
                                            name="participants[0][full_name_ar]"
                                            class="form-control"
                                            placeholder="<?= $e($tr['full_name_ar_placeholder']) ?>">

                                    </div>

                                    <div class="col-md-6">

                                        <label class="form-label">
                                            <?= $e($tr['english_name']) ?>
                                        </label>

                                        <input type="text"
                                            name="participants[0][full_name]"
                                            class="form-control"
                                            placeholder="<?= $e($tr['full_name_placeholder']) ?>">

                                    </div>

                                </div>

                                <hr>

                                <details>

                                    <summary class="fw-semibold mb-3">
                                        <?= $e($tr['personal_information']) ?>
                                    </summary>

                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['national_id']) ?>
                                            </label>

                                            <input type="text"
                                                name="participants[0][national_id]"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['passport_number']) ?>
                                            </label>

                                            <input type="text"
                                                name="participants[0][passport_number]"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['email']) ?>
                                            </label>

                                            <input type="email"
                                                name="participants[0][email]"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['mobile']) ?>
                                            </label>

                                            <input type="text"
                                                name="participants[0][mobile]"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['gender']) ?>
                                            </label>

                                            <select name="participants[0][gender]"
                                                class="form-select">

                                                <option value="">--</option>
                                                <option value="MALE"><?= $e($tr['male']) ?></option>
                                                <option value="FEMALE"><?= $e($tr['female']) ?></option>

                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['nationality']) ?>
                                            </label>

                                            <select name="participants[0][nationality_id]"
                                                class="form-select">

                                                <option value="">
                                                    <?= $e($tr['select_nationality']) ?>
                                                </option>

                                                <?php foreach ($nationalities as $nationality): ?>

                                                    <option value="<?= (int) $nationality['nationality_id'] ?>">

                                                        <?= $e(
                                                            $isArabic
                                                                ? ($nationality['nationality_name_ar'] ?: $nationality['nationality_name'])
                                                                : $nationality['nationality_name']
                                                        ) ?>

                                                    </option>

                                                <?php endforeach; ?>

                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['date_of_birth']) ?>
                                            </label>

                                            <input type="date"
                                                name="participants[0][date_of_birth]"
                                                class="form-control">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">
                                                <?= $e($tr['personal_notes']) ?>
                                            </label>

                                            <textarea name="participants[0][participant_notes]"
                                                class="form-control"
                                                rows="2"></textarea>
                                        </div>

                                    </div>

                                </details>

                                <hr>

                                <details <?= $isCorporateGroup ? 'open' : '' ?>>

                                    <summary class="fw-semibold mb-3">
                                        <?= $e($tr['employment_information']) ?>

                                        <?php if (!$isCorporateGroup): ?>
                                            <span class="text-muted small">
                                                (<?= $e($tr['optional']) ?>)
                                            </span>
                                        <?php endif; ?>

                                    </summary>

                                    <div class="row g-3">

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['employee_number']) ?>
                                            </label>

                                            <input type="text"
                                                name="participants[0][employee_number]"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['position']) ?>
                                            </label>

                                            <input type="text"
                                                name="participants[0][position]"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">
                                                <?= $e($tr['department']) ?>
                                            </label>

                                            <input type="text"
                                                name="participants[0][department]"
                                                class="form-control">
                                        </div>

                                    </div>

                                </details>

                            </div>

                        </div>

                    </div>

                </section>


                <!-- FORM ACTIONS -->
                <!-- DUPLICATE REVIEW PANEL -->

                <div id="duplicateReviewPanel"
                    class="alert alert-warning d-none mb-4">

                    <h5 class="alert-heading">
                        <?= $e($tr['duplicate_review']) ?>
                    </h5>

                    <p id="duplicateReviewMessage" class="mb-3"></p>

                    <div id="duplicateReviewList"></div>

                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">

                    <a href="<?= $e($enrollmentUrl) ?>"
                        class="btn btn-outline-secondary">

                        <?= $e($tr['cancel']) ?>

                    </a>

                    <button type="submit"
                        class="btn btn-primary"
                        id="saveEnrollments">

                        <?= $e($tr['save']) ?>

                    </button>

                </div>

            </form>

        </div>
    </div>

</div>


<!-- JAVASCRIPT -->

<script>
  
document.addEventListener('DOMContentLoaded', function () {

    'use strict';

    /* =========================================================
       1. ELEMENTS AND PHP DATA
    ========================================================= */

    const form = document.getElementById('enrollmentForm');
    const searchInput = document.getElementById('participantSearch');
    const searchResults = document.getElementById('participantSearchResults');
    const selectedContainer = document.getElementById('selectedParticipants');
    const gridBody = document.getElementById('participantGridBody');
    const addRowButton = document.getElementById('addParticipantRow');
    const pastedNamesInput = document.getElementById('pastedNames');
    const saveButton = document.getElementById('saveEnrollments');

    if (
        !form ||
        !searchInput ||
        !searchResults ||
        !selectedContainer ||
        !gridBody ||
        !addRowButton ||
        !saveButton
    ) {
        console.error('Enrollment form elements could not be found.');
        return;
    }

    const searchUrl = <?= json_encode($searchUrl) ?>;
    const duplicateCheckUrl = <?= json_encode($baseUrl . '/participants/check-duplicates') ?>;

    const isCorporateGroup = <?= json_encode($isCorporateGroup) ?>;
    const isArabic = <?= json_encode($isArabic) ?>;

    const nationalities = <?= json_encode(
        $nationalities,
        JSON_UNESCAPED_UNICODE |
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT
    ) ?>;

    const tr = <?= json_encode([
        'searching' => $tr['searching'],
        'no_matches' => $tr['no_matches'],
        'search_error' => $tr['search_error'],
        'remove' => $tr['remove'],
        'code' => $tr['code'],
        'national_id' => $tr['national_id'],
        'mobile' => $tr['mobile'],
        'arabic_name' => $tr['arabic_name'],
        'english_name' => $tr['english_name'],
        'full_name_ar_placeholder' => $tr['full_name_ar_placeholder'],
        'full_name_placeholder' => $tr['full_name_placeholder'],
        'personal_information' => $tr['personal_information'],
        'employment_information' => $tr['employment_information'],
        'passport_number' => $tr['passport_number'],
        'email' => $tr['email'],
        'gender' => $tr['gender'],
        'male' => $tr['male'],
        'female' => $tr['female'],
        'nationality' => $tr['nationality'],
        'select_nationality' => $tr['select_nationality'],
        'date_of_birth' => $tr['date_of_birth'],
        'personal_notes' => $tr['personal_notes'],
        'employee_number' => $tr['employee_number'],
        'position' => $tr['position'],
        'department' => $tr['department'],
        'participant_name' => $tr['participant_name'],
        'duplicate_review' => $tr['duplicate_review'],
        'duplicate_database' => $tr['duplicate_database'],
        'duplicate_submission' => $tr['duplicate_submission'],
        'confirm_different' => $tr['confirm_different'],
        'checking_duplicates' => $tr['checking_duplicates'],
        'continue_after_review' => $tr['continue_after_review'],
        'duplicate_check_error' => $tr['duplicate_check_error'],
        'use_existing' => $tr['use_existing'],
        'select_existing_instruction' => $tr['select_existing_instruction'],
    ], JSON_UNESCAPED_UNICODE |
        JSON_HEX_TAG |
        JSON_HEX_APOS |
        JSON_HEX_AMP |
        JSON_HEX_QUOT) ?>;

    let rowIndex = 1;
    let searchTimer = null;
    let duplicateCheckRunning = false;
    let selectedIds = new Set();


    /* =========================================================
       2. GENERAL HELPERS
    ========================================================= */

    function escapeHtml(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (character) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];

        });
    }


    function showDuplicatePanel() {

        const panel = document.getElementById('duplicateReviewPanel');

        if (panel) {
            panel.classList.remove('d-none');

            panel.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }


    function hideDuplicatePanel() {

        const panel = document.getElementById('duplicateReviewPanel');
        const list = document.getElementById('duplicateReviewList');

        if (panel) {
            panel.classList.add('d-none');
        }

        if (list) {
            list.innerHTML = '';
        }
    }


    function nationalityOptions() {

        let options = `
            <option value="">
                ${escapeHtml(tr.select_nationality)}
            </option>
        `;

        nationalities.forEach(function (nationality) {

            const name = isArabic
                ? (nationality.nationality_name_ar || nationality.nationality_name)
                : nationality.nationality_name;

            options += `
                <option value="${Number(nationality.nationality_id)}">
                    ${escapeHtml(name)}
                </option>
            `;

        });

        return options;
    }


    /* =========================================================
       3. CREATE PARTICIPANT CARD
    ========================================================= */

    function createParticipantCard(index) {

        const employmentOpen = isCorporateGroup ? 'open' : '';

        const card = document.createElement('div');

        card.className = 'card mb-3 participant-entry';

        card.innerHTML = `

            <div class="card-header d-flex justify-content-between align-items-center">

                <strong class="participant-row-title">
                    ${escapeHtml(tr.participant_name)} ${index + 1}
                </strong>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger remove-row">

                    ${escapeHtml(tr.remove)}

                </button>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            ${escapeHtml(tr.arabic_name)} *
                        </label>

                        <input
                            type="text"
                            name="participants[${index}][full_name_ar]"
                            class="form-control"
                            placeholder="${escapeHtml(tr.full_name_ar_placeholder)}">

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            ${escapeHtml(tr.english_name)}
                        </label>

                        <input
                            type="text"
                            name="participants[${index}][full_name]"
                            class="form-control"
                            placeholder="${escapeHtml(tr.full_name_placeholder)}">

                    </div>

                </div>

                <hr>

                <details>

                    <summary class="fw-semibold mb-3">
                        ${escapeHtml(tr.personal_information)}
                    </summary>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">${escapeHtml(tr.national_id)}</label>
                            <input
                                type="text"
                                name="participants[${index}][national_id]"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">${escapeHtml(tr.passport_number)}</label>
                            <input
                                type="text"
                                name="participants[${index}][passport_number]"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">${escapeHtml(tr.email)}</label>
                            <input
                                type="email"
                                name="participants[${index}][email]"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">${escapeHtml(tr.mobile)}</label>
                            <input
                                type="text"
                                name="participants[${index}][mobile]"
                                class="form-control">
                        </div>

                        <div class="col-md-4">

                            <label class="form-label">
                                ${escapeHtml(tr.gender)}
                            </label>

                            <select
                                name="participants[${index}][gender]"
                                class="form-select">

                                <option value="">--</option>
                                <option value="MALE">${escapeHtml(tr.male)}</option>
                                <option value="FEMALE">${escapeHtml(tr.female)}</option>

                            </select>

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">
                                ${escapeHtml(tr.nationality)}
                            </label>

                            <select
                                name="participants[${index}][nationality_id]"
                                class="form-select">

                                ${nationalityOptions()}

                            </select>

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">
                                ${escapeHtml(tr.date_of_birth)}
                            </label>

                            <input
                                type="date"
                                name="participants[${index}][date_of_birth]"
                                class="form-control">

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                ${escapeHtml(tr.personal_notes)}
                            </label>

                            <textarea
                                name="participants[${index}][participant_notes]"
                                class="form-control"
                                rows="2"></textarea>

                        </div>

                    </div>

                </details>

                <hr>

                <details ${employmentOpen}>

                    <summary class="fw-semibold mb-3">
                        ${escapeHtml(tr.employment_information)}
                    </summary>

                    <div class="row g-3">

                        <div class="col-md-4">

                            <label class="form-label">
                                ${escapeHtml(tr.employee_number)}
                            </label>

                            <input
                                type="text"
                                name="participants[${index}][employee_number]"
                                class="form-control">

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">
                                ${escapeHtml(tr.position)}
                            </label>

                            <input
                                type="text"
                                name="participants[${index}][position]"
                                class="form-control">

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">
                                ${escapeHtml(tr.department)}
                            </label>

                            <input
                                type="text"
                                name="participants[${index}][department]"
                                class="form-control">

                        </div>

                    </div>

                </details>

            </div>
        `;

        return card;
    }


    /* =========================================================
       4. ADD AND REMOVE MANUAL PARTICIPANT ROWS
    ========================================================= */

    addRowButton.addEventListener('click', function () {

        const card = createParticipantCard(rowIndex);

        gridBody.appendChild(card);

        rowIndex++;

        updateCardNumbers();

    });


    function updateCardNumbers() {

        const cards = gridBody.querySelectorAll('.participant-entry');

        cards.forEach(function (card, index) {

            const title = card.querySelector('.participant-row-title');

            if (title) {
                title.textContent = tr.participant_name + ' ' + (index + 1);
            }

        });
    }


    gridBody.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-row');

        if (!button) {
            return;
        }

        const card = button.closest('.participant-entry');

        if (card) {
            card.remove();
            updateCardNumbers();
        }

    });


    /* =========================================================
       5. SELECT AN EXISTING PARTICIPANT
    ========================================================= */

    function addExistingParticipant(participant) {

        const participantId = Number(participant.participant_id);

        if (!participantId || selectedIds.has(participantId)) {
            return;
        }

        selectedIds.add(participantId);

        const row = document.createElement('div');

        row.className =
            'border rounded p-2 mb-2 d-flex justify-content-between align-items-center gap-2';

        row.innerHTML = `

            <div class="flex-grow-1">

                <div class="participant-name-ar">
                    ${escapeHtml(participant.full_name_ar || '')}
                </div>

                ${participant.full_name ? `
                    <div class="participant-name-en">
                        ${escapeHtml(participant.full_name)}
                    </div>
                ` : ''}

                <div class="small text-muted mt-1">
                    ${escapeHtml(tr.code)}:
                    ${escapeHtml(participant.participant_code || '')}
                </div>

                <input
                    type="hidden"
                    name="participants[${rowIndex}][participant_id]"
                    value="${participantId}">

            </div>

            <button
                type="button"
                class="btn btn-sm btn-outline-danger remove-selected">

                ${escapeHtml(tr.remove)}

            </button>

        `;

        row.querySelector('.remove-selected').addEventListener('click', function () {

            selectedIds.delete(participantId);

            row.remove();

        });

        selectedContainer.appendChild(row);

        rowIndex++;
    }


    /* =========================================================
       6. SEARCH EXISTING PARTICIPANTS
    ========================================================= */

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimer);

        const query = searchInput.value.trim();

        searchResults.innerHTML = '';

        if (query.length < 2) {
            return;
        }

        searchResults.innerHTML = `
            <div class="list-group-item text-muted">
                ${escapeHtml(tr.searching)}
            </div>
        `;

        searchTimer = setTimeout(async function () {

            try {

                const response = await fetch(
                    searchUrl + '?q=' + encodeURIComponent(query),
                    {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Search request failed.');
                }

                const result = await response.json();

                searchResults.innerHTML = '';

                if (
                    !result.success ||
                    !result.data ||
                    result.data.length === 0
                ) {

                    searchResults.innerHTML = `
                        <div class="list-group-item text-muted">
                            ${escapeHtml(tr.no_matches)}
                        </div>
                    `;

                    return;
                }

                result.data.forEach(function (participant) {

                    const item = document.createElement('button');

                    item.type = 'button';
                    item.className = 'list-group-item list-group-item-action';

                    item.innerHTML = `

                        <div class="participant-name-ar">
                            ${escapeHtml(participant.full_name_ar || '')}
                        </div>

                        ${participant.full_name ? `
                            <div class="participant-name-en">
                                ${escapeHtml(participant.full_name)}
                            </div>
                        ` : ''}

                        <div class="small text-muted mt-1">

                            ${escapeHtml(tr.code)}:
                            ${escapeHtml(participant.participant_code || '')}

                            | ${escapeHtml(tr.national_id)}:
                            ${escapeHtml(participant.national_id || '')}

                            | ${escapeHtml(tr.mobile)}:
                            ${escapeHtml(participant.mobile || '')}

                        </div>

                    `;

                    item.addEventListener('click', function () {

                        addExistingParticipant(participant);

                        searchInput.value = '';
                        searchResults.innerHTML = '';

                    });

                    searchResults.appendChild(item);

                });

            } catch (error) {

                console.error(error);

                searchResults.innerHTML = `
                    <div class="list-group-item text-danger">
                        ${escapeHtml(tr.search_error)}
                    </div>
                `;

            }

        }, 350);

    });


    /* =========================================================
       7. GET NON-EMPTY MANUAL PARTICIPANT CARDS
    ========================================================= */

    function getNonEmptyParticipantCards() {

        return Array.from(
            gridBody.querySelectorAll('.participant-entry')
        ).filter(function (card) {

            const fields = card.querySelectorAll(
                'input:not([type="hidden"]), select, textarea'
            );

            return Array.from(fields).some(function (field) {
                return field.value.trim() !== '';
            });

        });

    }


    /* =========================================================
       8. GET PASTED NAMES
    ========================================================= */

    function getPastedNames() {

        if (!pastedNamesInput || !pastedNamesInput.value.trim()) {
            return [];
        }

        return pastedNamesInput.value
            .split(/[\r\n,;]+/)
            .map(function (name, index) {

                return {
                    index: index,
                    name: name.trim()
                };

            })
            .filter(function (item) {
                return item.name !== '';
            });

    }


    /* =========================================================
       9. VALIDATE ARABIC AND ENGLISH NAME FIELDS
    ========================================================= */

    function validateNameFields(arabicName, englishName, rowNumber) {

        const arabic = arabicName.trim();
        const english = englishName.trim();

        const messages = {

            arabicRequired: isArabic
                ? `الاسم العربي مطلوب في الصف ${rowNumber}.`
                : `Arabic full name is required at row ${rowNumber}.`,

            arabicLetters: isArabic
                ? `يجب إدخال الاسم العربي بالحروف العربية في الصف ${rowNumber}.`
                : `The Arabic name must contain Arabic letters at row ${rowNumber}.`,

            arabicLatin: isArabic
                ? `لا يجوز استخدام الحروف الإنجليزية في الاسم العربي في الصف ${rowNumber}.`
                : `Arabic name must not contain Latin letters at row ${rowNumber}.`,

            englishArabic: isArabic
                ? `لا يجوز استخدام الحروف العربية في الاسم الإنجليزي في الصف ${rowNumber}.`
                : `English name must not contain Arabic letters at row ${rowNumber}.`

        };

        if (arabic === '') {
            return {
                valid: false,
                message: messages.arabicRequired,
                field: 'arabic'
            };
        }

        if (!/\p{Script=Arabic}/u.test(arabic)) {
            return {
                valid: false,
                message: messages.arabicLetters,
                field: 'arabic'
            };
        }

        if (/\p{Script=Latin}/u.test(arabic)) {
            return {
                valid: false,
                message: messages.arabicLatin,
                field: 'arabic'
            };
        }

        if (
            english !== '' &&
            /\p{Script=Arabic}/u.test(english)
        ) {
            return {
                valid: false,
                message: messages.englishArabic,
                field: 'english'
            };
        }

        return {
            valid: true,
            message: '',
            field: ''
        };

    }


    /* =========================================================
       10. VALIDATE ALL MANUAL AND PASTED NAMES
    ========================================================= */

    function validateAllParticipantNames() {

        const cards = getNonEmptyParticipantCards();

        // Validate manually entered participants.

        for (let i = 0; i < cards.length; i++) {

            const card = cards[i];

            const arabicInput = card.querySelector(
                '[name$="[full_name_ar]"]'
            );

            const englishInput = card.querySelector(
                '[name$="[full_name]"]'
            );

            const result = validateNameFields(
                arabicInput ? arabicInput.value : '',
                englishInput ? englishInput.value : '',
                i + 1
            );

            if (!result.valid) {

                alert(result.message);

                if (result.field === 'english') {
                    englishInput?.focus();
                } else {
                    arabicInput?.focus();
                }

                return false;
            }

        }


        // Validate pasted names.

        const pastedNames = getPastedNames();

        for (let i = 0; i < pastedNames.length; i++) {

            const name = pastedNames[i].name;

            if (!/\p{Script=Arabic}/u.test(name)) {

                alert(
                    isArabic
                        ? `يجب إدخال الاسم الملصق بالحروف العربية في الصف ${i + 1}.`
                        : `Pasted name must contain Arabic letters at row ${i + 1}.`
                );

                pastedNamesInput?.focus();

                return false;
            }

            if (/\p{Script=Latin}/u.test(name)) {

                alert(
                    isArabic
                        ? `لا يجوز استخدام الحروف الإنجليزية في الاسم الملصق في الصف ${i + 1}.`
                        : `Pasted name must not contain Latin letters at row ${i + 1}.`
                );

                pastedNamesInput?.focus();

                return false;
            }

        }

        return true;

    }


    /* =========================================================
       11. CHECK THAT SOMETHING HAS BEEN ENTERED
    ========================================================= */

    function hasEnrollmentInput() {

        const hasSelected =
            selectedContainer.querySelector(
                'input[name$="[participant_id]"]'
            ) !== null;

        const hasManual =
            getNonEmptyParticipantCards().length > 0;

        const hasPasted =
            getPastedNames().length > 0;

        if (!hasSelected && !hasManual && !hasPasted) {

            alert(
                isArabic
                    ? 'يرجى اختيار مشارك موجود أو إدخال اسم مشارك واحد على الأقل.'
                    : 'Please select an existing participant or enter at least one participant name.'
            );

            return false;
        }

        return true;

    }


    /* =========================================================
       12. MAP FORM ROWS TO DUPLICATE-CHECK ROWS
       
       Keep the same order as prepareRows():
       1. Selected existing participants.
       2. Manual participant cards.
       3. Pasted names.
    ========================================================= */

    function getPreparedRowTargets() {

        const targets = [];

        // Selected existing participants first.

        selectedContainer.querySelectorAll(
            'input[name$="[participant_id]"]'
        ).forEach(function (input) {

            targets.push({
                type: 'existing',
                element: input
            });

        });


        // Then manual participant cards.

        getNonEmptyParticipantCards().forEach(function (card) {

            targets.push({
                type: 'card',
                card: card
            });

        });


        // Finally pasted names.

        getPastedNames().forEach(function (item) {

            targets.push({
                type: 'paste',
                index: item.index,
                name: item.name
            });

        });

        return targets;

    }


    /* =========================================================
       13. DUPLICATE CONFIRMATION INPUTS
    ========================================================= */

 
function getConfirmationInput(target) {

    if (target.type === 'card') {

        const nameInput = target.card.querySelector(
            '[name$="[full_name_ar]"]'
        );

        if (!nameInput) {
            return null;
        }

        const match = nameInput.name.match(
            /participants\[(\d+)\]/
        );

        if (!match) {
            return null;
        }

        return target.card.querySelector(
            `[name="participants[${match[1]}][allow_duplicate_name]"]`
        );
    }

    if (target.type === 'paste') {

        return form.querySelector(
            `[name="pasted_duplicate_confirmations[${target.index}]"]`
        );
    }

    return null;
}



    function isDuplicateConfirmed(target) {

        const input = getConfirmationInput(target);

        return input !== null && input.value === '1';

    }


function setDuplicateConfirmation(target, confirmed) {

    let input = getConfirmationInput(target);

    if (!input) {

        input = document.createElement('input');

        input.type = 'hidden';

        if (target.type === 'card') {

            const nameInput = target.card.querySelector(
                '[name$="[full_name_ar]"]'
            );

            if (!nameInput) {
                return;
            }

            const match = nameInput.name.match(
                /participants\[(\d+)\]/
            );

            if (!match) {
                return;
            }

            input.name =
                `participants[${match[1]}][allow_duplicate_name]`;

            target.card.appendChild(input);

        } else if (target.type === 'paste') {

            input.name =
                `pasted_duplicate_confirmations[${target.index}]`;

            form.appendChild(input);

        } else {
            return;
        }
    }

    input.value = confirmed ? '1' : '0';
}

    /* =========================================================
       14. RENDER DUPLICATE REVIEW
    ========================================================= */

    function renderDuplicateReview(matches, targets) {

        const panel = document.getElementById('duplicateReviewPanel');
        const message = document.getElementById('duplicateReviewMessage');
        const list = document.getElementById('duplicateReviewList');

        if (!panel || !message || !list) {
            console.error('Duplicate review elements could not be found.');
            return;
        }

        list.innerHTML = '';

        message.textContent = tr.continue_after_review;

        matches.forEach(function (duplicate) {

            const target = targets[Number(duplicate.row_index)];

            if (!target || target.type === 'existing') {
                return;
            }

            const reviewCard = document.createElement('div');

            reviewCard.className =
                'border rounded bg-white p-3 mb-3';

            let html = `

                <div class="mb-3">

                    <div class="participant-name-ar">
                        ${escapeHtml(duplicate.full_name_ar || '')}
                    </div>

                    ${duplicate.full_name ? `
                        <div class="participant-name-en">
                            ${escapeHtml(duplicate.full_name)}
                        </div>
                    ` : ''}

                </div>

            `;

            if (duplicate.duplicate_in_submission) {

                html += `

                    <div class="alert alert-warning py-2">
                        ${escapeHtml(tr.duplicate_submission)}
                    </div>

                `;

            }

            if (
                duplicate.matches &&
                duplicate.matches.length > 0
            ) {

                html += `

                    <div class="fw-semibold mb-2">
                        ${escapeHtml(tr.duplicate_database)}
                    </div>

                `;

                duplicate.matches.forEach(function (participant, index) {

                    html += `

                        <div class="border rounded p-3 mb-2">

                            <div class="participant-name-ar">
                                ${escapeHtml(participant.full_name_ar || '')}
                            </div>

                            ${participant.full_name ? `
                                <div class="participant-name-en">
                                    ${escapeHtml(participant.full_name)}
                                </div>
                            ` : ''}

                            <div class="small text-muted mt-1">
                                ${escapeHtml(tr.code)}:
                                ${escapeHtml(participant.participant_code || '')}
                            </div>

                            <div class="small text-muted">
                                ${escapeHtml(tr.national_id)}:
                                ${escapeHtml(participant.national_id || '')}
                            </div>

                            <div class="small text-muted mb-2">
                                ${escapeHtml(tr.mobile)}:
                                ${escapeHtml(participant.mobile || '')}
                            </div>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary use-existing-participant"
                                data-match-index="${index}">

                                ${escapeHtml(tr.use_existing)}

                            </button>

                        </div>

                    `;

                });

            }

            html += `

                <div class="form-check border-top pt-3 mt-3">

                    <input
                        class="form-check-input duplicate-confirmation"
                        type="checkbox"
                        id="duplicate-confirm-${Number(duplicate.row_index)}">

                    <label
                        class="form-check-label"
                        for="duplicate-confirm-${Number(duplicate.row_index)}">

                        ${escapeHtml(tr.confirm_different)}

                    </label>

                </div>

            `;

            reviewCard.innerHTML = html;


            // Restore any previous confirmation.

            const checkbox = reviewCard.querySelector(
                '.duplicate-confirmation'
            );

            checkbox.checked = isDuplicateConfirmed(target);


            // Save confirmation when checkbox changes.

            checkbox.addEventListener('change', function () {

                setDuplicateConfirmation(
                    target,
                    checkbox.checked
                );

            });


            // Reuse an existing participant.

            reviewCard.querySelectorAll(
                '.use-existing-participant'
            ).forEach(function (button) {

                button.addEventListener('click', function () {

                    const matchIndex = Number(
                        button.dataset.matchIndex
                    );

                    const participant =
                        duplicate.matches[matchIndex];

                    if (!participant) {
                        return;
                    }

                    if (target.type === 'card') {

                        target.card.remove();

                        updateCardNumbers();

                    }

                    if (target.type === 'paste') {

                        const names = pastedNamesInput.value.split(/[\r\n,;]+/);

                        names[target.index] = '';

                        pastedNamesInput.value = names
                            .filter(name => name.trim() !== '')
                            .join('\n');

                    }

                    addExistingParticipant(participant);

                    const confirmation = getConfirmationInput(target);

                    if (confirmation) {
                        confirmation.remove();
                    }

                    hideDuplicatePanel();

                });

            });


            list.appendChild(reviewCard);

        });

        showDuplicatePanel();

    }


    /* =========================================================
       15. DUPLICATE CHECK REQUEST
    ========================================================= */

    async function checkDuplicates() {

        const formData = new FormData(form);

        const response = await fetch(duplicateCheckUrl, {

            method: 'POST',

            body: formData,

            headers: {
                'Accept': 'application/json'
            }

        });

        let result;

        try {
            result = await response.json();
        } catch (error) {
            throw new Error('Invalid response from the server.');
        }

        if (!response.ok || !result.success) {

            throw new Error(
                result.message || tr.duplicate_check_error
            );

        }

        return result;

    }


    /* =========================================================
       16. FORM SUBMISSION
    ========================================================= */

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (duplicateCheckRunning) {
            return;
        }

        hideDuplicatePanel();

        // Validate that at least one participant was entered.

        if (!hasEnrollmentInput()) {
            return;
        }

        // Validate Arabic and English names.

        if (!validateAllParticipantNames()) {
            return;
        }

        duplicateCheckRunning = true;

        saveButton.disabled = true;

        const originalButtonText = saveButton.textContent;

        saveButton.textContent = tr.checking_duplicates;

        try {

            const targets = getPreparedRowTargets();

            const result = await checkDuplicates();

            // No possible duplicates: submit normally.

            if (!result.has_matches || !result.data || result.data.length === 0) {

                form.submit();

                return;
            }


            // Check whether every duplicate has been confirmed.

            let allConfirmed = true;

            result.data.forEach(function (duplicate) {

                const target = targets[Number(duplicate.row_index)];

                if (!target || target.type === 'existing') {
                    return;
                }

                if (!isDuplicateConfirmed(target)) {
                    allConfirmed = false;
                }

            });


            // Show review if any duplicate is not confirmed.

            if (!allConfirmed) {

                renderDuplicateReview(
                    result.data,
                    targets
                );

                return;
            }


            // All possible duplicates have been reviewed.
            // Submit the original form to the enrollment route.

            form.submit();

        } catch (error) {

            console.error(error);

            alert(
                error.message || tr.duplicate_check_error
            );

        } finally {

            duplicateCheckRunning = false;

            saveButton.disabled = false;

            saveButton.textContent = originalButtonText;

        }

    });


    /* =========================================================
       17. INITIALIZATION
    ========================================================= */

    updateCardNumbers();

});

</script>