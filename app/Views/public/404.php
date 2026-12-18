<?php
use App\Core\Helpers;
?>
<section class="error-section">
  <div class="container">
    <div class="vice-panel error-card">
      <span class="error-code">404</span>
      <h1>Signal Lost</h1>
      <p><?= Helpers::e($customMessage ?? 'The requested route could not be located.') ?></p>
      <div class="error-actions">
        <a href="<?= Helpers::e(Helpers::url('/')) ?>" class="btn btn-vice-primary" data-transition-link>
          <i data-lucide="home" class="icon-sm"></i>
          <span>Return to Horizon</span>
        </a>
        <a href="<?= Helpers::e(Helpers::url('/')) ?>#projects" class="btn btn-vice-secondary">
          <span>Explore Portfolio</span>
        </a>
      </div>
    </div>
  </div>
</section>
