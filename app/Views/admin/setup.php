<?php
use App\Core\Csrf;
use App\Core\Helpers;

$flashes = Helpers::consumeFlashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>First-Time Admin Setup &mdash; Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Helpers::e(Helpers::asset('assets/css/admin.css')) ?>">
</head>
<body class="auth-body">
  <div class="auth-card">
    <div class="auth-header">
      <span class="brand-badge">SETUP</span>
      <h1>Create Administrator Account</h1>
      <p>No admin account exists yet. Set up your secure credentials to unlock the portfolio dashboard.</p>
    </div>

    <?php if (!empty($flashes)): ?>
      <?php require __DIR__ . '/../components/flash.php'; ?>
    <?php endif; ?>

    <form action="<?= Helpers::e(Helpers::url('/admin/setup')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>

      <div class="form-group">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" required maxlength="120" value="<?= Helpers::e($old['full_name'] ?? 'Falgun Singh Bais') ?>">
      </div>

      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required maxlength="60" value="<?= Helpers::e($old['username'] ?? '') ?>" placeholder="falgunadmin" autocomplete="username">
      </div>

      <div class="form-group">
        <label for="email">Admin Email</label>
        <input type="email" id="email" name="email" required maxlength="160" value="<?= Helpers::e($old['email'] ?? '') ?>" placeholder="you@example.com" autocomplete="email">
      </div>

      <div class="form-group">
        <label for="password">Password (min 8 characters)</label>
        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
      </div>

      <button type="submit" class="btn btn-primary btn-block">Create Admin &amp; Continue</button>
    </form>

    <div class="auth-footer">
      <a href="<?= Helpers::e(Helpers::url('/')) ?>">&larr; Back to Public Portfolio</a>
    </div>
  </div>
</body>
</html>
