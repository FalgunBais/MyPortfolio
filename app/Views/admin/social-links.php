<?php
use App\Core\Csrf;
use App\Core\Helpers;
?>
<div class="admin-grid two-col-asym">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Add Social Link</h2>
        <p class="panel-sub">Use Lucide icon names such as <code>github</code>, <code>linkedin</code>, <code>twitter</code>, <code>globe</code>, <code>code-2</code>.</p>
      </div>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/social-links/save')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>
      <div class="form-group">
        <label for="platform">Platform *</label>
        <input type="text" id="platform" name="platform" required maxlength="60" placeholder="LinkedIn">
      </div>
      <div class="form-group">
        <label for="label">Display Label *</label>
        <input type="text" id="label" name="label" required maxlength="80" placeholder="LinkedIn">
      </div>
      <div class="form-group">
        <label for="url">Profile URL *</label>
        <input type="url" id="url" name="url" required maxlength="500" placeholder="https://linkedin.com/in/...">
      </div>
      <div class="form-grid-2">
        <div class="form-group">
          <label for="icon">Lucide Icon</label>
          <input type="text" id="icon" name="icon" maxlength="60" value="link">
        </div>
        <div class="form-group">
          <label for="display_order">Display Order</label>
          <input type="number" id="display_order" name="display_order" min="0" value="<?= count($links) + 1 ?>">
        </div>
      </div>
      <label class="checkbox-inline">
        <input type="checkbox" name="is_visible" value="1" checked>
        <span>Visible on portfolio</span>
      </label>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Add Social Link</button>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div><h2>Manage Social Links (<?= count($links) ?>)</h2></div>
    </div>

    <?php if (empty($links)): ?>
      <div class="admin-empty">
        <i data-lucide="share-2" class="icon-md"></i>
        <p>No social links added yet.</p>
      </div>
    <?php else: ?>
      <div class="list-stack">
        <?php foreach ($links as $lnk): ?>
          <div class="subpanel">
            <form action="<?= Helpers::e(Helpers::url('/admin/social-links/save')) ?>" method="POST" class="stack-form-compact">
              <?= Csrf::field() ?>
              <input type="hidden" name="id" value="<?= (int) $lnk['id'] ?>">
              <div class="form-grid-2">
                <input type="text" name="platform" value="<?= Helpers::e($lnk['platform']) ?>" required placeholder="Platform">
                <input type="text" name="label" value="<?= Helpers::e($lnk['label']) ?>" required placeholder="Label">
              </div>
              <input type="url" name="url" value="<?= Helpers::e($lnk['url']) ?>" required placeholder="https://...">
              <div class="inline-actions-row">
                <input type="text" name="icon" value="<?= Helpers::e($lnk['icon']) ?>" class="input-compact input-sm" title="Lucide icon">
                <input type="number" name="display_order" value="<?= (int) $lnk['display_order'] ?>" class="input-compact input-xs" title="Order">
                <label class="checkbox-inline">
                  <input type="checkbox" name="is_visible" value="1" <?= (int) $lnk['is_visible'] === 1 ? 'checked' : '' ?>>
                  <span>Show</span>
                </label>
                <button type="submit" class="btn btn-xs btn-outline">Save</button>
              </div>
            </form>
            <form action="<?= Helpers::e(Helpers::url('/admin/social-links/delete')) ?>" method="POST" class="inline-delete-right" onsubmit="return confirm('Delete this social link?');">
              <?= Csrf::field() ?>
              <input type="hidden" name="id" value="<?= (int) $lnk['id'] ?>">
              <button type="submit" class="btn btn-xs btn-danger">Delete</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
