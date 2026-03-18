<?php
namespace App\Models;

use PDO;

final class Cart {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findActiveCartByUserId(int $userId): ?array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM carts
            WHERE user_id = :user_id
              AND status = 'active'
            LIMIT 1
        ");

        $stmt->execute(['user_id' => $userId]);

        $cart = $stmt->fetch();

        return $cart ?: null;
    }

    public function getItemsByCartId(int $cartId): array {
        $stmt = $this->pdo->prepare("
            SELECT
                ci.id,
                ci.cart_id,
                ci.product_id,
                ci.quantity,
                p.name,
                p.slug,
                p.thumbnail,
                p.price_original,
                p.price_sale
            FROM cart_items ci
            INNER JOIN products p
                ON p.id = ci.product_id
            WHERE ci.cart_id = :cart_id
            ORDER BY ci.id DESC
        ");

        $stmt->execute(['cart_id' => $cartId]);

        return $stmt->fetchAll();
    }

    public function createForUser(int $userId): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO carts (user_id, status, created_at, updated_at) 
            VALUES (:user_id, 'active', now(), now())
        ");

        $stmt->execute(['user_id' => $userId]);

        return (int)$this->pdo->lastInsertId();
    }
}