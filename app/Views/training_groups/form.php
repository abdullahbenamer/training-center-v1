<?php
declare(strict_types=1);

$isArabic = ($_SESSION['lang'] ?? 'en') === 'ar';
$dir = $isArabic ? 'rtl' : 'ltr';

$tr = static function (string $en, string $ar) use ($isArabic): string {
    return $isArabic ? $ar : $en;
};

$h = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
};

$group = $group ?? [];
$events = $events ?? [];
$customers = $customers ?? [];
$currencies = $currencies ?? [];
$errors = $errors ?? [];
$flash = $flash ?? null;

$isEdit = !empty($group['group_id']);
$groupId = (int) ($group['group_id'] ?? 0);

$selectedEventId = (int) ($group['event_id'] ?? 0);
$selectedCustomerId = (int) ($group['customer_id'] ?? 0);

$isPublic = $selectedCustomerId === 0;

$groupName = $group['group_name'] ?? '';
$groupNameAr = $group['group_name_ar'] ?? '';
$expectedParticipants = $group['expected_participants'] ?? 0;
$agreedFee = $group['agreed_fee_per_participant'] ?? '';
$currencyCode = $group['currency_code'] ?? '';
$status = $group['status'] ?? 'ACTIVE';

$baseUrl = rtrim(BASE_URL, '/');

$pageTitle = $isEdit
    ? $tr('Edit Training Group', 'تعديل المجموعة التدريبية')
    : $tr('Create Training Group', 'إنشاء مجموعة تدريبية');

$action = $isEdit
    ? $baseUrl . '/training-groups/' . $groupId . '/update'
    : $baseUrl . '/training-groups';

?>

<div class="container-fluid py-3" dir="<?= $dir ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="mb-1"><?= $h($pageTitle) ?></h4>

            <div class="text-muted small">
                <?= $isEdit
                    ? $tr(
                        'Update training group information.',
                        'تحديث بيانات المجموعة التدريبية.'
                    )
                    : $tr(
                        'Create a group under an existing training event.',
                        'إنشاء مجموعة ضمن فعالية تدريبية موجودة.'
                    ) ?>
            </div>
        </div>

        <a href="<?= $baseUrl ?>/training-groups"
           class="btn btn-outline-secondary">
            <?= $tr('Back to Groups', 'العودة إلى المجموعات') ?>
        </a>

    </div>

    <!-- FLASH MESSAGE -->
    <?php if (is_array($flash) && !empty($flash['message'])): ?>

        <?php
        $flashType = $flash['type'] ?? 'info';

        $alertType = match ($flashType) {
            'error' => 'danger',
            'success', 'warning', 'info' => $flashType,
            default => 'info',
        };
        ?>

        <div class="alert alert-<?= $h($alertType) ?> alert-dismissible fade show"
             role="alert">

            <?= $h($flash['message']) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="<?= $tr('Close', 'إغلاق') ?>">
            </button>

        </div>

    <?php endif; ?>

    <!-- VALIDATION ERRORS -->
    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <strong>
                <?= $tr(
                    'Please correct the following:',
                    'يرجى تصحيح الأخطاء التالية:'
                ) ?>
            </strong>

            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $error): ?>
                    <li><?= $h($error) ?></li>
                <?php endforeach; ?>
            </ul>

        </div>

    <?php endif; ?>

    <form method="POST" action="<?= $h($action) ?>">

        <input type="hidden"
               name="_token"
               value="<?= $h($csrfToken ?? Auth::csrfToken()) ?>">

        <!-- ==========================================
             TRAINING EVENT
        =========================================== -->
        <div class="card mb-4">

            <div class="card-header">
                <strong>
                    <?= $tr('TRAINING EVENT', 'الفعالية التدريبية') ?>
                </strong>
            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label for="event_id" class="form-label">
                        <?= $tr('Training Event', 'الفعالية التدريبية') ?>
                        <span class="text-danger">*</span>
                    </label>

                    <select name="event_id"
                            id="event_id"
                            class="form-select"
                            required
                            <?= $isEdit ? 'disabled' : '' ?>>

                        <option value="">
                            <?= $tr(
                                'Select Training Event',
                                'اختر الفعالية التدريبية'
                            ) ?>
                        </option>

                        <?php foreach ($events as $event): ?>

                            <?php
                            $eventId = (int) ($event['event_id'] ?? 0);

                            $eventTitle = $isArabic
                                ? (
                                    $event['course_title_ar']
                                    ?? $event['course_title']
                                    ?? ''
                                )
                                : (
                                    $event['course_title']
                                    ?? $event['course_title_ar']
                                    ?? ''
                                );

                            $eventNumber = $event['event_number'] ?? '';
                            $eventStart = $event['start_date'] ?? '';
                            $eventEnd = $event['end_date'] ?? '';
                            $eventFee = $event['public_fee_per_participant'] ?? '';
                            $eventCurrency = $event['public_currency_code'] ?? '';
                            ?>

                            <option
                                value="<?= $eventId ?>"
                                data-course="<?= $h($eventTitle) ?>"
                                data-start="<?= $h($eventStart) ?>"
                                data-end="<?= $h($eventEnd) ?>"
                                data-fee="<?= $h($eventFee) ?>"
                                data-currency="<?= $h($eventCurrency) ?>"
                                <?= $selectedEventId === $eventId ? 'selected' : '' ?>>

                                <?= $h($eventNumber) ?> -
                                <?= $h($eventTitle) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?php if ($isEdit): ?>

                        <input type="hidden"
                               name="event_id"
                               value="<?= $selectedEventId ?>">

                        <div class="form-text">
                            <?= $tr(
                                'The training event cannot be changed after group creation.',
                                'لا يمكن تغيير الفعالية التدريبية بعد إنشاء المجموعة.'
                            ) ?>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- EVENT DETAILS -->
                <div class="alert alert-light border mb-0">

                    <strong>
                        <?= $tr('EVENT DETAILS', 'تفاصيل الفعالية') ?>
                    </strong>

                    <div class="row mt-2">

                        <div class="col-md-4 mb-2">
                            <small class="text-muted">
                                <?= $tr('Course', 'الدورة التدريبية') ?>
                            </small>
                            <div id="event_course">—</div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <small class="text-muted">
                                <?= $tr('Start Date', 'تاريخ البداية') ?>
                            </small>
                            <div id="event_start">—</div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <small class="text-muted">
                                <?= $tr('End Date', 'تاريخ النهاية') ?>
                            </small>
                            <div id="event_end">—</div>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- ==========================================
             GROUP TYPE AND CUSTOMER
        =========================================== -->
        <div class="card mb-4">

            <div class="card-header">
                <strong>
                    <?= $tr(
                        'GROUP TYPE AND CUSTOMER',
                        'نوع المجموعة والعميل'
                    ) ?>
                </strong>
            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label for="customer_id" class="form-label">
                        <?= $tr('Customer / Company', 'العميل / الشركة') ?>
                    </label>

                    <select name="customer_id"
                            id="customer_id"
                            class="form-select"
                            <?= $isEdit ? 'disabled' : '' ?>>

                        <option value="0"
                            <?= $selectedCustomerId === 0 ? 'selected' : '' ?>>

                            <?= $tr(
                                'Public / Individual Participants',
                                'تسجيل عام / مشاركون أفراد'
                            ) ?>

                        </option>

                        <?php foreach ($customers as $customer): ?>

                            <?php
                            $customerId = (int) ($customer['customer_id'] ?? 0);

                            $customerName = $isArabic
                                ? (
                                    $customer['customer_name_ar']
                                    ?? $customer['customer_name']
                                    ?? ''
                                )
                                : (
                                    $customer['customer_name']
                                    ?? $customer['customer_name_ar']
                                    ?? ''
                                );
                            ?>

                            <option
                                value="<?= $customerId ?>"
                                <?= $selectedCustomerId === $customerId ? 'selected' : '' ?>>

                                <?= $h($customerName) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?php if ($isEdit): ?>

                        <input type="hidden"
                               name="customer_id"
                               value="<?= $selectedCustomerId ?>">

                        <div class="form-text">
                            <?= $tr(
                                'The customer and group type cannot be changed after group creation.',
                                'لا يمكن تغيير العميل أو نوع المجموعة بعد إنشائها.'
                            ) ?>
                        </div>

                    <?php else: ?>

                        <div class="form-text">
                            <?= $tr(
                                'Leave this field as Public / Individual Participants to create a public group. Select a customer to create a corporate group.',
                                'اترك هذا الحقل على التسجيل العام لإنشاء مجموعة للمشاركين الأفراد، أو اختر عميلاً لإنشاء مجموعة خاصة بشركة.'
                            ) ?>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- GROUP TYPE INFORMATION -->
                <div id="group_type_information"
                     class="alert alert-info mb-0">

                    <strong id="group_type_title">
                        <?= $isPublic
                            ? $tr('PUBLIC GROUP', 'مجموعة عامة')
                            : $tr('CORPORATE GROUP', 'مجموعة خاصة بشركة') ?>
                    </strong>

                    <div id="group_type_description" class="small mt-1">

                        <?= $isPublic
                            ? $tr(
                                'This group is for individual participants. Its fee is inherited from the training event.',
                                'هذه المجموعة مخصصة للمشاركين الأفراد، ويتم تحديد رسومها من رسوم الفعالية التدريبية.'
                            )
                            : $tr(
                                'This group belongs to the selected customer. You can specify a negotiated fee per participant.',
                                'هذه المجموعة تابعة للعميل المحدد، ويمكن تحديد رسوم متفق عليها لكل مشارك.'
                            ) ?>

                    </div>

                </div>

            </div>
        </div>

        <!-- ==========================================
             GROUP DETAILS
        =========================================== -->
        <div class="card mb-4">

            <div class="card-header">
                <strong>
                    <?= $tr('GROUP DETAILS', 'تفاصيل المجموعة') ?>
                </strong>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label for="group_name" class="form-label">
                            <?= $tr(
                                'Group Name (English)',
                                'اسم المجموعة (بالإنجليزية)'
                            ) ?>
                        </label>

                        <input type="text"
                               name="group_name"
                               id="group_name"
                               class="form-control"
                               maxlength="255"
                               value="<?= $h($groupName) ?>"
                               placeholder="<?= $tr(
                                   'Optional group name',
                                   'اسم المجموعة (اختياري)'
                               ) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label for="group_name_ar" class="form-label">
                            <?= $tr(
                                'Group Name (Arabic)',
                                'اسم المجموعة (بالعربية)'
                            ) ?>
                        </label>

                        <input type="text"
                               name="group_name_ar"
                               id="group_name_ar"
                               class="form-control"
                               maxlength="255"
                               dir="rtl"
                               value="<?= $h($groupNameAr) ?>"
                               placeholder="اسم المجموعة">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label for="expected_participants" class="form-label">
                            <?= $tr(
                                'Expected Participants',
                                'العدد المتوقع للمشاركين'
                            ) ?>
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="expected_participants"
                               id="expected_participants"
                               class="form-control"
                               min="1"
                               required
                               value="<?= $h($expectedParticipants) ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label for="status" class="form-label">
                            <?= $tr('Group Status', 'حالة المجموعة') ?>
                        </label>

                        <select name="status"
                                id="status"
                                class="form-select">

                            <option value="ACTIVE"
                                <?= $status === 'ACTIVE' ? 'selected' : '' ?>>
                                <?= $tr('Active', 'نشطة') ?>
                            </option>

                            <option value="COMPLETED"
                                <?= $status === 'COMPLETED' ? 'selected' : '' ?>>
                                <?= $tr('Completed', 'مكتملة') ?>
                            </option>

                            <option value="CANCELLED"
                                <?= $status === 'CANCELLED' ? 'selected' : '' ?>>
                                <?= $tr('Cancelled', 'ملغاة') ?>
                            </option>

                        </select>

                    </div>

                </div>

            </div>
        </div>

        <!-- ==========================================
             CORPORATE GROUP PRICING
        =========================================== -->
        <div id="corporate_pricing_section"
             class="card mb-4"
             style="<?= $isPublic ? 'display:none;' : '' ?>">

            <div class="card-header">
                <strong>
                    <?= $tr(
                        'NEGOTIATED GROUP PRICING',
                        'الرسوم المتفق عليها للمجموعة'
                    ) ?>
                </strong>
            </div>

            <div class="card-body">

                <div class="alert alert-warning">
                    <?= $tr(
                        'Enter the agreed fee for each participant in this corporate group. This price is independent of other groups attending the same event.',
                        'أدخل الرسوم المتفق عليها لكل مشارك في هذه المجموعة. هذه الرسوم مستقلة عن رسوم المجموعات الأخرى المشاركة في الفعالية نفسها.'
                    ) ?>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label for="agreed_fee_per_participant" class="form-label">
                            <?= $tr(
                                'Fee Per Participant',
                                'الرسوم لكل مشارك'
                            ) ?>
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="agreed_fee_per_participant"
                               id="agreed_fee_per_participant"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="<?= $h($agreedFee) ?>"
                               <?= $isPublic ? '' : 'required' ?>>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label for="currency_code" class="form-label">
                            <?= $tr('Currency', 'العملة') ?>
                            <span class="text-danger">*</span>
                        </label>

                        <select name="currency_code"
                                id="currency_code"
                                class="form-select"
                                <?= $isPublic ? '' : 'required' ?>>

                            <option value="">
                                <?= $tr('Select Currency', 'اختر العملة') ?>
                            </option>

                            <?php foreach ($currencies as $currency): ?>

                                <?php
                                $currencyName = $isArabic
                                    ? (
                                        $currency['currency_name_ar']
                                        ?? $currency['currency_name']
                                        ?? ''
                                    )
                                    : (
                                        $currency['currency_name']
                                        ?? $currency['currency_name_ar']
                                        ?? ''
                                    );
                                ?>

                                <option
                                    value="<?= $h($currency['currency_code']) ?>"
                                    <?= $currencyCode === $currency['currency_code'] ? 'selected' : '' ?>>

                                    <?= $h($currency['currency_code']) ?>
                                    -
                                    <?= $h($currencyName) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>

            </div>
        </div>

        <!-- ==========================================
             PUBLIC GROUP PRICING
        =========================================== -->
        <div id="public_pricing_information"
             class="card mb-4"
             style="<?= $isPublic ? '' : 'display:none;' ?>">

            <div class="card-header">
                <strong>
                    <?= $tr(
                        'PUBLIC GROUP PRICING',
                        'رسوم المجموعة العامة'
                    ) ?>
                </strong>
            </div>

            <div class="card-body">

                <div class="alert alert-info mb-0">

                    <div>
                        <?= $tr(
                            'The public group inherits its fee and currency from the training event.',
                            'تُحدد رسوم وعملة المجموعة العامة تلقائياً وفقاً لرسوم الفعالية التدريبية.'
                        ) ?>
                    </div>

                    <?php if ($isEdit): ?>

                        <div class="mt-2">

                            <strong>
                                <?= $tr(
                                    'Stored Group Fee:',
                                    'الرسوم المحفوظة للمجموعة:'
                                ) ?>
                            </strong>

                            <?= $h(
                                $agreedFee !== ''
                                    ? number_format((float) $agreedFee, 2)
                                    : '—'
                            ) ?>

                            <?= $h($currencyCode) ?>

                        </div>

                        <small class="text-muted">
                            <?= $tr(
                                'Editing this group will not automatically change its stored price.',
                                'تعديل هذه المجموعة لن يؤدي تلقائياً إلى تغيير الرسوم المحفوظة لها.'
                            ) ?>
                        </small>

                    <?php else: ?>

                        <div class="mt-2">

                            <strong>
                                <?= $tr(
                                    'Event Public Fee:',
                                    'الرسوم العامة للفعالية:'
                                ) ?>
                            </strong>

                            <span id="public_event_fee">—</span>

                        </div>

                    <?php endif; ?>

                </div>

            </div>
        </div>

        <!-- ==========================================
             ADDITIONAL NOTES
        =========================================== -->
        <div class="card mb-4">

            <div class="card-header">
                <strong>
                    <?= $tr('ADDITIONAL NOTES', 'ملاحظات إضافية') ?>
                </strong>
            </div>

            <div class="card-body">

                <textarea name="notes"
                          id="notes"
                          class="form-control"
                          rows="4"
                          placeholder="<?= $tr(
                              'Additional information about this group...',
                              'معلومات إضافية حول هذه المجموعة...'
                          ) ?>"><?= $h($group['notes'] ?? '') ?></textarea>

            </div>
        </div>

        <!-- FORM ACTIONS -->
        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">

            <a href="<?= $baseUrl ?>/training-groups"
               class="btn btn-outline-secondary">

                <?= $tr('Cancel', 'إلغاء') ?>

            </a>

            <button type="submit" class="btn btn-primary">

                <?= $isEdit
                    ? $tr('Update Group', 'تحديث المجموعة')
                    : $tr('Create Group', 'إنشاء المجموعة') ?>

            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const translations = <?= json_encode(
        [
            'notSpecified' => $tr('Not specified', 'غير محدد'),
            'publicGroup' => $tr('PUBLIC GROUP', 'مجموعة عامة'),
            'corporateGroup' => $tr('CORPORATE GROUP', 'مجموعة خاصة بشركة'),
            'publicDescription' => $tr(
                'This group is for individual participants. Its fee is inherited from the training event.',
                'هذه المجموعة مخصصة للمشاركين الأفراد، ويتم تحديد رسومها من رسوم الفعالية التدريبية.'
            ),
            'corporateDescription' => $tr(
                'This group belongs to the selected customer. You can specify a negotiated fee per participant.',
                'هذه المجموعة تابعة للعميل المحدد، ويمكن تحديد رسوم متفق عليها لكل مشارك.'
            )
        ],
        JSON_UNESCAPED_UNICODE
        | JSON_HEX_TAG
        | JSON_HEX_APOS
        | JSON_HEX_AMP
        | JSON_HEX_QUOT
    ) ?>;

    const eventSelect = document.getElementById('event_id');
    const customerSelect = document.getElementById('customer_id');

    const corporatePricing = document.getElementById('corporate_pricing_section');
    const publicPricing = document.getElementById('public_pricing_information');

    const feeInput = document.getElementById('agreed_fee_per_participant');
    const currencySelect = document.getElementById('currency_code');

    const eventCourse = document.getElementById('event_course');
    const eventStart = document.getElementById('event_start');
    const eventEnd = document.getElementById('event_end');
    const publicEventFee = document.getElementById('public_event_fee');

    const groupTypeTitle = document.getElementById('group_type_title');
    const groupTypeDescription = document.getElementById('group_type_description');

    const isEdit = <?= $isEdit ? 'true' : 'false' ?>;

    function updateEventInformation() {

        if (!eventSelect) {
            return;
        }

        const option = eventSelect.options[eventSelect.selectedIndex];

        if (!option || !option.value) {

            eventCourse.textContent = '—';
            eventStart.textContent = '—';
            eventEnd.textContent = '—';

            if (publicEventFee) {
                publicEventFee.textContent = '—';
            }

            return;
        }

        eventCourse.textContent = option.dataset.course || '—';
        eventStart.textContent = option.dataset.start || '—';
        eventEnd.textContent = option.dataset.end || '—';

        if (publicEventFee) {

            const fee = option.dataset.fee;
            const currency = option.dataset.currency;

            publicEventFee.textContent =
                fee !== '' && fee !== undefined
                    ? Number(fee).toFixed(2) + ' ' + (currency || '')
                    : translations.notSpecified;
        }
    }

    function updateGroupType() {

        if (!customerSelect) {
            return;
        }

        const isPublicGroup = customerSelect.value === '0';

        corporatePricing.style.display = isPublicGroup ? 'none' : '';
        publicPricing.style.display = isPublicGroup ? '' : 'none';

        groupTypeTitle.textContent = isPublicGroup
            ? translations.publicGroup
            : translations.corporateGroup;

        groupTypeDescription.textContent = isPublicGroup
            ? translations.publicDescription
            : translations.corporateDescription;

        feeInput.required = !isPublicGroup;
        currencySelect.required = !isPublicGroup;

        if (isPublicGroup && !isEdit) {
            feeInput.value = '';
            currencySelect.value = '';
        }
    }

    if (eventSelect) {
        eventSelect.addEventListener('change', updateEventInformation);
    }

    if (customerSelect && !isEdit) {
        customerSelect.addEventListener('change', updateGroupType);
    }

    updateEventInformation();
    updateGroupType();

});
</script>
