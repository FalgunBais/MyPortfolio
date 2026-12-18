<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Social media links CRUD.
 */
final class SocialLinkModel extends BaseModel
{
    public function all(bool $onlyVisible = false): array
    {
        $sql = 'SELECT * FROM social_links';
        if ($onlyVisible) {
            $sql .= ' WHERE is_visible = 1';
        }
        $sql .= ' ORDER BY display_order ASC, id ASC';
        return $this->fetchAll($sql);
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO social_links (platform, label, url, icon, display_order, is_visible)
             VALUES (:platform, :label, :url, :icon, :display_order, :is_visible)'
        );
        $stmt->execute([
            ':platform' => $data['platform'],
            ':label' => $data['label'],
            ':url' => $data['url'],
            ':icon' => $data['icon'],
            ':display_order' => (int) $data['display_order'],
            ':is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->execute(
            'UPDATE social_links SET
                platform = :platform,
                label = :label,
                url = :url,
                icon = :icon,
                display_order = :display_order,
                is_visible = :is_visible
             WHERE id = :id',
            [
                ':platform' => $data['platform'],
                ':label' => $data['label'],
                ':url' => $data['url'],
                ':icon' => $data['icon'],
                ':display_order' => (int) $data['display_order'],
                ':is_visible' => (int) $data['is_visible'],
                ':id' => $id,
            ]
        );
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM social_links WHERE id = :id', [':id' => $id]);
    }
}
