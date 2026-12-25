<?php
declare(strict_types=1);

$isEdit = !empty($group['group_id']);
$groupId = (int)($group['group_id'] ?? 0);

$h = static function ($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$selectedEventId = (int)($group['event_id'] ?? 0);
$selectedCustomerId = (int)($group['customer_id'] ?? 0);

$isPublic = ($selectedCustomerId === 0);

$pageTitle = $pageTitle ?? ($isEdit ? 'Edit Training Group' : 'Create Training Group');

$action = $isEdit
    ? BASE_URL . '/training-groups/' . $groupId . '/update'
    : BASE_URL . '/training-groups';

$groupName = $group['group_name'] ?? '';
$groupNameAr = $group['group_name_ar'] ?? '';
$expectedParticipants = $group['expected_participants'] ?? 0;
$agreedFee = $group['agreed_fee_per_participant'] ?? '';
$currencyCode = $group['currency_code'] ?? '';
$status = $group['status'] ?? 'ACTIVE';

$errors = $errors ?? [];
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1"><?= $h($pageTitle) ?></h4>
            <div class="text-muted small">
                <?= $isEdit
                    ? 'Update training group information.'
                    : 'Create a group under an existing training event.' ?>
            </div>
        </div>

        <a href="<?= BASE_URL ?>/training-groups"
           class="btn btn-outline-secondary">
            Back to Groups
        </a>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= $h($flash['type'] ?? 'info') ?> alert-dismissible fade show">
            <?= $h($flash['message'] ?? '') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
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
               value="<?= $h($csrfToken) ?>">

        <!-- EVENT INFORMATION -->
        <div class="card mb-4">

            <div class="card-header">
                <strong>TRAINING EVENT</strong>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="event_id" class="form-label">
                        Training Event <span class="text-danger">*</span>
                    </label>

                    <select
                        name="event_id"
                        id="event_id"
                        class="form-select"
                        required
                        <?= $isEdit ? 'disabled' : '' ?>
                    >
                        <option value="">Select Training Event</option>

                        <?php foreach ($events as $event): ?>
                            <?php
                            $eventId = (int)$event['event_id'];
                            $eventTitle = $event['course_title'] ?? '';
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
                                <?= $selectedEventId === $eventId ? 'selected' : '' ?>
                            >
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
                            The training event cannot be changed after group creation.
                        </div>
                    <?php endif; ?>
                </div>

                <div id="event_information"
                     class="alert alert-light border mb-0">

                    <strong>EVENT DETAILS</strong>

                    <div class="row mt-2">
                        <div class="col-md-4">
                            <small class="text-muted">Course</small>
                            <div id="event_course">—</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Start Date</small>
                            <div id="event_start">—</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">End Date</small>
                            <div id="event_end">—</div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- GROUP TYPE AND CUSTOMER -->
        <div class="card mb-4">

            <div class="card-header">
                <strong>GROUP TYPE AND CUSTOMER</strong>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="customer_id" class="form-label">
                        Customer / Company
                    </label>

                    <select
                        name="customer_id"
                        id="customer_id"
                        class="form-select"
                        <?= $isEdit ? 'disabled' : '' ?>
                    >
                        <option value="0"
                            <?= $selectedCustomerId === 0 ? 'selected' : '' ?>>
                            Public / Individual Participants
                        </option>

                        <?php foreach ($customers as $customer): ?>
                            <?php $customerId = (int)$customer['customer_id']; ?>

                            <option
                                value="<?= $customerId ?>"
                                <?= $selectedCustomerId === $customerId ? 'selected' : '' ?>
                            >
                                <?= $h($customer['customer_name']) ?>
                                <?php if (!empty($customer['customer_name_ar'])): ?>
                                    - <?= $h($customer['customer_name_ar']) ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <?php if ($isEdit): ?>
                        <input type="hidden"
                               name="customer_id"
                               value="<?= $selectedCustomerId ?>">

                        <div class="form-text">
                            The customer/group type cannot be changed after group creation.
                        </div>
                    <?php else: ?>
                        <div class="form-text">
                            Leave this field as Public / Individual Participants
                            to create a public group. Select a customer to create
                            a corporate group.
                        </div>
                    <?php endif; ?>
                </div>

                <div id="group_type_information" class="alert alert-info mb-0">
                    <strong id="group_type_title">
                        <?= $isPublic ? 'PUBLIC GROUP' : 'CORPORATE GROUP' ?>
                    </strong>

                    <div id="group_type_description" class="small mt-1">
                        <?= $isPublic
                            ? 'This group is for individual participants. Its fee is inherited from the training event.'
                            : 'This group belongs to the selected customer. You can specify a negotiated fee per participant.' ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- GROUP DETAILS -->
        <div class="card mb-4">

            <div class="card-header">
                <strong>GROUP DETAILS</strong>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="group_name" class="form-label">
                            Group Name (English)
                        </label>

                        <input
                            type="text"
                            name="group_name"
                            id="group_name"
                            class="form-control"
                            maxlength="255"
                            value="<?= $h($groupName) ?>"
                            placeholder="Optional group name"
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="group_name_ar" class="form-label">
                            Group Name (Arabic)
                        </label>

                        <input
                            type="text"
                            name="group_name_ar"
                            id="group_name_ar"
                            class="form-control"
                            maxlength="255"
                            dir="rtl"
                            value="<?= $h($groupNameAr) ?>"
                            placeholder="اسم المجموعة"
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="expected_participants" class="form-label">
                            Expected Participants
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="expected_participants"
                            id="expected_participants"
                            class="form-control"
                            min="1"
                            required
                            value="<?= $h($expectedParticipants) ?>"
                        >
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">
                            Group Status
                        </label>

                        <select name="status" id="status" class="form-select">
                            <option value="ACTIVE"
                                <?= $status === 'ACTIVE' ? 'selected' : '' ?>>
                                Active
                            </option>

                            <option value="COMPLETED"
                                <?= $status === 'COMPLETED' ? 'selected' : '' ?>>
                                Completed
                            </option>

                            <option value="CANCELLED"
                                <?= $status === 'CANCELLED' ? 'selected' : '' ?>>
                                Cancelled
                            </option>
                        </select>
                    </div>

                </div>

            </div>
        </div>

        <!-- CORPORATE GROUP PRICING -->
        <div id="corporate_pricing_section"
             class="card mb-4"
             style="<?= $isPublic ? 'display:none;' : '' ?>">

            <div class="card-header">
                <strong>NEGOTIATED GROUP PRICING</strong>
            </div>

            <div class="card-body">

                <div class="alert alert-warning">
                    Enter the agreed fee for each participant in this corporate group.
                    This price is independent of other groups attending the same event.
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="agreed_fee_per_participant" class="form-label">
                            Fee Per Participant
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="agreed_fee_per_participant"
                            id="agreed_fee_per_participant"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="<?= $h($agreedFee) ?>"
                            <?= $isPublic ? '' : 'required' ?>
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="currency_code" class="form-label">
                            Currency
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="currency_code"
                            id="currency_code"
                            class="form-select"
                            <?= $isPublic ? '' : 'required' ?>
                        >
                            <option value="">Select Currency</option>

                            <?php foreach ($currencies as $currency): ?>
                                <option
                                    value="<?= $h($currency['currency_code']) ?>"
                                    <?= $currencyCode === $currency['currency_code'] ? 'selected' : '' ?>
                                >
                                    <?= $h($currency['currency_code']) ?>
                                    -
                                    <?= $h($currency['currency_name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

            </div>
        </div>

        <!-- PUBLIC GROUP PRICING INFORMATION -->
        <div id="public_pricing_information"
             class="card mb-4"
             style="<?= $isPublic ? '' : 'display:none;' ?>">

            <div class="card-header">
                <strong>PUBLIC GROUP PRICING</strong>
            </div>

            <div class="card-body">

                <div class="alert alert-info mb-0">
                    <div>
                        The public group inherits its fee and currency from the
                        training event.
                    </div>

                    <?php if ($isEdit): ?>
                        <div class="mt-2">
                            <strong>Stored Group Fee:</strong>
                            <?= $h($agreedFee !== '' ? number_format((float)$agreedFee, 2) : '—') ?>
                            <?= $h($currencyCode) ?>
                        </div>
                        <small class="text-muted">
                            Editing this group will not automatically change its stored price.
                        </small>
                    <?php else: ?>
                        <div class="mt-2">
                            <strong>Event Public Fee:</strong>
                            <span id="public_event_fee">—</span>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <!-- NOTES -->
        <div class="card mb-4">

            <div class="card-header">
                <strong>ADDITIONAL NOTES</strong>
            </div>

            <div class="card-body">

                <textarea
                    name="notes"
                    id="notes"
                    class="form-control"
                    rows="4"
                    placeholder="Additional information about this group..."
                ><?= $h($group['notes'] ?? '') ?></textarea>

            </div>
        </div>

        <!-- FORM ACTIONS -->
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="<?= BASE_URL ?>/training-groups"
               class="btn btn-outline-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? 'Update Group' : 'Create Group' ?>
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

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
                    : 'Not specified';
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
            ? 'PUBLIC GROUP'
            : 'CORPORATE GROUP';

        groupTypeDescription.textContent = isPublicGroup
            ? 'This group is for individual participants. Its fee is inherited from the training event.'
            : 'This group belongs to the selected customer. You can specify a negotiated fee per participant.';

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
