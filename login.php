<?php require __DIR__ . '/../layouts/form_helpers.php'; ?>
<div class="auth-wrap">
    <form class="auth-card" method="post">
        <?php csrf_field(); ?>
        <h1>Mini Computer Center</h1>
        <p>Secure admin and staff login</p>
        <label>Email <input type="email" name="email" required value="admin@example.com"></label>
        <label>Password <input type="password" name="password" required value="admin123"></label>
        <button class="btn primary">Login</button>
        <a href="<?= url('forgot-password') ?>">Forgot password?</a>
    </form>
</div>
