<?php
use App\Core\Csrf;
use App\Core\Helpers;

$roles = Helpers::decodeJsonArray($profile['animated_titles'] ?? '', []);
$bgType = (string) ($siteSettings['hero_bg_type'] ?? 'artwork');
?>
<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Hero Section &amp; Background Media</h2>
      <p class="panel-sub">Customize oversized Hero display typography, animated roles, buttons, and background image/video.</p>
    </div>
  </div>

  <form action="<?= Helpers::e(Helpers::url('/admin/hero')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
    <?= Csrf::field() ?>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="hero_display_name">Hero Display Headline *</label>
        <input type="text" id="hero_display_name" name="hero_display_name" required maxlength="100" value="<?= Helpers::e($profile['hero_display_name'] ?? 'FALGUN BAIS') ?>">
      </div>

      <div class="form-group">
        <label for="availability_text">Availability Badge Text</label>
        <input type="text" id="availability_text" name="availability_text" maxlength="120" value="<?= Helpers::e($profile['availability_text']) ?>">
      </div>
    </div>

    <div class="form-group">
      <label for="tagline">Primary Tagline</label>
      <input type="text" id="tagline" name="tagline" maxlength="255" value="<?= Helpers::e($profile['tagline']) ?>">
    </div>

    <div class="form-group">
      <label for="animated_titles">Animated Professional Titles (one per line)</label>
      <textarea id="animated_titles" name="animated_titles" rows="4"><?= Helpers::e(implode("\n", $roles)) ?></textarea>
    </div>

    <div class="form-group">
      <label for="hero_intro">Personal Introduction</label>
      <textarea id="hero_intro" name="hero_intro" rows="3" maxlength="2000"><?= Helpers::e($profile['hero_intro']) ?></textarea>
    </div>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="hero_cta_primary_text">Primary Button Label</label>
        <input type="text" id="hero_cta_primary_text" name="hero_cta_primary_text" maxlength="80" value="<?= Helpers::e($profile['hero_cta_primary_text'] ?: 'Explore Portfolio') ?>">
      </div>

      <div class="form-group">
        <label for="hero_cta_secondary_text">Secondary Button Label</label>
        <input type="text" id="hero_cta_secondary_text" name="hero_cta_secondary_text" maxlength="80" value="<?= Helpers::e($profile['hero_cta_secondary_text'] ?: 'Download Resume') ?>">
      </div>
    </div>

    <h3 class="sub-section-title">Hero Landscape / Custom Media</h3>
    <div class="form-grid-2">
      <div class="form-group">
        <label for="hero_bg_type">Background Source Mode</label>
        <select id="hero_bg_type" name="hero_bg_type">
          <option value="artwork" <?= $bgType === 'artwork' ? 'selected' : '' ?>>Vice Sunset Parallax Skyline (Default Vector)</option>
          <option value="image" <?= $bgType === 'image' ? 'selected' : '' ?>>Custom Uploaded Image</option>
          <option value="video" <?= $bgType === 'video' ? 'selected' : '' ?>>Custom Uploaded Video (MP4 / WebM)</option>
        </select>
      </div>

      <div class="form-group">
        <label for="hero_overlay_opacity">Scrim Darkness Overlay (0–90%)</label>
        <input type="number" id="hero_overlay_opacity" name="hero_overlay_opacity" min="0" max="90" value="<?= (int) ($siteSettings['hero_overlay_opacity'] ?? 45) ?>">
      </div>
    </div>

    <div class="form-group">
      <label for="hero_bg_file">Upload Custom Hero Image (JPG/PNG/WebP) or Video (MP4/WebM)</label>
      <input type="file" id="hero_bg_file" name="hero_bg_file" accept="image/png,image/jpeg,image/webp,video/mp4,video/webm" class="file-input">
      <?php if (!empty($siteSettings['hero_bg_path'])): ?>
        <div class="mt-8">
          <span class="muted-small">Active file: <?= Helpers::e($siteSettings['hero_bg_path']) ?></span>
          <label class="checkbox-inline danger-text mt-8">
            <input type="checkbox" name="remove_hero_bg" value="1">
            <span>Remove custom background &amp; revert to Vice Sunset Skyline</span>
          </label>
        </div>
      <?php endif; ?>
    </div>

    <label class="checkbox-inline">
      <input type="checkbox" name="is_available" value="1" <?= (int) ($profile['is_available'] ?? 1) === 1 ? 'checked' : '' ?>>
      <span>Show active availability pulse</span>
    </label>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save Hero &amp; Background</button>
    </div>
  </form>
</section>
