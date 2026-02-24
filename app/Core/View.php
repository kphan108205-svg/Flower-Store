<?php
namespace App\Core;

final class View {
    private static string $basePath = __DIR__ . '/../Views/';

    public static function fileOf(string $dotPath): string {
        return self::$basePath . str_replace('.', '/', $dotPath) . '.php';
    }

    public static function render(string $view, array $viewData = []): void {
        $viewFile = self::fileOf($view);
        
        if (!is_file($viewFile)) {
            throw new \RuntimeException($viewFile . ' not found');
        }

        extract($viewData, EXTR_SKIP);
        require $viewFile;
    }

    public static function renderLayout(string $title, string $view, string $layout, array $viewData = [], array $styles = [], array $scripts = []): void {
        $contentFile = self::fileOf($view);
        $layoutFile = self::fileOf($layout);

        if (!is_file($contentFile)) {
            throw new \RuntimeException($contentFile . ' not found');
        }
        if (!is_file($layoutFile)) {
            throw new \RuntimeException($layoutFile . ' not found');
        }

        extract($viewData, EXTR_SKIP);
        require $layoutFile;
    }

    public static function partial(string $partial, array $viewData = []): void {
        $partialFile = self::fileOf($partial);

        if (!is_file($partialFile)) {
            throw new \RuntimeException($partialFile . ' not found');
        }

        extract($viewData, EXTR_SKIP);
        require $partialFile;
    }

    public static function renderStyles(array $styles): void {
        foreach ($styles as $href) {
            $href = htmlspecialchars($href, ENT_QUOTES, 'UTF-8');
            echo "<link rel=\"stylesheet\" href=\"{$href}\">" . PHP_EOL;
        }
    }

    public static function renderScripts(array $scripts): void {
        foreach ($scripts as $src) {
            $src = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
            echo "<script src=\"{$src}\"></script>" . PHP_EOL;
        }
    }
}