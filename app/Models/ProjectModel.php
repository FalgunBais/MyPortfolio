<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Helpers;

/**
 * Projects, technology tags, and multi-image gallery CRUD.
 */
final class ProjectModel extends BaseModel
{
    public function all(bool $onlyVisible = false): array
    {
        $sql = 'SELECT p.*, m.file_path AS thumbnail_path, m.alt_text AS thumbnail_alt
                FROM projects p
                LEFT JOIN media m ON p.thumbnail_media_id = m.id';
        if ($onlyVisible) {
            $sql .= ' WHERE p.is_visible = 1';
        }
        $sql .= ' ORDER BY p.display_order ASC, p.id ASC';

        $projects = $this->fetchAll($sql);
        if (empty($projects)) {
            return [];
        }

        $ids = array_column($projects, 'id');
        $techMap = $this->getTechnologiesForProjects($ids);
        $imgMap = $this->getImagesForProjects($ids);

        foreach ($projects as &$project) {
            $pid = (int) $project['id'];
            $project['technologies'] = $techMap[$pid] ?? [];
            $project['images'] = $imgMap[$pid] ?? [];
        }

        return $projects;
    }

    public function findById(int $id): ?array
    {
        $project = $this->fetchOne(
            'SELECT p.*, m.file_path AS thumbnail_path, m.alt_text AS thumbnail_alt
             FROM projects p
             LEFT JOIN media m ON p.thumbnail_media_id = m.id
             WHERE p.id = :id LIMIT 1',
            [':id' => $id]
        );

        if (!$project) {
            return null;
        }

        $project['technologies'] = $this->getTechnologiesForProjects([$id])[$id] ?? [];
        $project['images'] = $this->getImagesForProjects([$id])[$id] ?? [];
        return $project;
    }

    public function findBySlug(string $slug, bool $onlyVisible = true): ?array
    {
        $sql = 'SELECT p.*, m.file_path AS thumbnail_path, m.alt_text AS thumbnail_alt
                FROM projects p
                LEFT JOIN media m ON p.thumbnail_media_id = m.id
                WHERE p.slug = :slug';
        if ($onlyVisible) {
            $sql .= ' AND p.is_visible = 1';
        }
        $sql .= ' LIMIT 1';

        $project = $this->fetchOne($sql, [':slug' => $slug]);
        if (!$project) {
            return null;
        }

        $pid = (int) $project['id'];
        $project['technologies'] = $this->getTechnologiesForProjects([$pid])[$pid] ?? [];
        $project['images'] = $this->getImagesForProjects([$pid])[$pid] ?? [];
        return $project;
    }

    public function create(array $data, array $technologies): int
    {
        $slug = $this->uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title']);

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO projects (title, slug, short_description, full_description, category, thumbnail_media_id, github_url, live_url, is_featured, is_visible, display_order)
                 VALUES (:title, :slug, :short_description, :full_description, :category, :thumbnail_media_id, :github_url, :live_url, :is_featured, :is_visible, :display_order)'
            );
            $stmt->execute([
                ':title' => $data['title'],
                ':slug' => $slug,
                ':short_description' => $data['short_description'],
                ':full_description' => $data['full_description'],
                ':category' => $data['category'],
                ':thumbnail_media_id' => $data['thumbnail_media_id'],
                ':github_url' => $data['github_url'],
                ':live_url' => $data['live_url'],
                ':is_featured' => (int) $data['is_featured'],
                ':is_visible' => (int) $data['is_visible'],
                ':display_order' => (int) $data['display_order'],
            ]);

            $projectId = (int) $this->db->lastInsertId();
            $this->syncTechnologies($projectId, $technologies);
            $this->db->commit();
            return $projectId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $data, array $technologies): void
    {
        $slug = $this->uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title'], $id);

        $this->db->beginTransaction();
        try {
            $this->execute(
                'UPDATE projects SET
                    title = :title,
                    slug = :slug,
                    short_description = :short_description,
                    full_description = :full_description,
                    category = :category,
                    github_url = :github_url,
                    live_url = :live_url,
                    is_featured = :is_featured,
                    is_visible = :is_visible,
                    display_order = :display_order
                 WHERE id = :id',
                [
                    ':title' => $data['title'],
                    ':slug' => $slug,
                    ':short_description' => $data['short_description'],
                    ':full_description' => $data['full_description'],
                    ':category' => $data['category'],
                    ':github_url' => $data['github_url'],
                    ':live_url' => $data['live_url'],
                    ':is_featured' => (int) $data['is_featured'],
                    ':is_visible' => (int) $data['is_visible'],
                    ':display_order' => (int) $data['display_order'],
                    ':id' => $id,
                ]
            );

            $this->syncTechnologies($id, $technologies);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function setThumbnail(int $id, ?int $mediaId): void
    {
        $this->execute('UPDATE projects SET thumbnail_media_id = :mid WHERE id = :id', [
            ':mid' => $mediaId,
            ':id' => $id,
        ]);
    }

    public function addGalleryImage(int $projectId, int $mediaId, string $caption = '', int $order = 0): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO project_images (project_id, media_id, caption, display_order)
             VALUES (:pid, :mid, :caption, :display_order)'
        );
        $stmt->execute([
            ':pid' => $projectId,
            ':mid' => $mediaId,
            ':caption' => $caption,
            ':display_order' => $order,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findGalleryImage(int $imageId): ?array
    {
        return $this->fetchOne('SELECT * FROM project_images WHERE id = :id LIMIT 1', [':id' => $imageId]);
    }

    public function removeGalleryImage(int $imageId): void
    {
        $this->execute('DELETE FROM project_images WHERE id = :id', [':id' => $imageId]);
    }

    public function delete(int $id): ?array
    {
        $project = $this->findById($id);
        if (!$project) {
            return null;
        }

        $this->execute('DELETE FROM projects WHERE id = :id', [':id' => $id]);
        return $project;
    }

    public function updateOrder(array $orderedIds): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('UPDATE projects SET display_order = :ord WHERE id = :id');
            foreach (array_values($orderedIds) as $idx => $id) {
                $stmt->execute([':ord' => $idx + 1, ':id' => (int) $id]);
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function toggleFlag(int $id, string $column, int $value): void
    {
        if (!in_array($column, ['is_visible', 'is_featured'], true)) {
            return;
        }
        $this->execute("UPDATE projects SET {$column} = :val WHERE id = :id", [
            ':val' => $value ? 1 : 0,
            ':id' => $id,
        ]);
    }

    public function countAll(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS cnt FROM projects');
        return (int) ($row['cnt'] ?? 0);
    }

    public function countVisible(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS cnt FROM projects WHERE is_visible = 1');
        return (int) ($row['cnt'] ?? 0);
    }

    private function syncTechnologies(int $projectId, array $technologies): void
    {
        $this->execute('DELETE FROM project_technologies WHERE project_id = :pid', [':pid' => $projectId]);

        $stmt = $this->db->prepare(
            'INSERT INTO project_technologies (project_id, name, display_order) VALUES (:pid, :name, :ord)'
        );
        $order = 1;
        foreach ($technologies as $tech) {
            $clean = trim((string) $tech);
            if ($clean === '') {
                continue;
            }
            $stmt->execute([
                ':pid' => $projectId,
                ':name' => mb_substr($clean, 0, 80),
                ':ord' => $order++,
            ]);
        }
    }

    private function getTechnologiesForProjects(array $projectIds): array
    {
        if (empty($projectIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($projectIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT * FROM project_technologies WHERE project_id IN ({$placeholders}) ORDER BY display_order ASC, id ASC"
        );
        $stmt->execute(array_map('intval', $projectIds));
        $rows = $stmt->fetchAll();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['project_id']][] = $row['name'];
        }
        return $map;
    }

    private function getImagesForProjects(array $projectIds): array
    {
        if (empty($projectIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($projectIds), '?'));
        $stmt = $this->db->prepare(
            "SELECT pi.*, m.file_path, m.original_name, m.alt_text
             FROM project_images pi
             INNER JOIN media m ON pi.media_id = m.id
             WHERE pi.project_id IN ({$placeholders})
             ORDER BY pi.display_order ASC, pi.id ASC"
        );
        $stmt->execute(array_map('intval', $projectIds));
        $rows = $stmt->fetchAll();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['project_id']][] = $row;
        }
        return $map;
    }

    private function uniqueSlug(string $source, ?int $excludeId = null): string
    {
        $base = Helpers::slugify($source);
        $candidate = $base;
        $counter = 2;

        while (true) {
            $sql = 'SELECT id FROM projects WHERE slug = :slug';
            $params = [':slug' => $candidate];
            if ($excludeId !== null) {
                $sql .= ' AND id <> :id';
                $params[':id'] = $excludeId;
            }
            if ($this->fetchOne($sql . ' LIMIT 1', $params) === null) {
                return $candidate;
            }
            $candidate = $base . '-' . $counter++;
        }
    }
}
