<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Achievements and honors CRUD.
 */
final class AchievementModel extends BaseModel
{
    public function all(bool $onlyVisible = false): array
    {
        $sql = 'SELECT * FROM achievements';
        if ($onlyVisible) {
            $sql .= ' WHERE is_visible = 1';
        }
        $sql .= ' ORDER BY display_order ASC, id DESC';
        return $this->fetchAll($sql);
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM achievements WHERE id = :id LIMIT 1', [':id' => $id]);
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO achievements (title, issuer, achieved_date, category, badge_text, description, display_order, is_visible)
             VALUES (:title, :issuer, :achieved_date, :category, :badge_text, :description, :display_order, :is_visible)'
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':issuer' => $data['issuer'],
            ':achieved_date' => $data['achieved_date'],
            ':category' => $data['category'],
            ':badge_text' => $data['badge_text'],
            ':description' => $data['description'],
            ':display_order' => (int) $data['display_order'],
            ':is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->execute(
            'UPDATE achievements SET
                title = :title,
                issuer = :issuer,
                achieved_date = :achieved_date,
                category = :category,
                badge_text = :badge_text,
                description = :description,
                display_order = :display_order,
                is_visible = :is_visible
             WHERE id = :id',
            [
                ':title' => $data['title'],
                ':issuer' => $data['issuer'],
                ':achieved_date' => $data['achieved_date'],
                ':category' => $data['category'],
                ':badge_text' => $data['badge_text'],
                ':description' => $data['description'],
                ':display_order' => (int) $data['display_order'],
                ':is_visible' => (int) $data['is_visible'],
                ':id' => $id,
            ]
        );
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM achievements WHERE id = :id', [':id' => $id]);
    }
}
