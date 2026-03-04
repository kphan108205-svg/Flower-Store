<?php
namespace App\Core;

final class Auth {
    public static function check(): bool {
        return isset($_SESSION['auth']) && $_SESSION['auth']['id'] > 0;
    }

    public static function user(): ?array {
        return self::check() ? $_SESSION['auth'] : null;
    }
        
    public static function id(): int {
        return (int)($_SESSION['auth']['id'] ?? 0);
    }

    public static function role(): string {
        return (string)($_SESSION['auth']['role'] ?? 'guest');
    }

    public static function isAdmin(): bool {
        return self::check() && self::role() === 'admin';
    }
}