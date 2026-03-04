<?php
namespace App\Core;

use GuzzleHttp\Promise\Is;

final class Csrf {
    public static function token(string $key): string {
        if (!isset($_SESSION['_csrf'][$key]))
            $_SESSION['_csrf'][$key] = bin2hex(random_bytes(32));

        return $_SESSION['_csrf'][$key];
    }

    public static function verify(string $key, ?string $token): array {
        if (!hash_equals($_SESSION['_csrf'][$key], (string)$token)) {
            unset($_SESSION['_csrf'][$key]);
            return [
                'check' => false,
                'type' => 'danger',
                'message' => 'Phiên làm việc không hợp lệ, vui lòng thử lại!',
            ];
        }

        unset($_SESSION['_csrf'][$key]);
        return [
            'check' => true,
            'type' => '',
            'message' => '',
        ];
    }
}