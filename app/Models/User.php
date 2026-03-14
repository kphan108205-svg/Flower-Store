<?php
namespace App\Models;

use PDO;

final class User {
    private PDO $pdo;
        
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * ! - Tim user theo email
     */
    public function findByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare('
            SELECT *
            FROM users 
            WHERE email = :email
            LIMIT 1
        ');

        $stmt->execute(['email' => $email]);

        return $stmt->fetch() ?: null;
    }

    /**
     * ! - Tim user theo so dien thoai
     */
    public function findByPhone(string $phone): ?array {
        $stmt = $this->pdo->prepare('
            SELECT *
            FROM users 
            WHERE phone = :phone
            LIMIT 1
        ');

        $stmt->execute(['phone' => $phone]);

        return $stmt->fetch() ?: null;
    }

    /**
     * ! - Tim user theo id
     */
    public function findById (int $id): ?array {
        $stmt = $this->pdo->prepare('
            SELECT *
            FROM users
            WHERE id = :id
            LIMIT 1
        ');

        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * ! - Lay tat ca user
     */
    public function getAllUsers(array $filters = []): array {
        $sql =
            'SELECT
                id,
                full_name,
                email,
                phone,
                address,
                avatar,
                role,
                is_active,
                created_at,
                updated_at
            FROM users
            WHERE 1=1';

        $params = [];

        if (($filters['keyword'] ?? '') !== '') {
            $sql .= " AND ( full_name LIKE :keyword_full_name OR email LIKE :keyword_email OR phone LIKE :keyword_phone)";

            $keyword = '%' . $filters['keyword'] . '%';
            $params['keyword_full_name'] = $keyword;
            $params['keyword_email'] = $keyword;
            $params['keyword_phone'] = $keyword;
        }

        if (($filters['role'] ?? '') !== '') {
            $sql .= " AND role = :role";
            $params['role'] = $filters['role'];
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= " AND is_active = :is_active";
            $params['is_active'] = (int)$filters['status'];
        }

        $sql .= ' ORDER BY id DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * ! - Tao user moi
     */
    public function create(array $data): int {
        $stmt = $this->pdo->prepare('
            INSERT INTO users (full_name, email, phone, address, avatar, password_hash, role, is_active, is_password_set, created_at, updated_at)
            VALUES (:full_name, :email, :phone, :address, :avatar, :password_hash, :role, :is_active, :is_password_set, now(), now())
        ');

        $stmt->execute([
            'full_name'       => $data['fullname'],
            'email'           => $data['email'],
            'phone'           => $data['phone'],
            'address'         => $data['address'],
            'avatar'          => $data['avatar'],
            'password_hash'   => $data['password_hash'],
            'role'            => $data['role'],
            'is_active'       => $data['is_active'],
            'is_password_set' => $data['is_password_set'],
        ]);

        return (int) $this->pdo->lastinsertid();
    }

    /**
     * ! - Cap nhat thong tin user (profile) 
     */
    public function update(int $id, array $data): bool {
        $fields = [];
        foreach ($data as $key => $value)
            $fields[] = "$key = :$key";

        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET " . implode(', ', $fields) .  ", updated_at = now() 
            WHERE id = :id 
        ");

        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function updateStatus(int $id, int $isActive): bool {
        $stmt = $this->pdo->prepare('
            UPDATE users
            SET is_active = :is_active
            WHERE id = :id
        ');

        return $stmt->execute([
            'id'        => $id,
            'is_active' => $isActive,
        ]);
    }
}