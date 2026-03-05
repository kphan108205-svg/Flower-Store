<?php
namespace App\Core;

final class Response {
    public static function fail(string $type, string $message, array $old = []): array {
        return [
            'check' => false,
            'old' => $old,
            'notification' => [
                'type' => $type,
                'message' => $message,
            ],
        ];
    }

    public static function success(string $message, array $extra = []): array {
        return array_merge([
            'check' => true,
            'notification' => [
                'type' => 'success',
                'message' => $message,
            ],
        ], $extra);
    }
}