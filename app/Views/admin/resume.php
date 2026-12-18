<?php
use App\Core\Csrf;
use App\Core\Helpers;
?>
<div class="admin-grid two-col">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Upload or Replace Resume PDF</h2>
        <p class="panel-sub">Validates strict PDF signature (%PDF-) and stores with a randomized filename.</p>
      </div>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/resume/upload')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
      <?= Csrf::field() ?>
      <div class="form-group">
        <label for="resume_pdf">Select Resume PDF (Max 10 MB)</label>
        <input type="file" id="resume_pdf" name="resume_pdf" accept="application/pdf,.pdf" required class="file-input">
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Upload &amp; Publish Resume</button>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Active Published Resume</h2>
        <p class="panel-sub">Linked automatically to the Hero and Navbar Resume buttons.</p>
      </div>
    </div>

    <?php if (!empty($profile['resume_path'])): ?>
      <div class="subpanel">
        <div class="resume-status-row">
          <div>
            <strong><?= Helpers::e($profile['resume_original_name'] ?: 'Resume.pdf') ?></strong>
            <span class="muted-small">
              <?= Helpers::formatBytes((int) ($profile['resume_file_size'] ?? 0)) ?>
              <?php if (!empty($profile['resume_uploaded_at'])): ?>
                &middot; Uploaded <?= Helpers::e(date('M j, Y', strtotime((string) $profile['resume_uploaded_at']))) ?>
              <?php endif; ?>
            </span>
          </div>
          <div class="item-row-actions">
            <a href="<?= Helpers::e(Helpers::url('/resume')) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline">Preview PDF</a>
            <form action="<?= Helpers::e(Helpers::url('/admin/resume/delete')) ?>" method="POST" onsubmit="return confirm('Remove active resume from public site?');">
              <?= Csrf::field() ?>
              <button type="submit" class="btn btn-sm btn-danger">Remove</button>
            </form>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="admin-empty">
        <i data-lucide="file-x" class="icon-md"></i>
        <p>No active resume uploaded yet. Resume buttons remain hidden until a PDF is published.</p>
      </div>
    <?php endif; ?>
  </section>
</div>
