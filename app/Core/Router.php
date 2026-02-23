<?php
declare(strict_types=1);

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

    /**
     * Tim router theo method & path => Tra ve handler neu co, khong co tra ve null
     */
    public function match(string $method, string $path): ?array {
        $method = strtoupper($method);
        $path = $this->normalize($path);

        return $this->routes[$method][$path] ?? null;
    }

    /**
     * Chuan hoa path: 
     * - Path luon bat dau bang '/'
     * - Bo dau '/' cuoi (tru root)
     */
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