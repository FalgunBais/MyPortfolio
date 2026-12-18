<?php
use App\Core\Csrf;
use App\Core\Helpers;

$animatedTitles = Helpers::decodeJsonArray($profile['animated_titles'] ?? '', []);
if (empty($animatedTitles)) {
    $animatedTitles = [$profile['professional_title'] ?? 'Computer Science Engineering Student & Full-Stack Developer'];
}
$aboutInterests = Helpers::decodeJsonArray($profile['about_interests'] ?? '', []);
$aboutHighlights = Helpers::decodeJsonArray($profile['about_highlights'] ?? '', []);

$avatarUrl = !empty($profile['avatar_path'])
    ? Helpers::asset($profile['avatar_path'])
    : Helpers::asset('assets/defaults/avatar-placeholder.svg');

$aboutImageUrl = !empty($profile['about_image_path'])
    ? Helpers::asset($profile['about_image_path'])
    : $avatarUrl;

$heroDisplayName = trim((string) ($profile['hero_display_name'] ?? '')) ?: 'FALGUN BAIS';
$heroBgType = (string) ($siteSettings['hero_bg_type'] ?? 'artwork');
$heroBgPath = (string) ($siteSettings['hero_bg_path'] ?? '');
$contactBgPath = (string) ($siteSettings['contact_bg_path'] ?? '');

$eduEnabled = (int) ($sectionsMap['education']['is_enabled'] ?? 1) === 1;
$credEnabled = (int) ($sectionsMap['credentials']['is_enabled'] ?? 1) === 1;

// Build unified Career Timeline entries respecting DB visibility
$timelineItems = [];
foreach ($experiences as $exp) {
    $timelineItems[] = [
        'kind' => 'experience',
        'badge' => strtoupper((string) ($exp['experience_type'] ?? 'EXPERIENCE')),
        'date' => trim(($exp['start_date'] ?? '') . ' — ' . ((int) ($exp['is_current'] ?? 0) === 1 ? 'Present' : ($exp['end_date'] ?: 'Present'))),
        'title' => $exp['role_title'] ?? '',
        'subtitle' => trim(($exp['organization'] ?? '') . (!empty($exp['location']) ? ' · ' . $exp['location'] : '')),
        'description' => $exp['description'] ?? '',
        'bullets' => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($exp['achievements'] ?? '')) ?: []))),
        'logo' => $exp['logo_path'] ?? null,
        'url' => null,
    ];
}
if ($eduEnabled) {
    foreach ($education as $edu) {
        $timelineItems[] = [
            'kind' => 'education',
            'badge' => 'EDUCATION',
            'date' => trim(($edu['start_year'] ?? '') . ' — ' . ($edu['end_year'] ?: ((int) ($edu['is_current'] ?? 0) === 1 ? 'Present' : ''))),
            'title' => $edu['degree'] . (!empty($edu['field_of_study']) ? ' in ' . $edu['field_of_study'] : ''),
            'subtitle' => $edu['institution'] . (!empty($edu['score']) ? ' · ' . $edu['score'] : ''),
            'description' => $edu['description'] ?? '',
            'bullets' => [],
            'logo' => null,
            'url' => null,
        ];
    }
}
if ($credEnabled) {
    foreach ($certifications as $cert) {
        $timelineItems[] = [
            'kind' => 'credentials',
            'badge' => 'CERTIFICATION',
            'date' => $cert['issue_date'] ?: 'Verified',
            'title' => $cert['title'],
            'subtitle' => $cert['issuing_organization'] . (!empty($cert['credential_id']) ? ' · ID ' . $cert['credential_id'] : ''),
            'description' => $cert['description'] ?? '',
            'bullets' => [],
            'logo' => $cert['certificate_path'] ?? null,
            'url' => $cert['credential_url'] ?? null,
        ];
    }
    foreach ($achievements as $ach) {
        $timelineItems[] = [
            'kind' => 'credentials',
            'badge' => strtoupper((string) ($ach['badge_text'] ?: ($ach['category'] ?: 'ACHIEVEMENT'))),
            'date' => $ach['achieved_date'] ?: 'Milestone',
            'title' => $ach['title'],
            'subtitle' => $ach['issuer'] ?? '',
            'description' => $ach['description'] ?? '',
            'bullets' => [],
            'logo' => null,
            'url' => null,
        ];
    }
}
?>

<div class="portfolio-track-stage" id="portfolio-track-stage">
  <svg id="segment-track-svg" class="segment-track-svg" aria-hidden="true" fill="none">
    <defs>
      <linearGradient id="trackNeonGrad" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="#ff497d"/>
        <stop offset="50%" stop-color="#ff985c"/>
        <stop offset="100%" stop-color="#38e8ff"/>
      </linearGradient>
      <linearGradient id="trackSandGrad" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="#e8c284"/>
        <stop offset="50%" stop-color="#d97706"/>
        <stop offset="100%" stop-color="#b91c1c"/>
      </linearGradient>
    </defs>
    <path id="track-road-curb" class="track-road-curb" d=""/>
    <path id="track-road-edges" class="track-road-edges" d=""/>
    <path id="track-road-base" class="track-road-base" d=""/>
    <path id="track-road-dashes" class="track-road-dashes" d=""/>
    <path id="track-road-glow" class="track-road-glow" d="" stroke="url(#trackNeonGrad)"/>
    <g id="track-skids"></g>
    <g id="track-waypoints"></g>
  </svg>

  <button type="button" id="drift-car-3d" class="drift-car-3d" aria-label="Drive to next portfolio section" title="Click to drive to next section">
    <div class="drift-car-inner">
      <div class="car-underglow" aria-hidden="true"></div>
      <svg class="realistic-car-svg" viewBox="0 0 120 60" fill="none" aria-hidden="true">
        <defs>
          <linearGradient id="carBodyPaint" x1="16" y1="12" x2="96" y2="48" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#b81d4f"/>
            <stop offset="45%" stop-color="#ff497d"/>
            <stop offset="78%" stop-color="#ff7a66"/>
            <stop offset="100%" stop-color="#d43568"/>
          </linearGradient>
          <linearGradient id="carGloss" x1="28" y1="16" x2="86" y2="44" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#fff1e6" stop-opacity="0.45"/>
            <stop offset="50%" stop-color="#fff1e6" stop-opacity="0.06"/>
            <stop offset="100%" stop-color="#38e8ff" stop-opacity="0.22"/>
          </linearGradient>
          <linearGradient id="headlightBeam" x1="94" y1="30" x2="120" y2="30" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#fff8ef" stop-opacity="0.72"/>
            <stop offset="55%" stop-color="#38e8ff" stop-opacity="0.25"/>
            <stop offset="100%" stop-color="#38e8ff" stop-opacity="0"/>
          </linearGradient>
          <radialGradient id="brakeFlare" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#ff2e63" stop-opacity="0.95"/>
            <stop offset="100%" stop-color="#ff2e63" stop-opacity="0"/>
          </radialGradient>
        </defs>

        <!-- Headlight Beams -->
        <path d="M93 17 L120 7 L120 26 L93 23 Z" fill="url(#headlightBeam)"/>
        <path d="M93 37 L120 34 L120 53 L93 43 Z" fill="url(#headlightBeam)"/>

        <!-- Ground Drop Shadow -->
        <ellipse cx="56" cy="32" rx="40" ry="16" fill="#040308" opacity="0.72"/>

        <!-- Rear Wheels -->
        <rect x="27" y="10" width="14" height="5" rx="1.8" fill="#0a0a0e" stroke="#2c2c38" stroke-width="0.8"/>
        <rect x="27" y="45" width="14" height="5" rx="1.8" fill="#0a0a0e" stroke="#2c2c38" stroke-width="0.8"/>

        <!-- Articulated Front Wheels (Steer on Drift) -->
        <g id="car-wheel-fl" transform="translate(76 12.5)">
          <rect x="-7" y="-2.5" width="14" height="5" rx="1.8" fill="#0a0a0e" stroke="#3a3a48" stroke-width="0.8"/>
        </g>
        <g id="car-wheel-fr" transform="translate(76 47.5)">
          <rect x="-7" y="-2.5" width="14" height="5" rx="1.8" fill="#0a0a0e" stroke="#3a3a48" stroke-width="0.8"/>
        </g>

        <!-- Brake Light Glow (Flares During Drift) -->
        <ellipse id="car-brake-glow" cx="15" cy="30" rx="11" ry="17" fill="url(#brakeFlare)" opacity="0.35"/>

        <!-- Main Sculpted Widebody Chassis -->
        <path d="M18 15 C22 12.5, 34 12, 46 12.5 L68 12.5 C78 12.5, 88 14, 94 18.5 C96.5 22, 97 38, 94 41.5 C88 46, 78 47.5, 68 47.5 L46 47.5 C34 48, 22 47.5, 18 45 C16.5 39, 16.5 21, 18 15 Z" fill="url(#carBodyPaint)" stroke="#240818" stroke-width="1"/>
        <!-- Metallic Specular Highlight -->
        <path d="M22 17 C32 14.5, 68 14.5, 88 19 C91 22, 91 38, 88 41 C68 45.5, 32 45.5, 22 43 Z" fill="url(#carGloss)"/>

        <!-- Side Mirrors -->
        <path d="M63 12 L66 8.5 L69 9.5 L67 12.5 Z" fill="#180a1c"/>
        <path d="M63 48 L66 51.5 L69 50.5 L67 47.5 Z" fill="#180a1c"/>

        <!-- Hood Vents & Body Creases -->
        <path d="M68 20 L85 22 M68 40 L85 38" stroke="#420a24" stroke-opacity="0.65" stroke-width="1" stroke-linecap="round"/>
        <rect x="75" y="25" width="7" height="2" rx="1" fill="#1a0814" opacity="0.7"/>
        <rect x="75" y="33" width="7" height="2" rx="1" fill="#1a0814" opacity="0.7"/>

        <!-- Tinted Glass Cabin (Windshield, Roof, Rear Louvers) -->
        <path d="M30 20 C38 17.5, 58 17.5, 68 20.5 C71 24, 71 36, 68 39.5 C58 42.5, 38 42.5, 30 40 C28 35, 28 25, 30 20 Z" fill="#0d0b16" stroke="#38e8ff" stroke-opacity="0.32" stroke-width="0.8"/>
        <!-- Roof Panel -->
        <rect x="39" y="21" width="18" height="18" rx="4" fill="#1b1028" stroke="#fff1e6" stroke-opacity="0.16" stroke-width="0.7"/>
        <!-- Rear Engine Louvers -->
        <line x1="22" y1="22" x2="22" y2="38" stroke="#180814" stroke-width="1.4"/>
        <line x1="25" y1="21.5" x2="25" y2="38.5" stroke="#180814" stroke-width="1.4"/>

        <!-- Rear Carbon Spoiler Wing -->
        <rect x="14.5" y="13.5" width="4" height="33" rx="1.6" fill="#0c0914" stroke="#ff497d" stroke-opacity="0.55" stroke-width="0.7"/>

        <!-- Headlights & Neon Taillight Strip -->
        <rect x="92.5" y="17" width="3" height="5.5" rx="1.2" fill="#fff8ef"/>
        <rect x="92.5" y="37.5" width="3" height="5.5" rx="1.2" fill="#fff8ef"/>
        <rect x="16.8" y="16.5" width="2.2" height="7" rx="1" fill="#ff2e63"/>
        <rect x="16.8" y="36.5" width="2.2" height="7" rx="1" fill="#ff2e63"/>
      </svg>

      <!-- Frontier Mustang & Outlaw Rider (Visible in 'arthur' RDR2 Mode) -->
      <svg class="frontier-horse-svg" viewBox="0 0 120 60" fill="none" aria-hidden="true">
        <defs>
          <linearGradient id="horseCoatGrad" x1="24" y1="20" x2="96" y2="40" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#4e2411"/>
            <stop offset="48%" stop-color="#8b451f"/>
            <stop offset="82%" stop-color="#a8582a"/>
            <stop offset="100%" stop-color="#5d2c15"/>
          </linearGradient>
          <linearGradient id="horseHighlight" x1="36" y1="23" x2="84" y2="37" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#d9a05b" stop-opacity="0.32"/>
            <stop offset="100%" stop-color="#4e2411" stop-opacity="0"/>
          </linearGradient>
        </defs>

        <!-- Sandy Trail Ground Shadow -->
        <ellipse cx="56" cy="33" rx="35" ry="12.5" fill="#170a03" opacity="0.58"/>

        <!-- Articulated Galloping Hooves & Legs -->
        <g id="horse-leg-bl" transform="translate(34 19)">
          <rect x="-5" y="-2" width="11" height="4" rx="1.8" fill="#3a190b"/>
          <circle cx="5.5" cy="0" r="2.2" fill="#160c07"/>
        </g>
        <g id="horse-leg-br" transform="translate(34 41)">
          <rect x="-5" y="-2" width="11" height="4" rx="1.8" fill="#3a190b"/>
          <circle cx="5.5" cy="0" r="2.2" fill="#160c07"/>
        </g>
        <g id="horse-leg-fl" transform="translate(74 18.5)">
          <rect x="-4" y="-2" width="12" height="4" rx="1.8" fill="#471f0e"/>
          <circle cx="7.5" cy="0" r="2.2" fill="#160c07"/>
        </g>
        <g id="horse-leg-fr" transform="translate(74 41.5)">
          <rect x="-4" y="-2" width="12" height="4" rx="1.8" fill="#471f0e"/>
          <circle cx="7.5" cy="0" r="2.2" fill="#160c07"/>
        </g>

        <!-- Flowing Dark Horse Tail -->
        <path id="horse-tail" d="M27 30 C21 27, 14 25, 8 28.5 C13 30.5, 13 31.5, 8 33.5 C15 35.5, 22 33.5, 27 30 Z" fill="#1e0f09" stroke="#3c1e12" stroke-width="0.7"/>

        <!-- Muscular Horse Barrel & Hindquarters (Top-Down) -->
        <path d="M26 30 C26 21, 37 19, 50 19.5 C61 20, 72 20.5, 79 23.5 C83 25.5, 83 34.5, 79 36.5 C72 39.5, 61 40, 50 40.5 C37 41, 26 39, 26 30 Z" fill="url(#horseCoatGrad)" stroke="#2b1207" stroke-width="1"/>
        <path d="M30 30 C32 23, 62 22.5, 76 26.5 C77.5 29, 77.5 31, 76 33.5 C62 37.5, 32 37, 30 30 Z" fill="url(#horseHighlight)"/>

        <!-- Crimson Saddle Blanket with Brass Frontier Trim -->
        <rect x="43" y="19.5" width="21" height="21" rx="3.2" fill="#881313" stroke="#d9a05b" stroke-width="0.9"/>
        <!-- Western Leather Saddle -->
        <path d="M46 22.5 C50 21, 59 21.5, 61 24.5 L61 35.5 C59 38.5, 50 39, 46 37.5 C44.5 33, 44.5 27, 46 22.5 Z" fill="#422110" stroke="#1f0d05" stroke-width="0.9"/>

        <!-- Arched Neck & Sculpted Head -->
        <path d="M74 24.5 L94 26 C100 26.5, 105 28, 105.5 30 C105 32, 100 33.5, 94 34 L74 35.5 Z" fill="url(#horseCoatGrad)" stroke="#2b1207" stroke-width="0.9"/>
        <!-- White Forehead Blaze -->
        <path d="M90 29 L102 29.3 L103 30 L102 30.7 L90 31 Z" fill="#f5ebd6" opacity="0.88"/>
        <!-- Forward Ears -->
        <path d="M84 25 L88 21.5 L89.5 25.5 Z" fill="#3a190b" stroke="#220e05" stroke-width="0.6"/>
        <path d="M84 35 L88 38.5 L89.5 34.5 Z" fill="#3a190b" stroke="#220e05" stroke-width="0.6"/>
        <!-- Dark Flowing Mane -->
        <path d="M68 29 C74 26.8, 81 26.8, 87 28.5 C83 30.5, 76 31.2, 68 31 Z" fill="#1b0d07"/>

        <!-- Reins & Bridle -->
        <path d="M97 26.5 L62 24.5 M97 33.5 L62 35.5" stroke="#d9a05b" stroke-width="0.75" stroke-opacity="0.75"/>
        <line x1="97" y1="26" x2="97" y2="34" stroke="#2b150b" stroke-width="1.3"/>

        <!-- Outlaw Cowboy Rider (Shoulders, Duster Coat & Stetson Hat) -->
        <ellipse cx="52.5" cy="30" rx="6.5" ry="9.8" fill="#2d1c12" stroke="#140a05" stroke-width="0.9"/>
        <path d="M55 24 L59 25 L59 35 L55 36" stroke="#b91c1c" stroke-width="1.6" stroke-linecap="round"/>
        <!-- Cowboy Hat Brim & Crown -->
        <ellipse cx="54" cy="30" rx="6.4" ry="7.6" fill="#3b2315" stroke="#d9a05b" stroke-width="0.75"/>
        <ellipse cx="54.2" cy="30" rx="3.8" ry="4.4" fill="#24130a" stroke="#120804" stroke-width="0.8"/>
        <line x1="51.8" y1="30" x2="56.6" y2="30" stroke="#120804" stroke-width="0.9" stroke-linecap="round"/>
      </svg>
    </div>
  </button>

  <!-- Vice Police Interceptor (Chases Main Car when 'vice' Overdrive is Active) -->
  <div id="chase-cop-car-3d" class="chase-cop-car-3d" aria-hidden="true">
    <div class="chase-cop-inner">
      <div class="cop-siren-halo" aria-hidden="true"></div>
      <svg class="realistic-car-svg" viewBox="0 0 120 60" fill="none">
        <defs>
          <linearGradient id="copHeadlightBeam" x1="94" y1="30" x2="120" y2="30" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#e8f9ff" stop-opacity="0.72"/>
            <stop offset="60%" stop-color="#38e8ff" stop-opacity="0.22"/>
            <stop offset="100%" stop-color="#38e8ff" stop-opacity="0"/>
          </linearGradient>
        </defs>

        <!-- Headlight Beams -->
        <path d="M93 17 L120 7 L120 26 L93 23 Z" fill="url(#copHeadlightBeam)"/>
        <path d="M93 37 L120 34 L120 53 L93 43 Z" fill="url(#copHeadlightBeam)"/>

        <!-- Ground Drop Shadow -->
        <ellipse cx="56" cy="32" rx="40" ry="16" fill="#040308" opacity="0.75"/>

        <!-- Rear Wheels -->
        <rect x="27" y="10" width="14" height="5" rx="1.8" fill="#0a0a0e" stroke="#2c2c38" stroke-width="0.8"/>
        <rect x="27" y="45" width="14" height="5" rx="1.8" fill="#0a0a0e" stroke="#2c2c38" stroke-width="0.8"/>

        <!-- Articulated Front Wheels -->
        <g id="cop-wheel-fl" transform="translate(76 12.5)">
          <rect x="-7" y="-2.5" width="14" height="5" rx="1.8" fill="#0a0a0e" stroke="#3a3a48" stroke-width="0.8"/>
        </g>
        <g id="cop-wheel-fr" transform="translate(76 47.5)">
          <rect x="-7" y="-2.5" width="14" height="5" rx="1.8" fill="#0a0a0e" stroke="#3a3a48" stroke-width="0.8"/>
        </g>

        <!-- Front Push-Bar Bullbar -->
        <path d="M94 21 H98.5 V39 H94" stroke="#9ca3af" stroke-width="1.8" stroke-linecap="round"/>

        <!-- Interceptor Chassis (Black Hood/Trunk + White Doors) -->
        <path d="M18 15 C22 12.5, 34 12, 46 12.5 L68 12.5 C78 12.5, 88 14, 94 18.5 C96.5 22, 97 38, 94 41.5 C88 46, 78 47.5, 68 47.5 L46 47.5 C34 48, 22 47.5, 18 45 C16.5 39, 16.5 21, 18 15 Z" fill="#0f111a" stroke="#232838" stroke-width="1"/>
        <!-- White Cruiser Doors & Roof -->
        <rect x="34" y="13" width="32" height="34" rx="4" fill="#eef2f7"/>
        <rect x="37" y="19" width="24" height="22" rx="3" fill="#0c0e17"/>
        <rect x="40" y="21" width="17" height="18" rx="3" fill="#f1f5f9"/>

        <!-- Roof Police Lightbar (Red/Pink & Cyan Flashing) -->
        <rect x="47.5" y="17.5" width="4.5" height="12" rx="1.2" class="cop-light-red"/>
        <rect x="47.5" y="30.5" width="4.5" height="12" rx="1.2" class="cop-light-blue"/>
        <rect x="47.5" y="28.5" width="4.5" height="3" fill="#1e293b"/>

        <!-- Headlights & Taillights -->
        <rect x="92.5" y="17" width="3" height="5.5" rx="1.2" fill="#e8f9ff"/>
        <rect x="92.5" y="37.5" width="3" height="5.5" rx="1.2" fill="#e8f9ff"/>
        <rect x="16.8" y="16.5" width="2.2" height="7" rx="1" fill="#ff2e63"/>
        <rect x="16.8" y="36.5" width="2.2" height="7" rx="1" fill="#ff2e63"/>
      </svg>

      <!-- Frontier Posse Horse (Replaces Cop Car if Overdrive & Arthur are both active) -->
      <svg class="frontier-posse-svg" viewBox="0 0 120 60" fill="none" aria-hidden="true">
        <ellipse cx="56" cy="33" rx="35" ry="12.5" fill="#120803" opacity="0.62"/>
        <g id="posse-leg-bl" transform="translate(34 19)">
          <rect x="-5" y="-2" width="11" height="4" rx="1.8" fill="#181210"/>
        </g>
        <g id="posse-leg-br" transform="translate(34 41)">
          <rect x="-5" y="-2" width="11" height="4" rx="1.8" fill="#181210"/>
        </g>
        <g id="posse-leg-fl" transform="translate(74 18.5)">
          <rect x="-4" y="-2" width="12" height="4" rx="1.8" fill="#1f1714"/>
        </g>
        <g id="posse-leg-fr" transform="translate(74 41.5)">
          <rect x="-4" y="-2" width="12" height="4" rx="1.8" fill="#1f1714"/>
        </g>
        <path d="M27 30 C20 27, 13 26, 8 29 C13 31, 13 32, 8 34 C15 35, 22 33, 27 30 Z" fill="#0d0a09"/>
        <path d="M26 30 C26 21, 37 19, 50 19.5 C61 20, 72 20.5, 79 23.5 C83 25.5, 83 34.5, 79 36.5 C72 39.5, 61 40, 50 40.5 C37 41, 26 39, 26 30 Z" fill="#231c1a" stroke="#0c0807" stroke-width="1"/>
        <rect x="43" y="19.5" width="21" height="21" rx="3.2" fill="#1e3a5f" stroke="#d9a05b" stroke-width="0.9"/>
        <path d="M74 24.5 L94 26 C100 26.5, 105 28, 105.5 30 C105 32, 100 33.5, 94 34 L74 35.5 Z" fill="#231c1a" stroke="#0c0807" stroke-width="0.9"/>
        <ellipse cx="53.5" cy="30" rx="6.2" ry="7.4" fill="#1a120d" stroke="#d9a05b" stroke-width="0.8"/>
        <ellipse cx="53.8" cy="30" rx="3.6" ry="4.2" fill="#0d0806"/>
        <circle cx="64" cy="24" r="2.2" fill="#fbbf24"/>
      </svg>
    </div>
  </div>

<?php
$chapterNum = 0;
foreach ($sections as $sec):
    $key = (string) $sec['section_key'];
    if ((int) $sec['is_enabled'] !== 1) {
        continue;
    }

    $chapterLabel = '';
    if (in_array($key, ['about', 'skills', 'projects', 'experience', 'contact'], true)) {
        $chapterNum++;
        $chapterLabel = 'CHAPTER ' . str_pad((string) $chapterNum, 2, '0', STR_PAD_LEFT);
    }

    switch ($key):
        case 'hero':
?>
<section id="hero" class="hero-vice">
  <div class="hero-backdrop" aria-hidden="true">
    <?php if ($heroBgType === 'video' && $heroBgPath !== ''): ?>
      <video class="hero-media-layer parallax-layer" data-parallax-speed="0.18" autoplay muted loop playsinline>
        <source src="<?= Helpers::e(Helpers::asset($heroBgPath)) ?>" type="<?= Helpers::e($siteSettings['hero_bg_mime'] ?? 'video/mp4') ?>">
      </video>
    <?php elseif ($heroBgType === 'image' && $heroBgPath !== ''): ?>
      <img src="<?= Helpers::e(Helpers::asset($heroBgPath)) ?>" alt="" class="hero-media-layer parallax-layer" data-parallax-speed="0.22">
    <?php else: ?>
      <!-- Original Vice Sunset Multi-Layer Parallax Landscape -->
      <div class="vice-sky parallax-layer" data-parallax-speed="0.08"></div>
      <div class="vice-sun-wrap parallax-layer" data-parallax-speed="0.16">
        <div class="vice-sun"></div>
      </div>
      <div class="vice-haze"></div>

      <!-- Illuminated Miami-Inspired Coastal Skyline SVG -->
      <svg class="vice-skyline parallax-layer" data-parallax-speed="0.26" viewBox="0 0 1600 420" preserveAspectRatio="xMidYMax slice" fill="none">
        <defs>
          <linearGradient id="skylineBody" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#17102c"/>
            <stop offset="100%" stop-color="#08080c"/>
          </linearGradient>
        </defs>
        <path d="M0 420 V310 H48 V245 H88 V310 H112 V205 H155 V175 H172 V205 H198 V285 H238 V150 H292 V290 H328 V220 H374 V130 H392 V92 H406 V130 H434 V265 H472 V190 H528 V295 H575 V165 H615 V140 H646 V165 H670 V275 H720 V215 H764 V110 H818 V240 H860 V185 H905 V285 H955 V145 H1018 V255 H1058 V170 H1108 V120 H1148 V265 H1198 V195 H1255 V295 H1305 V155 H1355 V245 H1405 V180 H1465 V275 H1515 V225 H1565 V300 H1600 V420 Z" fill="url(#skylineBody)"/>
        <!-- Neon Rooftop & Window Accents -->
        <rect x="246" y="164" width="38" height="3" fill="#ff497d" opacity="0.85"/>
        <rect x="380" y="138" width="46" height="3" fill="#38e8ff" opacity="0.9"/>
        <rect x="772" y="122" width="38" height="3" fill="#ff497d" opacity="0.85"/>
        <rect x="1114" y="130" width="28" height="3" fill="#38e8ff" opacity="0.9"/>
        <rect x="1312" y="166" width="36" height="3" fill="#ff985c" opacity="0.85"/>
        <g fill="#38e8ff" opacity="0.35">
          <rect x="252" y="185" width="4" height="10"/><rect x="266" y="185" width="4" height="10"/><rect x="252" y="205" width="4" height="10"/>
          <rect x="388" y="160" width="4" height="14"/><rect x="404" y="160" width="4" height="14"/><rect x="418" y="178" width="4" height="14"/>
          <rect x="776" y="145" width="5" height="14"/><rect x="794" y="145" width="5" height="14"/><rect x="776" y="175" width="5" height="14"/>
          <rect x="968" y="170" width="4" height="12"/><rect x="984" y="170" width="4" height="12"/><rect x="1000" y="190" width="4" height="12"/>
          <rect x="1120" y="152" width="4" height="12"/><rect x="1132" y="152" width="4" height="12"/>
        </g>
        <g fill="#ff497d" opacity="0.4">
          <rect x="588" y="185" width="5" height="12"/><rect x="606" y="185" width="5" height="12"/>
          <rect x="1318" y="188" width="4" height="12"/><rect x="1334" y="188" width="4" height="12"/>
        </g>
        <!-- Ocean Horizon Glow Line -->
        <rect x="0" y="378" width="1600" height="2" fill="#ff497d" opacity="0.45"/>
        <rect x="0" y="390" width="1600" height="1" fill="#38e8ff" opacity="0.3"/>
      </svg>

      <!-- Old Western Frontier Town, Timber Houses & Desert Mesa Backdrop (Arthur Mode) -->
      <svg class="frontier-skyline parallax-layer" data-parallax-speed="0.26" viewBox="0 0 1600 420" preserveAspectRatio="xMidYMax slice" fill="none" aria-hidden="true">
        <defs>
          <linearGradient id="mesaRidge" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#3b190f"/>
            <stop offset="100%" stop-color="#140906"/>
          </linearGradient>
          <linearGradient id="timberTown" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#1f100a"/>
            <stop offset="100%" stop-color="#0b0503"/>
          </linearGradient>
        </defs>

        <!-- Distant Red-Rock Mesas & Buttes -->
        <path d="M0 420 V290 L70 250 H190 L240 295 L320 275 L410 195 H525 L575 265 L690 275 L770 230 H880 L940 280 L1075 185 H1210 L1275 260 L1390 245 L1460 205 H1555 L1600 265 V420 Z" fill="url(#mesaRidge)" opacity="0.82"/>

        <!-- Frontier Timber Houses, Pitched Barns, Saloon False-Fronts, Windmill & Chapel Steeple -->
        <path d="M0 420 V332 H44 V268 L94 232 L144 268 V332 H166 V242 H242 V224 H284 V242 V332 H305 V278 L345 245 L385 278 V332 H418 V292 H496 V228 L536 188 L576 228 V292 H602 V252 H686 V332 H712 V264 L758 228 L804 264 V332 H838 V236 H898 V212 H948 V236 V332 H976 V278 L1026 244 L1076 278 V332 H1108 V248 H1184 V332 H1212 V222 H1228 V142 L1236 105 L1244 142 V222 L1266 258 H1322 V238 L1368 202 L1414 238 V332 H1448 V276 L1496 244 L1544 276 V332 H1600 V420 Z" fill="url(#timberTown)"/>

        <!-- Wooden Porch Roof Overhangs & Corral Posts -->
        <path d="M36 300 H152 M158 292 H292 M490 296 H584 M602 296 H692 M832 294 H956 M1102 296 H1192 M1314 298 H1422" stroke="#150b07" stroke-width="4" stroke-linecap="square"/>
        <path d="M1200 176 L1236 146 L1272 176 M1236 105 V88 M1228 96 H1244" stroke="#1b0d08" stroke-width="3" stroke-linecap="round"/>

        <!-- Windmill / Water Tower Silhouette (Right Ranch) -->
        <g stroke="#1b0d08" stroke-width="2.4" fill="none">
          <path d="M1284 332 L1296 196 H1308 L1320 332"/>
          <line x1="1289" y1="265" x2="1315" y2="265"/>
          <line x1="1293" y1="228" x2="1311" y2="228"/>
          <circle cx="1302" cy="184" r="19" stroke-width="1.6"/>
          <line x1="1283" y1="184" x2="1321" y2="184"/>
          <line x1="1302" y1="165" x2="1302" y2="203"/>
          <line x1="1289" y1="171" x2="1315" y2="197"/>
          <line x1="1315" y1="171" x2="1289" y2="197"/>
        </g>

        <!-- Warm Oil-Lantern House Windows & Saloon Porch Lights -->
        <g fill="#f59e0b" opacity="0.72">
          <rect x="66" y="276" width="10" height="14" rx="1"/><rect x="112" y="276" width="10" height="14" rx="1"/>
          <rect x="186" y="258" width="11" height="15" rx="1"/><rect x="218" y="258" width="11" height="15" rx="1"/><rect x="252" y="258" width="11" height="15" rx="1"/>
          <rect x="336" y="284" width="10" height="13" rx="1"/>
          <rect x="528" y="242" width="14" height="18" rx="1"/>
          <rect x="626" y="268" width="10" height="14" rx="1"/><rect x="654" y="268" width="10" height="14" rx="1"/>
          <rect x="748" y="272" width="11" height="14" rx="1"/>
          <rect x="858" y="252" width="11" height="15" rx="1"/><rect x="892" y="252" width="11" height="15" rx="1"/><rect x="922" y="252" width="11" height="15" rx="1"/>
          <rect x="1018" y="284" width="11" height="13" rx="1"/>
          <rect x="1126" y="264" width="10" height="14" rx="1"/><rect x="1156" y="264" width="10" height="14" rx="1"/>
          <rect x="1358" y="252" width="11" height="15" rx="1"/>
          <rect x="1488" y="282" width="10" height="13" rx="1"/>
        </g>

        <!-- Sandy Trail Horizon Dust Glow -->
        <rect x="0" y="366" width="1600" height="4" fill="#9c6e3c" opacity="0.5"/>
        <rect x="0" y="378" width="1600" height="1.5" fill="#d9a05b" opacity="0.38"/>
      </svg>

      <!-- Live Open-World Animated Scene (Characters, Cruisers, Chopper & Gunfire Flashes) -->
      <canvas id="vice-live-canvas" class="vice-live-canvas" aria-hidden="true"></canvas>

      <!-- Palm Tree Silhouettes (Left & Right Foreground Parallax) -->
      <svg class="vice-palms vice-palms-left parallax-layer" data-parallax-speed="0.38" viewBox="0 0 420 520" fill="none">
        <path d="M88 520 Q118 350 156 196 L170 198 Q138 354 118 520 Z" fill="#08080c"/>
        <path d="M162 200 C110 142 42 146 6 184 C56 172 108 176 156 206 Z" fill="#08080c"/>
        <path d="M162 198 C126 118 68 86 14 96 C70 108 118 140 158 202 Z" fill="#08080c"/>
        <path d="M164 198 C168 112 132 52 84 26 C126 68 148 128 160 198 Z" fill="#08080c"/>
        <path d="M166 198 C216 122 284 96 346 114 C284 126 226 148 168 204 Z" fill="#08080c"/>
        <path d="M168 202 C240 170 318 186 376 238 C312 210 242 198 166 208 Z" fill="#08080c"/>
        <path d="M164 204 C216 224 268 272 296 326 C250 278 208 238 160 208 Z" fill="#08080c"/>
      </svg>

      <svg class="vice-palms vice-palms-right parallax-layer" data-parallax-speed="0.42" viewBox="0 0 420 520" fill="none">
        <path d="M332 520 Q302 350 264 196 L250 198 Q282 354 302 520 Z" fill="#08080c"/>
        <path d="M258 200 C310 142 378 146 414 184 C364 172 312 176 264 206 Z" fill="#08080c"/>
        <path d="M258 198 C294 118 352 86 406 96 C350 108 302 140 262 202 Z" fill="#08080c"/>
        <path d="M256 198 C252 112 288 52 336 26 C294 68 272 128 260 198 Z" fill="#08080c"/>
        <path d="M254 198 C204 122 136 96 74 114 C136 126 194 148 252 204 Z" fill="#08080c"/>
        <path d="M252 202 C180 170 102 186 44 238 C108 210 178 198 254 208 Z" fill="#08080c"/>
      </svg>

      <!-- Desert Saguaro Cacti & Ranch Rail Silhouettes (Arthur Mode Foreground) -->
      <svg class="frontier-cacti frontier-cacti-left parallax-layer" data-parallax-speed="0.38" viewBox="0 0 420 520" fill="none" aria-hidden="true">
        <path d="M114 520 V172 C114 150 146 150 146 172 V520 Z" fill="#120905"/>
        <path d="M114 295 H80 C62 295 54 282 54 264 V212 C54 194 82 194 82 212 V264 H114 Z" fill="#120905"/>
        <path d="M146 258 H186 C204 258 212 245 212 226 V178 C212 160 184 160 184 178 V226 H146 Z" fill="#120905"/>
        <path d="M252 520 V356 C252 342 272 342 272 356 V520 Z" fill="#150b07"/>
        <path d="M272 422 H296 C308 422 314 412 314 398 V372 C314 360 296 360 296 372 V398 H272 Z" fill="#150b07"/>
        <path d="M0 472 H360 M0 494 H340" stroke="#180d08" stroke-width="6"/>
        <path d="M36 458 V520 M194 456 V520 M318 462 V520" stroke="#180d08" stroke-width="8"/>
      </svg>

      <svg class="frontier-cacti frontier-cacti-right parallax-layer" data-parallax-speed="0.42" viewBox="0 0 420 520" fill="none" aria-hidden="true">
        <path d="M274 520 V182 C274 160 306 160 306 182 V520 Z" fill="#120905"/>
        <path d="M306 300 H340 C358 300 366 286 366 268 V216 C366 198 338 198 338 216 V268 H306 Z" fill="#120905"/>
        <path d="M274 260 H236 C218 260 210 246 210 228 V186 C210 168 238 168 238 186 V228 H274 Z" fill="#120905"/>
        <path d="M148 520 V366 C148 352 168 352 168 366 V520 Z" fill="#150b07"/>
        <path d="M148 428 H124 C112 428 106 418 106 404 V380 C106 368 124 368 124 380 V404 H148 Z" fill="#150b07"/>
        <path d="M60 472 H420 M80 494 H420" stroke="#180d08" stroke-width="6"/>
        <path d="M102 462 V520 M226 456 V520 M384 458 V520" stroke="#180d08" stroke-width="8"/>
      </svg>
    <?php endif; ?>
    <div class="hero-scrim"></div>
  </div>

  <div class="container hero-foreground">
    <div class="hero-top-meta hero-reveal">
      <?php if (!empty($profile['availability_text'])): ?>
        <div class="availability-pill">
          <span class="status-dot <?= (int) ($profile['is_available'] ?? 1) === 1 ? 'is-online' : 'is-offline' ?>" aria-hidden="true"></span>
          <span><?= Helpers::e($profile['availability_text']) ?></span>
        </div>
      <?php endif; ?>
      <span class="location-tag"><?= Helpers::e($profile['university'] ?: 'VIT-AP University') ?> // <?= Helpers::e($profile['graduation_year'] ?: '2027') ?></span>
    </div>

    <h1 class="hero-mega-title hero-reveal" data-text="<?= Helpers::e($heroDisplayName) ?>">
      <?= Helpers::e($heroDisplayName) ?>
    </h1>

    <div class="hero-subtitle-bar hero-reveal">
      <span class="hero-profession"><?= Helpers::e($profile['professional_title']) ?></span>
      <span class="role-divider" aria-hidden="true">/</span>
      <span
        class="animated-role"
        id="animated-role"
        data-roles="<?= Helpers::e(json_encode($animatedTitles, JSON_UNESCAPED_UNICODE)) ?>"
      ><?= Helpers::e($animatedTitles[0]) ?></span>
    </div>

    <?php if (!empty($profile['hero_intro'])): ?>
      <p class="hero-intro hero-reveal"><?= Helpers::e($profile['hero_intro']) ?></p>
    <?php endif; ?>

    <div class="hero-cta-group hero-reveal">
      <a href="#projects" class="btn btn-vice-primary">
        <span><?= Helpers::e($profile['hero_cta_primary_text'] ?: 'Explore Portfolio') ?></span>
        <i data-lucide="arrow-down-right" class="icon-sm"></i>
      </a>

      <?php if (!empty($profile['resume_path'])): ?>
        <a href="<?= Helpers::e(Helpers::url('/resume')) ?>" target="_blank" rel="noopener" class="btn btn-vice-secondary">
          <i data-lucide="download" class="icon-sm"></i>
          <span><?= Helpers::e($profile['hero_cta_secondary_text'] ?: 'Download Resume') ?></span>
        </a>
      <?php else: ?>
        <a href="<?= Helpers::e(Helpers::url('/resume')) ?>" class="btn btn-vice-secondary" title="Upload resume PDF in Control Center">
          <i data-lucide="download" class="icon-sm"></i>
          <span><?= Helpers::e($profile['hero_cta_secondary_text'] ?: 'Download Resume') ?></span>
        </a>
      <?php endif; ?>

      <a href="#contact" class="btn btn-vice-ghost">
        <i data-lucide="send" class="icon-sm"></i>
        <span>Get in Touch</span>
      </a>
    </div>

    <?php if (!empty($socialLinks)): ?>
      <div class="hero-socials hero-reveal">
        <?php foreach ($socialLinks as $social): ?>
          <a href="<?= Helpers::e(Helpers::safeUrl($social['url'])) ?>" target="_blank" rel="noopener noreferrer" class="social-chip" aria-label="<?= Helpers::e($social['label']) ?>">
            <i data-lucide="<?= Helpers::e($social['icon'] ?: 'link') ?>" class="icon-xs"></i>
            <span><?= Helpers::e($social['label']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <a href="#about" class="scroll-cue" aria-label="Scroll to Character Profile">
    <span>SCROLL</span>
    <i data-lucide="chevron-down" class="icon-sm"></i>
  </a>
</section>

<?php
            break;
        case 'about':
?>
<section id="about" class="section-block section-profile">
  <div class="container">
    <div class="section-header gs-reveal">
      <span class="section-kicker"><?= Helpers::e($chapterLabel) ?> // <?= Helpers::e($sec['nav_label'] ?: 'Profile') ?></span>
      <h2 class="section-display-title"><?= Helpers::e($sec['title']) ?></h2>
      <?php if (!empty($sec['subtitle'])): ?>
        <p class="section-subtitle"><?= Helpers::e($sec['subtitle']) ?></p>
      <?php endif; ?>
    </div>

    <div class="dossier-grid">
      <!-- Cinematic Portrait Column -->
      <aside class="vice-panel dossier-portrait-card gs-reveal">
        <div class="portrait-frame">
          <img
            src="<?= Helpers::e($avatarUrl) ?>"
            alt="<?= Helpers::e($profile['avatar_alt'] ?: $profile['full_name']) ?>"
            class="portrait-img"
            loading="lazy"
          >
          <div class="portrait-scan-overlay" aria-hidden="true"></div>
          <span class="dossier-stamp">CLASS OF <?= Helpers::e($profile['graduation_year'] ?: '2027') ?></span>
        </div>

        <div class="dossier-identity">
          <h3><?= Helpers::e($profile['full_name']) ?></h3>
          <p class="identity-role"><?= Helpers::e($profile['professional_title']) ?></p>
          <div class="identity-meta-row">
            <span><i data-lucide="graduation-cap" class="icon-xs"></i> <?= Helpers::e($profile['university'] ?: 'VIT-AP University') ?></span>
            <?php if (!empty($profile['location'])): ?>
              <span><i data-lucide="map-pin" class="icon-xs"></i> <?= Helpers::e($profile['location']) ?></span>
            <?php endif; ?>
          </div>
        </div>

        <div class="dossier-stats">
          <?php
            $stats = [
                [$profile['stat_one_value'] ?? '', $profile['stat_one_label'] ?? ''],
                [$profile['stat_two_value'] ?? '', $profile['stat_two_label'] ?? ''],
                [$profile['stat_three_value'] ?? '', $profile['stat_three_label'] ?? ''],
            ];
            foreach ($stats as [$val, $lbl]):
                if (trim((string) $val) === '' && trim((string) $lbl) === '') {
                    continue;
                }
          ?>
            <div class="dossier-stat-box">
              <strong><?= Helpers::e($val) ?></strong>
              <span><?= Helpers::e($lbl) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </aside>

      <!-- Editorial Character Dossier -->
      <div class="dossier-content-col">
        <article class="vice-panel dossier-bio-panel gs-reveal">
          <span class="panel-tag">BIOGRAPHY &amp; DIRECTIVES</span>
          <h3 class="dossier-heading"><?= Helpers::e($profile['about_heading'] ?: $profile['professional_title']) ?></h3>
          <div class="prose-block">
            <?php foreach (preg_split('/\r\n|\r|\n/', (string) ($profile['about_bio'] ?? '')) as $para): ?>
              <?php if (trim($para) !== ''): ?>
                <p><?= Helpers::e($para) ?></p>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>

          <?php if (!empty($aboutHighlights)): ?>
            <ul class="highlight-list">
              <?php foreach ($aboutHighlights as $hl): ?>
                <li>
                  <i data-lucide="zap" class="icon-xs neon-pink-icon"></i>
                  <span><?= Helpers::e($hl) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </article>

        <div class="dossier-subgrid">
          <?php if ($eduEnabled && !empty($education)): ?>
            <article class="vice-panel dossier-edu-panel gs-reveal">
              <span class="panel-tag">ACADEMIC RECORD</span>
              <?php foreach ($education as $edu): ?>
                <div class="mini-edu-item">
                  <div class="mini-edu-head">
                    <strong><?= Helpers::e($edu['institution']) ?></strong>
                    <span class="mono-pill"><?= Helpers::e($edu['start_year']) ?>–<?= Helpers::e($edu['end_year'] ?: 'Present') ?></span>
                  </div>
                  <p><?= Helpers::e($edu['degree']) ?><?= !empty($edu['field_of_study']) ? ' · ' . Helpers::e($edu['field_of_study']) : '' ?></p>
                  <?php if (!empty($edu['score'])): ?>
                    <span class="badge badge-cyan"><?= Helpers::e($edu['score']) ?></span>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </article>
          <?php endif; ?>

          <?php if (!empty($aboutInterests) || !empty($achievements)): ?>
            <article class="vice-panel dossier-interests-panel gs-reveal">
              <span class="panel-tag">SPECIALIZATIONS &amp; HONORS</span>
              <?php if (!empty($aboutInterests)): ?>
                <div class="interest-tags">
                  <?php foreach ($aboutInterests as $interest): ?>
                    <span class="interest-pill">
                      <i data-lucide="crosshair" class="icon-xs neon-cyan-icon"></i>
                      <?= Helpers::e($interest) ?>
                    </span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <?php if ($credEnabled && !empty($achievements)): ?>
                <div class="mini-achievements">
                  <?php foreach (array_slice($achievements, 0, 3) as $ach): ?>
                    <div class="mini-ach-row">
                      <i data-lucide="trophy" class="icon-xs neon-orange-icon"></i>
                      <span><?= Helpers::e($ach['title']) ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </article>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
            break;
        case 'skills':
?>
<section id="skills" class="section-block section-skills">
  <div class="container">
    <div class="section-header-row gs-reveal">
      <div>
        <span class="section-kicker"><?= Helpers::e($chapterLabel) ?> // <?= Helpers::e($sec['nav_label'] ?: 'Skills') ?></span>
        <h2 class="section-display-title"><?= Helpers::e($sec['title']) ?></h2>
        <?php if (!empty($sec['subtitle'])): ?>
          <p class="section-subtitle"><?= Helpers::e($sec['subtitle']) ?></p>
        <?php endif; ?>
      </div>

      <?php if (!empty($skillCategories)): ?>
        <div class="filter-bar" role="tablist" aria-label="Skill Tree Categories">
          <button type="button" class="filter-btn is-active" data-skill-filter="all" role="tab" aria-selected="true">All Branches</button>
          <?php foreach ($skillCategories as $cat): ?>
            <button type="button" class="filter-btn" data-skill-filter="<?= Helpers::e($cat['slug']) ?>" role="tab" aria-selected="false">
              <?= Helpers::e($cat['name']) ?>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if (empty($skillCategories)): ?>
      <div class="vice-panel empty-state gs-reveal">
        <i data-lucide="cpu" class="icon-lg"></i>
        <p>No skill nodes published yet. Add categories and skills from the Control Center.</p>
      </div>
    <?php else: ?>
      <div class="skill-tree-grid" id="skill-tree-grid">
        <?php foreach ($skillCategories as $cat): ?>
          <article class="vice-panel skill-branch-card gs-reveal" data-skill-cat="<?= Helpers::e($cat['slug']) ?>">
            <div class="skill-cat-head">
              <div class="skill-cat-icon">
                <i data-lucide="<?= Helpers::e($cat['icon'] ?: 'layers') ?>" class="icon-sm"></i>
              </div>
              <div>
                <h3><?= Helpers::e($cat['name']) ?></h3>
                <?php if (!empty($cat['description'])): ?>
                  <p><?= Helpers::e($cat['description']) ?></p>
                <?php endif; ?>
              </div>
            </div>

            <div class="skill-nodes">
              <?php foreach ($cat['skills'] as $skill): ?>
                <?php $pct = max(0, min(100, (int) $skill['proficiency'])); ?>
                <div class="skill-node">
                  <div class="skill-node-top">
                    <span class="skill-name">
                      <i data-lucide="<?= Helpers::e($skill['icon'] ?: 'code-2') ?>" class="icon-xs neon-cyan-icon"></i>
                      <?= Helpers::e($skill['name']) ?>
                    </span>
                    <span class="skill-pct"><?= $pct ?>%</span>
                  </div>
                  <div class="skill-bar" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?= Helpers::e($skill['name']) ?> proficiency">
                    <span class="skill-bar-fill" style="--proficiency: <?= $pct ?>%"></span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php
            break;
        case 'projects':
?>
<section id="projects" class="section-block section-projects">
  <div class="container">
    <div class="section-header-row gs-reveal">
      <div>
        <span class="section-kicker"><?= Helpers::e($chapterLabel) ?> // <?= Helpers::e($sec['nav_label'] ?: 'Projects') ?></span>
        <h2 class="section-display-title"><?= Helpers::e($sec['title']) ?></h2>
        <?php if (!empty($sec['subtitle'])): ?>
          <p class="section-subtitle"><?= Helpers::e($sec['subtitle']) ?></p>
        <?php endif; ?>
      </div>

      <?php if (!empty($projectCategories)): ?>
        <div class="filter-bar" role="tablist" aria-label="Filter missions by category">
          <button type="button" class="filter-btn is-active" data-filter="all" role="tab" aria-selected="true">All Missions</button>
          <?php foreach ($projectCategories as $category): ?>
            <button type="button" class="filter-btn" data-filter="<?= Helpers::e($category) ?>" role="tab" aria-selected="false">
              <?= Helpers::e($category) ?>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if (empty($projects)): ?>
      <div class="vice-panel empty-state gs-reveal">
        <i data-lucide="folder-git-2" class="icon-lg"></i>
        <p>No mission entries are currently published.</p>
      </div>
    <?php else: ?>
      <div class="missions-grid" id="projects-grid">
        <?php foreach ($projects as $idx => $project): ?>
          <?php $missionIndex = $idx + 1; ?>
          <?php require __DIR__ . '/../components/project-card.php'; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php
            break;
        case 'experience':
?>
<section id="experience" class="section-block section-timeline">
  <div class="container">
    <div class="section-header-row gs-reveal">
      <div>
        <span class="section-kicker"><?= Helpers::e($chapterLabel) ?> // <?= Helpers::e($sec['nav_label'] ?: 'Experience') ?></span>
        <h2 class="section-display-title"><?= Helpers::e($sec['title']) ?></h2>
        <?php if (!empty($sec['subtitle'])): ?>
          <p class="section-subtitle"><?= Helpers::e($sec['subtitle']) ?></p>
        <?php endif; ?>
      </div>

      <?php if (!empty($timelineItems)): ?>
        <div class="filter-bar" role="tablist" aria-label="Career progression filter">
          <button type="button" class="filter-btn is-active" data-timeline-filter="all" role="tab" aria-selected="true">All Milestones</button>
          <button type="button" class="filter-btn" data-timeline-filter="experience" role="tab" aria-selected="false">Experience</button>
          <button type="button" class="filter-btn" data-timeline-filter="education" role="tab" aria-selected="false">Education</button>
          <button type="button" class="filter-btn" data-timeline-filter="credentials" role="tab" aria-selected="false">Credentials</button>
        </div>
      <?php endif; ?>
    </div>

    <?php if (empty($timelineItems)): ?>
      <div class="vice-panel empty-state gs-reveal">
        <i data-lucide="route" class="icon-lg"></i>
        <p>Career milestones added via the Control Center will appear along this progression timeline.</p>
      </div>
    <?php else: ?>
      <div class="career-timeline" id="career-timeline">
        <div class="timeline-spine" aria-hidden="true"></div>
        <?php foreach ($timelineItems as $item): ?>
          <article class="timeline-entry gs-reveal" data-timeline-kind="<?= Helpers::e($item['kind']) ?>">
            <div class="timeline-node" aria-hidden="true"></div>
            <div class="vice-panel timeline-card">
              <div class="timeline-card-top">
                <div class="timeline-org">
                  <?php if (!empty($item['logo'])): ?>
                    <img src="<?= Helpers::e(Helpers::asset($item['logo'])) ?>" alt="" class="org-logo" loading="lazy">
                  <?php endif; ?>
                  <div>
                    <span class="badge <?= $item['kind'] === 'education' ? 'badge-cyan' : ($item['kind'] === 'credentials' ? 'badge-orange' : 'badge-pink') ?>">
                      <?= Helpers::e($item['badge']) ?>
                    </span>
                    <h3><?= Helpers::e($item['title']) ?></h3>
                    <?php if (!empty($item['subtitle'])): ?>
                      <p class="org-name"><?= Helpers::e($item['subtitle']) ?></p>
                    <?php endif; ?>
                  </div>
                </div>
                <span class="mono-pill"><?= Helpers::e($item['date']) ?></span>
              </div>

              <?php if (!empty($item['description'])): ?>
                <p class="timeline-desc"><?= Helpers::e($item['description']) ?></p>
              <?php endif; ?>

              <?php if (!empty($item['bullets'])): ?>
                <ul class="bullet-list">
                  <?php foreach ($item['bullets'] as $line): ?>
                    <li><?= Helpers::e(ltrim($line, '-• ')) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <?php if (!empty($item['url'])): ?>
                <a href="<?= Helpers::e(Helpers::safeUrl($item['url'])) ?>" target="_blank" rel="noopener noreferrer" class="mission-brief-link mt-12">
                  <span>Verify Credential</span>
                  <i data-lucide="external-link" class="icon-xs"></i>
                </a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php
            break;
        case 'contact':
?>
<section id="contact" class="section-block section-contact">
  <div class="contact-night-backdrop" aria-hidden="true">
    <?php if ($contactBgPath !== ''): ?>
      <img src="<?= Helpers::e(Helpers::asset($contactBgPath)) ?>" alt="" class="contact-bg-img">
    <?php else: ?>
      <!-- Original Neon Nighttime City Backdrop SVG -->
      <svg class="contact-city-svg" viewBox="0 0 1600 500" preserveAspectRatio="xMidYMax slice" fill="none">
        <rect width="1600" height="500" fill="#08080c"/>
        <radialGradient id="nightGlow" cx="50%" cy="60%" r="55%">
          <stop offset="0%" stop-color="#1e1142" stop-opacity="0.9"/>
          <stop offset="100%" stop-color="#08080c" stop-opacity="1"/>
        </radialGradient>
        <rect width="1600" height="500" fill="url(#nightGlow)"/>
        <path d="M0 500 V340 H70 V260 H130 V340 H175 V210 H245 V340 H290 V165 H360 V340 H415 V240 H485 V125 H545 V340 H605 V200 H680 V340 H740 V150 H825 V340 H890 V220 H950 V135 H1030 V340 H1100 V195 H1175 V340 H1235 V170 H1315 V340 H1375 V250 H1450 V195 H1530 V340 H1600 V500 Z" fill="#0b0916"/>
        <rect x="492" y="136" width="46" height="3" fill="#38e8ff" opacity="0.8"/>
        <rect x="752" y="160" width="60" height="3" fill="#ff497d" opacity="0.8"/>
        <rect x="960" y="146" width="60" height="3" fill="#a78bfa" opacity="0.8"/>
        <rect x="1245" y="182" width="58" height="3" fill="#38e8ff" opacity="0.8"/>
        <line x1="0" y1="395" x2="1600" y2="395" stroke="#38e8ff" stroke-opacity="0.25" stroke-width="1.5"/>
      </svg>

      <!-- Frontier Night Cabins & Campfire Backdrop (Arthur Mode Contact) -->
      <svg class="contact-frontier-svg" viewBox="0 0 1600 500" preserveAspectRatio="xMidYMax slice" fill="none" aria-hidden="true">
        <rect width="1600" height="500" fill="#0c0604"/>
        <radialGradient id="frontierNightGlow" cx="50%" cy="62%" r="55%">
          <stop offset="0%" stop-color="#3b160d" stop-opacity="0.9"/>
          <stop offset="100%" stop-color="#0c0604" stop-opacity="1"/>
        </radialGradient>
        <rect width="1600" height="500" fill="url(#frontierNightGlow)"/>
        <path d="M0 500 V340 H90 V285 L155 245 L220 285 V340 H310 V270 H420 V340 H470 V260 L540 212 L610 260 V340 H710 V280 H835 V240 H910 V280 V340 H1020 V265 L1095 220 L1170 265 V340 H1265 V275 H1390 V340 H1450 V285 L1520 245 L1590 285 V340 H1600 V500 Z" fill="#160a06"/>
        <g fill="#f59e0b" opacity="0.65">
          <rect x="148" y="294" width="12" height="16"/><rect x="532" y="270" width="14" height="18"/>
          <rect x="866" y="290" width="12" height="16"/><rect x="1088" y="278" width="14" height="17"/>
          <rect x="1512" y="296" width="12" height="15"/>
        </g>
        <line x1="0" y1="395" x2="1600" y2="395" stroke="#d9a05b" stroke-opacity="0.32" stroke-width="2"/>
      </svg>
    <?php endif; ?>
    <div class="contact-scrim"></div>
  </div>

  <div class="container contact-foreground">
    <div class="section-header gs-reveal">
      <span class="section-kicker"><?= Helpers::e($chapterLabel) ?> // <?= Helpers::e($sec['nav_label'] ?: 'Contact') ?></span>
      <h2 class="section-display-title"><?= Helpers::e($sec['title']) ?></h2>
      <?php if (!empty($sec['subtitle'])): ?>
        <p class="section-subtitle"><?= Helpers::e($sec['subtitle']) ?></p>
      <?php endif; ?>
    </div>

    <div class="contact-grid">
      <aside class="vice-panel contact-info-panel gs-reveal">
        <span class="panel-tag">DIRECT CHANNEL</span>
        <h3>Ready for the next build.</h3>
        <p class="contact-lead">
          Open to software engineering internships, AI &amp; full-stack collaborations, and technical conversations.
        </p>

        <div class="contact-channels">
          <?php if (!empty($profile['email'])): ?>
            <a href="mailto:<?= Helpers::e($profile['email']) ?>" class="contact-channel">
              <i data-lucide="mail" class="icon-sm neon-cyan-icon"></i>
              <div>
                <span class="channel-label">Email</span>
                <span class="channel-val"><?= Helpers::e($profile['email']) ?></span>
              </div>
            </a>
          <?php endif; ?>

          <div class="contact-channel">
            <i data-lucide="graduation-cap" class="icon-sm neon-pink-icon"></i>
            <div>
              <span class="channel-label">University</span>
              <span class="channel-val"><?= Helpers::e($profile['university'] ?: 'VIT-AP University') ?> &middot; Class of <?= Helpers::e($profile['graduation_year'] ?: '2027') ?></span>
            </div>
          </div>

          <?php if (!empty($profile['location'])): ?>
            <div class="contact-channel">
              <i data-lucide="map-pin" class="icon-sm neon-orange-icon"></i>
              <div>
                <span class="channel-label">Location</span>
                <span class="channel-val"><?= Helpers::e($profile['location']) ?></span>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <?php if (!empty($socialLinks)): ?>
          <div class="contact-socials">
            <span class="panel-tag">NETWORKS</span>
            <div class="social-pills">
              <?php foreach ($socialLinks as $social): ?>
                <a href="<?= Helpers::e(Helpers::safeUrl($social['url'])) ?>" target="_blank" rel="noopener noreferrer" class="social-pill">
                  <i data-lucide="<?= Helpers::e($social['icon'] ?: 'link') ?>" class="icon-xs"></i>
                  <span><?= Helpers::e($social['label']) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </aside>

      <div class="vice-panel contact-form-panel gs-reveal">
        <form id="contact-form" action="<?= Helpers::e(Helpers::url('/contact')) ?>" method="POST" novalidate>
          <?= Csrf::field() ?>
          <input type="hidden" name="_form_rendered_at" value="<?= (int) ($renderedAt ?? time()) ?>">
          <div class="hp-field" aria-hidden="true">
            <label for="website_url">Website</label>
            <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="sender_name">Name <span aria-hidden="true">*</span></label>
              <input type="text" id="sender_name" name="sender_name" required maxlength="120" placeholder="Your name">
            </div>

            <div class="form-field">
              <label for="sender_email">Email Address <span aria-hidden="true">*</span></label>
              <input type="email" id="sender_email" name="sender_email" required maxlength="160" placeholder="you@company.com">
            </div>
          </div>

          <div class="form-field">
            <label for="subject">Subject <span aria-hidden="true">*</span></label>
            <input type="text" id="subject" name="subject" required maxlength="200" placeholder="Internship opportunity / Project collaboration">
          </div>

          <div class="form-field">
            <label for="message">Message <span aria-hidden="true">*</span></label>
            <textarea id="message" name="message" rows="5" required maxlength="4000" placeholder="Write your message here..."></textarea>
          </div>

          <div id="contact-feedback" class="form-feedback" role="status" aria-live="polite" hidden></div>

          <button type="submit" class="btn btn-vice-primary btn-submit" id="contact-submit-btn">
            <span>Transmit Message</span>
            <i data-lucide="send" class="icon-sm"></i>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php
            break;
    endswitch;
endforeach;
?>
</div>
