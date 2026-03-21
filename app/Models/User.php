<?php
namespace App\Models;

use PDO;

final class User {
    private PDO $pdo;
        
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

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

    public function getUsersPaginated(array $filters = [], int $limit = 10, int $offset = 0): array {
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
            $sql .= " AND (
                    full_name LIKE :keyword_full_name
                    OR email LIKE :keyword_email
                    OR phone LIKE :keyword_phone
                )";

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

        $sql .= ' ORDER BY id DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $value)
            $stmt->bindValue(':' . $key, $value);

        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countUsers(array $filters = []): int {
        $sql = '
            SELECT COUNT(*)
            FROM users
            WHERE 1=1
        ';

        $params = [];

        if (($filters['keyword'] ?? '') !== '') {
            $sql .= " AND (
                        full_name LIKE :keyword_full_name
                        OR email LIKE :keyword_email
                        OR phone LIKE :keyword_phone
                    )";

            $keyword = '%' . $filters['keyword'] . '%';
            $params['keyword_full_name'] = $keyword;
            $params['keyword_email'] = $keyword;
            $params['keyword_phone'] = $keyword;
        }

        if (($filters['role'] ?? '') !== '') {
            $sql .= ' AND role = :role';
            $params['role'] = $filters['role'];
        }

        if (($filters['status'] ?? '') !== '') {
            $sql .= ' AND is_active = :is_active';
            $params['is_active'] = (int)$filters['status'];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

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

    public function updatePasswordByEmail(string $email, string $passwordHash): bool {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET password_hash = :password,
                updated_at = now()
            WHERE email = :email
        ");

        return $stmt->execute([
            'email' => $email,
            'password' => $passwordHash,
        ]);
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

    public function countAllUsers(): int {
        $stmt = $this->pdo->query("
            SELECT COUNT(*)
            FROM users
        ");

        return (int)$stmt->fetchColumn();
    }
}