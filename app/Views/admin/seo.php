<?php
use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
  <div class="panel-header">
    <div>
      <h2>SEO &amp; Open Graph Settings</h2>
      <p class="panel-sub">Configure dynamic meta tags, social preview cards, canonical URL, and search indexing.</p>
    </div>
    <div class="item-row-actions">
      <a href="<?= Helpers::e(Helpers::url('/sitemap.xml')) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline">View sitemap.xml</a>
      <a href="<?= Helpers::e(Helpers::url('/robots.txt')) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline">View robots.txt</a>
    </div>
  </div>

  <form action="<?= Helpers::e(Helpers::url('/admin/seo')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
    <?= Csrf::field() ?>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="meta_title">Meta Title *</label>
        <input type="text" id="meta_title" name="meta_title" required maxlength="160" value="<?= Helpers::e($seo['meta_title']) ?>">
      </div>

      <div class="form-group">
        <label for="canonical_base_url">Canonical Base URL</label>
        <input type="url" id="canonical_base_url" name="canonical_base_url" maxlength="255" placeholder="https://falgunbais.dev" value="<?= Helpers::e($seo['canonical_base_url']) ?>">
      </div>
    </div>

    <div class="form-group">
      <label for="meta_description">Meta Description *</label>
      <textarea id="meta_description" name="meta_description" rows="3" required maxlength="320"><?= Helpers::e($seo['meta_description']) ?></textarea>
    </div>

    <div class="form-group">
      <label for="meta_keywords">Meta Keywords (comma-separated)</label>
      <input type="text" id="meta_keywords" name="meta_keywords" maxlength="320" value="<?= Helpers::e($seo['meta_keywords']) ?>">
    </div>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="og_title">Open Graph Title</label>
        <input type="text" id="og_title" name="og_title" maxlength="160" value="<?= Helpers::e($seo['og_title']) ?>">
      </div>

      <div class="form-group">
        <label for="twitter_handle">Twitter / X Handle (optional)</label>
        <input type="text" id="twitter_handle" name="twitter_handle" maxlength="60" placeholder="@username" value="<?= Helpers::e($seo['twitter_handle']) ?>">
      </div>
    </div>

    <div class="form-group">
      <label for="og_description">Open Graph Description</label>
      <textarea id="og_description" name="og_description" rows="2" maxlength="320"><?= Helpers::e($seo['og_description']) ?></textarea>
    </div>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="twitter_card">Twitter Card Type</label>
        <select id="twitter_card" name="twitter_card">
          <option value="summary_large_image" <?= ($seo['twitter_card'] ?? '') === 'summary_large_image' ? 'selected' : '' ?>>Summary Large Image</option>
          <option value="summary" <?= ($seo['twitter_card'] ?? '') === 'summary' ? 'selected' : '' ?>>Summary</option>
        </select>
      </div>

      <div class="form-group">
        <label for="google_verification">Google Search Console Verification Token</label>
        <input type="text" id="google_verification" name="google_verification" maxlength="120" value="<?= Helpers::e($seo['google_verification']) ?>">
      </div>
    </div>

    <label class="checkbox-inline">
      <input type="checkbox" name="robots_index" value="1" <?= (int) ($seo['robots_index'] ?? 1) === 1 ? 'checked' : '' ?>>
      <span>Allow search engines to index public portfolio (<code>index, follow</code>)</span>
    </label>

    <?php
      $inputName = 'og_image';
      $label = 'Open Graph Social Preview Image (1200x630 recommended)';
      $currentPath = $seo['og_image_path'] ?? null;
      $removeName = 'remove_og_image';
      require __DIR__ . '/../components/media-picker.php';
    ?>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save SEO Settings</button>
    </div>
  </form>
</section>
