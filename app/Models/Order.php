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

    public function getAdminOrdersPaginated(array $filters = [], int $limit = 10, int $offset = 0): array {
        $sql = "
            SELECT *
            FROM orders
            WHERE 1=1
        ";

        $params = [];

        if (($filters['keyword'] ?? '') !== '') {
            $sql .= " AND (
                order_code LIKE :keyword_order_code
                OR buyer_name LIKE :keyword_buyer_name
                OR buyer_email LIKE :keyword_buyer_email
                OR buyer_phone LIKE :keyword_buyer_phone
            )";

            $keyword = '%' . $filters['keyword'] . '%';
            $params['keyword_order_code'] = $keyword;
            $params['keyword_buyer_name'] = $keyword;
            $params['keyword_buyer_email'] = $keyword;
            $params['keyword_buyer_phone'] = $keyword;
        }

        if (($filters['payment_status'] ?? '') !== '') {
            $sql .= " AND payment_status = :payment_status";
            $params['payment_status'] = $filters['payment_status'];
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= " AND status = :status";
            $params['status'] = $filters['status'];
        }

        $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countAdminOrders(array $filters = []): int {
        $sql = "
            SELECT COUNT(*)
            FROM orders
            WHERE 1=1
        ";

        $params = [];

        if (($filters['keyword'] ?? '') !== '') {
            $sql .= " AND (
                order_code LIKE :keyword_order_code
                OR buyer_name LIKE :keyword_buyer_name
                OR buyer_email LIKE :keyword_buyer_email
                OR buyer_phone LIKE :keyword_buyer_phone
            )";

            $keyword = '%' . $filters['keyword'] . '%';
            $params['keyword_order_code'] = $keyword;
            $params['keyword_buyer_name'] = $keyword;
            $params['keyword_buyer_email'] = $keyword;
            $params['keyword_buyer_phone'] = $keyword;
        }

        if (($filters['payment_status'] ?? '') !== '') {
            $sql .= " AND payment_status = :payment_status";
            $params['payment_status'] = $filters['payment_status'];
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= " AND status = :status";
            $params['status'] = $filters['status'];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    public function getOrdersByUserIdPaginated(int $userId, int $limit = 5, int $offset = 0): array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM orders
            WHERE user_id = :user_id
            ORDER BY id DESC
            LIMIT :limit OFFSET :offset
        ");

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countOrdersByUserId(int $userId): int {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM orders
            WHERE user_id = :user_id
        ");

        $stmt->execute(['user_id' => $userId]);

        return (int)$stmt->fetchColumn();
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

    public function countAllOrders(): int {
        $stmt = $this->pdo->query("
            SELECT COUNT(*)
            FROM orders
        ");

        return (int)$stmt->fetchColumn();
    }

    public function sumCompletedRevenue(): float {
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(total_amount), 0)
            FROM orders
            WHERE status = 'completed'
            AND payment_status = 'paid'
        ");

        return (float)$stmt->fetchColumn();
    }

    public function getOrderStatusStats(): array {
        $stmt = $this->pdo->query("
            SELECT status, COUNT(*) AS total
            FROM orders
            GROUP BY status
        ");

        $rows = $stmt->fetchAll();

        $stats = [
            'pending'   => 0,
            'shipping'  => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        foreach ($rows as $row) {
            $status = (string)($row['status'] ?? '');
            if (array_key_exists($status, $stats)) {
                $stats[$status] = (int)($row['total'] ?? 0);
            }
        }

        return $stats;
    }

    // public function getMonthlyRevenue(int $months = 6): array {
    //     $months = max(1, $months);

    //     $stmt = $this->pdo->prepare("
    //         SELECT
    //             DATE_FORMAT(created_at, '%Y-%m') AS month_key,
    //             COALESCE(SUM(total_amount), 0) AS revenue
    //         FROM orders
    //         WHERE status = 'completed'
    //         AND payment_status = 'paid'
    //         AND created_at >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
    //         GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    //         ORDER BY month_key ASC
    //     ");

    //     $stmt->bindValue(':months', $months, PDO::PARAM_INT);
    //     $stmt->execute();

    //     return $stmt->fetchAll();
    // }

    public function getMonthlyRevenue(int $months = 6): array {
        $months = max(1, $months);

        $stmt = $this->pdo->prepare("
            SELECT
                DATE_FORMAT(created_at, '%Y-%m') AS month_key,
                COALESCE(SUM(total_amount), 0) AS revenue,
                COUNT(*) AS total_orders
            FROM orders
            WHERE status = 'completed'
            AND payment_status = 'paid'
            AND created_at >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month_key ASC
        ");

        $stmt->bindValue(':months', $months, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}