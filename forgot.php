<?php require __DIR__ . '/../layouts/form_helpers.php'; ?>
<div class="auth-wrap">
    <form class="auth-card" method="post">
        <?php csrf_field(); ?>
        <h1>Forgot Password</h1>
        <label>Email <input type="email" name="email" required></label>
        <button class="btn primary">Create reset token</button>
        <a href="<?= url('reset-password') ?>">I have a token</a>
    </form>
</div>
