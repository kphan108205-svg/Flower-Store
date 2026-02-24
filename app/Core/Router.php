<?php
namespace App\Core;

final class Router {
    /**
     * $router = [
     *     'GET' => [
     *              '/login' => ['AuthController', 'showLogin'],
     *     ],
     *     'POST' => [
     *              '/login' => ['AuthController', 'login],
     *     ]
     * ];
     */
    private array $routes = [
        'GET' => [],
        'POST' => []
    ];

    public function get(string $path, array $handler): void {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, array $handler): void {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function match(string $method, string $path): ?array {
        $method = strtoupper($method);
        $path = $this->normalize($path);

        return $this->routes[$method][$path] ?? null;
    }

    private function normalize (string $path): string {
        $path = trim($path);

        if ($path == '') {
            return '/';
        }

        if ($path[0] !== '/') {
            $path = '/' . $path;
        }

        $path = rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }
}