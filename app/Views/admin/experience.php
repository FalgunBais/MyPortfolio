<?php
use App\Core\Csrf;
use App\Core\Helpers;

$editing = $editing ?? null;
?>
<div class="admin-grid two-col-asym">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2><?= $editing ? 'Edit Experience' : 'Add Experience' ?></h2>
        <p class="panel-sub">Internships, professional roles, leadership positions, or volunteering.</p>
      </div>
      <?php if ($editing): ?>
        <a href="<?= Helpers::e(Helpers::url('/admin/experience')) ?>" class="btn btn-sm btn-outline">+ New Entry</a>
      <?php endif; ?>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/experience/save')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
      <?= Csrf::field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

      <div class="form-grid-2">
        <div class="form-group">
          <label for="role_title">Role / Position *</label>
          <input type="text" id="role_title" name="role_title" required maxlength="160" value="<?= Helpers::e($editing['role_title'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="organization">Organization *</label>
          <input type="text" id="organization" name="organization" required maxlength="160" value="<?= Helpers::e($editing['organization'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="experience_type">Type</label>
          <select id="experience_type" name="experience_type">
            <?php foreach (['internship' => 'Internship', 'work' => 'Professional Work', 'leadership' => 'Leadership', 'volunteering' => 'Volunteering'] as $k => $lbl): ?>
              <option value="<?= $k ?>" <?= ($editing['experience_type'] ?? 'internship') === $k ? 'selected' : '' ?>><?= $lbl ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="location">Location</label>
          <input type="text" id="location" name="location" maxlength="120" value="<?= Helpers::e($editing['location'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="start_date">Start Date *</label>
          <input type="text" id="start_date" name="start_date" required maxlength="40" placeholder="May 2025" value="<?= Helpers::e($editing['start_date'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="end_date">End Date</label>
          <input type="text" id="end_date" name="end_date" maxlength="40" placeholder="Aug 2025" value="<?= Helpers::e($editing['end_date'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="display_order">Display Order</label>
          <input type="number" id="display_order" name="display_order" min="0" value="<?= (int) ($editing['display_order'] ?? (count($experiences) + 1)) ?>">
        </div>
      </div>

      <div class="checkbox-row">
        <label class="checkbox-inline">
          <input type="checkbox" name="is_current" value="1" <?= (int) ($editing['is_current'] ?? 0) === 1 ? 'checked' : '' ?>>
          <span>Currently active role</span>
        </label>
        <label class="checkbox-inline">
          <input type="checkbox" name="is_visible" value="1" <?= (int) ($editing['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
          <span>Visible on portfolio</span>
        </label>
      </div>

      <div class="form-group">
        <label for="description">Role Summary</label>
        <textarea id="description" name="description" rows="3"><?= Helpers::e($editing['description'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label for="achievements">Responsibilities &amp; Achievements (one per line)</label>
        <textarea id="achievements" name="achievements" rows="4"><?= Helpers::e($editing['achievements'] ?? '') ?></textarea>
      </div>

      <?php
        $inputName = 'logo';
        $label = 'Organization Logo';
        $currentPath = $editing['logo_path'] ?? null;
        $removeName = 'remove_logo';
        require __DIR__ . '/../components/media-picker.php';
      ?>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editing ? 'Update Experience' : 'Add Experience' ?></button>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Experience Entries (<?= count($experiences) ?>)</h2>
      </div>
    </div>

    <?php if (empty($experiences)): ?>
      <div class="admin-empty">
        <i data-lucide="briefcase" class="icon-md"></i>
        <p>No experience entries added yet.</p>
      </div>
    <?php else: ?>
      <div class="list-stack">
        <?php foreach ($experiences as $exp): ?>
          <div class="item-row">
            <div class="item-row-main">
              <?php if (!empty($exp['logo_path'])): ?>
                <img src="<?= Helpers::e(Helpers::asset($exp['logo_path'])) ?>" alt="" class="row-thumb">
              <?php endif; ?>
              <div>
                <strong><?= Helpers::e($exp['role_title']) ?></strong>
                <span class="muted-small"><?= Helpers::e($exp['organization']) ?> &middot; <?= Helpers::e($exp['start_date']) ?></span>
              </div>
            </div>
            <div class="item-row-actions">
              <a href="<?= Helpers::e(Helpers::url('/admin/experience?edit=' . (int) $exp['id'])) ?>" class="btn btn-xs btn-outline">Edit</a>
              <form action="<?= Helpers::e(Helpers::url('/admin/experience/delete')) ?>" method="POST" onsubmit="return confirm('Delete this experience entry?');">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int) $exp['id'] ?>">
                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
