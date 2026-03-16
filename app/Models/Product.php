<?php
namespace App\Models;

use PDO;

final class Product {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare('
            SELECT *
            FROM products
            WHERE id = :id
            LIMIT 1
        ');

        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch() ?: null;
    }

    public function getProductsPaginated(array $filters = [], int $limit = 10, int $offset = 0): array {
        $sql = "
            SELECT 
                p.*,
                c.name AS category_name,
                c.parent_id,
                GROUP_CONCAT(pi.image_path ORDER BY pi.sort_order ASC, pi.id ASC SEPARATOR '||') AS album_images
            FROM products p
            LEFT JOIN categories c 
                ON p.category_id = c.id
            LEFT JOIN product_images pi 
                ON p.id = pi.product_id
            WHERE 1=1
        ";

        $params = [];

        if (($filters['keyword'] ?? '') !== '') {
            $sql .= " AND p.name LIKE :keyword";
            $params['keyword'] = '%' . $filters['keyword'] . '%';
        }

        if (($filters['category_id'] ?? '') !== '') {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int)$filters['category_id'];
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        }

        $sql .= "
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getFeaturedProductsForHome(int $limit = 10): array {
        $stmt = $this->pdo->prepare("
            SELECT
                p.*,
                c.name AS category_name,
                GROUP_CONCAT(pi.image_path ORDER BY pi.sort_order ASC, pi.id ASC SEPARATOR '||') AS album_images
            FROM products p
            INNER JOIN categories c
                ON p.category_id = c.id
            LEFT JOIN product_images pi
                ON p.id = pi.product_id
            WHERE p.is_featured = 1
            AND p.status != 'hidden'
            AND c.is_active = 1
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT :limit
        ");

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getSaleProductsForHome(int $limit = 10): array {
        $stmt = $this->pdo->prepare("
            SELECT
                p.*,
                c.name AS category_name,
                GROUP_CONCAT(pi.image_path ORDER BY pi.sort_order ASC, pi.id ASC SEPARATOR '||') AS album_images
            FROM products p
            INNER JOIN categories c
                ON p.category_id = c.id
            LEFT JOIN product_images pi
                ON p.id = pi.product_id
            WHERE p.price_sale < p.price_original
            AND p.status != 'hidden'
            AND c.is_active = 1
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT :limit
        ");

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getVisibleProductsForShop(string $categorySlug = '', string $priceRange = '', int $limit = 12, int $offset = 0): array {
        $sql = "
            SELECT
                p.*,
                c.name AS category_name,
                c.slug AS category_slug,
                c.parent_id,
            GROUP_CONCAT(pi.image_path ORDER BY pi.sort_order ASC, pi.id ASC SEPARATOR '||') AS album_images
            FROM products p
            INNER JOIN categories c
                ON p.category_id = c.id
            LEFT JOIN product_images pi
                ON p.id = pi.product_id
            WHERE p.status != 'hidden'
            AND c.is_active = 1
        ";

        $params = [];

        if ($categorySlug !== '') {
            $sql .= " AND c.slug = :category_slug";
            $params['category_slug'] = $categorySlug;
        }

        if ($priceRange === 'under_300') {
            $sql .= " AND p.price_sale < :price_under_300";
            $params['price_under_300'] = 300000;
        }

        if ($priceRange === '300_500') {
            $sql .= " AND p.price_sale >= :price_min_300 AND p.price_sale <= :price_max_500";
            $params['price_min_300'] = 300000;
            $params['price_max_500'] = 500000;
        }

        if ($priceRange === '500_800') {
            $sql .= " AND p.price_sale > :price_min_500 AND p.price_sale <= :price_max_800";
            $params['price_min_500'] = 500000;
            $params['price_max_800'] = 800000;
        }

        if ($priceRange === 'over_800') {
            $sql .= " AND p.price_sale > :price_over_800";
            $params['price_over_800'] = 800000;
        }

        $sql .= "
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $value) 
            $stmt->bindValue(':'. $key, $value);

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getShopCategories(): array {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT
                c.id,
                c.name,
                c.slug,
                c.parent_id
            FROM categories c
            INNER JOIN products p
                ON p.category_id = c.id
            WHERE c.is_active = 1
            AND p.status != 'hidden'
            ORDER BY c.name ASC
        ");

        $stmt->execute();

        return $stmt->fetchAll();
    }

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

    public function update(int $id, array $data): bool {
        if (empty($data)) {
            return true;
        }

        $fields = [];
        $params = [];

        foreach ($data as $key => $value) {
            $fields[] = "`{$key}` = :{$key}";
            $params[$key] = $value;
        }

        $fields[] = "updated_at = NOW()";

        $sql = "
            UPDATE products
            SET " . implode(', ', $fields) . "
            WHERE id = :id
        ";

        $params['id'] = $id;

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($params);
    }

    public function getImagesByProductId(int $id): array {
        $stmt = $this->pdo->prepare('
            SELECT image_path
            FROM product_images
            WHERE product_id = :product_id
        ');

        $stmt->execute(['product_id' => $id]);

        return $stmt->fetchAll();
    }

    public function addImage(array $data): bool {
        $stmt = $this->pdo->prepare('
            INSERT INTO product_images (product_id, image_path, sort_order, created_at) 
            VALUES (:product_id, :image_path, :sort_order, now())
        ');

        return $stmt->execute([
            'product_id' => $data['product_id'],
            'image_path' => $data['image_path'],
            'sort_order' => $data['sort_order'],
        ]);
    }

    public function deleteImagesByProductId(int $id) : bool {
        $stmt = $this->pdo->prepare('
            DELETE FROM product_images
            WHERE product_id = :product_id
        ');

        return $stmt->execute(['product_id' => $id]);
    }


    public function countVisibleProductsForShop(string $categorySlug = '', string $priceRange = ''): int {
        $sql = "
            SELECT COUNT(*)
            FROM products p
            INNER JOIN categories c
                ON p.category_id = c.id
            WHERE p.status != 'hidden'
            AND c.is_active = 1
        ";

        $params = [];

        if ($categorySlug !== '') {
            $sql .= " AND c.slug = :category_slug";
            $params['category_slug'] = $categorySlug;
        }

        if ($priceRange === 'under_300') {
            $sql .= " AND p.price_sale < :price_under_300";
            $params['price_under_300'] = 300000;
        }

        if ($priceRange === '300_500') {
            $sql .= " AND p.price_sale >= :price_min_300
                    AND p.price_sale <= :price_max_500";
            $params['price_min_300'] = 300000;
            $params['price_max_500'] = 500000;
        }

        if ($priceRange === '500_800') {
            $sql .= " AND p.price_sale > :price_min_500
                    AND p.price_sale <= :price_max_800";
            $params['price_min_500'] = 500000;
            $params['price_max_800'] = 800000;
        }

        if ($priceRange === 'over_800') {
            $sql .= " AND p.price_sale > :price_over_800";
            $params['price_over_800'] = 800000;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function countProducts(array $filters = []): int {
        $sql = "
            SELECT COUNT(*)
            FROM products p
            WHERE 1=1
        ";

        $params = [];

        if (($filters['keyword'] ?? '') !== '') {
            $sql .= " AND p.name LIKE :keyword";
            $params['keyword'] = '%' . $filters['keyword'] . '%';
        }

        if (($filters['category_id'] ?? '') !== '') {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = (int)$filters['category_id'];
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }
}