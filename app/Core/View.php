<?php
namespace App\Core;

final class View {
    private static string $basePath;

    public static function init(): void {
        self::$basePath = __DIR__ . '/../Views/';
    }

    public static function fileOf(string $dotPath): string {
        if (!isset(self::$basePath)) {
            self::init();
        }

        return self::$basePath . str_replace('.', '/', $dotPath) . '.php';
    }

    public static function requireFile(string $file): void {
        if (!is_file($file)) {
            throw new \RuntimeException($file . ' not found');
        }
    }

    public static function render(string $view, array $data = []): string {
        $file = self::fileOf($view);
        self::requireFile($file);

        ob_start();
        try {
            require $file;
            return (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }

    public static function renderLayout(string $view, array $data = [], string $layout = 'layouts.user.main', array $meta = []): void {
        $layoutFile = self::fileOf($layout);
        self::requireFile($layoutFile);

        $meta = array_merge([
            'title' => "FlowerCorner",
            'styles' => [],
            'scripts' => [],
            'showChat' => true,
        ], $meta);

        $content = self::render($view, $data);
        
        require $layoutFile;
    }

    public static function partial(string $partial, array $viewData = []): void {
        $file = self::fileOf($partial);
        self::requireFile($file);

        require $file;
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