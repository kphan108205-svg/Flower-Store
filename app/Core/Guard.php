<?php
namespace App\Core;

final class Guard {
    public static function guestOnly(): bool {
        if (Auth::check()) return false;
        return true;
    }

    public static function authOnly(): bool {
        if (!Auth::check()) return false;
        return true;
    }

    public static function adminOnly(): bool {
        $auth = self::authOnly();
        if (!$auth) return $auth;
        if (!Auth::isAdmin()) return false;
        return true;
    }
}