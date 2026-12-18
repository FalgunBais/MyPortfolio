<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Education entries CRUD.
 */
final class EducationModel extends BaseModel
{
    public function all(bool $onlyVisible = false): array
    {
        $sql = 'SELECT * FROM education';
        if ($onlyVisible) {
            $sql .= ' WHERE is_visible = 1';
        }
        $sql .= ' ORDER BY display_order ASC, id DESC';
        return $this->fetchAll($sql);
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM education WHERE id = :id LIMIT 1', [':id' => $id]);
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO education (institution, degree, field_of_study, score, start_year, end_year, is_current, description, display_order, is_visible)
             VALUES (:institution, :degree, :field_of_study, :score, :start_year, :end_year, :is_current, :description, :display_order, :is_visible)'
        );
        $stmt->execute([
            ':institution' => $data['institution'],
            ':degree' => $data['degree'],
            ':field_of_study' => $data['field_of_study'],
            ':score' => $data['score'],
            ':start_year' => $data['start_year'],
            ':end_year' => $data['end_year'],
            ':is_current' => (int) $data['is_current'],
            ':description' => $data['description'],
            ':display_order' => (int) $data['display_order'],
            ':is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->execute(
            'UPDATE education SET
                institution = :institution,
                degree = :degree,
                field_of_study = :field_of_study,
                score = :score,
                start_year = :start_year,
                end_year = :end_year,
                is_current = :is_current,
                description = :description,
                display_order = :display_order,
                is_visible = :is_visible
             WHERE id = :id',
            [
                ':institution' => $data['institution'],
                ':degree' => $data['degree'],
                ':field_of_study' => $data['field_of_study'],
                ':score' => $data['score'],
                ':start_year' => $data['start_year'],
                ':end_year' => $data['end_year'],
                ':is_current' => (int) $data['is_current'],
                ':description' => $data['description'],
                ':display_order' => (int) $data['display_order'],
                ':is_visible' => (int) $data['is_visible'],
                ':id' => $id,
            ]
        );
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM education WHERE id = :id', [':id' => $id]);
    }
}
