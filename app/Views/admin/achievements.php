<?php
use App\Core\Csrf;
use App\Core\Helpers;

$editing = $editing ?? null;
?>
<div class="admin-grid two-col-asym">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2><?= $editing ? 'Edit Achievement' : 'Add Achievement' ?></h2>
        <p class="panel-sub">Hackathons, honors, academic distinctions, or milestones.</p>
      </div>
      <?php if ($editing): ?>
        <a href="<?= Helpers::e(Helpers::url('/admin/achievements')) ?>" class="btn btn-sm btn-outline">+ New Achievement</a>
      <?php endif; ?>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/achievements/save')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

      <div class="form-grid-2">
        <div class="form-group">
          <label for="title">Title *</label>
          <input type="text" id="title" name="title" required maxlength="180" value="<?= Helpers::e($editing['title'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="issuer">Issuer / Event</label>
          <input type="text" id="issuer" name="issuer" maxlength="160" value="<?= Helpers::e($editing['issuer'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="achieved_date">Date</label>
          <input type="text" id="achieved_date" name="achieved_date" maxlength="40" placeholder="Nov 2025" value="<?= Helpers::e($editing['achieved_date'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="category">Category</label>
          <input type="text" id="category" name="category" maxlength="80" placeholder="Hackathon / Academic" value="<?= Helpers::e($editing['category'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="badge_text">Badge Label</label>
          <input type="text" id="badge_text" name="badge_text" maxlength="60" placeholder="Finalist / Winner" value="<?= Helpers::e($editing['badge_text'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="display_order">Display Order</label>
          <input type="number" id="display_order" name="display_order" min="0" value="<?= (int) ($editing['display_order'] ?? (count($achievements) + 1)) ?>">
        </div>
      </div>

      <label class="checkbox-inline">
        <input type="checkbox" name="is_visible" value="1" <?= (int) ($editing['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
        <span>Visible on portfolio</span>
      </label>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= Helpers::e($editing['description'] ?? '') ?></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editing ? 'Update Achievement' : 'Add Achievement' ?></button>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div><h2>Achievements (<?= count($achievements) ?>)</h2></div>
    </div>

    <?php if (empty($achievements)): ?>
      <div class="admin-empty">
        <i data-lucide="trophy" class="icon-md"></i>
        <p>No achievements added yet.</p>
      </div>
    <?php else: ?>
      <div class="list-stack">
        <?php foreach ($achievements as $ach): ?>
          <div class="item-row">
            <div>
              <strong><?= Helpers::e($ach['title']) ?></strong>
              <span class="muted-small"><?= Helpers::e($ach['issuer'] ?: ($ach['category'] ?: 'Achievement')) ?></span>
            </div>
            <div class="item-row-actions">
              <a href="<?= Helpers::e(Helpers::url('/admin/achievements?edit=' . (int) $ach['id'])) ?>" class="btn btn-xs btn-outline">Edit</a>
              <form action="<?= Helpers::e(Helpers::url('/admin/achievements/delete')) ?>" method="POST" onsubmit="return confirm('Delete this achievement?');">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int) $ach['id'] ?>">
                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
