<?php $user = Auth::user(); ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($config['app_name']) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/app.css')) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<div class="background-slider">
    <span></span>
    <span></span>
    <span></span>
</div>



<?php if ($user): ?>
<aside class="sidebar">
    <div class="brand">MCC</div>
    <nav>
        <a href="<?= url('dashboard') ?>">Dashboard</a>
        <a href="<?= url('customers') ?>">Customers</a>
        <a href="<?= url('works') ?>">Works</a>
        <a href="<?= url('documents') ?>">Documents</a>
        <a href="<?= url('payments') ?>">Payments</a>
        <a href="<?= url('expenses') ?>">Expenses</a>
        <a href="<?= url('reports') ?>">Reports</a>
        <a href="<?= url('settings') ?>">Settings</a>
    </nav>
</aside>
<main class="main">
    <header class="topbar">
        <form class="global-search" action="<?= url('works') ?>" method="get">
            <input type="hidden" name="r" value="works">
            <input name="q" placeholder="Search name, mobile, customer ID, work ID, service">
        </form>
        <button class="icon-btn" data-theme-toggle title="Toggle theme">
    <i class="fa-solid fa-moon"></i>
</button>
        <span><?= e($user['name']) ?> (<?= e($user['role']) ?>)</span>
        <a class="btn ghost" href="<?= url('logout') ?>">Logout</a>
    </header>
    <section class="content">
<?php endif; ?>
        <?php if ($msg = flash('success')): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($msg = flash('error')): ?><div class="alert error"><?= e($msg) ?></div><?php endif; ?>
        <?php require $viewFile; ?>
<?php if ($user): ?>
    </section>
</main>
<?php endif; ?>
<script src="<?= e(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>
