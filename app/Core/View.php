<?php
namespace App\Core;

use App\Core\LoggerService;

final class View {
    private static string $basePath = __DIR__ . '/../Views/';

    public static function fileOf(string $dotPath): string {
        return self::$basePath . str_replace('.', '/', $dotPath) . '.php';
    }

    public static function render(string $view): void {
        $viewFile = self::fileOf($view);
        
        if (!is_file($viewFile)) {
            LoggerService::instance()->error('Errors', [
                'type' => get_class(),
                'file' => __FILE__,
            ]);

            require __DIR__ . '/../Views/errors/500.php';
        }

        require $viewFile;
    }
}