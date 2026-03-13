<?php
namespace App\Models;

use PDO;

final class Category {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * ! - Tim danh muc bang id
     */
    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare('
            SELECT *
            FROM categories
            WHERE id = :id
            LIMIT 1
        ');

        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * ! - Lay tat ca danh muc
     */
    public function getCategories(): array {
        $stmt = $this->pdo->prepare('
            SELECT *
            FROM categories
            ORDER BY created_at
            DESC
        ');

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * ! - Lay tat ca danh muc cha
     */
    public function getParentCategories(): array {
        $stmt = $this->pdo->prepare('
            SELECT id, name, slug, is_active
            FROM categories
            WHERE parent_id IS NULL
            ORDER BY name ASC
        ');

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * ! - Lay tat ca danh muc con
     */
    public function getChildCategories(): array {
        $stmt = $this->pdo->prepare('
            SELECT id, name, slug, parent_id, is_active
            FROM categories
            WHERE parent_id IS NOT NULL
            ORDER BY name ASC
        ');

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare('
            INSERT INTO categories ( parent_id, name, slug, is_active, created_at, updated_at) 
            VALUES ( :parent_id, :name, :slug, :is_active, now(), now())
        ');

        return $stmt->execute([
            'parent_id' => $data['parent_id'],
            'name'      => $data['name'],
            'slug'      => $data['slug'],
            'is_active' => $data['is_active'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare('
            UPDATE categories
            SET 
                parent_id = :parent_id,
                name = :name,
                slug = :slug,
                updated_at = now()
            WHERE id = :id
        ');

        return $stmt->execute([
            'id'        => $id,
            'parent_id' => $data['parent_id'],
            'name'      => $data['name'],
            'slug'      => $data['slug'],
        ]);
    }

    public function updateStatus(int $id, int $isActive): bool {
        $stmt = $this->pdo->prepare('
            UPDATE categories
            SET is_active = :is_active
            WHERE id = :id
        ');

        return $stmt->execute([
            'id' => $id,
            'is_active' => $isActive,
        ]);
    }

    public function updateChildrenStatus(int $parentId, int $isActive): bool {
        $stmt = $this->pdo->prepare('
            UPDATE categories
            SET is_active = :is_active
            WHERE parent_id = :parent_id;
        ');

        return $stmt->execute([
            'parent_id' => $parentId,
            'is_active' => $isActive,
        ]);
    }

    public function hasChildren(int $id): bool {
        $stmt = $this->pdo->prepare('
            SELECT COUNT(*)
            FROM categories
            WHERE parent_id = :parent_id
        ');

        $stmt->execute(['parent_id' => $id]);

        return $stmt->fetchColumn() > 0;
    }
}