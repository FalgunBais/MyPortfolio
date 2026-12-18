<?php
use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Contact Messages</h2>
      <p class="panel-sub">Review inquiries, mark read/unread, save private notes, or archive.</p>
    </div>

    <div class="filter-tabs">
      <?php foreach (['all' => 'Active', 'unread' => 'Unread', 'read' => 'Read', 'archived' => 'Archived'] as $key => $label): ?>
        <a href="<?= Helpers::e(Helpers::url('/admin/messages?filter=' . $key)) ?>" class="tab-pill <?= $filter === $key ? 'is-active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if (empty($messages)): ?>
    <div class="admin-empty">
      <i data-lucide="inbox" class="icon-md"></i>
      <p>No messages in this view.</p>
    </div>
  <?php else: ?>
    <div class="messages-stack">
      <?php foreach ($messages as $msg): ?>
        <article class="subpanel message-card <?= (int) $msg['is_read'] === 0 ? 'is-unread' : '' ?>">
          <div class="message-head">
            <div>
              <strong><?= Helpers::e($msg['sender_name']) ?></strong>
              <a href="mailto:<?= Helpers::e($msg['sender_email']) ?>" class="muted-link">&lt;<?= Helpers::e($msg['sender_email']) ?>&gt;</a>
              <div class="message-subject"><?= Helpers::e($msg['subject']) ?></div>
            </div>
            <div class="message-meta">
              <?php if ((int) $msg['is_read'] === 0): ?>
                <span class="badge-unread">Unread</span>
              <?php endif; ?>
              <span class="muted-small"><?= Helpers::e(date('M j, Y H:i', strtotime((string) $msg['created_at']))) ?></span>
            </div>
          </div>

          <p class="message-body"><?= nl2br(Helpers::e($msg['message'])) ?></p>

          <div class="message-actions">
            <a href="mailto:<?= Helpers::e($msg['sender_email']) ?>?subject=<?= rawurlencode('Re: ' . (string) $msg['subject']) ?>" class="btn btn-xs btn-primary">Reply via Email</a>

            <form action="<?= Helpers::e(Helpers::url('/admin/messages/action')) ?>" method="POST">
              <?= Csrf::field() ?>
              <input type="hidden" name="id" value="<?= (int) $msg['id'] ?>">
              <input type="hidden" name="filter" value="<?= Helpers::e($filter) ?>">
              <input type="hidden" name="action" value="<?= (int) $msg['is_read'] === 1 ? 'mark_unread' : 'mark_read' ?>">
              <button type="submit" class="btn btn-xs btn-outline">
                <?= (int) $msg['is_read'] === 1 ? 'Mark Unread' : 'Mark as Read' ?>
              </button>
            </form>

            <form action="<?= Helpers::e(Helpers::url('/admin/messages/action')) ?>" method="POST">
              <?= Csrf::field() ?>
              <input type="hidden" name="id" value="<?= (int) $msg['id'] ?>">
              <input type="hidden" name="filter" value="<?= Helpers::e($filter) ?>">
              <input type="hidden" name="action" value="<?= (int) $msg['is_archived'] === 1 ? 'unarchive' : 'archive' ?>">
              <button type="submit" class="btn btn-xs btn-outline">
                <?= (int) $msg['is_archived'] === 1 ? 'Restore' : 'Archive' ?>
              </button>
            </form>

            <form action="<?= Helpers::e(Helpers::url('/admin/messages/action')) ?>" method="POST" onsubmit="return confirm('Permanently delete this message?');">
              <?= Csrf::field() ?>
              <input type="hidden" name="id" value="<?= (int) $msg['id'] ?>">
              <input type="hidden" name="filter" value="<?= Helpers::e($filter) ?>">
              <input type="hidden" name="action" value="delete">
              <button type="submit" class="btn btn-xs btn-danger">Delete</button>
            </form>
          </div>

          <form action="<?= Helpers::e(Helpers::url('/admin/messages/action')) ?>" method="POST" class="notes-form">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= (int) $msg['id'] ?>">
            <input type="hidden" name="filter" value="<?= Helpers::e($filter) ?>">
            <input type="hidden" name="action" value="save_notes">
            <input type="text" name="admin_notes" value="<?= Helpers::e($msg['admin_notes'] ?? '') ?>" placeholder="Private admin follow-up notes...">
            <button type="submit" class="btn btn-xs btn-outline">Save Note</button>
          </form>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
