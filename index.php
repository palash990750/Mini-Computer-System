<?php require __DIR__ . '/../layouts/form_helpers.php'; ?>
<div class="page-head"><h1>Work Records</h1><a class="btn primary" href="<?= url('works/create') ?>">Add Work</a></div>
<form class="toolbar" method="get"><input type="hidden" name="r" value="works"><input name="q" value="<?= e($q) ?>" placeholder="Search customer, mobile, date, work ID, service"><button class="btn">Search</button></form>
<section class="panel"><table><tr><th>Work ID</th><th>Customer</th><th>Service</th><th>Date</th><th>Status</th><th>Amount</th><th>Payment</th><th>Actions</th></tr>
<?php foreach ($works as $w): ?><tr>
<td><?= e($w['work_code']) ?></td><td><?= e($w['customer_name']) ?><small><?= e($w['customer_code']) ?> - <?= e($w['mobile']) ?></small></td><td><?= e($w['work_type']) ?></td><td><?= e($w['work_date']) ?></td><td><span class="badge"><?= e($w['status']) ?></span></td><td>Rs. <?= e($w['amount_charged']) ?></td><td><?= e($w['payment_status']) ?></td>
<td><a class="btn small" href="<?= url('works/edit') ?>&id=<?= (int)$w['id'] ?>">Edit</a><?php if (Auth::user()['role']==='admin'): ?><form class="inline" method="post" action="<?= url('works/delete') ?>"><?php csrf_field(); ?><input type="hidden" name="id" value="<?= (int)$w['id'] ?>"><button class="btn small danger" data-confirm>Delete</button></form><?php endif; ?></td>
</tr><?php endforeach; ?></table></section>