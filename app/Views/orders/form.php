<?php

declare(strict_types=1);

$lang = $_SESSION['lang'] ?? 'en';
$isArabic = $lang === 'ar';

$h = static fn ($value): string => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$values = $values ?? [];
$errors = $errors ?? [];
$customers = $customers ?? [];
$contacts = $contacts ?? [];
$orderTypes = $orderTypes ?? [];
$statuses = $statuses ?? [];
$users = $users ?? [];
$csrfToken = $csrfToken ?? '';
$isEdit = $isEdit ?? false;
$order = $order ?? null;

$baseUrl = rtrim(BASE_URL, '/');

$pageTitle = $isEdit
    ? ($isArabic ? 'تعديل الطلب' : 'Edit Order')
    : ($isArabic ? 'إضافة طلب جديد' : 'Create New Order');

$customerId = (string) ($values['customer_id'] ?? '');
$contactId = (string) ($values['contact_id'] ?? '');

$formAction = $isEdit
    ? $baseUrl . '/orders/' . (int) ($order['order_id'] ?? 0) . '/update'
    : $baseUrl . '/orders';

$inputClass = static function (string $field) use ($errors): string {
    return 'form-control' . (isset($errors[$field]) ? ' is-invalid' : '');
};

$selectClass = static function (string $field) use ($errors): string {
    return 'form-select' . (isset($errors[$field]) ? ' is-invalid' : '');
};
?>

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="mb-1"><?= $h($pageTitle) ?></h3>
            <p class="text-muted mb-0">
                <?= $isArabic
                    ? 'أدخل بيانات الطلب في الحقول التالية.'
                    : 'Enter the order information in the fields below.' ?>
            </p>
        </div>

        <a href="<?= $baseUrl ?>/orders" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            <?= $isArabic ? 'العودة إلى الطلبات' : 'Back to Orders' ?>
        </a>
    </div>

    <?php if (!empty($errors['_general'])): ?>
        <div class="alert alert-danger">
            <?= $h($errors['_general']) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= $h($formAction) ?>" novalidate>

        <input type="hidden" name="_token" value="<?= $h($csrfToken) ?>">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <strong><?= $isArabic ? 'بيانات الطلب الأساسية' : 'Basic Order Information' ?></strong>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <?php if ($isEdit && !empty($order['order_number'])): ?>
                        <div class="col-md-4">
                            <label class="form-label">
                                <?= $isArabic ? 'رقم الطلب' : 'Order Number' ?>
                            </label>
                            <input type="text" class="form-control"
                                   value="<?= $h($order['order_number']) ?>" readonly>
                        </div>
                    <?php endif; ?>

                    <div class="col-md-4">
                        <label class="form-label">
                            <?= $isArabic ? 'تاريخ الطلب' : 'Request Date' ?>
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="request_date"
                            class="<?= $inputClass('request_date') ?>"
                            value="<?= $h($values['request_date'] ?? date('Y-m-d')) ?>"
                            required
                        >

                        <?php if (isset($errors['request_date'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['request_date']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <?= $isArabic ? 'نوع الطلب' : 'Order Type' ?>
                            <span class="text-danger">*</span>
                        </label>

                        <select name="order_type_id" class="<?= $selectClass('order_type_id') ?>" required>
                            <option value="">
                                <?= $isArabic ? 'اختر نوع الطلب' : 'Select Order Type' ?>
                            </option>

                            <?php foreach ($orderTypes as $type): ?>
                                <option
                                    value="<?= (int) $type['order_type_id'] ?>"
                                    <?= (string) ($values['order_type_id'] ?? '') ===
                                        (string) $type['order_type_id'] ? 'selected' : '' ?>
                                >
                                    <?= $h($isArabic && !empty($type['order_type_name_ar'])
                                        ? $type['order_type_name_ar']
                                        : $type['order_type_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php if (isset($errors['order_type_id'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['order_type_id']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            <?= $isArabic ? 'حالة الطلب' : 'Order Status' ?>
                            <span class="text-danger">*</span>
                        </label>

                        <select name="order_status_id" class="<?= $selectClass('order_status_id') ?>" required>
                            <option value="">
                                <?= $isArabic ? 'اختر الحالة' : 'Select Status' ?>
                            </option>

                            <?php foreach ($statuses as $status): ?>
                                <option
                                    value="<?= (int) $status['order_status_id'] ?>"
                                    <?= (string) ($values['order_status_id'] ?? '') ===
                                        (string) $status['order_status_id'] ? 'selected' : '' ?>
                                >
                                    <?= $h($isArabic && !empty($status['status_name_ar'])
                                        ? $status['status_name_ar']
                                        : $status['status_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php if (isset($errors['order_status_id'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['order_status_id']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <strong><?= $isArabic ? 'بيانات العميل وجهة الاتصال' : 'Customer and Contact Information' ?></strong>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            <?= $isArabic ? 'العميل' : 'Customer' ?>
                        </label>

                        <select
                            name="customer_id"
                            id="customer_id"
                            class="<?= $selectClass('customer_id') ?>"
                        >
                            <option value="">
                                <?= $isArabic ? 'عمل داخلي / بدون عميل' : 'Internal Work / No Customer' ?>
                            </option>

                            <?php foreach ($customers as $customer): ?>
                                <option
                                    value="<?= (int) $customer['customer_id'] ?>"
                                    <?= $customerId === (string) $customer['customer_id'] ? 'selected' : '' ?>
                                >
                                    <?= $h($isArabic && !empty($customer['customer_name_ar'])
                                        ? $customer['customer_name_ar']
                                        : $customer['customer_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php if (isset($errors['customer_id'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['customer_id']) ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-text">
                            <?= $isArabic
                                ? 'يمكن ترك هذا الحقل فارغاً للطلبات والأعمال الداخلية.'
                                : 'Leave this empty for internal work or requests.' ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            <?= $isArabic ? 'جهة الاتصال' : 'Contact Person' ?>
                        </label>

                        <select
                            name="contact_id"
                            id="contact_id"
                            class="<?= $selectClass('contact_id') ?>"
                            <?= $customerId === '' ? 'disabled' : '' ?>
                        >
                            <option value="">
                                <?= $isArabic ? 'بدون جهة اتصال' : 'No Contact Person' ?>
                            </option>

                            <?php foreach ($contacts as $contact): ?>
                                <option
                                    value="<?= (int) $contact['contact_id'] ?>"
                                    <?= $contactId === (string) $contact['contact_id'] ? 'selected' : '' ?>
                                >
                                    <?= $h($isArabic && !empty($contact['full_name_ar'])
                                        ? $contact['full_name_ar']
                                        : $contact['full_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php if (isset($errors['contact_id'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['contact_id']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <strong><?= $isArabic ? 'تفاصيل الطلب' : 'Request Details' ?></strong>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            <?= $isArabic ? 'موضوع الطلب' : 'Subject' ?>
                        </label>

                        <input
                            type="text"
                            name="subject"
                            maxlength="255"
                            class="<?= $inputClass('subject') ?>"
                            value="<?= $h($values['subject'] ?? '') ?>"
                        >

                        <?php if (isset($errors['subject'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['subject']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            <?= $isArabic ? 'مصدر الطلب' : 'Request Source' ?>
                        </label>

                        <input
                            type="text"
                            name="source"
                            maxlength="50"
                            class="<?= $inputClass('source') ?>"
                            value="<?= $h($values['source'] ?? '') ?>"
                            placeholder="<?= $isArabic ? 'مثلاً: البريد الإلكتروني، الهاتف...' : 'e.g. Email, Phone...' ?>"
                        >

                        <?php if (isset($errors['source'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['source']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            <?= $isArabic ? 'تفاصيل الطلب' : 'Request Details' ?>
                        </label>

                        <textarea
                            name="request_details"
                            rows="5"
                            class="<?= $inputClass('request_details') ?>"
                        ><?= $h($values['request_details'] ?? '') ?></textarea>

                        <?php if (isset($errors['request_details'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['request_details']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            <?= $isArabic ? 'الموظف المسؤول' : 'Assigned To' ?>
                        </label>

                        <select name="assigned_to" class="<?= $selectClass('assigned_to') ?>">
                            <option value="">
                                <?= $isArabic ? 'غير محدد' : 'Not Assigned' ?>
                            </option>

                            <?php foreach ($users as $user): ?>
                                <option
                                    value="<?= (int) $user['user_id'] ?>"
                                    <?= (string) ($values['assigned_to'] ?? '') ===
                                        (string) $user['user_id'] ? 'selected' : '' ?>
                                >
                                    <?= $h($user['full_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php if (isset($errors['assigned_to'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['assigned_to']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            <?= $isArabic ? 'ملاحظات داخلية' : 'Internal Notes' ?>
                        </label>

                        <textarea
                            name="notes"
                            rows="3"
                            class="<?= $inputClass('notes') ?>"
                        ><?= $h($values['notes'] ?? '') ?></textarea>

                        <?php if (isset($errors['notes'])): ?>
                            <div class="invalid-feedback">
                                <?= $h($errors['notes']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="<?= $baseUrl ?>/orders" class="btn btn-outline-secondary">
                <?= $isArabic ? 'إلغاء' : 'Cancel' ?>
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>
                <?= $isEdit
                    ? ($isArabic ? 'حفظ التعديلات' : 'Save Changes')
                    : ($isArabic ? 'إنشاء الطلب' : 'Create Order') ?>
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const customerSelect = document.getElementById('customer_id');
    const contactSelect = document.getElementById('contact_id');

    if (!customerSelect || !contactSelect) {
        return;
    }

    const baseUrl = <?= json_encode($baseUrl, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const noContactText = <?= json_encode(
        $isArabic ? 'بدون جهة اتصال' : 'No Contact Person',
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
    const loadingText = <?= json_encode(
        $isArabic ? 'جارٍ تحميل جهات الاتصال...' : 'Loading contacts...',
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
    const errorText = <?= json_encode(
        $isArabic ? 'تعذر تحميل جهات الاتصال' : 'Could not load contacts',
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    customerSelect.addEventListener('change', async function () {
        const customerId = this.value;

        contactSelect.innerHTML = '';
        contactSelect.disabled = true;

        const defaultOption = new Option(noContactText, '');
        contactSelect.add(defaultOption);

        if (!customerId) {
            return;
        }

        contactSelect.add(new Option(loadingText, ''));

        try {
            const response = await fetch(
                `${baseUrl}/orders/customer/${encodeURIComponent(customerId)}/contacts`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Request failed');
            }

            const result = await response.json();

            contactSelect.innerHTML = '';
            contactSelect.add(new Option(noContactText, ''));

            const contacts = Array.isArray(result)
                ? result
                : (result.contacts || []);

            contacts.forEach(function (contact) {
                const option = new Option(
                    contact.full_name_ar || contact.full_name,
                    contact.contact_id
                );

                contactSelect.add(option);
            });

            contactSelect.disabled = false;

        } catch (error) {
            contactSelect.innerHTML = '';
            contactSelect.add(new Option(errorText, ''));
            contactSelect.disabled = true;
            console.error(error);
        }
    });
});
</script>