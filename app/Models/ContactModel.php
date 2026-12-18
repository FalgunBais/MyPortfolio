<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Contact form submissions with spam throttling and admin inbox management.
 */
final class ContactModel extends BaseModel
{
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contact_messages (sender_name, sender_email, subject, message, ip_address, user_agent)
             VALUES (:sender_name, :sender_email, :subject, :message, :ip_address, :user_agent)'
        );
        $stmt->execute([
            ':sender_name' => $data['sender_name'],
            ':sender_email' => $data['sender_email'],
            ':subject' => $data['subject'],
            ':message' => $data['message'],
            ':ip_address' => $data['ip_address'],
            ':user_agent' => $data['user_agent'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function recentFromIpCount(string $ip, int $windowSeconds = 600): int
    {
        $cutoff = date('Y-m-d H:i:s', time() - $windowSeconds);
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS cnt FROM contact_messages WHERE ip_address = :ip AND created_at >= :cutoff',
            [':ip' => $ip, ':cutoff' => $cutoff]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public function listByFilter(string $filter = 'all'): array
    {
        $where = match ($filter) {
            'unread' => 'WHERE is_read = 0 AND is_archived = 0',
            'read' => 'WHERE is_read = 1 AND is_archived = 0',
            'archived' => 'WHERE is_archived = 1',
            default => 'WHERE is_archived = 0',
        };

        return $this->fetchAll("SELECT * FROM contact_messages {$where} ORDER BY created_at DESC, id DESC");
    }

    public function recent(int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));
        $stmt = $this->db->prepare(
            'SELECT * FROM contact_messages WHERE is_archived = 0 ORDER BY created_at DESC, id DESC LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function setReadStatus(int $id, bool $isRead): void
    {
        $this->execute(
            'UPDATE contact_messages SET is_read = :is_read, read_at = :read_at WHERE id = :id',
            [
                ':is_read' => $isRead ? 1 : 0,
                ':read_at' => $isRead ? date('Y-m-d H:i:s') : null,
                ':id' => $id,
            ]
        );
    }

    public function setArchived(int $id, bool $archived): void
    {
        $this->execute(
            'UPDATE contact_messages SET is_archived = :arch WHERE id = :id',
            [':arch' => $archived ? 1 : 0, ':id' => $id]
        );
    }

    public function saveNotes(int $id, string $notes): void
    {
        $this->execute('UPDATE contact_messages SET admin_notes = :notes WHERE id = :id', [
            ':notes' => $notes,
            ':id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM contact_messages WHERE id = :id', [':id' => $id]);
    }

    public function countAll(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS cnt FROM contact_messages WHERE is_archived = 0');
        return (int) ($row['cnt'] ?? 0);
    }

    public function countUnread(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS cnt FROM contact_messages WHERE is_read = 0 AND is_archived = 0');
        return (int) ($row['cnt'] ?? 0);
    }
}
