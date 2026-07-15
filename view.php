<?php require __DIR__ . '/../layouts/form_helpers.php'; ?>

<div class="page-head">
    <h1>Customer Profile</h1>

    <div>
        <a class="btn" href="<?= url('customers') ?>">← Back</a>

        <a class="btn primary"
           href="<?= url('works/create') ?>&customer_id=<?= $customer['id'] ?>">
            + Add Work
        </a>

        <a class="btn success"
           href="<?= url('payments') ?>&customer_id=<?= $customer['id'] ?>">
            + Collect Payment
        </a>
    </div>
</div>

<section class="panel">

<h2><?= e($customer['name']) ?></h2>

<table class="table">

<tr>
    <th width="180">Customer Code</th>
    <td><?= e($customer['customer_code']) ?></td>
</tr>

<tr>
    <th>Mobile</th>
    <td><?= e($customer['mobile']) ?></td>
</tr>

<tr>
    <th>Address</th>
    <td><?= e($customer['address']) ?></td>
</tr>

</table>

</section>

<div class="grid two">

<section class="panel">

<h2>Works</h2>

<table>

<tr>

<th>Work ID</th>

<th>Service</th>

<th>Status</th>

<th>Amount</th>

</tr>

<?php if(empty($works)): ?>

<tr>

<td colspan="4" align="center">

No Work Found

</td>

</tr>

<?php else: ?>

<?php foreach($works as $w): ?>

<tr>

<td><?= e($w['work_code']) ?></td>

<td><?= e($w['work_type']) ?></td>

<td><?= e($w['status']) ?></td>

<td>₹ <?= number_format($w['amount_charged'],2) ?></td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</table>

</section>

<section class="panel">

<h2>Payments</h2>

<table>

<tr>

<th>Date</th>

<th>Amount</th>

<th>Mode</th>

<th>Receipt</th>

</tr>

<?php if(empty($payments)): ?>

<tr>

<td colspan="4" align="center">

No Payment Found

</td>

</tr>

<?php else: ?>

<?php foreach($payments as $p): ?>

<tr>

<td><?= e($p['payment_date']) ?></td>

<td>₹ <?= number_format($p['amount'],2) ?></td>

<td><?= e($p['payment_mode']) ?></td>

<td>

<a class="btn small"
href="index.php?r=payments/receipt&id=<?= $p['id'] ?>"
target="_blank">

Print

</a>

</td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</table>

</section>

</div>

<section class="panel">

<h2>Documents</h2>

<form method="post"
      enctype="multipart/form-data"
      action="<?= url('customers/uploadDocument') ?>">

<input type="hidden"
       name="customer_id"
       value="<?= $customer['id'] ?>">

<div class="form-grid">

<label>

Document Type

<select name="document_type">

<option>Aadhaar</option>

<option>PAN</option>

<option>Passport</option>

<option>Photo</option>

<option>CV</option>

<option>Other</option>

</select>

</label>

<label>

Choose File

<input type="file" name="document">

</label>

</div>

<br>

<button class="btn primary">

Upload

</button>

</form>

<hr>

<?php if(empty($documents)): ?>

<p>No documents uploaded.</p>

<?php else: ?>

<table>

<tr>

<th>Type</th>

<th>File</th>

</tr>

<?php foreach($documents as $d): ?>

<tr>

<td><?= e($d['document_type']) ?></td>

<td>

<a href="uploads/<?= e($d['file_name']) ?>"
target="_blank">

<?= e($d['file_name']) ?>

</a>

</td>

</tr>

<?php endforeach; ?>

</table>

<?php endif; ?>

</section>