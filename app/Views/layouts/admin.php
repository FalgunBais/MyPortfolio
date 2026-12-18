<?php
use App\Core\Csrf;
use App\Core\Helpers;

$flashes = Helpers::consumeFlashes();
$unread = (int) ($unreadCount ?? 0);

$navGroups = [
    'Overview' => [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => '/admin/dashboard', 'icon' => 'layout-dashboard'],
        ['key' => 'messages', 'label' => 'Messages', 'url' => '/admin/messages', 'icon' => 'inbox', 'badge' => $unread],
    ],
    'Portfolio Content' => [
        ['key' => 'profile', 'label' => 'Personal Info', 'url' => '/admin/profile', 'icon' => 'user'],
        ['key' => 'hero', 'label' => 'Hero Section', 'url' => '/admin/hero', 'icon' => 'sparkles'],
        ['key' => 'about', 'label' => 'About Section', 'url' => '/admin/about', 'icon' => 'file-text'],
        ['key' => 'projects', 'label' => 'Projects', 'url' => '/admin/projects', 'icon' => 'folder-git-2'],
        ['key' => 'skills', 'label' => 'Skills', 'url' => '/admin/skills', 'icon' => 'cpu'],
        ['key' => 'experience', 'label' => 'Experience', 'url' => '/admin/experience', 'icon' => 'briefcase'],
        ['key' => 'education', 'label' => 'Education', 'url' => '/admin/education', 'icon' => 'graduation-cap'],
        ['key' => 'certifications', 'label' => 'Certifications', 'url' => '/admin/certifications', 'icon' => 'badge-check'],
        ['key' => 'achievements', 'label' => 'Achievements', 'url' => '/admin/achievements', 'icon' => 'trophy'],
        ['key' => 'social', 'label' => 'Social Links', 'url' => '/admin/social-links', 'icon' => 'share-2'],
        ['key' => 'resume', 'label' => 'Resume PDF', 'url' => '/admin/resume', 'icon' => 'file-badge'],
    ],
    'Configuration' => [
        ['key' => 'settings', 'label' => 'Site Customization', 'url' => '/admin/settings', 'icon' => 'palette'],
        ['key' => 'seo', 'label' => 'SEO Settings', 'url' => '/admin/seo', 'icon' => 'globe'],
        ['key' => 'account', 'label' => 'Account & Security', 'url' => '/admin/account', 'icon' => 'shield'],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= Helpers::e(Csrf::token()) ?>">
  <title><?= Helpers::e($pageTitle ?? 'Control Center') ?> &mdash; Control Center</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= Helpers::e(Helpers::asset('assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
  <div class="admin-shell" id="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin navigation">
      <div class="sidebar-top">
        <a href="<?= Helpers::e(Helpers::url('/admin/dashboard')) ?>" class="admin-brand">
          <span class="brand-badge">CTRL</span>
          <span class="brand-name">Control Center</span>
        </a>
        <button type="button" id="sidebar-collapse-btn" class="icon-btn-sm" aria-label="Collapse sidebar" title="Collapse sidebar">
          <i data-lucide="panel-left-close" class="icon-sm"></i>
        </button>
      </div>

      <nav class="sidebar-nav">
        <?php foreach ($navGroups as $groupLabel => $items): ?>
          <div class="nav-group">
            <span class="nav-group-label"><?= Helpers::e($groupLabel) ?></span>
            <?php foreach ($items as $item): ?>
              <?php $isActive = ($activeNav ?? '') === $item['key']; ?>
              <a href="<?= Helpers::e(Helpers::url($item['url'])) ?>" class="sidebar-link <?= $isActive ? 'is-active' : '' ?>" title="<?= Helpers::e($item['label']) ?>">
                <i data-lucide="<?= Helpers::e($item['icon']) ?>" class="icon-sm"></i>
                <span class="link-text"><?= Helpers::e($item['label']) ?></span>
                <?php if (!empty($item['badge']) && (int) $item['badge'] > 0): ?>
                  <span class="nav-badge"><?= (int) $item['badge'] ?></span>
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </nav>

      <div class="sidebar-footer">
        <a href="<?= Helpers::e(Helpers::url('/')) ?>" target="_blank" rel="noopener" class="sidebar-link">
          <i data-lucide="external-link" class="icon-sm"></i>
          <span class="link-text">Preview Portfolio</span>
        </a>
        <form action="<?= Helpers::e(Helpers::url('/admin/logout')) ?>" method="POST" class="logout-form">
          <?= Csrf::field() ?>
          <button type="submit" class="sidebar-link sidebar-logout">
            <i data-lucide="log-out" class="icon-sm"></i>
            <span class="link-text">Sign Out</span>
          </button>
        </form>
      </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="topbar-left">
          <button type="button" id="mobile-sidebar-btn" class="icon-btn-sm mobile-trigger" aria-label="Open sidebar">
            <i data-lucide="menu" class="icon-sm"></i>
          </button>
          <h1 class="topbar-title"><?= Helpers::e($pageTitle ?? 'Dashboard') ?></h1>
        </div>

        <div class="topbar-right">
          <a href="<?= Helpers::e(Helpers::url('/')) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline">
            <i data-lucide="eye" class="icon-xs"></i>
            <span>View Live Site</span>
          </a>
          <div class="admin-user-pill">
            <i data-lucide="user-check" class="icon-xs"></i>
            <span><?= Helpers::e($admin['username'] ?? 'Admin') ?></span>
          </div>
        </div>
      </header>

      <main class="admin-content">
        <?php if (!empty($flashes)): ?>
          <?php require __DIR__ . '/../components/flash.php'; ?>
        <?php endif; ?>

        <?= $content ?>
      </main>
    </div>
  </div>

  <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js" defer></script>
  <script src="<?= Helpers::e(Helpers::asset('assets/js/admin.js')) ?>" defer></script>
</body>
</html>
