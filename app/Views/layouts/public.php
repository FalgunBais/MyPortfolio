<?php
use App\Core\Helpers;

$bgPrimary = Helpers::sanitizeHex($siteSettings['bg_primary'] ?? '#08080c', '#08080c');
$bgSecondary = Helpers::sanitizeHex($siteSettings['bg_secondary'] ?? '#100b20', '#100b20');
$accentPink = Helpers::sanitizeHex($siteSettings['accent_color'] ?? '#ff497d', '#ff497d');
$accentCyan = Helpers::sanitizeHex($siteSettings['accent_secondary'] ?? '#38e8ff', '#38e8ff');
$accentOrange = Helpers::sanitizeHex($siteSettings['accent_tertiary'] ?? '#ff985c', '#ff985c');
$accentLavender = Helpers::sanitizeHex($siteSettings['accent_lavender'] ?? '#a78bfa', '#a78bfa');
$textPrimary = Helpers::sanitizeHex($siteSettings['text_primary'] ?? '#fff1e6', '#fff1e6');

$fontDisplay = (string) ($siteSettings['font_display'] ?? 'Anton');
$fontBody = (string) ($siteSettings['font_body'] ?? 'Space Grotesk');
$fontMono = (string) ($siteSettings['font_mono'] ?? 'JetBrains Mono');

$fontQuery = implode('&', array_map(static function (string $f): string {
    $enc = str_replace(' ', '+', $f);
    if ($f === 'Anton' || $f === 'Bebas Neue') {
        return "family={$enc}:wght@400";
    }
    return "family={$enc}:wght@400;500;600;700";
}, array_unique([$fontDisplay, $fontBody, $fontMono])));

$defaultTheme = ($siteSettings['default_theme'] ?? 'dark') === 'light' ? 'light' : 'dark';
$allowThemeToggle = (int) ($siteSettings['allow_theme_toggle'] ?? 0) === 1;
$enablePreloader = (int) ($siteSettings['enable_preloader'] ?? 1) === 1;
$enableAnimations = (int) ($siteSettings['enable_animations'] ?? 1) === 1;
$enableParallax = (int) ($siteSettings['enable_parallax'] ?? 1) === 1;
$enableFilmGrain = (int) ($siteSettings['enable_film_grain'] ?? 1) === 1;
$enableNeonGlow = (int) ($siteSettings['enable_neon_glow'] ?? 1) === 1;
$enableAmbientSound = (int) ($siteSettings['enable_ambient_sound'] ?? 1) === 1;
$ambientSoundLabel = (string) ($siteSettings['ambient_sound_label'] ?? 'VICE NIGHTS FM');
$ambientSoundVolume = (int) ($siteSettings['ambient_sound_volume'] ?? 35);
$ambientAudioUrl = !empty($siteSettings['ambient_audio_path']) ? Helpers::asset($siteSettings['ambient_audio_path']) : '';
$heroOverlayOpacity = max(0, min(90, (int) ($siteSettings['hero_overlay_opacity'] ?? 45))) / 100;

$navLabelsJson = Helpers::decodeJsonArray($siteSettings['nav_labels'] ?? '', []);
$robotsIndex = (int) ($seo['robots_index'] ?? 1) === 1;

$ogTitle = ($seo['og_title'] ?: $pageTitle) ?? $siteSettings['site_name'];
$ogDescription = ($seo['og_description'] ?: $pageDescription) ?? '';
$ogImage = $ogImageOverride ?? ($seo['og_image_path'] ?? null);
$ogImageAbs = $ogImage ? Helpers::absoluteUrl('/' . ltrim((string) $ogImage, '/')) : '';
$canonicalBase = rtrim((string) ($seo['canonical_base_url'] ?? ''), '/');
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$canonicalUrl = $canonicalBase !== '' ? $canonicalBase . $requestPath : Helpers::absoluteUrl($requestPath);

$faviconUrl = !empty($siteSettings['favicon_path'])
    ? Helpers::asset($siteSettings['favicon_path'])
    : Helpers::asset('assets/defaults/avatar-placeholder.svg');

$flashes = Helpers::consumeFlashes();

$navItems = [];
foreach ($sections as $sec) {
    $key = (string) $sec['section_key'];
    $showInNav = (int) ($sec['show_in_nav'] ?? 1) === 1;
    if ((int) $sec['is_enabled'] !== 1 || !$showInNav) {
        continue;
    }
    $label = $navLabelsJson[$key] ?? $sec['nav_label'] ?? $sec['title'];
    $navItems[] = ['key' => $key, 'label' => $label];
}
?>
<!DOCTYPE html>
<html
  lang="en"
  data-theme="<?= Helpers::e($defaultTheme) ?>"
  data-animations="<?= $enableAnimations ? '1' : '0' ?>"
  data-parallax="<?= $enableParallax ? '1' : '0' ?>"
  data-glow="<?= $enableNeonGlow ? '1' : '0' ?>"
>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Helpers::e($pageTitle ?? ($siteSettings['site_name'] ?? 'FALGUN BAIS')) ?></title>
  <meta name="description" content="<?= Helpers::e($pageDescription ?? '') ?>">
  <?php if (!empty($seo['meta_keywords'])): ?>
    <meta name="keywords" content="<?= Helpers::e($seo['meta_keywords']) ?>">
  <?php endif; ?>
  <meta name="robots" content="<?= $robotsIndex ? 'index, follow' : 'noindex, nofollow' ?>">
  <link rel="canonical" href="<?= Helpers::e($canonicalUrl) ?>">
  <?php if (!empty($seo['google_verification'])): ?>
    <meta name="google-site-verification" content="<?= Helpers::e($seo['google_verification']) ?>">
  <?php endif; ?>

  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= Helpers::e($ogTitle) ?>">
  <meta property="og:description" content="<?= Helpers::e($ogDescription) ?>">
  <meta property="og:url" content="<?= Helpers::e($canonicalUrl) ?>">
  <?php if ($ogImageAbs !== ''): ?>
    <meta property="og:image" content="<?= Helpers::e($ogImageAbs) ?>">
  <?php endif; ?>

  <meta name="twitter:card" content="<?= Helpers::e($seo['twitter_card'] ?? 'summary_large_image') ?>">
  <meta name="twitter:title" content="<?= Helpers::e($ogTitle) ?>">
  <meta name="twitter:description" content="<?= Helpers::e($ogDescription) ?>">
  <?php if (!empty($seo['twitter_handle'])): ?>
    <meta name="twitter:site" content="<?= Helpers::e($seo['twitter_handle']) ?>">
  <?php endif; ?>
  <?php if ($ogImageAbs !== ''): ?>
    <meta name="twitter:image" content="<?= Helpers::e($ogImageAbs) ?>">
  <?php endif; ?>

  <link rel="icon" href="<?= Helpers::e($faviconUrl) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?<?= Helpers::e($fontQuery) ?>&family=Cinzel:wght@600;700;800&family=Rye&display=swap" rel="stylesheet">

  <?php
    $cssVer = @filemtime(PUBLIC_ROOT . '/assets/css/main.css') ?: time();
    $jsVer = @filemtime(PUBLIC_ROOT . '/assets/js/main.js') ?: time();
  ?>
  <link rel="stylesheet" href="<?= Helpers::e(Helpers::asset('assets/css/main.css') . '?v=' . $cssVer) ?>">

  <style>
    :root {
      --bg-deep: <?= Helpers::e($bgPrimary) ?>;
      --bg-midnight: <?= Helpers::e($bgSecondary) ?>;
      --accent-pink: <?= Helpers::e($accentPink) ?>;
      --accent-cyan: <?= Helpers::e($accentCyan) ?>;
      --accent-orange: <?= Helpers::e($accentOrange) ?>;
      --accent-lavender: <?= Helpers::e($accentLavender) ?>;
      --text-primary: <?= Helpers::e($textPrimary) ?>;
      --font-display: '<?= Helpers::e($fontDisplay) ?>', 'Anton', Impact, sans-serif;
      --font-body: '<?= Helpers::e($fontBody) ?>', -apple-system, BlinkMacSystemFont, sans-serif;
      --font-mono: '<?= Helpers::e($fontMono) ?>', ui-monospace, SFMono-Regular, monospace;
      --hero-scrim-opacity: <?= number_format($heroOverlayOpacity, 2, '.', '') ?>;
    }
  </style>

  <?php if ($allowThemeToggle): ?>
    <script>
      (function () {
        try {
          var saved = localStorage.getItem('portfolio_theme');
          if (saved === 'dark' || saved === 'light') {
            document.documentElement.setAttribute('data-theme', saved);
          }
        } catch (e) {}
      })();
    </script>
  <?php endif; ?>
  <script>
    (function () {
      try {
        if (localStorage.getItem('fsb_arthur_mode') === '1') {
          document.documentElement.classList.add('is-arthur-boot');
        }
      } catch (e) {}
    })();
  </script>
</head>
<body>
  <a href="#main-content" class="skip-link">Skip to content</a>
  <div id="scroll-progress" class="scroll-progress" aria-hidden="true"></div>

  <?php if ($enableFilmGrain): ?>
    <div class="film-grain" aria-hidden="true"></div>
  <?php endif; ?>

  <?php if ($enablePreloader): ?>
    <div id="preloader" class="preloader" aria-hidden="true">
      <div class="intro-stage">
        <div class="intro-merge-flash" id="intro-merge-flash"></div>
        <div class="intro-merge-ring" id="intro-merge-ring"></div>

        <!-- 6 Converging Stars -->
        <div class="intro-stars-ring" id="intro-stars-ring">
          <?php for ($s = 0; $s < 6; $s++): ?>
            <svg class="intro-star intro-star-<?= $s + 1 ?>" viewBox="0 0 32 32" fill="none">
              <path d="M16 2 L19.8 11.2 L29.8 12 L22.2 18.5 L24.6 28.2 L16 23 L7.4 28.2 L9.8 18.5 L2.2 12 L12.2 11.2 Z" fill="currentColor"/>
            </svg>
          <?php endfor; ?>
        </div>

        <!-- Original FSB Crest Logo Revealed on Merge -->
        <div class="fsb-emblem-wrap" id="fsb-emblem-wrap">
          <div class="fsb-crest">
            <span class="fsb-crest-letters">FSB</span>
            <span class="fsb-crest-sheen"></span>
          </div>
          <span class="preloader-kicker">FALGUN SINGH BAIS // INTERACTIVE EDITION</span>
          <div class="preloader-progress-row">
            <div class="preloader-bar"><span id="preloader-bar-fill"></span></div>
            <span class="preloader-status" id="preloader-status">LOADING 0%</span>
          </div>
        </div>
      </div>

      <button type="button" id="skip-intro-btn" class="skip-intro-btn">SKIP INTRO &rarr;</button>
    </div>
  <?php endif; ?>

  <div id="page-transition" class="page-transition" aria-hidden="true"></div>

  <!-- Minimalist Floating Navigation Bar -->
  <header class="floating-nav-wrap" id="site-header">
    <div class="floating-nav">
      <a href="<?= Helpers::e(Helpers::url('/')) ?>#hero" class="brand" data-transition-link>
        <?php if (!empty($siteSettings['logo_path'])): ?>
          <img src="<?= Helpers::e(Helpers::asset($siteSettings['logo_path'])) ?>" alt="<?= Helpers::e($siteSettings['site_name'] ?? 'Logo') ?>" class="brand-logo-img">
        <?php else: ?>
          <span class="brand-pulse" aria-hidden="true"></span>
          <span class="brand-text"><?= Helpers::e($siteSettings['logo_text'] ?? 'FB // 27') ?></span>
        <?php endif; ?>
      </a>

      <nav class="desktop-nav" aria-label="Primary navigation">
        <span class="nav-indicator" id="nav-indicator" aria-hidden="true"></span>
        <?php foreach ($navItems as $item): ?>
          <a href="<?= Helpers::e(Helpers::url('/')) ?>#<?= Helpers::e($item['key']) ?>" class="nav-link" data-section="<?= Helpers::e($item['key']) ?>">
            <?= Helpers::e($item['label']) ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <div class="header-actions">
        <div class="autoscroll-group" id="autoscroll-group">
          <button
            type="button"
            id="autoscroll-toggle"
            class="cruise-btn"
            aria-pressed="false"
            aria-label="Toggle automatic reading scroll"
            title="Auto-Scroll Cruise (Off)"
          >
            <i data-lucide="play" class="icon-xs cruise-icon-play"></i>
            <i data-lucide="pause" class="icon-xs cruise-icon-pause"></i>
            <span class="cruise-label">AUTO SCROLL</span>
          </button>
          <button
            type="button"
            id="autoscroll-speed"
            class="cruise-speed-btn"
            aria-label="Cycle auto-scroll speed"
            title="Change auto-scroll speed"
          >1x</button>
        </div>

        <?php if ($enableAmbientSound): ?>
          <button
            type="button"
            id="sound-toggle"
            class="sound-btn"
            aria-pressed="false"
            aria-label="Toggle ambient radio audio"
            data-audio-src="<?= Helpers::e($ambientAudioUrl) ?>"
            data-volume="<?= $ambientSoundVolume ?>"
            data-station="<?= Helpers::e($ambientSoundLabel) ?>"
            title="<?= Helpers::e($ambientSoundLabel) ?> (Muted)"
          >
            <i data-lucide="volume-x" class="icon-xs sound-icon-off"></i>
            <i data-lucide="volume-2" class="icon-xs sound-icon-on"></i>
            <span class="sound-label"><?= Helpers::e($ambientSoundLabel) ?></span>
          </button>
        <?php endif; ?>

        <?php if ($allowThemeToggle): ?>
          <button type="button" id="theme-toggle" class="icon-btn" aria-label="Toggle color theme" title="Toggle theme">
            <i data-lucide="sun" class="icon-xs theme-icon-sun"></i>
            <i data-lucide="moon" class="icon-xs theme-icon-moon"></i>
          </button>
        <?php endif; ?>

        <button type="button" id="mobile-menu-btn" class="icon-btn mobile-only" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-drawer">
          <i data-lucide="menu" class="icon-sm"></i>
        </button>
      </div>
    </div>
  </header>

  <aside id="mobile-drawer" class="mobile-drawer" aria-hidden="true">
    <div class="mobile-drawer-header">
      <span class="brand-text"><?= Helpers::e($siteSettings['logo_text'] ?? 'FB // 27') ?></span>
      <button type="button" id="mobile-close-btn" class="icon-btn" aria-label="Close menu">
        <i data-lucide="x" class="icon-sm"></i>
      </button>
    </div>
    <nav class="mobile-nav" aria-label="Mobile navigation">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= Helpers::e(Helpers::url('/')) ?>#<?= Helpers::e($item['key']) ?>" class="mobile-nav-link"><?= Helpers::e($item['label']) ?></a>
      <?php endforeach; ?>
      <?php if (!empty($profile['resume_path'])): ?>
        <a href="<?= Helpers::e(Helpers::url('/resume')) ?>" target="_blank" rel="noopener" class="btn btn-neon-cyan mobile-resume-btn">
          <i data-lucide="download" class="icon-sm"></i>
          <span>Download Resume</span>
        </a>
      <?php endif; ?>
    </nav>
  </aside>
  <div id="mobile-backdrop" class="mobile-backdrop" aria-hidden="true"></div>

  <?php if (!empty($flashes)): ?>
    <div class="container flash-container">
      <?php require __DIR__ . '/../components/flash.php'; ?>
    </div>
  <?php endif; ?>

  <main id="main-content">
    <?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-brand-col">
        <a href="<?= Helpers::e(Helpers::url('/')) ?>#hero" class="brand footer-brand">
          <span class="brand-pulse" aria-hidden="true"></span>
          <span class="brand-text"><?= Helpers::e($siteSettings['logo_text'] ?? 'FB // 27') ?></span>
        </a>
        <p class="footer-copy"><?= Helpers::e($siteSettings['footer_copyright'] ?: ('© ' . date('Y') . ' ' . ($profile['full_name'] ?? 'Falgun Singh Bais'))) ?></p>
        <?php if (!empty($siteSettings['footer_subtext'])): ?>
          <p class="footer-subtext"><?= Helpers::e($siteSettings['footer_subtext']) ?></p>
        <?php endif; ?>
      </div>

      <div class="footer-nav-col">
        <span class="footer-heading">Navigation</span>
        <ul class="footer-links">
          <?php foreach ($navItems as $item): ?>
            <li><a href="<?= Helpers::e(Helpers::url('/')) ?>#<?= Helpers::e($item['key']) ?>"><?= Helpers::e($item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="footer-social-col">
        <span class="footer-heading">Transmission</span>
        <div class="social-pills">
          <?php foreach ($socialLinks as $social): ?>
            <a href="<?= Helpers::e(Helpers::safeUrl($social['url'])) ?>" target="_blank" rel="noopener noreferrer" class="social-pill" aria-label="<?= Helpers::e($social['label']) ?>">
              <i data-lucide="<?= Helpers::e($social['icon'] ?: 'link') ?>" class="icon-xs"></i>
              <span><?= Helpers::e($social['label']) ?></span>
            </a>
          <?php endforeach; ?>
          <?php if (!empty($profile['email'])): ?>
            <a href="mailto:<?= Helpers::e($profile['email']) ?>" class="social-pill">
              <i data-lucide="mail" class="icon-xs"></i>
              <span>Email</span>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
  <script src="<?= Helpers::e(Helpers::asset('assets/js/main.js') . '?v=' . $jsVer) ?>" defer></script>
</body>
</html>
