<?php require __DIR__ . '/../layouts/form_helpers.php'; ?>
<div class="auth-wrap">
    <form class="auth-card" method="post">
        <?php csrf_field(); ?>
        <h1>Reset Password</h1>
        <label>Reset Token <input name="token" required></label>
        <label>New Password <input type="password" name="password" minlength="6" required></label>
        <button class="btn primary">Reset password</button>
    </form>
</div>
