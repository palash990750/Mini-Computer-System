<?php require __DIR__ . '/../layouts/form_helpers.php'; $isEdit = (bool)$work; ?>
<div class="page-head"><h1><?= $isEdit ? 'Edit' : 'Add' ?> Work</h1></div>
<form class="panel form-grid" method="post">

<?php csrf_field(); if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$work['id'] ?>"><?php endif; ?>

<label>Customer <select name="customer_id" required><option value="">Select</option><?php foreach ($customers as $c): ?><option value="<?= (int)$c['id'] ?>" <?= selected($work['customer_id'] ?? '', $c['id']) ?>><?= e($c['customer_code'].' - '.$c['name'].' - '.$c['mobile']) ?></option><?php endforeach; ?></select></label>
<label>Service <select name="service_id"><option value="">Custom</option><?php foreach ($services as $s): ?><option value="<?= (int)$s['id'] ?>" <?= selected($work['service_id'] ?? '', $s['id']) ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
<label>Custom Service <input name="work_type" value="<?= e($work['work_type'] ?? '') ?>" placeholder="Required if service is custom"></label>

<label>Date <input type="date" name="work_date" required value="<?= e($work['work_date'] ?? date('Y-m-d')) ?>"></label>

<label>Status <select name="status"><?php foreach (['Pending','In Progress','Completed'] as $s): ?><option <?= selected($work['status'] ?? 'Pending', $s) ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
<label>Amount Charged <input type="number" step="0.01" name="amount_charged" value="<?= e($work['amount_charged'] ?? '0') ?>"></label>

<label>Payment Status <select name="payment_status"><?php foreach (['Unpaid','Partial','Paid'] as $s): ?><option <?= selected($work['payment_status'] ?? 'Unpaid', $s) ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
<label>Delivery Date <input type="date" name="delivery_date" value="<?= e($work['delivery_date'] ?? '') ?>"></label>
<label class="wide">Description <textarea name="description"><?= e($work['description'] ?? '') ?></textarea></label>
<label class="wide">Remarks <textarea name="remarks"><?= e($work['remarks'] ?? '') ?></textarea></label>
<button class="btn primary">Save Work</button>
</form>
