<?php
namespace App\Core;

final class Request {
    public function method(): string {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function path(): string {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ? : '/';
        $path= rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }
}