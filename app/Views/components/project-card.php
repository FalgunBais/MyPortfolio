<?php
use App\Core\Helpers;

/** @var array $project */
/** @var int $missionIndex */
$isFeatured = (int) ($project['is_featured'] ?? 0) === 1;
$thumbUrl = !empty($project['thumbnail_path'])
    ? Helpers::asset($project['thumbnail_path'])
    : Helpers::asset('uploads/projects/vocaflow-cover.svg');
$detailUrl = Helpers::url('/project/' . ($project['slug'] ?? ''));
$missionNum = str_pad((string) ($missionIndex ?? 1), 2, '0', STR_PAD_LEFT);
?>
<article class="vice-panel mission-card <?= $isFeatured ? 'mission-card--featured' : '' ?>" data-category="<?= Helpers::e($project['category'] ?? '') ?>">
  <a href="<?= Helpers::e($detailUrl) ?>" class="mission-thumb-wrap" data-transition-link>
    <img
      src="<?= Helpers::e($thumbUrl) ?>"
      alt="<?= Helpers::e($project['thumbnail_alt'] ?: ($project['title'] . ' artwork')) ?>"
      class="mission-thumb"
      loading="lazy"
      decoding="async"
    >
    <div class="mission-thumb-overlay"></div>
    <div class="mission-badges">
      <span class="mission-code">MISSION // <?= $missionNum ?></span>
      <span class="badge badge-cyan"><?= Helpers::e($project['category'] ?? 'Operation') ?></span>
      <?php if ($isFeatured): ?>
        <span class="badge badge-pink">Featured</span>
      <?php endif; ?>
    </div>
  </a>

  <div class="mission-body">
    <div class="mission-head">
      <h3 class="mission-title">
        <a href="<?= Helpers::e($detailUrl) ?>" data-transition-link><?= Helpers::e($project['title']) ?></a>
      </h3>
      <a href="<?= Helpers::e($detailUrl) ?>" class="mission-arrow" aria-label="Open <?= Helpers::e($project['title']) ?> briefing" data-transition-link>
        <i data-lucide="arrow-up-right" class="icon-sm"></i>
      </a>
    </div>

    <p class="mission-desc"><?= Helpers::e($project['short_description']) ?></p>

    <?php if (!empty($project['technologies'])): ?>
      <ul class="tech-list" aria-label="Technologies used">
        <?php foreach (array_slice($project['technologies'], 0, 5) as $tech): ?>
          <li class="tech-tag"><?= Helpers::e($tech) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="mission-actions">
      <a href="<?= Helpers::e($detailUrl) ?>" class="mission-brief-link" data-transition-link>
        <span>Mission Briefing</span>
        <i data-lucide="chevron-right" class="icon-xs"></i>
      </a>
      <div class="mission-ext-links">
        <?php if (!empty($project['github_url'])): ?>
          <a href="<?= Helpers::e(Helpers::safeUrl($project['github_url'])) ?>" target="_blank" rel="noopener noreferrer" class="btn-chip" aria-label="<?= Helpers::e($project['title']) ?> GitHub">
            <i data-lucide="github" class="icon-xs"></i>
            <span>GitHub</span>
          </a>
        <?php endif; ?>
        <?php if (!empty($project['live_url'])): ?>
          <a href="<?= Helpers::e(Helpers::safeUrl($project['live_url'])) ?>" target="_blank" rel="noopener noreferrer" class="btn-chip btn-chip-cyan" aria-label="<?= Helpers::e($project['title']) ?> Live Demo">
            <i data-lucide="external-link" class="icon-xs"></i>
            <span>Live Demo</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</article>
