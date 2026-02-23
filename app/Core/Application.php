<?php
declare(strict_types=1);

namespace App\Core;

use App\Exceptions\HttpException;

final class Application {
    private Router $router;
    private Request $request;

    public function __construct(Router $router, Request $request) {
        $this->router = $router;
        $this->request = $request;
    }
    
    public function run(): void {
        $method = $this->request->method();
        $path = $this->request->path();

        $handler = $this->router->match($method, $path);

        if ($handler === null) {
            throw new HttpException(404);
        }

        [$controllerClass, $action] = $handler;

        $controller = new $controllerClass();
        $controller->$action();
    }
}