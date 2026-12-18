<?php
use App\Core\Helpers;

/**
 * Reusable image upload + live preview + remove checkbox component.
 * Expects: $inputName, $label, $currentPath (nullable), $removeName (nullable), $accept (optional)
 */
$previewId = 'preview-' . preg_replace('/[^a-z0-9_-]/i', '', $inputName);
$hasCurrent = !empty($currentPath);
?>
<div class="media-picker">
  <label class="field-label" for="<?= Helpers::e($inputName) ?>"><?= Helpers::e($label) ?></label>
  <div class="media-preview-box <?= $hasCurrent ? 'has-image' : '' ?>" id="<?= Helpers::e($previewId) ?>-box">
    <img
      src="<?= $hasCurrent ? Helpers::e(Helpers::asset($currentPath)) : '' ?>"
      alt="Preview"
      id="<?= Helpers::e($previewId) ?>"
      class="media-preview-img"
      <?= $hasCurrent ? '' : 'hidden' ?>
    >
    <span class="media-empty-hint" <?= $hasCurrent ? 'hidden' : '' ?>>No image selected</span>
  </div>
  <div class="media-picker-controls">
    <input
      type="file"
      id="<?= Helpers::e($inputName) ?>"
      name="<?= Helpers::e($inputName) ?>"
      accept="<?= Helpers::e($accept ?? 'image/png,image/jpeg,image/webp,image/gif') ?>"
      class="file-input"
      data-preview-target="<?= Helpers::e($previewId) ?>"
    >
    <?php if ($hasCurrent && !empty($removeName)): ?>
      <label class="checkbox-inline danger-text">
        <input type="checkbox" name="<?= Helpers::e($removeName) ?>" value="1">
        <span>Remove current image</span>
      </label>
    <?php endif; ?>
  </div>
</div>
