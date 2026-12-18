<?php
use App\Core\Csrf;
use App\Core\Helpers;

$editing = $editing ?? null;
$techValue = $editing ? implode(', ', $editing['technologies'] ?? []) : '';
?>
<div class="admin-grid two-col-asym">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2><?= $editing ? 'Edit Project: ' . Helpers::e($editing['title']) : 'Add New Project' ?></h2>
        <p class="panel-sub">Upload thumbnail, add multiple gallery screenshots, tags, and external URLs.</p>
      </div>
      <?php if ($editing): ?>
        <a href="<?= Helpers::e(Helpers::url('/admin/projects')) ?>" class="btn btn-sm btn-outline">+ New Project</a>
      <?php endif; ?>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/projects/save')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
      <?= Csrf::field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">

      <div class="form-grid-2">
        <div class="form-group">
          <label for="title">Project Title *</label>
          <input type="text" id="title" name="title" required maxlength="160" value="<?= Helpers::e($editing['title'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="category">Category *</label>
          <input type="text" id="category" name="category" required maxlength="80" placeholder="AI & Audio DSP / Full-Stack" value="<?= Helpers::e($editing['category'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="slug">URL Slug (auto-generated if blank)</label>
          <input type="text" id="slug" name="slug" maxlength="180" value="<?= Helpers::e($editing['slug'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="display_order">Display Order</label>
          <input type="number" id="display_order" name="display_order" min="0" max="9999" value="<?= (int) ($editing['display_order'] ?? (count($projects) + 1)) ?>">
        </div>
      </div>

      <div class="form-group">
        <label for="short_description">Short Summary *</label>
        <textarea id="short_description" name="short_description" rows="2" required maxlength="320"><?= Helpers::e($editing['short_description'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label for="full_description">Detailed Case Study Description</label>
        <textarea id="full_description" name="full_description" rows="5" maxlength="10000"><?= Helpers::e($editing['full_description'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label for="technologies">Technology Stack (comma-separated)</label>
        <input type="text" id="technologies" name="technologies" placeholder="Python, PHP 8.2, MySQL, GSAP" value="<?= Helpers::e($techValue) ?>">
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="github_url">GitHub Repository URL</label>
          <input type="url" id="github_url" name="github_url" maxlength="255" placeholder="https://github.com/..." value="<?= Helpers::e($editing['github_url'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="live_url">Live Demo URL</label>
          <input type="url" id="live_url" name="live_url" maxlength="255" placeholder="https://..." value="<?= Helpers::e($editing['live_url'] ?? '') ?>">
        </div>
      </div>

      <div class="checkbox-row">
        <label class="checkbox-inline">
          <input type="checkbox" name="is_featured" value="1" <?= (int) ($editing['is_featured'] ?? 0) === 1 ? 'checked' : '' ?>>
          <span>Featured Project</span>
        </label>

        <label class="checkbox-inline">
          <input type="checkbox" name="is_visible" value="1" <?= (int) ($editing['is_visible'] ?? 1) === 1 ? 'checked' : '' ?>>
          <span>Published (Visible)</span>
        </label>
      </div>

      <?php
        $inputName = 'thumbnail';
        $label = 'Project Thumbnail Image';
        $currentPath = $editing['thumbnail_path'] ?? null;
        $removeName = 'remove_thumbnail';
        require __DIR__ . '/../components/media-picker.php';
      ?>

      <div class="form-group">
        <label for="gallery">Add Project Screenshots (Multiple allowed)</label>
        <input type="file" id="gallery" name="gallery[]" multiple accept="image/png,image/jpeg,image/webp,image/gif" class="file-input">
        <input type="text" name="gallery_caption" maxlength="255" placeholder="Optional caption for newly uploaded screenshots" class="mt-8">
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editing ? 'Update Project' : 'Create Project' ?></button>
      </div>
    </form>

    <?php if ($editing && !empty($editing['images'])): ?>
      <div class="gallery-manager">
        <h3>Uploaded Screenshots</h3>
        <div class="admin-gallery-grid">
          <?php foreach ($editing['images'] as $img): ?>
            <div class="admin-gallery-item">
              <img src="<?= Helpers::e(Helpers::asset($img['file_path'])) ?>" alt="<?= Helpers::e($img['caption'] ?: 'Screenshot') ?>">
              <form action="<?= Helpers::e(Helpers::url('/admin/projects/delete-image')) ?>" method="POST">
                <?= Csrf::field() ?>
                <input type="hidden" name="image_id" value="<?= (int) $img['id'] ?>">
                <input type="hidden" name="project_id" value="<?= (int) $editing['id'] ?>">
                <button type="submit" class="btn btn-xs btn-danger">Remove</button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>All Projects (<?= count($projects) ?>)</h2>
        <p class="panel-sub">Use Up/Down buttons to reorder projects on the public site.</p>
      </div>
    </div>

    <?php if (empty($projects)): ?>
      <div class="admin-empty">
        <i data-lucide="folder-git-2" class="icon-md"></i>
        <p>No projects created yet.</p>
      </div>
    <?php else: ?>
      <div class="sortable-list" id="projects-sort-list" data-reorder-url="<?= Helpers::e(Helpers::url('/admin/projects/reorder')) ?>">
        <?php foreach ($projects as $proj): ?>
          <div class="item-row" data-id="<?= (int) $proj['id'] ?>">
            <div class="item-row-main">
              <?php if (!empty($proj['thumbnail_path'])): ?>
                <img src="<?= Helpers::e(Helpers::asset($proj['thumbnail_path'])) ?>" alt="" class="row-thumb">
              <?php endif; ?>
              <div>
                <strong><?= Helpers::e($proj['title']) ?></strong>
                <span class="muted-small">
                  <?= Helpers::e($proj['category']) ?>
                  <?= (int) $proj['is_featured'] === 1 ? '&middot; Featured' : '' ?>
                  <?= (int) $proj['is_visible'] === 1 ? '' : '&middot; Hidden' ?>
                </span>
              </div>
            </div>

            <div class="item-row-actions">
              <button type="button" class="icon-btn-sm js-move-up" title="Move up" aria-label="Move up"><i data-lucide="arrow-up" class="icon-xs"></i></button>
              <button type="button" class="icon-btn-sm js-move-down" title="Move down" aria-label="Move down"><i data-lucide="arrow-down" class="icon-xs"></i></button>
              <label class="switch" title="Publish/Unpublish">
                <input
                  type="checkbox"
                  class="js-project-toggle"
                  data-id="<?= (int) $proj['id'] ?>"
                  data-field="is_visible"
                  data-url="<?= Helpers::e(Helpers::url('/admin/projects/toggle')) ?>"
                  <?= (int) $proj['is_visible'] === 1 ? 'checked' : '' ?>
                >
                <span class="slider"></span>
              </label>
              <a href="<?= Helpers::e(Helpers::url('/admin/projects?edit=' . (int) $proj['id'])) ?>" class="btn btn-xs btn-outline">Edit</a>
              <form action="<?= Helpers::e(Helpers::url('/admin/projects/delete')) ?>" method="POST" onsubmit="return confirm('Delete this project and its uploaded images?');">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" value="<?= (int) $proj['id'] ?>">
                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</div>
