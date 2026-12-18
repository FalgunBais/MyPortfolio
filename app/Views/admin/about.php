<?php
use App\Core\Csrf;
use App\Core\Helpers;

$interests = Helpers::decodeJsonArray($profile['about_interests'] ?? '', []);
$highlights = Helpers::decodeJsonArray($profile['about_highlights'] ?? '', []);
?>
<section class="panel">
  <div class="panel-header">
    <div>
      <h2>About Section</h2>
      <p class="panel-sub">Manage biography, secondary profile image, focus areas, highlights, and snapshot stats.</p>
    </div>
  </div>

  <form action="<?= Helpers::e(Helpers::url('/admin/about')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
    <?= Csrf::field() ?>

    <div class="form-group">
      <label for="about_heading">About Card Heading</label>
      <input type="text" id="about_heading" name="about_heading" maxlength="160" value="<?= Helpers::e($profile['about_heading']) ?>">
    </div>

    <div class="form-group">
      <label for="about_bio">Biography (separate paragraphs with blank lines)</label>
      <textarea id="about_bio" name="about_bio" rows="6" maxlength="5000"><?= Helpers::e($profile['about_bio']) ?></textarea>
    </div>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="about_interests">Professional Interests (one per line)</label>
        <textarea id="about_interests" name="about_interests" rows="5"><?= Helpers::e(implode("\n", $interests)) ?></textarea>
      </div>

      <div class="form-group">
        <label for="about_highlights">Key Highlights (one per line)</label>
        <textarea id="about_highlights" name="about_highlights" rows="5"><?= Helpers::e(implode("\n", $highlights)) ?></textarea>
      </div>
    </div>

    <h3 class="sub-section-title">Snapshot Statistics (3 Bento Metrics)</h3>
    <div class="form-grid-3">
      <div class="form-group">
        <label for="stat_one_value">Stat 1 Value</label>
        <input type="text" id="stat_one_value" name="stat_one_value" maxlength="40" value="<?= Helpers::e($profile['stat_one_value']) ?>">
      </div>
      <div class="form-group">
        <label for="stat_two_value">Stat 2 Value</label>
        <input type="text" id="stat_two_value" name="stat_two_value" maxlength="40" value="<?= Helpers::e($profile['stat_two_value']) ?>">
      </div>
      <div class="form-group">
        <label for="stat_three_value">Stat 3 Value</label>
        <input type="text" id="stat_three_value" name="stat_three_value" maxlength="40" value="<?= Helpers::e($profile['stat_three_value']) ?>">
      </div>

      <div class="form-group">
        <label for="stat_one_label">Stat 1 Label</label>
        <input type="text" id="stat_one_label" name="stat_one_label" maxlength="80" value="<?= Helpers::e($profile['stat_one_label']) ?>">
      </div>
      <div class="form-group">
        <label for="stat_two_label">Stat 2 Label</label>
        <input type="text" id="stat_two_label" name="stat_two_label" maxlength="80" value="<?= Helpers::e($profile['stat_two_label']) ?>">
      </div>
      <div class="form-group">
        <label for="stat_three_label">Stat 3 Label</label>
        <input type="text" id="stat_three_label" name="stat_three_label" maxlength="80" value="<?= Helpers::e($profile['stat_three_label']) ?>">
      </div>
    </div>

    <?php
      $inputName = 'about_image';
      $label = 'About Section Image (falls back to Profile Photo if empty)';
      $currentPath = $profile['about_image_path'] ?? null;
      $removeName = 'remove_about_image';
      require __DIR__ . '/../components/media-picker.php';
    ?>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save About Section</button>
    </div>
  </form>
</section>
