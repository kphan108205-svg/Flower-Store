<?php
namespace App\Models;

use PDO;

final class Order {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findByOrderCode(string $orderCode): ?array {
        $stmt = $this->pdo->prepare('
            SELECT *
            FROM orders
            WHERE order_code = :order_code
            LIMIT 1
        ');

        $stmt->execute(['order_code' => $orderCode]);

        return $stmt->fetch() ?: null;
    }

    public function findByIdAndUserId(int $orderId, int $userId): ?array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM orders
            WHERE id = :id AND user_id = :user_id
            LIMIT 1
        ");

        $stmt->execute([
            'id'      => $orderId,
            'user_id' => $userId,
        ]);

        return $order = $stmt->fetch() ?: null;
    }

    public function findById(int $orderId): ?array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM orders
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute(['id' => $orderId]);

        return $order = $stmt->fetch() ?: null;
    }

    public function getAllOrders(): array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM orders
            ORDER BY id DESC
        ");

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getOrdersByUserId(int $userId): array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM orders
            WHERE user_id = :user_id
            ORDER BY id DESC
        ");

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO orders (order_code, user_id, buyer_name, buyer_phone, buyer_email, buyer_address, note, status, payment_method, payment_status, total_amount, created_at, updated_at) 
            VALUES (:order_code, :user_id, :buyer_name, :buyer_phone, :buyer_email, :buyer_address, :note, :status, :payment_method, :payment_status, :total_amount, now(), now())
        ");

        $stmt->execute([
            'order_code'     => $data['order_code'],
            'user_id'        => $data['user_id'],
            'buyer_name'     => $data['buyer_name'],
            'buyer_phone'    => $data['buyer_phone'],
            'buyer_email'    => $data['buyer_email'],
            'buyer_address'  => $data['buyer_address'],
            'note'           => $data['note'],
            'status'         => $data['status'],
            'payment_method' => $data['payment_method'],
            'payment_status' => $data['payment_status'],
            'total_amount'   => $data['total_amount'],
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function updateStatus(int $orderId, string $status): bool {
        $stmt = $this->pdo->prepare("
            UPDATE orders
            SET status = :status, updated_at = now()
            WHERE id = :id
        ");

        return $stmt->execute([
            'id'     => $orderId,
            'status' => $status,
        ]);
    }
    
    public function updatePaymentStatusByOrderCode(string $orderCode, string $paymentStatus): bool {
        $stmt = $this->pdo->prepare("
            UPDATE orders
            SET payment_status = :payment_status,
                updated_at = now()
            WHERE order_code = :order_code
        ");

        $stmt->execute([
            'payment_status' => $paymentStatus,
            'order_code'     => $orderCode,
        ]);

        return $stmt->rowCount() > 0;
    }
}