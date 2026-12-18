<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Experiences CRUD (internships, work, leadership, volunteering).
 */
final class ExperienceModel extends BaseModel
{
    public function all(bool $onlyVisible = false): array
    {
        $sql = 'SELECT e.*, m.file_path AS logo_path
                FROM experiences e
                LEFT JOIN media m ON e.logo_media_id = m.id';
        if ($onlyVisible) {
            $sql .= ' WHERE e.is_visible = 1';
        }
        $sql .= ' ORDER BY e.display_order ASC, e.id DESC';
        return $this->fetchAll($sql);
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT e.*, m.file_path AS logo_path
             FROM experiences e
             LEFT JOIN media m ON e.logo_media_id = m.id
             WHERE e.id = :id LIMIT 1',
            [':id' => $id]
        );
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO experiences (role_title, organization, experience_type, location, logo_media_id, start_date, end_date, is_current, description, achievements, display_order, is_visible)
             VALUES (:role_title, :organization, :experience_type, :location, :logo_media_id, :start_date, :end_date, :is_current, :description, :achievements, :display_order, :is_visible)'
        );
        $stmt->execute([
            ':role_title' => $data['role_title'],
            ':organization' => $data['organization'],
            ':experience_type' => $data['experience_type'],
            ':location' => $data['location'],
            ':logo_media_id' => $data['logo_media_id'],
            ':start_date' => $data['start_date'],
            ':end_date' => $data['end_date'],
            ':is_current' => (int) $data['is_current'],
            ':description' => $data['description'],
            ':achievements' => $data['achievements'],
            ':display_order' => (int) $data['display_order'],
            ':is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->execute(
            'UPDATE experiences SET
                role_title = :role_title,
                organization = :organization,
                experience_type = :experience_type,
                location = :location,
                start_date = :start_date,
                end_date = :end_date,
                is_current = :is_current,
                description = :description,
                achievements = :achievements,
                display_order = :display_order,
                is_visible = :is_visible
             WHERE id = :id',
            [
                ':role_title' => $data['role_title'],
                ':organization' => $data['organization'],
                ':experience_type' => $data['experience_type'],
                ':location' => $data['location'],
                ':start_date' => $data['start_date'],
                ':end_date' => $data['end_date'],
                ':is_current' => (int) $data['is_current'],
                ':description' => $data['description'],
                ':achievements' => $data['achievements'],
                ':display_order' => (int) $data['display_order'],
                ':is_visible' => (int) $data['is_visible'],
                ':id' => $id,
            ]
        );
    }

    public function setLogo(int $id, ?int $mediaId): void
    {
        $this->execute('UPDATE experiences SET logo_media_id = :mid WHERE id = :id', [
            ':mid' => $mediaId,
            ':id' => $id,
        ]);
    }

    public function delete(int $id): ?array
    {
        $row = $this->findById($id);
        if (!$row) {
            return null;
        }
        $this->execute('DELETE FROM experiences WHERE id = :id', [':id' => $id]);
        return $row;
    }
}
