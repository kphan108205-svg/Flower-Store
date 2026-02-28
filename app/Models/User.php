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

        $user = $stmt->fetch();
        return $user ?: null;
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

        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * ! - Tao user moi
     */
    public function create(array $data): int {
        $stmt = $this->pdo->prepare('
            INSERT INTO users (full_name, email, phone, address, avatar, password_hash, role, is_active, created_at, updated_at)
            VALUES (:full_name, :email, :phone, :address, :avatar, :password_hash, :role, :is_active, now(), now())
        ');

        $stmt->execute([
            'full_name' => $data['fullname'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'avatar' => $data['avatar'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role'],
            'is_active' => $data['is_active'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function createFromGoogle(array $data): int {
        $stmt = $this->pdo->prepare('
            INSERT INTO users (full_name, email, phone, address, avatar, password_hash, role, is_active, created_at, updated_at)
            VALUES (:full_name, :email, :phone, :address, :avatar, :password_hash, :role, :is_active, NOW(), NOW())
        ');

        $stmt->execute([
            'full_name' => (string)$data['full_name'],
            'email' => (string)$data['email'],
            'phone' => (string)($data['phone'] ?? ''),
            'address' => (string)($data['address'] ?? ''),
            'avatar' => $data['avatar'] ?? null,
            'password_hash' => (string)$data['password_hash'],
            'role' => (string)($data['role'] ?? 'customer'),
            'is_active' => (int)($data['is_active'] ?? 1),
        ]);

        return (int)$this->pdo->lastInsertId();
    }
}