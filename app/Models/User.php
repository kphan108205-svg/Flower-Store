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

        $user = $stmt->fetch();
        return $user ?: null;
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
            'full_name' => $data['fullname'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'avatar' => $data['avatar'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role'],
            'is_active' => $data['is_active'],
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
}