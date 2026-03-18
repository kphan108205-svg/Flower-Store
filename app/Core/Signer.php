<?php
namespace App\Core;

final class Signer {
    private const ALGO = 'sha256';

    public static function signProductId(int $productId): string {
        $secret = $_ENV['APP_KEY'] ?? 'flowercorner-secret-key';
        return hash_hmac(self::ALGO, 'cart:add:' . $productId, $secret);
    }

    public static function verifyProductId(int $productId, string $signature): bool {
        $expected = self::signProductId($productId);
        return hash_equals($expected, $signature);
    }
}