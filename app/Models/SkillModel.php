<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Helpers;

/**
 * Skill categories and technical skills CRUD.
 */
final class SkillModel extends BaseModel
{
    public function getCategories(bool $onlyVisible = false): array
    {
        $sql = 'SELECT * FROM skill_categories';
        if ($onlyVisible) {
            $sql .= ' WHERE is_visible = 1';
        }
        $sql .= ' ORDER BY display_order ASC, id ASC';
        return $this->fetchAll($sql);
    }

    public function getSkillsWithCategories(bool $onlyVisible = false): array
    {
        $categories = $this->getCategories($onlyVisible);
        if (empty($categories)) {
            return [];
        }

        $sql = 'SELECT * FROM skills';
        if ($onlyVisible) {
            $sql .= ' WHERE is_visible = 1';
        }
        $sql .= ' ORDER BY display_order ASC, id ASC';
        $skills = $this->fetchAll($sql);

        $grouped = [];
        foreach ($skills as $skill) {
            $grouped[(int) $skill['category_id']][] = $skill;
        }

        foreach ($categories as &$cat) {
            $cat['skills'] = $grouped[(int) $cat['id']] ?? [];
        }

        if ($onlyVisible) {
            $categories = array_values(array_filter($categories, static fn($c) => !empty($c['skills'])));
        }

        return $categories;
    }

    public function createCategory(array $data): int
    {
        $slug = Helpers::slugify($data['name']);
        $existing = $this->fetchOne('SELECT id FROM skill_categories WHERE slug = :slug', [':slug' => $slug]);
        if ($existing) {
            $slug .= '-' . random_int(10, 99);
        }

        $stmt = $this->db->prepare(
            'INSERT INTO skill_categories (name, slug, icon, description, display_order, is_visible)
             VALUES (:name, :slug, :icon, :description, :display_order, :is_visible)'
        );
        $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $slug,
            ':icon' => $data['icon'],
            ':description' => $data['description'],
            ':display_order' => (int) $data['display_order'],
            ':is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateCategory(int $id, array $data): void
    {
        $this->execute(
            'UPDATE skill_categories SET name = :name, icon = :icon, description = :description, display_order = :display_order, is_visible = :is_visible
             WHERE id = :id',
            [
                ':name' => $data['name'],
                ':icon' => $data['icon'],
                ':description' => $data['description'],
                ':display_order' => (int) $data['display_order'],
                ':is_visible' => (int) $data['is_visible'],
                ':id' => $id,
            ]
        );
    }

    public function deleteCategory(int $id): void
    {
        $this->execute('DELETE FROM skill_categories WHERE id = :id', [':id' => $id]);
    }

    public function createSkill(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO skills (category_id, name, icon, proficiency, display_order, is_visible)
             VALUES (:category_id, :name, :icon, :proficiency, :display_order, :is_visible)'
        );
        $stmt->execute([
            ':category_id' => (int) $data['category_id'],
            ':name' => $data['name'],
            ':icon' => $data['icon'],
            ':proficiency' => (int) $data['proficiency'],
            ':display_order' => (int) $data['display_order'],
            ':is_visible' => (int) $data['is_visible'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateSkill(int $id, array $data): void
    {
        $this->execute(
            'UPDATE skills SET category_id = :category_id, name = :name, icon = :icon, proficiency = :proficiency, display_order = :display_order, is_visible = :is_visible
             WHERE id = :id',
            [
                ':category_id' => (int) $data['category_id'],
                ':name' => $data['name'],
                ':icon' => $data['icon'],
                ':proficiency' => (int) $data['proficiency'],
                ':display_order' => (int) $data['display_order'],
                ':is_visible' => (int) $data['is_visible'],
                ':id' => $id,
            ]
        );
    }

    public function deleteSkill(int $id): void
    {
        $this->execute('DELETE FROM skills WHERE id = :id', [':id' => $id]);
    }

    public function countSkills(): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS cnt FROM skills');
        return (int) ($row['cnt'] ?? 0);
    }
}
