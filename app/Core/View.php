<?php
declare(strict_types=1);

namespace App\Core;

final class View {
    private static string $basePath = __DIR__ . '/../Views/';

    public static function fileOf(string $dotPath): string {
        $relative = str_replace('.', '/', $dotPath);
        return self::$basePath . $relative . '.php';
    }

    public static function render(string $view): void {
        $file = self::fileOf($view);
        
        if (!is_file($file)) {
            throw new \RuntimeException("View not found: {$view} ({$file})");
        }

        require $file;
    }
}