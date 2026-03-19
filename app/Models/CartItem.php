<?php
namespace App\Models;

use PDO;

final class CartItem {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findByCartAndProduct(int $cartId, int $productId): ?array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM cart_items
            WHERE cart_id = :cart_id AND product_id = :product_id
            LIMIT 1
        ");

        $stmt->execute([
            'cart_id'    => $cartId,
            'product_id' => $productId,
        ]);

        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare('
            SELECT * 
            FROM cart_items 
            WHERE id = :id 
            LIMIT 1
        ');

        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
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
                p.price_sale,
                p.stock_qty,
                p.status
            FROM cart_items ci
            INNER JOIN products p
                ON p.id = ci.product_id
            WHERE ci.cart_id = :cart_id
            ORDER BY ci.id DESC
        ");

        $stmt->execute(['cart_id' => $cartId]);

        return $stmt->fetchAll();
    }

    public function getSelectedItemsByCartId(int $cartId, array $cartItemIds): array {
        $ids = array_values(array_unique(array_map('intval', $cartItemIds)));
        $ids = array_filter($ids, fn($id) => $id > 0);

        if (empty($ids)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $sql = "
            SELECT
                ci.id,
                ci.cart_id,
                ci.product_id,
                ci.quantity,
                p.name,
                p.slug,
                p.thumbnail,
                p.price_original,
                p.price_sale,
                p.stock_qty,
                p.status
            FROM cart_items ci
            INNER JOIN products p
                ON p.id = ci.product_id
            WHERE ci.cart_id = ?
            AND ci.id IN ($placeholders)
            ORDER BY ci.id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_merge([$cartId], $ids));

        return $stmt->fetchAll();
    }

    public function create(int $cartId, int $productId, int $quantity): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO cart_items ( cart_id, product_id, quantity, created_at, updated_at) 
            VALUES ( :cart_id, :product_id, :quantity, now(), now())
        ");

        $stmt->execute([
            'cart_id'    => $cartId,
            'product_id' => $productId,
            'quantity'   => $quantity,
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function updateQuantity(int $itemId, int $quantity): bool {
        $stmt = $this->pdo->prepare("
            UPDATE cart_items
            SET quantity = :quantity, updated_at = now()
            WHERE id = :id
        ");

        return $stmt->execute([
            'id'       => $itemId,
            'quantity' => $quantity,
        ]);
    }

    public function deleteById(int $id): bool {
        $stmt = $this->pdo->prepare('
            DELETE FROM cart_items WHERE id = :id
        ');

        return $stmt->execute(['id' => $id]);
    }
}