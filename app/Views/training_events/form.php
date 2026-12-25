<?php
declare(strict_types=1);

$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';
$direction = $isArabic ? 'rtl' : 'ltr';

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
};

$baseUrl = rtrim(BASE_URL, '/');

$isEdit = !empty($event['event_id']);
$eventId = (int) ($event['event_id'] ?? 0);

$formAction = $isEdit
    ? $baseUrl . '/training-events/' . $eventId . '/update'
    : $baseUrl . '/training-events';

$eventSource = strtoupper(
    (string) ($event['event_source'] ?? 'DIRECT')
);

$eventSource = in_array(
    $eventSource,
    ['DIRECT', 'QUOTATION'],
    true
) ? $eventSource : 'DIRECT';

$statuses = [
    'PLANNED' => $isArabic ? 'مخطط لها' : 'Planned',
    'CONFIRMED' => $isArabic ? 'مؤكدة' : 'Confirmed',
    'IN_PROGRESS' => $isArabic ? 'قيد التنفيذ' : 'In Progress',
    'COMPLETED' => $isArabic ? 'مكتملة' : 'Completed',
    'CANCELLED' => $isArabic ? 'ملغاة' : 'Cancelled'
];

$labels = [
    'create_title' => $isArabic ? 'إضافة فعالية تدريبية' : 'CREATE TRAINING EVENT',
    'edit_title' => $isArabic ? 'تعديل الفعالية التدريبية' : 'EDIT TRAINING EVENT',
    'basic_info' => $isArabic ? 'معلومات الفعالية' : 'EVENT INFORMATION',
    'source' => $isArabic ? 'مصدر الفعالية' : 'Event Source',
    'direct' => $isArabic ? 'فعالية مباشرة' : 'Direct Event',
    'quotation' => $isArabic ? 'من عرض سعر مقبول' : 'From Accepted Quotation',
    'course' => $isArabic ? 'الدورة التدريبية' : 'Training Course',
    'select_course' => $isArabic ? 'اختر الدورة التدريبية' : 'Select a course',
    'quotation_course' => $isArabic ? 'بند الدورة في عرض السعر' : 'Quotation Course Item',
    'select_quotation_course' => $isArabic ? 'اختر بند الدورة المقبول' : 'Select an accepted quotation course',
    'event_number' => $isArabic ? 'رقم الفعالية' : 'Event Number',
    'start_date' => $isArabic ? 'تاريخ البداية' : 'Start Date',
    'end_date' => $isArabic ? 'تاريخ النهاية' : 'End Date',
    'venue' => $isArabic ? 'مكان التدريب' : 'Training Venue',
    'select_venue' => $isArabic ? 'اختر مكان التدريب' : 'Select venue',
    'fee' => $isArabic ? 'الرسوم العامة للمشارك' : 'Public Fee per Participant',
    'currency' => $isArabic ? 'العملة' : 'Currency',
    'select_currency' => $isArabic ? 'اختر العملة' : 'Select currency',
    'status' => $isArabic ? 'حالة الفعالية' : 'Event Status',
    'notes' => $isArabic ? 'ملاحظات' : 'Notes',
    'save' => $isArabic ? 'حفظ الفعالية' : 'SAVE EVENT',
    'update' => $isArabic ? 'تحديث الفعالية' : 'UPDATE EVENT',
    'cancel' => $isArabic ? 'إلغاء' : 'CANCEL',
    'required' => $isArabic ? 'مطلوب' : 'Required',
    'optional' => $isArabic ? 'اختياري' : 'Optional',
    'source_locked' => $isArabic
        ? 'لا يمكن تغيير مصدر الفعالية أو الدورة بعد إنشائها.'
        : 'The event source and course cannot be changed after creation.',
    'quotation_help' => $isArabic
        ? 'تظهر هنا بنود الدورات التي تم قبولها في عروض الأسعار فقط.'
        : 'Only quotation course items with an accepted decision are listed here.',
    'date_help' => $isArabic
        ? 'يمكن ترك التاريخ فارغاً إذا لم يتم تحديده بعد.'
        : 'Dates can be left blank if they have not been scheduled yet.',
    'fee_help' => $isArabic
        ? 'تستخدم هذه الرسوم للفعاليات العامة التي تستقبل مشاركين أفراداً.'
        : 'Used for public events that accept individual participants.',
    'no_quotation_items' => $isArabic
        ? 'لا توجد بنود دورات مقبولة متاحة حالياً.'
        : 'There are currently no accepted quotation course items.'
];

$courseValue = (string) ($event['course_id'] ?? '');
$quotationCourseValue = (string) ($event['quotation_course_id'] ?? '');

$selectedCourse = null;

foreach ($courses as $course) {
    if ((int) $course['course_id'] === (int) $courseValue) {
        $selectedCourse = $course;
        break;
    }
}

?>

<div class="container-fluid py-3" dir="<?= $direction ?>">

    <!-- PAGE HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h4 class="mb-1">
                <?= $escape(
                    $isEdit
                        ? $labels['edit_title']
                        : $labels['create_title']
                ) ?>
            </h4>

            <p class="text-muted mb-0">
                <?= $isEdit
                    ? $escape($event['event_number'] ?? '')
                    : ($isArabic
                        ? 'أدخل معلومات الفعالية التدريبية الجديدة.'
                        : 'Enter the details of the new training event.') ?>
            </p>
        </div>

        <a
            href="<?= $escape($baseUrl) ?>/training-events<?= $isEdit ? '/' . $eventId : '' ?>"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left me-1"></i>
            <?= $escape($labels['cancel']) ?>
        </a>

    </div>


    <!-- VALIDATION ERRORS -->
    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">

            <strong>
                <?= $isArabic
                    ? 'يرجى مراجعة الأخطاء التالية:'
                    : 'Please review the following errors:' ?>
            </strong>

            <ul class="mb-0 mt-2">

                <?php foreach ($errors as $error): ?>

                    <?php if (is_string($error)): ?>

                        <li><?= $escape($error) ?></li>

                    <?php endif; ?>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <!-- EVENT FORM -->
    <form method="POST" action="<?= $escape($formAction) ?>">

        <input
            type="hidden"
            name="_token"
            value="<?= $escape($csrfToken) ?>"
        >

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <strong><?= $escape($labels['basic_info']) ?></strong>
            </div>

            <div class="card-body">

                <?php if ($isEdit): ?>

                    <!-- EVENT NUMBER -->
                    <div class="row mb-3">

                        <label class="col-md-3 col-form-label">
                            <?= $escape($labels['event_number']) ?>
                        </label>

                        <div class="col-md-9">

                            <input
                                type="text"
                                class="form-control"
                                value="<?= $escape($event['event_number'] ?? '') ?>"
                                readonly
                            >

                        </div>

                    </div>

                    <!-- SOURCE AND COURSE ARE IMMUTABLE -->
                    <div class="row mb-3">

                        <label class="col-md-3 col-form-label">
                            <?= $escape($labels['source']) ?>
                        </label>

                        <div class="col-md-9">

                            <input
                                type="text"
                                class="form-control"
                                value="<?= $escape(
                                    $eventSource === 'QUOTATION'
                                        ? $labels['quotation']
                                        : $labels['direct']
                                ) ?>"
                                readonly
                            >

                        </div>

                    </div>

                    <div class="row mb-3">

                        <label class="col-md-3 col-form-label">
                            <?= $escape($labels['course']) ?>
                        </label>

                        <div class="col-md-9">

                            <input
                                type="text"
                                class="form-control"
                                value="<?= $escape(
                                    $isArabic &&
                                    !empty($event['course_title_ar'])
                                        ? $event['course_title_ar']
                                        : ($event['course_title'] ?? '')
                                ) ?>"
                                readonly
                            >

                        </div>

                    </div>

                    <div class="alert alert-info py-2">
                        <small><?= $escape($labels['source_locked']) ?></small>
                    </div>

                <?php else: ?>

                    <!-- EVENT SOURCE -->
                    <div class="row mb-3">

                        <label class="col-md-3 col-form-label">
                            <?= $escape($labels['source']) ?>
                        </label>

                        <div class="col-md-9">

                            <div class="form-check mb-2">

                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="event_source"
                                    id="sourceDirect"
                                    value="DIRECT"
                                    <?= $eventSource === 'DIRECT' ? 'checked' : '' ?>
                                >

                                <label
                                    class="form-check-label"
                                    for="sourceDirect"
                                >
                                    <?= $escape($labels['direct']) ?>
                                </label>

                            </div>

                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="event_source"
                                    id="sourceQuotation"
                                    value="QUOTATION"
                                    <?= $eventSource === 'QUOTATION' ? 'checked' : '' ?>
                                >

                                <label
                                    class="form-check-label"
                                    for="sourceQuotation"
                                >
                                    <?= $escape($labels['quotation']) ?>
                                </label>

                            </div>

                        </div>

                    </div>


                    <!-- DIRECT COURSE -->
                    <div
                        class="row mb-3"
                        id="directCourseSection"
                    >

                        <label
                            for="course_id"
                            class="col-md-3 col-form-label"
                        >
                            <?= $escape($labels['course']) ?>
                            <span class="text-danger">*</span>
                        </label>

                        <div class="col-md-9">

                            <select
                                name="course_id"
                                id="course_id"
                                class="form-select"
                            >

                                <option value="">
                                    <?= $escape($labels['select_course']) ?>
                                </option>

                                <?php foreach ($courses as $course): ?>

                                    <option
                                        value="<?= (int) $course['course_id'] ?>"
                                        <?= (int) $courseValue ===
                                            (int) $course['course_id']
                                            ? 'selected'
                                            : '' ?>
                                    >
                                        <?= $escape(
                                            $isArabic &&
                                            !empty($course['course_title_ar'])
                                                ? $course['course_title_ar']
                                                : $course['course_title']
                                        ) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <?php if (!empty($errors['course_id'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= $escape($errors['course_id']) ?>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- ACCEPTED QUOTATION COURSE ITEMS -->
                    <div
                        class="row mb-3"
                        id="quotationCourseSection"
                    >

                        <label
                            for="quotation_course_id"
                            class="col-md-3 col-form-label"
                        >
                            <?= $escape($labels['quotation_course']) ?>
                            <span class="text-danger">*</span>
                        </label>

                        <div class="col-md-9">

                            <select
                                name="quotation_course_id"
                                id="quotation_course_id"
                                class="form-select"
                            >

                                <option value="">
                                    <?= $escape($labels['select_quotation_course']) ?>
                                </option>

                                <?php foreach ($acceptedQuotationCourseItems as $item): ?>

                                    <?php
                                    $itemTitle = (
                                        $isArabic &&
                                        !empty($item['course_title_ar'])
                                    )
                                        ? $item['course_title_ar']
                                        : ($item['course_title'] ?? '');

                                    $customerTitle = (
                                        $isArabic &&
                                        !empty($item['customer_name_ar'])
                                    )
                                        ? $item['customer_name_ar']
                                        : ($item['customer_name'] ?? '');

                                    $duration = trim(
                                        (string) ($item['duration'] ?? '') .
                                        ' ' .
                                        (string) ($item['duration_unit'] ?? '')
                                    );

                                    $optionLabel = trim(
                                        ($item['quotation_number'] ?? '') .
                                        ' | ' .
                                        $customerTitle .
                                        ' | ' .
                                        $itemTitle .
                                        ' | ' .
                                        $duration,
                                        ' |'
                                    );
                                    ?>

                                    <option
                                        value="<?= (int) $item['quotation_course_id'] ?>"
                                        <?= (int) $quotationCourseValue ===
                                            (int) $item['quotation_course_id']
                                            ? 'selected'
                                            : '' ?>
                                    >
                                        <?= $escape($optionLabel) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <div class="form-text">
                                <?= $escape($labels['quotation_help']) ?>
                            </div>

                            <?php if (empty($acceptedQuotationCourseItems)): ?>

                                <div class="text-warning small mt-1">
                                    <?= $escape($labels['no_quotation_items']) ?>
                                </div>

                            <?php endif; ?>

                            <?php if (!empty($errors['quotation_course_id'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= $escape($errors['quotation_course_id']) ?>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>

                <?php endif; ?>


                <!-- DATES -->
                <hr class="my-4">

                <div class="row g-3 mb-3">

                    <div class="col-md-6">

                        <label
                            for="start_date"
                            class="form-label"
                        >
                            <?= $escape($labels['start_date']) ?>
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            id="start_date"
                            class="form-control"
                            value="<?= $escape($event['start_date'] ?? '') ?>"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="end_date"
                            class="form-label"
                        >
                            <?= $escape($labels['end_date']) ?>
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            id="end_date"
                            class="form-control"
                            value="<?= $escape($event['end_date'] ?? '') ?>"
                        >

                    </div>

                </div>

                <div class="form-text mb-4">
                    <?= $escape($labels['date_help']) ?>
                </div>


                <!-- VENUE -->
                <div class="mb-4">

                    <label
                        for="venue_id"
                        class="form-label"
                    >
                        <?= $escape($labels['venue']) ?>
                    </label>

                    <select
                        name="venue_id"
                        id="venue_id"
                        class="form-select"
                    >

                        <option value="">
                            <?= $escape($labels['select_venue']) ?>
                        </option>

                        <?php foreach ($venues as $venue): ?>

                            <option
                                value="<?= (int) $venue['venue_id'] ?>"
                                <?= (int) ($event['venue_id'] ?? 0) ===
                                    (int) $venue['venue_id']
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= $escape(
                                    $isArabic &&
                                    !empty($venue['venue_name_ar'])
                                        ? $venue['venue_name_ar']
                                        : $venue['venue_name']
                                ) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- PUBLIC FEE -->
                <hr class="my-4">

                <h6 class="mb-3">
                    <?= $isArabic ? 'الرسوم والعملة' : 'FEES AND CURRENCY' ?>
                </h6>

                <div class="row g-3 mb-2">

                    <div class="col-md-6">

                        <label
                            for="public_fee_per_participant"
                            class="form-label"
                        >
                            <?= $escape($labels['fee']) ?>
                        </label>

                        <input
                            type="number"
                            name="public_fee_per_participant"
                            id="public_fee_per_participant"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="<?= $escape(
                                $event['public_fee_per_participant'] ?? ''
                            ) ?>"
                            placeholder="0.00"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="public_currency_code"
                            class="form-label"
                        >
                            <?= $escape($labels['currency']) ?>
                        </label>

                        <select
                            name="public_currency_code"
                            id="public_currency_code"
                            class="form-select"
                        >

                            <option value="">
                                <?= $escape($labels['select_currency']) ?>
                            </option>

                            <?php foreach ($currencies as $currency): ?>

                                <option
                                    value="<?= $escape($currency['currency_code']) ?>"
                                    <?= strtoupper(
                                        (string) ($event['public_currency_code'] ?? '')
                                    ) === strtoupper(
                                        (string) $currency['currency_code']
                                    )
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= $escape($currency['currency_code']) ?>
                                    -
                                    <?= $escape(
                                        $isArabic &&
                                        !empty($currency['currency_name_ar'])
                                            ? $currency['currency_name_ar']
                                            : $currency['currency_name']
                                    ) ?>

                                    <?php if (!empty($currency['currency_symbol'])): ?>
                                        (<?= $escape($currency['currency_symbol']) ?>)
                                    <?php endif; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>

                <div class="form-text mb-4">
                    <?= $escape($labels['fee_help']) ?>
                </div>


                <!-- STATUS -->
                <div class="mb-4">

                    <label
                        for="status"
                        class="form-label"
                    >
                        <?= $escape($labels['status']) ?>
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-select"
                        required
                    >

                        <?php foreach ($statuses as $code => $name): ?>

                            <option
                                value="<?= $escape($code) ?>"
                                <?= strtoupper(
                                    (string) ($event['status'] ?? 'PLANNED')
                                ) === $code
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= $escape($name) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- NOTES -->
                <div class="mb-2">

                    <label
                        for="notes"
                        class="form-label"
                    >
                        <?= $escape($labels['notes']) ?>
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        rows="4"
                        class="form-control"
                    ><?= $escape($event['notes'] ?? '') ?></textarea>

                </div>

            </div>

            <!-- FORM FOOTER -->
            <div class="card-footer bg-white d-flex justify-content-end gap-2">

                <a
                    href="<?= $escape($baseUrl) ?>/training-events<?= $isEdit ? '/' . $eventId : '' ?>"
                    class="btn btn-outline-secondary"
                >
                    <?= $escape($labels['cancel']) ?>
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    <i class="bi bi-save me-1"></i>

                    <?= $escape(
                        $isEdit
                            ? $labels['update']
                            : $labels['save']
                    ) ?>

                </button>

            </div>

        </div>

    </form>

</div>


<?php if (!$isEdit): ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const directRadio = document.getElementById('sourceDirect');
    const quotationRadio = document.getElementById('sourceQuotation');

    const directSection = document.getElementById('directCourseSection');
    const quotationSection = document.getElementById('quotationCourseSection');

    const courseSelect = document.getElementById('course_id');
    const quotationSelect = document.getElementById('quotation_course_id');

    function updateEventSource() {

        const isDirect = directRadio.checked;

        directSection.classList.toggle('d-none', !isDirect);
        quotationSection.classList.toggle('d-none', isDirect);

        courseSelect.disabled = !isDirect;
        courseSelect.required = isDirect;

        quotationSelect.disabled = isDirect;
        quotationSelect.required = !isDirect;
    }

    directRadio.addEventListener('change', updateEventSource);
    quotationRadio.addEventListener('change', updateEventSource);

    updateEventSource();

});
</script>

<?php endif; ?>
