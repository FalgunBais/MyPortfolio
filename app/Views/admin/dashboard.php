<?php
use App\Core\Helpers;
?>
<div class="admin-grid stats-row">
  <div class="stat-card">
    <div class="stat-card-top">
      <span>Published Projects</span>
      <i data-lucide="folder-git-2" class="icon-sm"></i>
    </div>
    <strong class="stat-num"><?= (int) $stats['projects_visible'] ?> <small>/ <?= (int) $stats['projects_total'] ?></small></strong>
    <a href="<?= Helpers::e(Helpers::url('/admin/projects')) ?>" class="stat-link">Manage Projects &rarr;</a>
  </div>

  <div class="stat-card">
    <div class="stat-card-top">
      <span>Unread Messages</span>
      <i data-lucide="inbox" class="icon-sm"></i>
    </div>
    <strong class="stat-num"><?= (int) $stats['messages_unread'] ?> <small>/ <?= (int) $stats['messages_total'] ?></small></strong>
    <a href="<?= Helpers::e(Helpers::url('/admin/messages')) ?>" class="stat-link">Open Inbox &rarr;</a>
  </div>

  <div class="stat-card">
    <div class="stat-card-top">
      <span>Technical Skills</span>
      <i data-lucide="cpu" class="icon-sm"></i>
    </div>
    <strong class="stat-num"><?= (int) $stats['skills_total'] ?></strong>
    <a href="<?= Helpers::e(Helpers::url('/admin/skills')) ?>" class="stat-link">Edit Skills &rarr;</a>
  </div>

  <div class="stat-card">
    <div class="stat-card-top">
      <span>Credentials &amp; Exp</span>
      <i data-lucide="award" class="icon-sm"></i>
    </div>
    <strong class="stat-num"><?= (int) ($stats['experiences_total'] + $stats['certifications_total'] + $stats['achievements_total']) ?></strong>
    <a href="<?= Helpers::e(Helpers::url('/admin/experience')) ?>" class="stat-link">Manage Entries &rarr;</a>
  </div>
</div>

<div class="admin-grid two-col">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Quick Section Controls</h2>
        <p class="panel-sub">Enable or disable public portfolio sections instantly.</p>
      </div>
      <a href="<?= Helpers::e(Helpers::url('/admin/settings')) ?>" class="btn btn-sm btn-outline">Full Settings</a>
    </div>

    <div class="quick-sections-list">
      <?php foreach ($sections as $sec): ?>
        <div class="quick-section-row">
          <div>
            <strong><?= Helpers::e($sec['title']) ?></strong>
            <span class="muted-small">#<?= Helpers::e($sec['section_key']) ?> &middot; Order <?= (int) $sec['display_order'] ?></span>
          </div>
          <label class="switch">
            <input
              type="checkbox"
              class="js-section-toggle"
              data-section-id="<?= (int) $sec['id'] ?>"
              data-url="<?= Helpers::e(Helpers::url('/admin/settings/toggle-section')) ?>"
              <?= (int) $sec['is_enabled'] === 1 ? 'checked' : '' ?>
            >
            <span class="slider"></span>
          </label>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Recent Contact Messages</h2>
        <p class="panel-sub">Latest inquiries submitted through the public contact form.</p>
      </div>
      <a href="<?= Helpers::e(Helpers::url('/admin/messages')) ?>" class="btn btn-sm btn-outline">View All</a>
    </div>

    <?php if (empty($recentMessages)): ?>
      <div class="admin-empty">
        <i data-lucide="mail" class="icon-md"></i>
        <p>No contact messages yet.</p>
      </div>
    <?php else: ?>
      <div class="recent-msg-list">
        <?php foreach ($recentMessages as $msg): ?>
          <a href="<?= Helpers::e(Helpers::url('/admin/messages')) ?>" class="recent-msg-item <?= (int) $msg['is_read'] === 0 ? 'is-unread' : '' ?>">
            <div class="recent-msg-top">
              <strong><?= Helpers::e($msg['sender_name']) ?></strong>
              <span class="muted-small"><?= Helpers::e(date('M j, Y', strtotime((string) $msg['created_at']))) ?></span>
            </div>
            <div class="recent-msg-subject"><?= Helpers::e($msg['subject']) ?></div>
            <div class="recent-msg-preview"><?= Helpers::e(mb_strimwidth((string) $msg['message'], 0, 95, '...')) ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Quick Edit Shortcuts</h2>
      <p class="panel-sub">Jump straight to any portfolio module.</p>
    </div>
  </div>
  <div class="shortcut-grid">
    <a href="<?= Helpers::e(Helpers::url('/admin/profile')) ?>" class="shortcut-tile"><i data-lucide="user" class="icon-sm"></i><span>Personal Info</span></a>
    <a href="<?= Helpers::e(Helpers::url('/admin/hero')) ?>" class="shortcut-tile"><i data-lucide="sparkles" class="icon-sm"></i><span>Hero Copy</span></a>
    <a href="<?= Helpers::e(Helpers::url('/admin/about')) ?>" class="shortcut-tile"><i data-lucide="file-text" class="icon-sm"></i><span>About &amp; Stats</span></a>
    <a href="<?= Helpers::e(Helpers::url('/admin/projects')) ?>" class="shortcut-tile"><i data-lucide="folder-plus" class="icon-sm"></i><span>Add Project</span></a>
    <a href="<?= Helpers::e(Helpers::url('/admin/resume')) ?>" class="shortcut-tile"><i data-lucide="upload" class="icon-sm"></i><span>Upload Resume</span></a>
    <a href="<?= Helpers::e(Helpers::url('/admin/seo')) ?>" class="shortcut-tile"><i data-lucide="globe" class="icon-sm"></i><span>SEO &amp; Open Graph</span></a>
  </div>
</section>
