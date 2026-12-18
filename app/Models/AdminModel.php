<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Administrator accounts & authentication lookup.
 */
final class AdminModel extends BaseModel
{
    public function countAll(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS cnt FROM admins');
        return (int) ($row['cnt'] ?? 0);
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT id, username, email, full_name, password_hash, last_login_at, last_login_ip, created_at, updated_at
             FROM admins WHERE id = :id LIMIT 1',
            [':id' => $id]
        );
    }

    public function findByIdentifier(string $identifier): ?array
    {
        return $this->fetchOne(
            'SELECT id, username, email, full_name, password_hash, last_login_at, last_login_ip
             FROM admins
             WHERE username = :username OR email = :email
             LIMIT 1',
            [
                ':username' => trim($identifier),
                ':email' => trim($identifier),
            ]
        );
    }

    public function create(string $username, string $email, string $fullName, string $plainPassword): int
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            'INSERT INTO admins (username, email, full_name, password_hash)
             VALUES (:username, :email, :full_name, :password_hash)'
        );
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':full_name' => $fullName,
            ':password_hash' => $hash,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function recordLogin(int $id, string $ip): void
    {
        $this->execute(
            'UPDATE admins SET last_login_at = NOW(), last_login_ip = :ip WHERE id = :id',
            [':ip' => $ip, ':id' => $id]
        );
    }

    public function updateAccount(int $id, string $username, string $email, string $fullName): void
    {
        $this->execute(
            'UPDATE admins SET username = :username, email = :email, full_name = :full_name WHERE id = :id',
            [
                ':username' => $username,
                ':email' => $email,
                ':full_name' => $fullName,
                ':id' => $id,
            ]
        );
    }

    public function updatePassword(int $id, string $newPlainPassword): void
    {
        $hash = password_hash($newPlainPassword, PASSWORD_DEFAULT);
        $this->execute(
            'UPDATE admins SET password_hash = :hash WHERE id = :id',
            [':hash' => $hash, ':id' => $id]
        );
    }

    public function existsUsernameOrEmailExcluding(string $username, string $email, int $excludeId): bool
    {
        $row = $this->fetchOne(
            'SELECT id FROM admins WHERE (username = :username OR email = :email) AND id <> :id LIMIT 1',
            [
                ':username' => $username,
                ':email' => $email,
                ':id' => $excludeId,
            ]
        );
        return $row !== null;
    }
}
