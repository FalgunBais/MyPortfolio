<?php
use App\Core\Csrf;
use App\Core\Helpers;
?>
<div class="admin-grid two-col">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Add Skill Category</h2>
        <p class="panel-sub">Group skills by Languages, Frameworks, Databases, or Tools.</p>
      </div>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/skills/category/save')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>
      <div class="form-grid-2">
        <div class="form-group">
          <label for="cat_name">Category Name *</label>
          <input type="text" id="cat_name" name="name" required maxlength="100" placeholder="Backend & APIs">
        </div>
        <div class="form-group">
          <label for="cat_icon">Lucide Icon Name</label>
          <input type="text" id="cat_icon" name="icon" maxlength="60" value="layers" placeholder="code-2, database, cpu">
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="cat_desc">Short Description</label>
          <input type="text" id="cat_desc" name="description" maxlength="255">
        </div>
        <div class="form-group">
          <label for="cat_order">Display Order</label>
          <input type="number" id="cat_order" name="display_order" min="0" value="<?= count($allCategories) + 1 ?>">
        </div>
      </div>

      <label class="checkbox-inline">
        <input type="checkbox" name="is_visible" value="1" checked>
        <span>Visible on public portfolio</span>
      </label>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Add Category</button>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Add Technical Skill</h2>
        <p class="panel-sub">Specify proficiency percentage (0–100) and Lucide icon name.</p>
      </div>
    </div>

    <form action="<?= Helpers::e(Helpers::url('/admin/skills/save')) ?>" method="POST" class="stack-form">
      <?= Csrf::field() ?>
      <div class="form-grid-2">
        <div class="form-group">
          <label for="skill_cat">Category *</label>
          <select id="skill_cat" name="category_id" required>
            <?php foreach ($allCategories as $cat): ?>
              <option value="<?= (int) $cat['id'] ?>"><?= Helpers::e($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="skill_name">Skill Name *</label>
          <input type="text" id="skill_name" name="name" required maxlength="100" placeholder="TypeScript">
        </div>

        <div class="form-group">
          <label for="skill_icon">Lucide Icon</label>
          <input type="text" id="skill_icon" name="icon" maxlength="60" value="code-2">
        </div>

        <div class="form-group">
          <label for="skill_prof">Proficiency (0–100)</label>
          <input type="number" id="skill_prof" name="proficiency" min="0" max="100" value="85">
        </div>

        <div class="form-group">
          <label for="skill_order">Display Order</label>
          <input type="number" id="skill_order" name="display_order" min="0" value="1">
        </div>
      </div>

      <label class="checkbox-inline">
        <input type="checkbox" name="is_visible" value="1" checked>
        <span>Visible on public portfolio</span>
      </label>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary" <?= empty($allCategories) ? 'disabled' : '' ?>>Add Skill</button>
      </div>
    </form>
  </section>
</div>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Existing Categories &amp; Skills</h2>
      <p class="panel-sub">Inline edit any skill proficiency, visibility, or category details.</p>
    </div>
  </div>

  <?php if (empty($categories)): ?>
    <div class="admin-empty">
      <i data-lucide="cpu" class="icon-md"></i>
      <p>No skill categories found. Create one above.</p>
    </div>
  <?php else: ?>
    <div class="skills-admin-grid">
      <?php foreach ($categories as $cat): ?>
        <div class="subpanel">
          <form action="<?= Helpers::e(Helpers::url('/admin/skills/category/save')) ?>" method="POST" class="inline-cat-form">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
            <input type="text" name="name" value="<?= Helpers::e($cat['name']) ?>" required class="input-compact" aria-label="Category name">
            <input type="text" name="icon" value="<?= Helpers::e($cat['icon']) ?>" class="input-compact input-sm" title="Lucide icon" aria-label="Icon">
            <input type="number" name="display_order" value="<?= (int) $cat['display_order'] ?>" class="input-compact input-xs" title="Order" aria-label="Display order">
            <label class="checkbox-inline">
              <input type="checkbox" name="is_visible" value="1" <?= (int) $cat['is_visible'] === 1 ? 'checked' : '' ?>>
              <span>Show</span>
            </label>
            <input type="hidden" name="description" value="<?= Helpers::e($cat['description']) ?>">
            <button type="submit" class="btn btn-xs btn-outline">Save</button>
          </form>

          <form action="<?= Helpers::e(Helpers::url('/admin/skills/category/delete')) ?>" method="POST" class="inline-delete-right" onsubmit="return confirm('Delete category and all skills inside it?');">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
            <button type="submit" class="btn btn-xs btn-danger">Delete Category</button>
          </form>

          <div class="skill-edit-list">
            <?php if (empty($cat['skills'])): ?>
              <p class="muted-small">No skills in this category yet.</p>
            <?php else: ?>
              <?php foreach ($cat['skills'] as $sk): ?>
                <div class="skill-edit-row">
                  <form action="<?= Helpers::e(Helpers::url('/admin/skills/save')) ?>" method="POST" class="skill-edit-form">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $sk['id'] ?>">
                    <input type="hidden" name="category_id" value="<?= (int) $cat['id'] ?>">
                    <input type="text" name="name" value="<?= Helpers::e($sk['name']) ?>" required class="input-compact">
                    <input type="text" name="icon" value="<?= Helpers::e($sk['icon']) ?>" class="input-compact input-sm" title="Lucide icon">
                    <input type="number" name="proficiency" min="0" max="100" value="<?= (int) $sk['proficiency'] ?>" class="input-compact input-xs" title="Proficiency %">
                    <input type="number" name="display_order" min="0" value="<?= (int) $sk['display_order'] ?>" class="input-compact input-xs" title="Order">
                    <label class="checkbox-inline">
                      <input type="checkbox" name="is_visible" value="1" <?= (int) $sk['is_visible'] === 1 ? 'checked' : '' ?>>
                      <span>Show</span>
                    </label>
                    <button type="submit" class="btn btn-xs btn-outline">Save</button>
                  </form>
                  <form action="<?= Helpers::e(Helpers::url('/admin/skills/delete')) ?>" method="POST" onsubmit="return confirm('Delete this skill?');">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $sk['id'] ?>">
                    <button type="submit" class="btn btn-xs btn-danger">&times;</button>
                  </form>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
