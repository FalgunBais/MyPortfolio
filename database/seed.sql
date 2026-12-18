-- ============================================================================
-- Seed Data for portfolio_db (Falgun Singh Bais — Vice City Edition)
-- ============================================================================

USE `portfolio_db`;

SET NAMES utf8mb4;

-- ----------------------------------------------------------------------------
-- Media entries for initial Vice City project covers
-- ----------------------------------------------------------------------------
INSERT INTO `media` (`id`, `original_name`, `file_name`, `file_path`, `mime_type`, `file_size`, `media_type`, `alt_text`) VALUES
(1, 'vocaflow-cover.svg', 'vocaflow-cover.svg', 'uploads/projects/vocaflow-cover.svg', 'image/svg+xml', 3200, 'image', 'VocaFlow AI-powered gesture-controlled vocal processing cover'),
(2, 'aerofuel-cover.svg', 'aerofuel-cover.svg', 'uploads/projects/aerofuel-cover.svg', 'image/svg+xml', 3200, 'image', 'AeroFuel-AI machine learning recommendation system cover'),
(3, 'netrai-cover.svg', 'netrai-cover.svg', 'uploads/projects/netrai-cover.svg', 'image/svg+xml', 3200, 'image', 'NetrAI explainable diabetic retinopathy screening cover'),
(4, 'suspicious-login-cover.svg', 'suspicious-login-cover.svg', 'uploads/projects/suspicious-login-cover.svg', 'image/svg+xml', 3200, 'image', 'Suspicious Login Detection real-time security log analysis cover'),
(5, 'rozario-giardino-cover.svg', 'rozario-giardino-cover.svg', 'uploads/projects/rozario-giardino-cover.svg', 'image/svg+xml', 3200, 'image', 'Rozario Giardino restaurant website cover');

-- ----------------------------------------------------------------------------
-- Profile (Falgun Singh Bais)
-- ----------------------------------------------------------------------------
INSERT INTO `profile` (
  `id`, `full_name`, `hero_display_name`, `professional_title`, `animated_titles`, `tagline`,
  `hero_intro`, `hero_cta_primary_text`, `hero_cta_secondary_text`,
  `about_heading`, `about_bio`, `about_interests`, `about_highlights`,
  `university`, `graduation_year`, `location`, `email`, `phone`,
  `availability_text`, `is_available`,
  `stat_one_value`, `stat_one_label`,
  `stat_two_value`, `stat_two_label`,
  `stat_three_value`, `stat_three_label`
) VALUES (
  1,
  'Falgun Singh Bais',
  'FALGUN BAIS',
  'Computer Science Engineering Student & Full-Stack Developer',
  '["Computer Science Engineering Student","Full-Stack Web Developer","Applied AI & ML Builder","Security-Conscious Systems Engineer"]',
  'Crafting high-contrast full-stack systems, applied machine learning pipelines, and interactive web experiences.',
  'Undergraduate Computer Science Engineer at VIT-AP University (Class of 2027) building full-stack architectures, real-time computer vision tools, and security-first web software.',
  'Explore Portfolio',
  'Download Resume',
  'Character Dossier // Full-Stack & AI Engineering.',
  'I am Falgun Singh Bais, a Computer Science Engineering undergraduate at VIT-AP University graduating in 2027. I build full-stack web applications and applied machine learning software designed for speed, reliability, and memorable visual craft.\n\nAcross gesture-controlled audio processing, explainable retinal screening, security log anomaly detection, and modern web design, I focus on clean relational architecture, thoughtful UI/UX, and production-grade execution.',
  '["Full-Stack Architecture","Applied Machine Learning","Computer Vision & Audio DSP","Security Log Analytics"]',
  '["B.Tech Computer Science Engineering — VIT-AP University (2027)","End-to-end builder across PHP/MySQL, Python AI pipelines & modern UI motion","Committed to clean, secure, database-driven software craft"]',
  'VIT-AP University',
  2027,
  'India',
  '',
  '',
  'ONLINE // OPEN TO INTERNSHIPS',
  1,
  '2027',
  'CLASS OF',
  '05',
  'CORE MISSIONS',
  'VIT-AP',
  'CSE TRACK'
);

-- ----------------------------------------------------------------------------
-- Site Settings (Vice City Palette & Typography)
-- ----------------------------------------------------------------------------
INSERT INTO `site_settings` (
  `id`, `site_name`, `logo_text`,
  `bg_primary`, `bg_secondary`, `accent_color`, `accent_secondary`, `accent_tertiary`, `accent_lavender`, `text_primary`,
  `font_display`, `font_body`, `font_mono`,
  `hero_bg_type`, `hero_overlay_opacity`,
  `enable_ambient_sound`, `ambient_sound_label`, `ambient_sound_volume`,
  `default_theme`, `allow_theme_toggle`, `enable_preloader`, `enable_animations`, `enable_parallax`, `enable_film_grain`, `enable_neon_glow`,
  `footer_copyright`, `footer_subtext`, `nav_labels`, `contact_email_recipient`
) VALUES (
  1,
  'FALGUN BAIS',
  'FB // 27',
  '#08080c',
  '#100b20',
  '#ff497d',
  '#38e8ff',
  '#ff985c',
  '#a78bfa',
  '#fff1e6',
  'Anton',
  'Space Grotesk',
  'JetBrains Mono',
  'artwork',
  45,
  1,
  'VICE NIGHTS FM',
  35,
  'dark',
  0,
  1,
  1,
  1,
  1,
  1,
  '© 2026 Falgun Singh Bais. All rights reserved.',
  'Engineered dynamically with PHP 8.2+, MySQL PDO, GSAP ScrollTrigger & original Vice Sunset vector art.',
  '{"hero":"Home","about":"Profile","skills":"Skills","projects":"Projects","experience":"Experience","contact":"Contact"}',
  ''
);

-- ----------------------------------------------------------------------------
-- Sections Visibility, Nav & Ordering
-- ----------------------------------------------------------------------------
INSERT INTO `sections` (`section_key`, `title`, `subtitle`, `nav_label`, `show_in_nav`, `is_enabled`, `display_order`) VALUES
('hero', 'Welcome to Vice Horizon', 'Cinematic introduction', 'Home', 1, 1, 1),
('about', 'Character Profile', 'Dossier, education, biography & core directives', 'Profile', 1, 1, 2),
('skills', 'Skill Tree', 'Interactive technical proficiency matrix powered by MySQL', 'Skills', 1, 1, 3),
('projects', 'Mission Portfolio', 'Selected full-stack, AI, and security operations', 'Projects', 1, 1, 4),
('experience', 'Career Timeline', 'Progression across internships, education, leadership & credentials', 'Experience', 1, 1, 5),
('education', 'Education Milestones', 'Academic coursework and university foundation', 'Education', 0, 1, 6),
('credentials', 'Certifications & Achievements', 'Verified honors and technical credentials', 'Credentials', 0, 1, 7),
('contact', 'Get in Touch', 'Transmit a direct inquiry through the encrypted contact terminal', 'Contact', 1, 1, 8);

-- ----------------------------------------------------------------------------
-- Skill Categories & Skills
-- ----------------------------------------------------------------------------
INSERT INTO `skill_categories` (`id`, `name`, `slug`, `icon`, `description`, `display_order`, `is_visible`) VALUES
(1, 'Core Languages', 'core-languages', 'code-2', 'Primary programming, scripting, and query languages', 1, 1),
(2, 'Web & Motion Stack', 'web-motion-stack', 'layout-grid', 'Full-stack web architectures and cinematic UI engineering', 2, 1),
(3, 'Databases & Systems', 'databases-systems', 'database', 'Relational data modeling, PDO security, and persistence', 3, 1),
(4, 'AI, Security & Tooling', 'ai-security-tooling', 'cpu', 'Machine learning pipelines, vision, and security telemetry', 4, 1);

INSERT INTO `skills` (`category_id`, `name`, `icon`, `proficiency`, `display_order`, `is_visible`) VALUES
(1, 'Python', 'terminal', 88, 1, 1),
(1, 'PHP 8.2+', 'server', 86, 2, 1),
(1, 'JavaScript (ES6+)', 'file-code-2', 85, 3, 1),
(1, 'SQL', 'database', 84, 4, 1),
(1, 'HTML5 & CSS3', 'code', 92, 5, 1),
(2, 'GSAP & ScrollTrigger', 'sparkles', 84, 1, 1),
(2, 'MVC & REST Architecture', 'webhook', 86, 2, 1),
(2, 'Responsive UI Systems', 'monitor-smartphone', 90, 3, 1),
(3, 'MySQL / PDO', 'database', 87, 1, 1),
(3, 'Normalized Schema Design', 'git-fork', 84, 2, 1),
(4, 'Machine Learning', 'brain-circuit', 82, 1, 1),
(4, 'Computer Vision', 'scan-eye', 80, 2, 1),
(4, 'Security Log Analysis', 'shield-check', 79, 3, 1),
(4, 'Git & GitHub', 'git-branch', 88, 4, 1);

-- ----------------------------------------------------------------------------
-- Projects (5 Initial Mission Entries)
-- ----------------------------------------------------------------------------
INSERT INTO `projects` (
  `id`, `title`, `slug`, `short_description`, `full_description`, `category`,
  `thumbnail_media_id`, `github_url`, `live_url`, `is_featured`, `is_visible`, `display_order`
) VALUES
(
  1,
  'VocaFlow',
  'vocaflow',
  'AI-powered gesture-controlled vocal processing system for real-time expressive audio manipulation.',
  'VocaFlow merges real-time computer-vision hand gesture recognition with AI-assisted vocal signal processing. Spatial hand coordinates map directly to acoustic parameters so creators can modulate pitch, resonance, and vocal textures hands-free with low latency.',
  'AI & Audio DSP',
  1,
  'https://github.com/FalgunBais',
  '',
  1,
  1,
  1
),
(
  2,
  'AeroFuel-AI',
  'aerofuel-ai',
  'Machine learning recommendation system engineered for intelligent fuel optimization and decision support.',
  'AeroFuel-AI leverages supervised machine learning models to evaluate operational telemetry and output precision fuel efficiency recommendations. Built with clean preprocessing pipelines, feature analysis, and interpretable scoring.',
  'Machine Learning',
  2,
  'https://github.com/FalgunBais',
  '',
  1,
  1,
  2
),
(
  3,
  'NetrAI',
  'netrai',
  'Explainable diabetic retinopathy screening platform pairing deep learning classification with visual interpretability.',
  'NetrAI supports diabetic retinopathy screening by combining retinal fundus image classification with explainable AI visual saliency overlays—highlighting clinically meaningful regions for transparent diagnostic inspection.',
  'Healthcare AI',
  3,
  'https://github.com/FalgunBais',
  '',
  1,
  1,
  3
),
(
  4,
  'Suspicious Login Detection',
  'suspicious-login-detection',
  'Real-time security log analysis pipeline identifying anomalous authentication patterns and potential intrusions.',
  'Suspicious Login Detection continuously parses authentication streams to flag brute-force bursts, impossible travel anomalies, and irregular access hours using structured rule-assisted scoring and clear security telemetry.',
  'Cybersecurity',
  4,
  'https://github.com/FalgunBais',
  '',
  0,
  1,
  4
),
(
  5,
  'Rozario Giardino',
  'rozario-giardino',
  'Modern, responsive restaurant website featuring curated menu storytelling, ambiance showcase, and reservation UX.',
  'Rozario Giardino is a refined hospitality web experience built around editorial typography, structured culinary storytelling, and responsive interaction design across desktop, tablet, and mobile devices.',
  'Web Development',
  5,
  'https://github.com/FalgunBais',
  '',
  0,
  1,
  5
);

INSERT INTO `project_technologies` (`project_id`, `name`, `display_order`) VALUES
(1, 'Python', 1), (1, 'OpenCV', 2), (1, 'MediaPipe', 3), (1, 'Audio DSP', 4),
(2, 'Python', 1), (2, 'Scikit-learn', 2), (2, 'Pandas', 3), (2, 'ML Pipeline', 4),
(3, 'Python', 1), (3, 'Deep Learning', 2), (3, 'Explainable AI', 3), (3, 'Computer Vision', 4),
(4, 'Python', 1), (4, 'Log Analysis', 2), (4, 'Anomaly Detection', 3), (4, 'Security', 4),
(5, 'HTML5', 1), (5, 'CSS3', 2), (5, 'JavaScript', 3), (5, 'Responsive UI', 4);

-- ----------------------------------------------------------------------------
-- Education (VIT-AP University, Class of 2027)
-- ----------------------------------------------------------------------------
INSERT INTO `education` (
  `institution`, `degree`, `field_of_study`, `score`, `start_year`, `end_year`, `is_current`, `description`, `display_order`, `is_visible`
) VALUES (
  'VIT-AP University',
  'Bachelor of Technology (B.Tech)',
  'Computer Science and Engineering',
  '',
  '2023',
  '2027',
  1,
  'Undergraduate studies in Computer Science and Engineering with practical focus on full-stack web architecture, machine learning, computer vision, and application security.',
  1,
  1
);

-- ----------------------------------------------------------------------------
-- Social Links
-- ----------------------------------------------------------------------------
INSERT INTO `social_links` (`platform`, `label`, `url`, `icon`, `display_order`, `is_visible`) VALUES
('GitHub', 'GitHub', 'https://github.com/FalgunBais', 'github', 1, 1);

-- ----------------------------------------------------------------------------
-- SEO Settings
-- ----------------------------------------------------------------------------
INSERT INTO `seo_settings` (
  `id`, `meta_title`, `meta_description`, `meta_keywords`,
  `og_title`, `og_description`, `twitter_card`, `canonical_base_url`, `robots_index`
) VALUES (
  1,
  'FALGUN BAIS — Computer Science Engineering Student & Full-Stack Developer',
  'Portfolio of Falgun Singh Bais — Computer Science Engineering student at VIT-AP University (2027) building AI, cybersecurity, and full-stack web experiences.',
  'Falgun Singh Bais, Falgun Bais, VIT-AP University, Full-Stack Developer, Computer Science Engineering, VocaFlow, AeroFuel-AI, NetrAI',
  'FALGUN BAIS — Full-Stack Developer & CS Engineering Student',
  'Explore the interactive portfolio, skill tree, mission projects, and career timeline of Falgun Singh Bais.',
  'summary_large_image',
  'http://localhost:8000',
  1
);
