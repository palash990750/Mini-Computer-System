<?php require __DIR__ . '/../layouts/form_helpers.php'; ?>
<div class="page-head"><h1>Change Password</h1></div>
<form class="panel form-grid" method="post">
    <?php csrf_field(); ?>
    <label>Current Password <input type="password" name="current_password" required></label>
    <label>New Password <input type="password" name="new_password" minlength="6" required></label>
    <button class="btn primary">Update Password</button>
</form>
