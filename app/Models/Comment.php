<?php
namespace App\Models;

use PDO;

final class Comment {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getVisibleCommentsForHome(int $limit = 6): array {
        $stmt = $this->pdo->prepare("
            SELECT
                c.id,
                c.content,
                c.created_at,
                u.full_name AS user_name,
                u.avatar AS user_avatar,
                p.name AS product_name
            FROM comments c
            INNER JOIN users u
                ON c.user_id = u.id
            INNER JOIN products p
                ON c.product_id = p.id
            WHERE c.status = 'visible'
            AND p.status != 'hidden'
            ORDER BY c.id DESC
            LIMIT :limit
        ");

        $stmt->execute(['limit' => $limit]);

        return $stmt->fetchAll();
    }

    public function getVisibleCommentsByProductId(int $productId): array {
        $stmt = $this->pdo->prepare("
            SELECT
                c.*,
                u.full_name,
                u.avatar
            FROM comments c
            LEFT JOIN users u
                ON c.user_id = u.id
            WHERE c.product_id = :product_id
              AND c.status = 'visible'
            ORDER BY c.created_at DESC, c.id DESC
        ");

        $stmt->execute(['product_id' => $productId]);

        return $stmt->fetchAll();
    }

    public function getCommentsForAdmin(array $filters = [], int $limit = 10, int $offset = 0): array {
        $sql = ("
            SELECT
                c.*,
                u.full_name,
                u.email,
                u.avatar,
                p.name AS product_name,
                p.slug AS product_slug
            FROM comments c
            LEFT JOIN users u
                ON c.user_id = u.id
            LEFT JOIN products p
                ON c.product_id = p.id
            WHERE 1=1
        ");

        $params = [];

        if (($filters['key'] ?? '') !== '') {
            $sql .= " AND (
                u.full_name LIKE :keyword_full_name
                OR u.email LIKE :keyword_email
                OR c.content LIKE :keyword_content
                OR p.name LIKE :keyword_product
            )";

            $keyword = '%' . $filters['keyword'] . '%';
            $params['keyword_full_name'] = $keyword;
            $params['keyword_email'] = $keyword;
            $params['keyword_content'] = $keyword;
            $params['keyword_product'] = $keyword;
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= " AND c.status = :status";
            $params['status'] = $filters['status'];
        }

        $sql .= " ORDER BY c.created_at DESC, c.id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $value) 
            $stmt->bindValue(':' . $key, $value);

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        
        $stmt->execute();

        return $stmt->fetchAll();
    }
    
    public function countCommentsForAdmin(array $filters = []): int {
        $sql = "
            SELECT COUNT(*)
            FROM comments c
            LEFT JOIN users u
                ON c.user_id = u.id
            LEFT JOIN products p
                ON c.product_id = p.id
            WHERE 1=1
        ";

        $params = [];

        if (($filters['keyword'] ?? '') !== '') {
            $sql .= " AND (
                u.full_name LIKE :keyword_full_name
                OR u.email LIKE :keyword_email
                OR c.content LIKE :keyword_content
                OR p.name LIKE :keyword_product
            )";

            $keyword = '%' . $filters['keyword'] . '%';
            $params['keyword_full_name'] = $keyword;
            $params['keyword_email'] = $keyword;
            $params['keyword_content'] = $keyword;
            $params['keyword_product'] = $keyword;
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= " AND c.status = :status";
            $params['status'] = $filters['status'];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO comments (product_id, user_id, content, status, created_at, updated_at) 
            VALUES ( :product_id, :user_id, :content, :status, now(), now())
        ");

        return $stmt->execute([
            'product_id' => $data['product_id'],
            'user_id'    => $data['user_id'],
            'content'    => $data['content'],
            'status'     => $data['status'],
        ]);
    } 

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->pdo->prepare('
            UPDATE comments
            SET
                status = :status,
                updated_at = now()
            WHERE id = :id
        ');

        return $stmt->execute([
            'id'     => $id,
            'status' => $status,
        ]);
    }

    public function hasUserCommentedProduct(int $userId, int $productId): bool {
        $stmt = $this->pdo->prepare("
            SELECT 1
            FROM comments
            WHERE user_id = :user_id
            AND product_id = :product_id
            AND status != 'hidden'
            LIMIT 1
        ");

        $stmt->execute([
            'user_id'   => $userId,
            'product_id'=> $productId,
        ]);

        return (bool)$stmt->fetchColumn();
    }
}