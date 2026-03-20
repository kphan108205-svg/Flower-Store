<?php
namespace App\Models;

use PDO;

final class OrderItem {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getItemsByOrderId(int $orderId): array {
        $stmt = $this->pdo->prepare("
            SELECT
                oi.*,
                p.thumbnail
            FROM order_items oi
            LEFT JOIN products p
                ON p.id = oi.product_id
            WHERE oi.order_id = :order_id
            ORDER BY oi.id ASC
        ");

        $stmt->execute(['order_id' => $orderId]);

        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, created_at) 
            VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, now())
        ");

        return $stmt->execute([
            'order_id'     => $data['order_id'],
            'product_id'   => $data['product_id'],
            'product_name' => $data['product_name'],
            'unit_price'   => $data['unit_price'],
            'quantity'     => $data['quantity'],
        ]);
    }
}