<?php
use App\Core\Helpers;

$thumbUrl = !empty($project['thumbnail_path'])
    ? Helpers::asset($project['thumbnail_path'])
    : Helpers::asset('uploads/projects/vocaflow-cover.svg');
?>
<section class="project-detail-section">
  <div class="container">
    <a href="<?= Helpers::e(Helpers::url('/')) ?>#projects" class="back-link" data-transition-link>
      <i data-lucide="arrow-left" class="icon-sm"></i>
      <span>Back to Mission Portfolio</span>
    </a>

    <div class="project-detail-header">
      <div class="mission-badges-inline">
        <span class="badge badge-cyan"><?= Helpers::e($project['category'] ?? 'Mission') ?></span>
        <?php if ((int) ($project['is_featured'] ?? 0) === 1): ?>
          <span class="badge badge-pink">Featured Mission</span>
        <?php endif; ?>
      </div>

      <h1 class="detail-display-title"><?= Helpers::e($project['title']) ?></h1>
      <p class="detail-subtitle"><?= Helpers::e($project['short_description']) ?></p>

      <div class="detail-cta-row">
        <?php if (!empty($project['github_url'])): ?>
          <a href="<?= Helpers::e(Helpers::safeUrl($project['github_url'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-vice-primary">
            <i data-lucide="github" class="icon-sm"></i>
            <span>View Repository</span>
          </a>
        <?php endif; ?>

        <?php if (!empty($project['live_url'])): ?>
          <a href="<?= Helpers::e(Helpers::safeUrl($project['live_url'])) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-vice-secondary">
            <i data-lucide="external-link" class="icon-sm"></i>
            <span>Launch Live Demo</span>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <div class="vice-panel detail-cover-card">
      <img src="<?= Helpers::e($thumbUrl) ?>" alt="<?= Helpers::e($project['title']) ?> cover" class="detail-cover-img">
    </div>

    <div class="detail-content-grid">
      <article class="vice-panel detail-overview">
        <span class="panel-tag">MISSION BRIEFING</span>
        <div class="prose-block">
          <?php
            $fullDesc = trim((string) ($project['full_description'] ?: $project['short_description']));
            foreach (preg_split('/\r\n|\r|\n/', $fullDesc) as $para):
                if (trim($para) !== ''):
          ?>
            <p><?= Helpers::e($para) ?></p>
          <?php
                endif;
            endforeach;
          ?>
        </div>
      </article>

      <aside class="vice-panel detail-stack-card">
        <span class="panel-tag">TECH LOADOUT</span>
        <?php if (!empty($project['technologies'])): ?>
          <ul class="tech-list detail-tech-list">
            <?php foreach ($project['technologies'] as $tech): ?>
              <li class="tech-tag"><?= Helpers::e($tech) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="muted-text">No technology tags specified.</p>
        <?php endif; ?>
      </aside>
    </div>

    <?php if (!empty($project['images'])): ?>
      <div class="detail-gallery-block">
        <h2 class="gallery-heading">Visual Telemetry &amp; Screenshots</h2>
        <div class="gallery-grid">
          <?php foreach ($project['images'] as $img): ?>
            <figure class="vice-panel gallery-item">
              <img src="<?= Helpers::e(Helpers::asset($img['file_path'])) ?>" alt="<?= Helpers::e($img['caption'] ?: $project['title']) ?>" loading="lazy">
              <?php if (!empty($img['caption'])): ?>
                <figcaption><?= Helpers::e($img['caption']) ?></figcaption>
              <?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($relatedProjects)): ?>
      <div class="detail-related-block">
        <h2 class="gallery-heading">Next Missions</h2>
        <div class="missions-grid">
          <?php foreach ($relatedProjects as $idx => $project): ?>
            <?php $missionIndex = $idx + 1; ?>
            <?php require __DIR__ . '/../components/project-card.php'; ?>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
