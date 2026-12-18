<?php
use App\Core\Csrf;
use App\Core\Helpers;
?>
<div class="admin-grid two-col">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Administrator Account</h2>
        <p class="panel-sub">Update your admin profile details. Last login: <?= Helpers::e($admin['last_login_at'] ?: 'Current session') ?></p>
      </div>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/account/update')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>
      <div class="form-group">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" required maxlength="120" value="<?= Helpers::e($admin['full_name']) ?>">
      </div>
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required maxlength="60" value="<?= Helpers::e($admin['username']) ?>">
      </div>
      <div class="form-group">
        <label for="email">Admin Email</label>
        <input type="email" id="email" name="email" required maxlength="160" value="<?= Helpers::e($admin['email']) ?>">
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Account Details</button>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Change Password</h2>
        <p class="panel-sub">Protected with current password verification and PHP <code>password_hash()</code>.</p>
      </div>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/account/password')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>
      <div class="form-group">
        <label for="current_password">Current Password</label>
        <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
      </div>
      <div class="form-group">
        <label for="new_password">New Password (min 8 characters)</label>
        <input type="password" id="new_password" name="new_password" required minlength="8" autocomplete="new-password">
      </div>
      <div class="form-group">
        <label for="confirm_password">Confirm New Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password">
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Change Password</button>
      </div>
    </form>
  </section>
</div>
