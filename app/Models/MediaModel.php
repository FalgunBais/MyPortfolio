<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Uploader;

/**
 * Central media and resume PDF registry.
 */
final class MediaModel extends BaseModel
{
    public function create(array $meta, ?string $altText = null): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO media (original_name, file_name, file_path, mime_type, file_size, media_type, alt_text)
             VALUES (:original_name, :file_name, :file_path, :mime_type, :file_size, :media_type, :alt_text)'
        );
        $stmt->execute([
            ':original_name' => $meta['original_name'],
            ':file_name' => $meta['file_name'],
            ':file_path' => $meta['file_path'],
            ':mime_type' => $meta['mime_type'],
            ':file_size' => (int) $meta['file_size'],
            ':media_type' => $meta['media_type'],
            ':alt_text' => $altText,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM media WHERE id = :id LIMIT 1', [':id' => $id]);
    }

    public function deleteById(?int $id): void
    {
        if ($id === null || $id <= 0) {
            return;
        }

        $media = $this->findById($id);
        if (!$media) {
            return;
        }

        $this->execute('DELETE FROM media WHERE id = :id', [':id' => $id]);
        Uploader::deleteRelativeFile((string) $media['file_path']);
    }

    public function listResumes(): array
    {
        return $this->fetchAll(
            'SELECT * FROM media WHERE media_type = "document" ORDER BY created_at DESC, id DESC'
        );
    }

    public function countAll(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS cnt FROM media');
        return (int) ($row['cnt'] ?? 0);
    }
}
