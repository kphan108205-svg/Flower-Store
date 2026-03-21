<?php
namespace App\Models;

use PDO;

final class PasswordResetOtp {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function deleteByEmail(string $email): bool {
        $stmt = $this->pdo->prepare("
            DELETE FROM password_reset_otps
            WHERE email = :email
        ");

        return $stmt->execute(['email' => $email]);
    }

    public function create(string $email, string $otp, string $expiresAt): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO password_reset_otps (email, otp, expires_at)
            VALUES (:email, :otp, :expires_at)
        ");

        return $stmt->execute([
            'email'      => $email,
            'otp'        => $otp,
            'expires_at' => $expiresAt,
        ]);
    }

    public function findValidOtp(string $email, string $otp): array|false {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM password_reset_otps
            WHERE TRIM(email) = :email
              AND TRIM(otp) = :otp
            ORDER BY id DESC
            LIMIT 1
        ");

        $stmt->execute([
            'email' => trim($email),
            'otp'   => trim($otp),
        ]);

        $row = $stmt->fetch();

        if (!$row) {
            return false;
        }

        if (strtotime((string)$row['expires_at']) < time()) {
            return false;
        }

        return $row;
    }

    public function deleteExpired(): bool {
        $stmt = $this->pdo->prepare("
            DELETE FROM password_reset_otps
            WHERE expires_at < now()
        ");

        return $stmt->execute();
    }
}