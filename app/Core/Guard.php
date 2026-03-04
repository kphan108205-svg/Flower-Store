<?php
namespace App\Core;

final class Guard {
    public static function guestOnly(): array {
        if (Auth::check())
            return ['check' => false];

        return ['check' => true];
    }

    public static function authOnly(): array {
        if (!Auth::check()) {
            return [
                'check' => false,
                'type' => 'warning',
                'message' => 'Vui lòng đăng nhập để tiếp tục!',
            ];
        }

        return ['check' => true];
    }

    public static function adminOnly(): array {
        $auth = self::authOnly();
        if (!$auth['check']) return $auth;

        if (!Auth::isAdmin()) {
            return ['check' => false];
        }

        return ['check' => true];
    }
}