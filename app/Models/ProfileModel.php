<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Personal information, hero section, about section, and resume media links.
 */
final class ProfileModel extends BaseModel
{
    public function get(): array
    {
        $row = $this->fetchOne(
            'SELECT p.*,
                    av.file_path AS avatar_path, av.alt_text AS avatar_alt,
                    ab.file_path AS about_image_path, ab.alt_text AS about_image_alt,
                    rs.file_path AS resume_path, rs.original_name AS resume_original_name,
                    rs.file_size AS resume_file_size, rs.created_at AS resume_uploaded_at
             FROM profile p
             LEFT JOIN media av ON p.avatar_media_id = av.id
             LEFT JOIN media ab ON p.about_media_id = ab.id
             LEFT JOIN media rs ON p.resume_media_id = rs.id
             ORDER BY p.id ASC
             LIMIT 1'
        );

        if ($row) {
            return $row;
        }

        $this->execute(
            'INSERT INTO profile (full_name, hero_display_name, professional_title, university, graduation_year)
             VALUES (:name, :hero_name, :title, :uni, :year)',
            [
                ':name' => 'Falgun Singh Bais',
                ':hero_name' => 'FALGUN BAIS',
                ':title' => 'Computer Science Engineering Student & Full-Stack Developer',
                ':uni' => 'VIT-AP University',
                ':year' => 2027,
            ]
        );

        return $this->get();
    }

    public function updatePersonal(int $id, array $data): void
    {
        $this->execute(
            'UPDATE profile SET
                full_name = :full_name,
                hero_display_name = :hero_display_name,
                professional_title = :professional_title,
                university = :university,
                graduation_year = :graduation_year,
                location = :location,
                email = :email,
                phone = :phone,
                availability_text = :availability_text,
                is_available = :is_available
             WHERE id = :id',
            [
                ':full_name' => $data['full_name'],
                ':hero_display_name' => $data['hero_display_name'],
                ':professional_title' => $data['professional_title'],
                ':university' => $data['university'],
                ':graduation_year' => $data['graduation_year'],
                ':location' => $data['location'],
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':availability_text' => $data['availability_text'],
                ':is_available' => $data['is_available'],
                ':id' => $id,
            ]
        );
    }

    public function updateHero(int $id, array $data): void
    {
        $this->execute(
            'UPDATE profile SET
                hero_display_name = :hero_display_name,
                tagline = :tagline,
                animated_titles = :animated_titles,
                hero_intro = :hero_intro,
                hero_cta_primary_text = :hero_cta_primary_text,
                hero_cta_secondary_text = :hero_cta_secondary_text,
                availability_text = :availability_text,
                is_available = :is_available
             WHERE id = :id',
            [
                ':hero_display_name' => $data['hero_display_name'],
                ':tagline' => $data['tagline'],
                ':animated_titles' => $data['animated_titles'],
                ':hero_intro' => $data['hero_intro'],
                ':hero_cta_primary_text' => $data['hero_cta_primary_text'],
                ':hero_cta_secondary_text' => $data['hero_cta_secondary_text'],
                ':availability_text' => $data['availability_text'],
                ':is_available' => $data['is_available'],
                ':id' => $id,
            ]
        );
    }

    public function updateAbout(int $id, array $data): void
    {
        $this->execute(
            'UPDATE profile SET
                about_heading = :about_heading,
                about_bio = :about_bio,
                about_interests = :about_interests,
                about_highlights = :about_highlights,
                stat_one_value = :stat_one_value,
                stat_one_label = :stat_one_label,
                stat_two_value = :stat_two_value,
                stat_two_label = :stat_two_label,
                stat_three_value = :stat_three_value,
                stat_three_label = :stat_three_label
             WHERE id = :id',
            [
                ':about_heading' => $data['about_heading'],
                ':about_bio' => $data['about_bio'],
                ':about_interests' => $data['about_interests'],
                ':about_highlights' => $data['about_highlights'],
                ':stat_one_value' => $data['stat_one_value'],
                ':stat_one_label' => $data['stat_one_label'],
                ':stat_two_value' => $data['stat_two_value'],
                ':stat_two_label' => $data['stat_two_label'],
                ':stat_three_value' => $data['stat_three_value'],
                ':stat_three_label' => $data['stat_three_label'],
                ':id' => $id,
            ]
        );
    }

    public function setMediaField(int $id, string $column, ?int $mediaId): void
    {
        $allowed = ['avatar_media_id', 'about_media_id', 'resume_media_id'];
        if (!in_array($column, $allowed, true)) {
            return;
        }

        $sql = "UPDATE profile SET {$column} = :media_id WHERE id = :id";
        $this->execute($sql, [':media_id' => $mediaId, ':id' => $id]);
    }
}
