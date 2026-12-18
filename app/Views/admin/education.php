<?php
use App\Core\Csrf;
use App\Core\Helpers;

$editing = $editing ?? null;
?>
<div class="admin-grid two-col-asym">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2><?= $editing ? 'Edit Education' : 'Add Education' ?></h2>
        <p class="panel-sub">Manage degrees, institutions, duration, and academic scores.</p>
      </div>
      <?php if ($editing): ?>
        <a href="<?= Helpers::e(Helpers::url('/admin/education')) ?>" class="btn btn-sm btn-outline">+ New Entry</a>
      <?php endif; ?>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/education/save')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

      <div class="form-grid-2">
        <div class="form-group">
          <label for="institution">Institution *</label>
          <input type="text" id="institution" name="institution" required maxlength="180" value="<?= Helpers::e($editing['institution'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="degree">Degree *</label>
          <input type="text" id="degree" name="degree" required maxlength="180" value="<?= Helpers::e($editing['degree'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="field_of_study">Field of Study</label>
          <input type="text" id="field_of_study" name="field_of_study" maxlength="160" value="<?= Helpers::e($editing['field_of_study'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="score">Academic Score / CGPA (optional)</label>
          <input type="text" id="score" name="score" maxlength="80" placeholder="e.g. 9.1 CGPA" value="<?= Helpers::e($editing['score'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="start_year">Start Year *</label>
          <input type="text" id="start_year" name="start_year" required maxlength="20" value="<?= Helpers::e($editing['start_year'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="end_year">End / Expected Year</label>
          <input type="text" id="end_year" name="end_year" maxlength="20" value="<?= Helpers::e($editing['end_year'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="display_order">Display Order</label>
          <input type="number" id="display_order" name="display_order" min="0" value="<?= (int) ($editing['display_order'] ?? (count($educationList) + 1)) ?>">
        </div>
      </div>

      <div class="checkbox-row">
        <label class="checkbox-inline">
          <input type="checkbox" name="is_current" value="1" <?= (int) ($editing['is_current'] ?? 0) === 1 ? 'checked' : '' ?>>
          <span>Currently enrolled</span>
        </label>
        <label class="checkbox-inline">
          <input type="checkbox" name="is_visible" value="1" <?= (int) ($editing['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
          <span>Visible on portfolio</span>
        </label>
      </div>

      <div class="form-group">
        <label for="description">Description / Coursework</label>
        <textarea id="description" name="description" rows="4"><?= Helpers::e($editing['description'] ?? '') ?></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editing ? 'Update Education' : 'Add Education' ?></button>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div><h2>Education History (<?= count($educationList) ?>)</h2></div>
    </div>

    <?php if (empty($educationList)): ?>
      <div class="admin-empty">
        <i data-lucide="graduation-cap" class="icon-md"></i>
        <p>No education records added.</p>
      </div>
    <?php else: ?>
      <div class="list-stack">
        <?php foreach ($educationList as $edu): ?>
          <div class="item-row">
            <div>
              <strong><?= Helpers::e($edu['institution']) ?></strong>
              <span class="muted-small"><?= Helpers::e($edu['degree']) ?> &middot; <?= Helpers::e($edu['start_year']) ?>&ndash;<?= Helpers::e($edu['end_year'] ?: 'Present') ?></span>
            </div>
            <div class="item-row-actions">
              <a href="<?= Helpers::e(Helpers::url('/admin/education?edit=' . (int) $edu['id'])) ?>" class="btn btn-xs btn-outline">Edit</a>
              <form action="<?= Helpers::e(Helpers::url('/admin/education/delete')) ?>" method="POST" onsubmit="return confirm('Delete this education record?');">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int) $edu['id'] ?>">
                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
