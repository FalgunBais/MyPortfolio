-- ============================================================================
-- Portfolio Database Schema (portfolio_db)
-- Vice City Cinematic Edition — MySQL 5.7+, MySQL 8.0+, MariaDB 10.4+
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `portfolio_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `portfolio_db`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. admins
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `last_login_ip` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. login_attempts
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `login_attempts`;
CREATE TABLE `login_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `username` VARCHAR(160) NOT NULL DEFAULT '',
  `attempted_at` DATETIME NOT NULL,
  `was_successful` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_login_attempts_ip_time` (`ip_address`, `attempted_at`),
  KEY `idx_login_attempts_user_time` (`username`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. media (Images, PDFs, Hero Videos, Ambient Audio)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `media`;
CREATE TABLE `media` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `original_name` VARCHAR(255) NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `mime_type` VARCHAR(120) NOT NULL,
  `file_size` INT UNSIGNED NOT NULL DEFAULT 0,
  `media_type` ENUM('image', 'document', 'video', 'audio', 'other') NOT NULL DEFAULT 'image',
  `alt_text` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_media_type` (`media_type`),
  KEY `idx_media_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. profile (Personal, Hero, About & Resume state)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `profile`;
CREATE TABLE `profile` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(150) NOT NULL,
  `hero_display_name` VARCHAR(100) NOT NULL DEFAULT 'FALGUN BAIS',
  `professional_title` VARCHAR(200) NOT NULL,
  `animated_titles` TEXT NULL,
  `tagline` VARCHAR(255) NULL DEFAULT NULL,
  `hero_intro` TEXT NULL,
  `hero_cta_primary_text` VARCHAR(80) NOT NULL DEFAULT 'Explore Portfolio',
  `hero_cta_secondary_text` VARCHAR(80) NOT NULL DEFAULT 'Download Resume',
  `about_heading` VARCHAR(160) NOT NULL DEFAULT 'Engineering systems at the intersection of design, AI, and security.',
  `about_bio` TEXT NULL,
  `about_interests` TEXT NULL,
  `about_highlights` TEXT NULL,
  `university` VARCHAR(180) NULL DEFAULT NULL,
  `graduation_year` SMALLINT UNSIGNED NULL DEFAULT NULL,
  `location` VARCHAR(120) NULL DEFAULT NULL,
  `email` VARCHAR(160) NULL DEFAULT NULL,
  `phone` VARCHAR(40) NULL DEFAULT NULL,
  `availability_text` VARCHAR(120) NULL DEFAULT NULL,
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `avatar_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `about_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `resume_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `stat_one_value` VARCHAR(40) NULL DEFAULT NULL,
  `stat_one_label` VARCHAR(80) NULL DEFAULT NULL,
  `stat_two_value` VARCHAR(40) NULL DEFAULT NULL,
  `stat_two_label` VARCHAR(80) NULL DEFAULT NULL,
  `stat_three_value` VARCHAR(40) NULL DEFAULT NULL,
  `stat_three_label` VARCHAR(80) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_profile_avatar_media` FOREIGN KEY (`avatar_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_profile_about_media` FOREIGN KEY (`about_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_profile_resume_media` FOREIGN KEY (`resume_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. site_settings (Palette, Fonts, Hero/Contact BG, Effects, Audio, Branding)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `site_name` VARCHAR(120) NOT NULL DEFAULT 'FALGUN BAIS',
  `logo_text` VARCHAR(60) NOT NULL DEFAULT 'FB//86',
  `logo_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `favicon_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `bg_primary` VARCHAR(20) NOT NULL DEFAULT '#08080c',
  `bg_secondary` VARCHAR(20) NOT NULL DEFAULT '#100b20',
  `accent_color` VARCHAR(20) NOT NULL DEFAULT '#ff497d',
  `accent_secondary` VARCHAR(20) NOT NULL DEFAULT '#38e8ff',
  `accent_tertiary` VARCHAR(20) NOT NULL DEFAULT '#ff985c',
  `accent_lavender` VARCHAR(20) NOT NULL DEFAULT '#a78bfa',
  `text_primary` VARCHAR(20) NOT NULL DEFAULT '#fff1e6',
  `font_display` VARCHAR(60) NOT NULL DEFAULT 'Anton',
  `font_body` VARCHAR(60) NOT NULL DEFAULT 'Space Grotesk',
  `font_mono` VARCHAR(60) NOT NULL DEFAULT 'JetBrains Mono',
  `hero_bg_type` ENUM('artwork', 'image', 'video') NOT NULL DEFAULT 'artwork',
  `hero_bg_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `hero_overlay_opacity` TINYINT UNSIGNED NOT NULL DEFAULT 50,
  `contact_bg_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `ambient_audio_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `enable_ambient_sound` TINYINT(1) NOT NULL DEFAULT 1,
  `ambient_sound_label` VARCHAR(80) NOT NULL DEFAULT 'VICE NIGHTS FM',
  `ambient_sound_volume` TINYINT UNSIGNED NOT NULL DEFAULT 35,
  `default_theme` ENUM('dark', 'light') NOT NULL DEFAULT 'dark',
  `allow_theme_toggle` TINYINT(1) NOT NULL DEFAULT 0,
  `enable_preloader` TINYINT(1) NOT NULL DEFAULT 1,
  `enable_animations` TINYINT(1) NOT NULL DEFAULT 1,
  `enable_parallax` TINYINT(1) NOT NULL DEFAULT 1,
  `enable_film_grain` TINYINT(1) NOT NULL DEFAULT 1,
  `enable_neon_glow` TINYINT(1) NOT NULL DEFAULT 1,
  `footer_copyright` VARCHAR(255) NOT NULL DEFAULT '',
  `footer_subtext` VARCHAR(255) NULL DEFAULT NULL,
  `nav_labels` TEXT NULL,
  `contact_email_recipient` VARCHAR(160) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_settings_logo_media` FOREIGN KEY (`logo_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_settings_favicon_media` FOREIGN KEY (`favicon_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_settings_hero_bg_media` FOREIGN KEY (`hero_bg_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_settings_contact_bg_media` FOREIGN KEY (`contact_bg_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_settings_ambient_audio_media` FOREIGN KEY (`ambient_audio_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. sections (Section toggles, labels, nav visibility, ordering)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `sections`;
CREATE TABLE `sections` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `section_key` VARCHAR(50) NOT NULL,
  `title` VARCHAR(120) NOT NULL,
  `subtitle` VARCHAR(255) NULL DEFAULT NULL,
  `nav_label` VARCHAR(60) NOT NULL,
  `show_in_nav` TINYINT(1) NOT NULL DEFAULT 1,
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT NOT NULL DEFAULT 0,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sections_key` (`section_key`),
  KEY `idx_sections_order` (`display_order`, `is_enabled`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. skill_categories
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `skill_categories`;
CREATE TABLE `skill_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `icon` VARCHAR(60) NOT NULL DEFAULT 'layers',
  `description` VARCHAR(255) NULL DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_skill_categories_slug` (`slug`),
  KEY `idx_skill_categories_order` (`display_order`, `is_visible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. skills
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `skills`;
CREATE TABLE `skills` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(60) NOT NULL DEFAULT 'code-2',
  `proficiency` TINYINT UNSIGNED NOT NULL DEFAULT 80,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_skills_category` (`category_id`),
  KEY `idx_skills_order` (`display_order`, `is_visible`),
  CONSTRAINT `fk_skills_category` FOREIGN KEY (`category_id`) REFERENCES `skill_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. projects
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `short_description` VARCHAR(320) NOT NULL,
  `full_description` TEXT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Full-Stack',
  `thumbnail_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `github_url` VARCHAR(255) NULL DEFAULT NULL,
  `live_url` VARCHAR(255) NULL DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_projects_slug` (`slug`),
  KEY `idx_projects_visible_order` (`is_visible`, `is_featured`, `display_order`),
  KEY `idx_projects_category` (`category`),
  CONSTRAINT `fk_projects_thumbnail` FOREIGN KEY (`thumbnail_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. project_images
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `project_images`;
CREATE TABLE `project_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `media_id` INT UNSIGNED NOT NULL,
  `caption` VARCHAR(255) NULL DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_images_project` (`project_id`, `display_order`),
  CONSTRAINT `fk_project_images_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_project_images_media` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. project_technologies
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `project_technologies`;
CREATE TABLE `project_technologies` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(80) NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_project_tech_project` (`project_id`, `display_order`),
  CONSTRAINT `fk_project_tech_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 12. experiences
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `experiences`;
CREATE TABLE `experiences` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_title` VARCHAR(160) NOT NULL,
  `organization` VARCHAR(160) NOT NULL,
  `experience_type` ENUM('internship', 'work', 'leadership', 'volunteering') NOT NULL DEFAULT 'internship',
  `location` VARCHAR(120) NULL DEFAULT NULL,
  `logo_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `start_date` VARCHAR(40) NOT NULL,
  `end_date` VARCHAR(40) NULL DEFAULT NULL,
  `is_current` TINYINT(1) NOT NULL DEFAULT 0,
  `description` TEXT NULL,
  `achievements` TEXT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_experiences_order` (`display_order`, `is_visible`),
  CONSTRAINT `fk_experiences_logo` FOREIGN KEY (`logo_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 13. education
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `education`;
CREATE TABLE `education` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `institution` VARCHAR(180) NOT NULL,
  `degree` VARCHAR(180) NOT NULL,
  `field_of_study` VARCHAR(160) NULL DEFAULT NULL,
  `score` VARCHAR(80) NULL DEFAULT NULL,
  `start_year` VARCHAR(20) NOT NULL,
  `end_year` VARCHAR(20) NULL DEFAULT NULL,
  `is_current` TINYINT(1) NOT NULL DEFAULT 0,
  `description` TEXT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_education_order` (`display_order`, `is_visible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 14. certifications
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `certifications`;
CREATE TABLE `certifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `issuing_organization` VARCHAR(160) NOT NULL,
  `issue_date` VARCHAR(40) NULL DEFAULT NULL,
  `expiry_date` VARCHAR(40) NULL DEFAULT NULL,
  `credential_id` VARCHAR(120) NULL DEFAULT NULL,
  `credential_url` VARCHAR(500) NULL DEFAULT NULL,
  `certificate_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `description` TEXT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_certifications_order` (`display_order`, `is_visible`),
  CONSTRAINT `fk_certifications_media` FOREIGN KEY (`certificate_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 15. achievements
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `achievements`;
CREATE TABLE `achievements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `issuer` VARCHAR(160) NULL DEFAULT NULL,
  `achieved_date` VARCHAR(40) NULL DEFAULT NULL,
  `category` VARCHAR(80) NULL DEFAULT NULL,
  `badge_text` VARCHAR(60) NULL DEFAULT NULL,
  `description` TEXT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_achievements_order` (`display_order`, `is_visible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 16. social_links
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `social_links`;
CREATE TABLE `social_links` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `platform` VARCHAR(60) NOT NULL,
  `label` VARCHAR(80) NOT NULL,
  `url` VARCHAR(500) NOT NULL,
  `icon` VARCHAR(60) NOT NULL DEFAULT 'link',
  `display_order` INT NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_social_links_order` (`display_order`, `is_visible`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 17. contact_messages
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sender_name` VARCHAR(120) NOT NULL,
  `sender_email` VARCHAR(160) NOT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` VARCHAR(255) NULL DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `is_archived` TINYINT(1) NOT NULL DEFAULT 0,
  `admin_notes` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_contact_read_archived` (`is_read`, `is_archived`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 18. seo_settings
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `seo_settings`;
CREATE TABLE `seo_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `meta_title` VARCHAR(160) NOT NULL,
  `meta_description` VARCHAR(320) NOT NULL,
  `meta_keywords` VARCHAR(320) NULL DEFAULT NULL,
  `og_title` VARCHAR(160) NULL DEFAULT NULL,
  `og_description` VARCHAR(320) NULL DEFAULT NULL,
  `og_image_media_id` INT UNSIGNED NULL DEFAULT NULL,
  `twitter_card` VARCHAR(40) NOT NULL DEFAULT 'summary_large_image',
  `twitter_handle` VARCHAR(60) NULL DEFAULT NULL,
  `canonical_base_url` VARCHAR(255) NULL DEFAULT NULL,
  `robots_index` TINYINT(1) NOT NULL DEFAULT 1,
  `google_verification` VARCHAR(120) NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_seo_og_media` FOREIGN KEY (`og_image_media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
