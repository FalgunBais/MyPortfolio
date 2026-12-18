<?php
use App\Core\Helpers;

if (!empty($flashes)):
?>
<div class="flash-stack" role="status" aria-live="polite">
  <?php foreach ($flashes as $flash): ?>
    <?php $type = Helpers::e($flash['type'] ?? 'info'); ?>
    <div class="flash-alert flash-<?= $type ?>">
      <span><?= Helpers::e($flash['message'] ?? '') ?></span>
      <button type="button" class="flash-close" aria-label="Dismiss alert" onclick="this.parentElement.remove()">&times;</button>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
