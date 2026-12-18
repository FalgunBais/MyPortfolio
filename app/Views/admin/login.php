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
  <title>Admin Sign In &mdash; Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Helpers::e(Helpers::asset('assets/css/admin.css')) ?>">
</head>
<body class="auth-body">
  <div class="auth-card">
    <div class="auth-header">
      <span class="brand-badge">ADMIN</span>
      <h1>Welcome Back</h1>
      <p>Sign in to manage portfolio content, uploads, settings, and messages.</p>
    </div>

    <?php if (!empty($flashes)): ?>
      <?php require __DIR__ . '/../components/flash.php'; ?>
    <?php endif; ?>

    <form action="<?= Helpers::e(Helpers::url('/admin/login')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>

      <div class="form-group">
        <label for="identifier">Username or Email</label>
        <input type="text" id="identifier" name="identifier" required autocomplete="username" autofocus>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">
      </div>

      <button type="submit" class="btn btn-primary btn-block">Sign In</button>
    </form>

    <div class="auth-footer">
      <a href="<?= Helpers::e(Helpers::url('/')) ?>">&larr; Back to Public Portfolio</a>
    </div>
  </div>
</body>
</html>
