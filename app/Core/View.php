<?php
declare(strict_types=1);

namespace App\Core;

final class View {
    public static function render(string $view, array $data = []): void {
        extract($data, EXTR_SKIP);

        $basePath = dirname(__DIR__) . '/Views/';
        $viewFile = $basePath . str_replace('.', '/', $view) . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            echo "View not found: " . htmlspecialchars($viewFile, ENT_QUOTES, 'UTF-8');
            return;
        }

        require $viewFile;
    }
}