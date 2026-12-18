<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Certifications CRUD with certificate media relationship.
 */
final class CertificationModel extends BaseModel
{
    public function all(bool $onlyVisible = false): array
    {
        $sql = 'SELECT c.*, m.file_path AS certificate_path
                FROM certifications c
                LEFT JOIN media m ON c.certificate_media_id = m.id';
        if ($onlyVisible) {
            $sql .= ' WHERE c.is_visible = 1';
        }
        $sql .= ' ORDER BY c.display_order ASC, c.id DESC';
        return $this->fetchAll($sql);
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT c.*, m.file_path AS certificate_path
             FROM certifications c
             LEFT JOIN media m ON c.certificate_media_id = m.id
             WHERE c.id = :id LIMIT 1',
            [':id' => $id]
        );
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO certifications (title, issuing_organization, issue_date, expiry_date, credential_id, credential_url, certificate_media_id, description, display_order, is_visible)
             VALUES (:title, :issuing_organization, :issue_date, :expiry_date, :credential_id, :credential_url, :certificate_media_id, :description, :display_order, :is_visible)'
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':issuing_organization' => $data['issuing_organization'],
            ':issue_date' => $data['issue_date'],
            ':expiry_date' => $data['expiry_date'],
            ':credential_id' => $data['credential_id'],
            ':credential_url' => $data['credential_url'],
            ':certificate_media_id' => $data['certificate_media_id'],
            ':description' => $data['description'],
            ':display_order' => (int) $data['display_order'],
            ':is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->execute(
            'UPDATE certifications SET
                title = :title,
                issuing_organization = :issuing_organization,
                issue_date = :issue_date,
                expiry_date = :expiry_date,
                credential_id = :credential_id,
                credential_url = :credential_url,
                description = :description,
                display_order = :display_order,
                is_visible = :is_visible
             WHERE id = :id',
            [
                ':title' => $data['title'],
                ':issuing_organization' => $data['issuing_organization'],
                ':issue_date' => $data['issue_date'],
                ':expiry_date' => $data['expiry_date'],
                ':credential_id' => $data['credential_id'],
                ':credential_url' => $data['credential_url'],
                ':description' => $data['description'],
                ':display_order' => (int) $data['display_order'],
                ':is_visible' => (int) $data['is_visible'],
                ':id' => $id,
            ]
        );
    }

    public function setCertificateMedia(int $id, ?int $mediaId): void
    {
        $this->execute('UPDATE certifications SET certificate_media_id = :mid WHERE id = :id', [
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
        $this->execute('DELETE FROM certifications WHERE id = :id', [':id' => $id]);
        return $row;
    }
}
