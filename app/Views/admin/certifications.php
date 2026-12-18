<?php
use App\Core\Csrf;
use App\Core\Helpers;

$editing = $editing ?? null;
?>
<div class="admin-grid two-col-asym">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2><?= $editing ? 'Edit Certification' : 'Add Certification' ?></h2>
        <p class="panel-sub">Upload certificate image, issuer, issue date, and verification link.</p>
      </div>
      <?php if ($editing): ?>
        <a href="<?= Helpers::e(Helpers::url('/admin/certifications')) ?>" class="btn btn-sm btn-outline">+ New Certification</a>
      <?php endif; ?>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/certifications/save')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
      <?= Csrf::field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

      <div class="form-grid-2">
        <div class="form-group">
          <label for="title">Certification Title *</label>
          <input type="text" id="title" name="title" required maxlength="180" value="<?= Helpers::e($editing['title'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="issuing_organization">Issuing Organization *</label>
          <input type="text" id="issuing_organization" name="issuing_organization" required maxlength="160" value="<?= Helpers::e($editing['issuing_organization'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="issue_date">Issue Date</label>
          <input type="text" id="issue_date" name="issue_date" maxlength="40" placeholder="Mar 2026" value="<?= Helpers::e($editing['issue_date'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="expiry_date">Expiry Date (optional)</label>
          <input type="text" id="expiry_date" name="expiry_date" maxlength="40" value="<?= Helpers::e($editing['expiry_date'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="credential_id">Credential ID</label>
          <input type="text" id="credential_id" name="credential_id" maxlength="120" value="<?= Helpers::e($editing['credential_id'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="credential_url">Credential Verification URL</label>
          <input type="url" id="credential_url" name="credential_url" maxlength="500" placeholder="https://..." value="<?= Helpers::e($editing['credential_url'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="display_order">Display Order</label>
          <input type="number" id="display_order" name="display_order" min="0" value="<?= (int) ($editing['display_order'] ?? (count($certifications) + 1)) ?>">
        </div>
      </div>

      <label class="checkbox-inline">
        <input type="checkbox" name="is_visible" value="1" <?= (int) ($editing['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
        <span>Visible on portfolio</span>
      </label>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"><?= Helpers::e($editing['description'] ?? '') ?></textarea>
      </div>

      <?php
        $inputName = 'certificate_image';
        $label = 'Certificate Image';
        $currentPath = $editing['certificate_path'] ?? null;
        $removeName = 'remove_certificate';
        require __DIR__ . '/../components/media-picker.php';
      ?>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editing ? 'Update Certification' : 'Add Certification' ?></button>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div><h2>Certifications (<?= count($certifications) ?>)</h2></div>
    </div>

    <?php if (empty($certifications)): ?>
      <div class="admin-empty">
        <i data-lucide="badge-check" class="icon-md"></i>
        <p>No certifications added yet.</p>
      </div>
    <?php else: ?>
      <div class="list-stack">
        <?php foreach ($certifications as $cert): ?>
          <div class="item-row">
            <div class="item-row-main">
              <?php if (!empty($cert['certificate_path'])): ?>
                <img src="<?= Helpers::e(Helpers::asset($cert['certificate_path'])) ?>" alt="" class="row-thumb">
              <?php endif; ?>
              <div>
                <strong><?= Helpers::e($cert['title']) ?></strong>
                <span class="muted-small"><?= Helpers::e($cert['issuing_organization']) ?></span>
              </div>
            </div>
            <div class="item-row-actions">
              <a href="<?= Helpers::e(Helpers::url('/admin/certifications?edit=' . (int) $cert['id'])) ?>" class="btn btn-xs btn-outline">Edit</a>
              <form action="<?= Helpers::e(Helpers::url('/admin/certifications/delete')) ?>" method="POST" onsubmit="return confirm('Delete this certification?');">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int) $cert['id'] ?>">
                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
