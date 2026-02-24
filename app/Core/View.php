<?php
namespace App\Core;

final class View {
    private static string $basePath = __DIR__ . '/../Views/';

    public static function fileOf(string $dotPath): string {
        return self::$basePath . str_replace('.', '/', $dotPath) . '.php';
    }

    public static function render(string $view, array $data = []): void {
        $viewFile = self::fileOf($view);
        
        if (!is_file($viewFile)) {
            throw new \RuntimeException($viewFile . ' not found');
        }

        extract($data, EXTR_SKIP);
        require $viewFile;
    }

    public static function renderLayout(string $title, string $view, string $layout, array $data = [], array $styles = [], array $scripts = []): void {
        $contentFile = self::fileOf($view);
        $layoutFile = self::fileOf($layout);

        if (!is_file($contentFile)) {
            throw new \RuntimeException($contentFile . ' not found');
        }
        if (!is_file($layoutFile)) {
            throw new \RuntimeException($layoutFile . ' not found');
        }

        $pageStyles = array_values($styles);
        $pageScripts = array_values($scripts);

        extract($data, EXTR_SKIP);
        require $layoutFile;
    }

    public static function include(string $partial, array $data = []): void {
        $file = self::fileOf($partial);

        if (!is_file($file)) {
            throw new \RuntimeException($file . ' not found');
        }

        extract($data, EXTR_SKIP);
        require $file;
    }
}