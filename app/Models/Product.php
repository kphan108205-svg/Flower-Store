<?php
namespace App\Models;

use PDO;

final class Product {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * ! - Lay tat ca san pham kem ten danh muc
     */
    public function getProducts(): array {
        $stmt = $this->pdo->prepare('
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC
        ');

        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * ! - Tim san pham theo id
     */
    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare('
            SELECT * 
            FROM products 
            WHERE id = :id 
            LIMIT 1
        ');
    
        $stmt->execute(['id' => $id]);
    
        return $stmt->fetchAll() ?: null;
    }

    /**
     * ! - Them san pham moi
     */
    public function create(array $data): int {
        $stmt = $this->pdo->prepare('
            INSERT INTO products (
                category_id, sku, name, slug, thumbnail, 
                description, price_original, price_sale, 
                stock_qty, status, is_featured, created_at, updated_at) 
            VALUES (
                :category_id, :sku, :name, :slug, :thumbnail, 
                :description, :price_original, :price_sale, 
                :stock_qty, :status, :is_featured, now(), now())
        ');

        $stmt->execute([
            'category_id'    => $data['category_id'],
            'sku'            => $data['sku'],
            'name'           => $data['name'],
            'slug'           => $data['slug'],
            'thumbnail'      => $data['thumbnail'],
            'price_original' => $data['price_original'],
            'price_sale'     => $data['price_sale'],
            'stock_qty'      => $data['stock_qty'],
            'status'         => $data['status'],
            'description'    => $data['description'],
            'is_featured'    => $data['is_featured']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * ! - Luu anh album vao product_image
     */
    public function createImage(array $data): bool {
        $stmt = $this->pdo->prepare('
            INSERT INTO product_images (product_id, image_path, is_primary, sort_order, created_at) 
            VALUES (:product_id, :image_path, :is_primary, :sort_order, now())
        ');

        return $stmt->execute([
            'product_id' => $data['product_id'],
            'image_path' => $data['image_path'],
            'is_primary' => $data['is_primary'],
            'sort_order' => $data['sort_order'],
        ]);
    }
}