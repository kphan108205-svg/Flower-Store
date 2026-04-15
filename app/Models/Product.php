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

    public function getTopSellingProducts(int $limit = 5): array {
        $stmt = $this->pdo->prepare("
            SELECT
                p.id,
                p.name,
                p.thumbnail,
                p.price_original,
                p.price_sale,
                COUNT(oi.id) AS total_orders,
                COALESCE(SUM(oi.quantity), 0) AS total_quantity_sold
            FROM order_items oi
            INNER JOIN products p
                ON oi.product_id = p.id
            INNER JOIN orders o
                ON oi.order_id = o.id
            WHERE o.status = 'completed'
            AND o.payment_status = 'paid'
            GROUP BY
                p.id,
                p.name,
                p.thumbnail,
                p.price_original,
                p.price_sale
            ORDER BY total_quantity_sold DESC, total_orders DESC, p.id DESC
            LIMIT :limit
        ");

        $stmt->execute(['limit' => $limit]);

        return $stmt->fetchAll();
    }

    public function countAllProducts(): int {
        $stmt = $this->pdo->query("
            SELECT COUNT(*)
            FROM products
        ");

        return (int)$stmt->fetchColumn();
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
            ORDER BY category_name DESC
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

    public function getVisibleProductsForShop(string $keyword, string $categorySlug = '', string $priceRange = '', int $limit = 12, int $offset = 0): array {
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

        if ($keyword !== '') {
            $sql .= " AND (p.name LIKE :keyword_name OR p.description LIKE :keyword_description)";

            $keywordLike = '%' . $keyword . '%';
            $params['keyword_name'] = $keywordLike;
            $params['keyword_description'] = $keywordLike;
        }

        if ($categorySlug !== '') {
            $sql .= " AND c.slug = :category_slug";
            $params['category_slug'] = $categorySlug;
        }

        $this->applyPriceRangeFilter($sql, $params, $priceRange);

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

    public function countVisibleProductsForShop(string $keyword, string $categorySlug = '', string $priceRange = ''): int {
        $sql = "
            SELECT COUNT(*)
            FROM products p
            INNER JOIN categories c
                ON p.category_id = c.id
            WHERE p.status != 'hidden'
            AND c.is_active = 1
        ";

        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (p.name LIKE :keyword_name OR p.description LIKE :keyword_description)";

            $keywordLike = '%' . $keyword . '%';
            $params['keyword_name'] = $keywordLike;
            $params['keyword_description'] = $keywordLike;
        }

        if ($categorySlug !== '') {
            $sql .= " AND c.slug = :category_slug";
            $params['category_slug'] = $categorySlug;
        }

        $this->applyPriceRangeFilter($sql, $params, $priceRange);

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function getVisibleProductDetailBySlug(string $slug): ?array {
        $stmt = $this->pdo->prepare("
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
            WHERE p.slug = :slug
            AND p.status != 'hidden'
            AND c.is_active = 1
            GROUP BY p.id
            LIMIT 1
        ");

        $stmt->execute(['slug' => $slug]);

        return $stmt->fetch() ?: null;
    }
    
    public function getHomeProducts(string $type = 'featured', int $limit = 10): array {
        $sql = "
            SELECT
                p.*,
                c.name AS category_name,
                GROUP_CONCAT(pi.image_path ORDER BY pi.sort_order ASC, pi.id ASC SEPARATOR '||') AS album_images
            FROM products p
            INNER JOIN categories c
                ON p.category_id = c.id
            LEFT JOIN product_images pi
                ON p.id = pi.product_id
            WHERE p.status != 'hidden'
            AND c.is_active = 1
        ";

        if ($type === 'featured') {
            $sql .= " AND p.is_featured = 1";
        }

        if ($type === 'sale') {
            $sql .= " AND p.price_sale < p.price_original";
        }

        $sql .= "
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT :limit
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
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

    public function decreaseStock(int $productId, int $quantity): bool {
        $stmt = $this->pdo->prepare("
            UPDATE products
            SET
                stock_qty = stock_qty - :decrease_qty,
                status = CASE
                    WHEN stock_qty - :check_qty <= 0 THEN 'out_of_stock'
                    ELSE status
                END,
                updated_at = NOW()
            WHERE id = :id
            AND stock_qty >= :where_qty
        ");

        $stmt->execute([
            'id' => $productId,
            'decrease_qty' => $quantity,
            'check_qty'    => $quantity,
            'where_qty'    => $quantity,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function increaseStock(int $productId, int $quantity): bool {
        $stmt = $this->pdo->prepare("
            UPDATE products
            SET
                stock_qty = stock_qty + :increase_qty,
                status = 'selling',
                updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            'id'           => $productId,
            'increase_qty' => $quantity,
        ]);

        return $stmt->rowCount() > 0;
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

    private function applyPriceRangeFilter(string &$sql, array &$params  , string $priceRange): void {
        $effectivePriceExpr = "
            CASE
                WHEN p.price_sale IS NOT NULL AND p.price_sale > 0 AND p.price_sale < p.price_original
                THEN p.price_sale
                ELSE p.price_original
            END
        ";

        if ($priceRange === 'under_300') {
            $sql .= " AND {$effectivePriceExpr} < :price_under_300";
            $params['price_under_300'] = 300000;
        }

        if ($priceRange === '300_500') {
            $sql .= " AND {$effectivePriceExpr} >= :price_min_300
                      AND {$effectivePriceExpr} <= :price_max_500";
            $params['price_min_300'] = 300000;
            $params['price_max_500'] = 500000;
        }

        if ($priceRange === '500_800') {
            $sql .= " AND {$effectivePriceExpr} > :price_min_500
                      AND {$effectivePriceExpr} <= :price_max_800";
            $params['price_min_500'] = 500000;
            $params['price_max_800'] = 800000;
        }

        if ($priceRange === 'over_800') {
            $sql .= " AND {$effectivePriceExpr} > :price_over_800";
            $params['price_over_800'] = 800000;
        }
    }
}