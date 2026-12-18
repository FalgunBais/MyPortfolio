<?php
use App\Core\Csrf;
use App\Core\Helpers;
?>
<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Personal Information</h2>
      <p class="panel-sub">Core identity fields shown across Hero, About, Contact, and Footer.</p>
    </div>
  </div>

  <form action="<?= Helpers::e(Helpers::url('/admin/profile')) ?>" method="POST" enctype="multipart/form-data" class="stack-form">
    <?= Csrf::field() ?>

    <div class="form-grid-2">
      <div class="form-group">
        <label for="full_name">Full Name *</label>
        <input type="text" id="full_name" name="full_name" required maxlength="150" value="<?= Helpers::e($profile['full_name']) ?>">
      </div>

      <div class="form-group">
        <label for="hero_display_name">Hero Display Title</label>
        <input type="text" id="hero_display_name" name="hero_display_name" maxlength="100" value="<?= Helpers::e($profile['hero_display_name'] ?? 'FALGUN BAIS') ?>">
      </div>

      <div class="form-group">
        <label for="professional_title">Professional Title *</label>
        <input type="text" id="professional_title" name="professional_title" required maxlength="200" value="<?= Helpers::e($profile['professional_title']) ?>">
      </div>

      <div class="form-group">
        <label for="university">University</label>
        <input type="text" id="university" name="university" maxlength="180" value="<?= Helpers::e($profile['university']) ?>">
      </div>

      <div class="form-group">
        <label for="graduation_year">Graduation Year</label>
        <input type="number" id="graduation_year" name="graduation_year" min="1980" max="2050" value="<?= Helpers::e($profile['graduation_year']) ?>">
      </div>

      <div class="form-group">
        <label for="email">Public Contact Email</label>
        <input type="email" id="email" name="email" maxlength="160" value="<?= Helpers::e($profile['email']) ?>" placeholder="Leave empty if you prefer form-only contact">
      </div>

      <div class="form-group">
        <label for="phone">Phone (optional)</label>
        <input type="text" id="phone" name="phone" maxlength="40" value="<?= Helpers::e($profile['phone']) ?>">
      </div>

      <div class="form-group">
        <label for="location">Location</label>
        <input type="text" id="location" name="location" maxlength="120" value="<?= Helpers::e($profile['location']) ?>">
      </div>

      <div class="form-group">
        <label for="availability_text">Availability Status Text</label>
        <input type="text" id="availability_text" name="availability_text" maxlength="120" value="<?= Helpers::e($profile['availability_text']) ?>">
      </div>
    </div>

    <label class="checkbox-inline">
      <input type="checkbox" name="is_available" value="1" <?= (int) ($profile['is_available'] ?? 1) === 1 ? 'checked' : '' ?>>
      <span>Show active green availability indicator</span>
    </label>

    <?php
      $inputName = 'avatar_image';
      $label = 'Profile Photograph (JPG, PNG, WebP, GIF)';
      $currentPath = $profile['avatar_path'] ?? null;
      $removeName = 'remove_avatar';
      require __DIR__ . '/../components/media-picker.php';
    ?>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Save Personal Information</button>
    </div>
  </form>
</section>
