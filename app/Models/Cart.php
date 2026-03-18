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

        $stmt->execute([
            'user_id' => $userId,
        ]);

        $cart = $stmt->fetch();

        return $cart ?: null;
    }

    public function createForUser(int $userId): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO carts (user_id, status, created_at, updated_at) 
            VALUES (:user_id, 'active', now(), now())
        ");

        $stmt->execute([
            'user_id' => $userId,
        ]);

        return (int)$this->pdo->lastInsertId();
    }
}