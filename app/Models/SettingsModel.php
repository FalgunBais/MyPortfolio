<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Site customization (palette, fonts, hero/contact BG, effects, audio), sections, and SEO.
 */
final class SettingsModel extends BaseModel
{
    public function getSiteSettings(): array
    {
        $row = $this->fetchOne(
            'SELECT s.*,
                    lm.file_path AS logo_path,
                    fm.file_path AS favicon_path,
                    hb.file_path AS hero_bg_path,
                    hb.mime_type AS hero_bg_mime,
                    cb.file_path AS contact_bg_path,
                    au.file_path AS ambient_audio_path,
                    au.original_name AS ambient_audio_name
             FROM site_settings s
             LEFT JOIN media lm ON s.logo_media_id = lm.id
             LEFT JOIN media fm ON s.favicon_media_id = fm.id
             LEFT JOIN media hb ON s.hero_bg_media_id = hb.id
             LEFT JOIN media cb ON s.contact_bg_media_id = cb.id
             LEFT JOIN media au ON s.ambient_audio_media_id = au.id
             ORDER BY s.id ASC
             LIMIT 1'
        );

        if ($row) {
            return $row;
        }

        $this->execute(
            'INSERT INTO site_settings (site_name, logo_text, footer_copyright)
             VALUES ("FALGUN BAIS", "FB // 27", "© 2026 Falgun Singh Bais. All rights reserved.")'
        );

        return $this->getSiteSettings();
    }

    public function updateSiteSettings(int $id, array $data): void
    {
        $this->execute(
            'UPDATE site_settings SET
                site_name = :site_name,
                logo_text = :logo_text,
                bg_primary = :bg_primary,
                bg_secondary = :bg_secondary,
                accent_color = :accent_color,
                accent_secondary = :accent_secondary,
                accent_tertiary = :accent_tertiary,
                accent_lavender = :accent_lavender,
                text_primary = :text_primary,
                font_display = :font_display,
                font_body = :font_body,
                font_mono = :font_mono,
                hero_bg_type = :hero_bg_type,
                hero_overlay_opacity = :hero_overlay_opacity,
                enable_ambient_sound = :enable_ambient_sound,
                ambient_sound_label = :ambient_sound_label,
                ambient_sound_volume = :ambient_sound_volume,
                default_theme = :default_theme,
                allow_theme_toggle = :allow_theme_toggle,
                enable_preloader = :enable_preloader,
                enable_animations = :enable_animations,
                enable_parallax = :enable_parallax,
                enable_film_grain = :enable_film_grain,
                enable_neon_glow = :enable_neon_glow,
                footer_copyright = :footer_copyright,
                footer_subtext = :footer_subtext,
                nav_labels = :nav_labels,
                contact_email_recipient = :contact_email_recipient
             WHERE id = :id',
            [
                ':site_name' => $data['site_name'],
                ':logo_text' => $data['logo_text'],
                ':bg_primary' => $data['bg_primary'],
                ':bg_secondary' => $data['bg_secondary'],
                ':accent_color' => $data['accent_color'],
                ':accent_secondary' => $data['accent_secondary'],
                ':accent_tertiary' => $data['accent_tertiary'],
                ':accent_lavender' => $data['accent_lavender'],
                ':text_primary' => $data['text_primary'],
                ':font_display' => $data['font_display'],
                ':font_body' => $data['font_body'],
                ':font_mono' => $data['font_mono'],
                ':hero_bg_type' => $data['hero_bg_type'],
                ':hero_overlay_opacity' => (int) $data['hero_overlay_opacity'],
                ':enable_ambient_sound' => (int) $data['enable_ambient_sound'],
                ':ambient_sound_label' => $data['ambient_sound_label'],
                ':ambient_sound_volume' => (int) $data['ambient_sound_volume'],
                ':default_theme' => $data['default_theme'],
                ':allow_theme_toggle' => (int) $data['allow_theme_toggle'],
                ':enable_preloader' => (int) $data['enable_preloader'],
                ':enable_animations' => (int) $data['enable_animations'],
                ':enable_parallax' => (int) $data['enable_parallax'],
                ':enable_film_grain' => (int) $data['enable_film_grain'],
                ':enable_neon_glow' => (int) $data['enable_neon_glow'],
                ':footer_copyright' => $data['footer_copyright'],
                ':footer_subtext' => $data['footer_subtext'],
                ':nav_labels' => $data['nav_labels'],
                ':contact_email_recipient' => $data['contact_email_recipient'],
                ':id' => $id,
            ]
        );
    }

    public function setMediaColumn(int $id, string $column, ?int $mediaId): void
    {
        $allowed = [
            'logo_media_id',
            'favicon_media_id',
            'hero_bg_media_id',
            'contact_bg_media_id',
            'ambient_audio_media_id',
        ];
        if (!in_array($column, $allowed, true)) {
            return;
        }
        $this->execute("UPDATE site_settings SET {$column} = :media_id WHERE id = :id", [
            ':media_id' => $mediaId,
            ':id' => $id,
        ]);
    }

    public function updateHeroVisuals(int $id, string $bgType, int $overlayOpacity): void
    {
        $this->execute(
            'UPDATE site_settings SET hero_bg_type = :bg_type, hero_overlay_opacity = :opacity WHERE id = :id',
            [
                ':bg_type' => $bgType,
                ':opacity' => $overlayOpacity,
                ':id' => $id,
            ]
        );
    }

    public function getSections(): array
    {
        return $this->fetchAll('SELECT * FROM sections ORDER BY display_order ASC, id ASC');
    }

    public function getSectionsMap(): array
    {
        $map = [];
        foreach ($this->getSections() as $section) {
            $map[$section['section_key']] = $section;
        }
        return $map;
    }

    public function updateSection(int $id, string $title, string $subtitle, string $navLabel, int $showInNav, int $isEnabled, int $displayOrder): void
    {
        $this->execute(
            'UPDATE sections SET title = :title, subtitle = :subtitle, nav_label = :nav_label, show_in_nav = :show_in_nav, is_enabled = :is_enabled, display_order = :display_order
             WHERE id = :id',
            [
                ':title' => $title,
                ':subtitle' => $subtitle,
                ':nav_label' => $navLabel,
                ':show_in_nav' => $showInNav,
                ':is_enabled' => $isEnabled,
                ':display_order' => $displayOrder,
                ':id' => $id,
            ]
        );
    }

    public function toggleSection(int $id, int $isEnabled): void
    {
        $this->execute('UPDATE sections SET is_enabled = :enabled WHERE id = :id', [
            ':enabled' => $isEnabled ? 1 : 0,
            ':id' => $id,
        ]);
    }

    public function getSeoSettings(): array
    {
        $row = $this->fetchOne(
            'SELECT seo.*, m.file_path AS og_image_path
             FROM seo_settings seo
             LEFT JOIN media m ON seo.og_image_media_id = m.id
             ORDER BY seo.id ASC
             LIMIT 1'
        );

        if ($row) {
            return $row;
        }

        $this->execute(
            'INSERT INTO seo_settings (meta_title, meta_description)
             VALUES ("FALGUN BAIS — Portfolio", "Computer Science Engineering Student & Full-Stack Developer")'
        );

        return $this->getSeoSettings();
    }

    public function updateSeoSettings(int $id, array $data): void
    {
        $this->execute(
            'UPDATE seo_settings SET
                meta_title = :meta_title,
                meta_description = :meta_description,
                meta_keywords = :meta_keywords,
                og_title = :og_title,
                og_description = :og_description,
                twitter_card = :twitter_card,
                twitter_handle = :twitter_handle,
                canonical_base_url = :canonical_base_url,
                robots_index = :robots_index,
                google_verification = :google_verification
             WHERE id = :id',
            [
                ':meta_title' => $data['meta_title'],
                ':meta_description' => $data['meta_description'],
                ':meta_keywords' => $data['meta_keywords'],
                ':og_title' => $data['og_title'],
                ':og_description' => $data['og_description'],
                ':twitter_card' => $data['twitter_card'],
                ':twitter_handle' => $data['twitter_handle'],
                ':canonical_base_url' => $data['canonical_base_url'],
                ':robots_index' => $data['robots_index'],
                ':google_verification' => $data['google_verification'],
                ':id' => $id,
            ]
        );
    }

    public function setSeoOgImage(int $id, ?int $mediaId): void
    {
        $this->execute('UPDATE seo_settings SET og_image_media_id = :media_id WHERE id = :id', [
            ':media_id' => $mediaId,
            ':id' => $id,
        ]);
    }
}
