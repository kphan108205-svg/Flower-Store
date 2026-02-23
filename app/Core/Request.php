<?php
declare(strict_types=1);

namespace App\Core;

final class Request {
    /**
     * Lay HTTP Method (GET, POST,...)
     */
    public function method(): string {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    /**
     * Lay path tu URL
     */
    public function path(): string {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ? : '/';
        $path= rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }
}