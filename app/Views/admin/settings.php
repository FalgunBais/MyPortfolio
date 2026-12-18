<?php
use App\Core\Csrf;
use App\Core\Helpers;

$navLabels = Helpers::decodeJsonArray($siteSettings['nav_labels'] ?? '', []);
$displayFonts = ['Anton', 'Bebas Neue', 'Oswald', 'Syne'];
$bodyFonts = ['Space Grotesk', 'Plus Jakarta Sans', 'Inter', 'DM Sans'];
$monoFonts = ['JetBrains Mono', 'Space Mono', 'IBM Plex Mono'];
?>
<form action="<?= Helpers::e(Helpers::url('/admin/settings')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
  <?= Csrf::field() ?>

  <div class="admin-grid two-col">
    <!-- Color Palette -->
    <section class="panel">
      <div class="panel-header">
        <div>
          <h2>Color Palette</h2>
          <p class="panel-sub">Customize every theme color dynamically without editing CSS.</p>
        </div>
        <button type="button" id="reset-vice-palette" class="btn btn-xs btn-outline">Reset Vice City Palette</button>
      </div>

      <div class="form-grid-4">
        <?php
          $colors = [
              ['bg_primary', 'Deep Black', $siteSettings['bg_primary'] ?? '#08080c'],
              ['bg_secondary', 'Midnight Purple', $siteSettings['bg_secondary'] ?? '#100b20'],
              ['accent_color', 'Sunset Pink', $siteSettings['accent_color'] ?? '#ff497d'],
              ['accent_secondary', 'Neon Cyan', $siteSettings['accent_secondary'] ?? '#38e8ff'],
              ['accent_tertiary', 'Tropical Orange', $siteSettings['accent_tertiary'] ?? '#ff985c'],
              ['accent_lavender', 'Lavender', $siteSettings['accent_lavender'] ?? '#a78bfa'],
              ['text_primary', 'Off-White Text', $siteSettings['text_primary'] ?? '#fff1e6'],
          ];
          foreach ($colors as [$cid, $clabel, $cval]):
        ?>
          <div class="form-group">
            <label for="<?= $cid ?>"><?= Helpers::e($clabel) ?></label>
            <div class="color-picker-row">
              <input type="color" id="<?= $cid ?>" name="<?= $cid ?>" value="<?= Helpers::e($cval) ?>" class="js-color-input">
              <span class="mono-tag" id="<?= $cid ?>_val"><?= Helpers::e($cval) ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <h3 class="sub-section-title">Typography</h3>
      <div class="form-grid-3">
        <div class="form-group">
          <label for="font_display">Display Heading Font</label>
          <select id="font_display" name="font_display">
            <?php foreach ($displayFonts as $f): ?>
              <option value="<?= Helpers::e($f) ?>" <?= ($siteSettings['font_display'] ?? 'Anton') === $f ? 'selected' : '' ?>><?= Helpers::e($f) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="font_body">Body Font</label>
          <select id="font_body" name="font_body">
            <?php foreach ($bodyFonts as $f): ?>
              <option value="<?= Helpers::e($f) ?>" <?= ($siteSettings['font_body'] ?? 'Space Grotesk') === $f ? 'selected' : '' ?>><?= Helpers::e($f) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="font_mono">Monospace Font</label>
          <select id="font_mono" name="font_mono">
            <?php foreach ($monoFonts as $f): ?>
              <option value="<?= Helpers::e($f) ?>" <?= ($siteSettings['font_mono'] ?? 'JetBrains Mono') === $f ? 'selected' : '' ?>><?= Helpers::e($f) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </section>

    <!-- Animation, Theme Effects & Audio -->
    <section class="panel">
      <div class="panel-header">
        <div>
          <h2>Animations, Effects &amp; Ambient Sound</h2>
          <p class="panel-sub">Control GSAP motion, parallax, film grain, neon glow, and background audio.</p>
        </div>
      </div>

      <div class="checkbox-row">
        <label class="checkbox-inline">
          <input type="checkbox" name="enable_preloader" value="1" <?= (int) ($siteSettings['enable_preloader'] ?? 1) === 1 ? 'checked' : '' ?>>
          <span>Cinematic Loading Screen</span>
        </label>
        <label class="checkbox-inline">
          <input type="checkbox" name="enable_animations" value="1" <?= (int) ($siteSettings['enable_animations'] ?? 1) === 1 ? 'checked' : '' ?>>
          <span>GSAP ScrollTrigger Animations</span>
        </label>
        <label class="checkbox-inline">
          <input type="checkbox" name="enable_parallax" value="1" <?= (int) ($siteSettings['enable_parallax'] ?? 1) === 1 ? 'checked' : '' ?>>
          <span>Multi-Layer Hero Parallax</span>
        </label>
        <label class="checkbox-inline">
          <input type="checkbox" name="enable_film_grain" value="1" <?= (int) ($siteSettings['enable_film_grain'] ?? 1) === 1 ? 'checked' : '' ?>>
          <span>Subtle Film Grain</span>
        </label>
        <label class="checkbox-inline">
          <input type="checkbox" name="enable_neon_glow" value="1" <?= (int) ($siteSettings['enable_neon_glow'] ?? 1) === 1 ? 'checked' : '' ?>>
          <span>Neon Hover Glows</span>
        </label>
        <label class="checkbox-inline">
          <input type="checkbox" name="allow_theme_toggle" value="1" <?= (int) ($siteSettings['allow_theme_toggle'] ?? 0) === 1 ? 'checked' : '' ?>>
          <span>Show Visitor Light/Dark Toggle</span>
        </label>
      </div>

      <div class="form-grid-2 mt-16">
        <div class="form-group">
          <label for="default_theme">Default Theme Mode</label>
          <select id="default_theme" name="default_theme">
            <option value="dark" <?= ($siteSettings['default_theme'] ?? 'dark') === 'dark' ? 'selected' : '' ?>>Vice Dark (Recommended)</option>
            <option value="light" <?= ($siteSettings['default_theme'] ?? 'dark') === 'light' ? 'selected' : '' ?>>Light Mode</option>
          </select>
        </div>

        <div class="form-group">
          <label for="hero_overlay_opacity">Hero Scrim Opacity (0–90%)</label>
          <input type="number" id="hero_overlay_opacity" name="hero_overlay_opacity" min="0" max="90" value="<?= (int) ($siteSettings['hero_overlay_opacity'] ?? 45) ?>">
        </div>
      </div>

      <h3 class="sub-section-title">Background Music / Ambient Radio (Muted by Default)</h3>
      <label class="checkbox-inline">
        <input type="checkbox" name="enable_ambient_sound" value="1" <?= (int) ($siteSettings['enable_ambient_sound'] ?? 1) === 1 ? 'checked' : '' ?>>
        <span>Show Ambient Sound Toggle in Floating Nav</span>
      </label>

      <div class="form-grid-2 mt-8">
        <div class="form-group">
          <label for="ambient_sound_label">Station Label</label>
          <input type="text" id="ambient_sound_label" name="ambient_sound_label" maxlength="80" value="<?= Helpers::e($siteSettings['ambient_sound_label'] ?? 'VICE NIGHTS FM') ?>">
        </div>

        <div class="form-group">
          <label for="ambient_sound_volume">Default Volume (5–100%)</label>
          <input type="number" id="ambient_sound_volume" name="ambient_sound_volume" min="5" max="100" value="<?= (int) ($siteSettings['ambient_sound_volume'] ?? 35) ?>">
        </div>
      </div>

      <div class="form-group">
        <label for="ambient_audio_file">Upload Custom Audio Track (MP3, OGG, WAV — uses built-in synth pad if empty)</label>
        <input type="file" id="ambient_audio_file" name="ambient_audio_file" accept="audio/mpeg,audio/ogg,audio/wav,.mp3,.ogg,.wav" class="file-input">
        <?php if (!empty($siteSettings['ambient_audio_path'])): ?>
          <span class="muted-small">Active track: <?= Helpers::e($siteSettings['ambient_audio_name'] ?: $siteSettings['ambient_audio_path']) ?></span>
          <label class="checkbox-inline danger-text">
            <input type="checkbox" name="remove_ambient_audio" value="1">
            <span>Remove uploaded audio (use built-in ambient synth)</span>
          </label>
        <?php endif; ?>
      </div>
    </section>
  </div>

  <!-- Branding, Backgrounds & Footer -->
  <div class="admin-grid two-col">
    <section class="panel">
      <div class="panel-header">
        <div>
          <h2>Website Branding &amp; Artwork</h2>
          <p class="panel-sub">Logo, favicon, hero background media, and nighttime contact backdrop.</p>
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="site_name">Site Name</label>
          <input type="text" id="site_name" name="site_name" maxlength="120" value="<?= Helpers::e($siteSettings['site_name']) ?>">
        </div>
        <div class="form-group">
          <label for="logo_text">Floating Nav Monogram</label>
          <input type="text" id="logo_text" name="logo_text" maxlength="60" value="<?= Helpers::e($siteSettings['logo_text']) ?>">
        </div>
      </div>

      <div class="form-grid-2 mt-8">
        <?php
          $inputName = 'site_logo';
          $label = 'Custom Site Logo Image';
          $currentPath = $siteSettings['logo_path'] ?? null;
          $removeName = 'remove_logo';
          require __DIR__ . '/../components/media-picker.php';
        ?>

        <?php
          $inputName = 'site_favicon';
          $label = 'Site Favicon (PNG, ICO, WebP)';
          $currentPath = $siteSettings['favicon_path'] ?? null;
          $removeName = 'remove_favicon';
          $accept = 'image/png,image/jpeg,image/webp,image/x-icon,.ico';
          require __DIR__ . '/../components/media-picker.php';
        ?>
      </div>

      <div class="form-grid-2 mt-16">
        <div class="form-group">
          <label for="hero_bg_type">Hero Background Type</label>
          <select id="hero_bg_type" name="hero_bg_type">
            <option value="artwork" <?= ($siteSettings['hero_bg_type'] ?? 'artwork') === 'artwork' ? 'selected' : '' ?>>Vice Sunset Parallax Skyline</option>
            <option value="image" <?= ($siteSettings['hero_bg_type'] ?? 'artwork') === 'image' ? 'selected' : '' ?>>Custom Image</option>
            <option value="video" <?= ($siteSettings['hero_bg_type'] ?? 'artwork') === 'video' ? 'selected' : '' ?>>Custom Video</option>
          </select>
          <input type="file" name="hero_bg_file" accept="image/png,image/jpeg,image/webp,video/mp4,video/webm" class="file-input mt-8">
          <?php if (!empty($siteSettings['hero_bg_path'])): ?>
            <label class="checkbox-inline danger-text">
              <input type="checkbox" name="remove_hero_bg" value="1">
              <span>Remove hero media</span>
            </label>
          <?php endif; ?>
        </div>

        <?php
          $inputName = 'contact_bg_file';
          $label = 'Contact Nighttime City Backdrop';
          $currentPath = $siteSettings['contact_bg_path'] ?? null;
          $removeName = 'remove_contact_bg';
          $accept = 'image/png,image/jpeg,image/webp';
          require __DIR__ . '/../components/media-picker.php';
        ?>
      </div>
    </section>

    <section class="panel">
      <div class="panel-header">
        <div>
          <h2>Footer &amp; Floating Nav Labels</h2>
          <p class="panel-sub">Customize floating navbar labels and footer copyright.</p>
        </div>
      </div>

      <div class="form-group">
        <label for="footer_copyright">Footer Copyright Text</label>
        <input type="text" id="footer_copyright" name="footer_copyright" maxlength="255" value="<?= Helpers::e($siteSettings['footer_copyright']) ?>">
      </div>

      <div class="form-group">
        <label for="footer_subtext">Footer Subtext</label>
        <input type="text" id="footer_subtext" name="footer_subtext" maxlength="255" value="<?= Helpers::e($siteSettings['footer_subtext']) ?>">
      </div>

      <h3 class="sub-section-title">Floating Navigation Labels</h3>
      <div class="form-grid-2">
        <?php foreach ($sections as $sec): ?>
          <?php if ((int) ($sec['show_in_nav'] ?? 1) !== 1) continue; ?>
          <div class="form-group">
            <label for="nav_<?= Helpers::e($sec['section_key']) ?>"><?= Helpers::e(ucfirst((string) $sec['section_key'])) ?></label>
            <input
              type="text"
              id="nav_<?= Helpers::e($sec['section_key']) ?>"
              name="nav_labels[<?= Helpers::e($sec['section_key']) ?>]"
              maxlength="60"
              value="<?= Helpers::e($navLabels[$sec['section_key']] ?? $sec['nav_label']) ?>"
            >
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>

  <!-- Sections Matrix -->
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Section Titles, Nav Visibility &amp; Display Order</h2>
        <p class="panel-sub">Reorder sections or toggle visibility across the public portfolio.</p>
      </div>
    </div>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Key</th>
            <th>Section Title</th>
            <th>Subtitle</th>
            <th>Nav Label</th>
            <th>Order</th>
            <th>In Nav</th>
            <th>Enabled</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($sections as $sec): ?>
            <?php $sid = (int) $sec['id']; ?>
            <tr>
              <td><code>#<?= Helpers::e($sec['section_key']) ?></code></td>
              <td><input type="text" name="sections[<?= $sid ?>][title]" value="<?= Helpers::e($sec['title']) ?>" maxlength="120"></td>
              <td><input type="text" name="sections[<?= $sid ?>][subtitle]" value="<?= Helpers::e($sec['subtitle']) ?>" maxlength="255"></td>
              <td><input type="text" name="sections[<?= $sid ?>][nav_label]" value="<?= Helpers::e($sec['nav_label']) ?>" maxlength="60"></td>
              <td><input type="number" name="sections[<?= $sid ?>][display_order]" value="<?= (int) $sec['display_order'] ?>" min="0" max="99" class="input-xs"></td>
              <td><input type="checkbox" name="sections[<?= $sid ?>][show_in_nav]" value="1" <?= (int) ($sec['show_in_nav'] ?? 1) === 1 ? 'checked' : '' ?>></td>
              <td><input type="checkbox" name="sections[<?= $sid ?>][is_enabled]" value="1" <?= (int) $sec['is_enabled'] === 1 ? 'checked' : '' ?>></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save All Control Center Settings</button>
    </div>
  </section>
</form>
