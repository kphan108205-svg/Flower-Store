<?php
declare(strict_types=1);

namespace App\Core;

final class Application {
    private Router $router;
    private Request $request;

    public function __construct(Router $router, Request $request) {
        $this->router = $router;
        $this->request = $request;
    }
    
    /**
     * - Lay method + path
     * - Tim router theo method & path
     * - Khong co router => 404 not found
     * - Co router => Tach controller & method
     * - Tao controller
     * - Goi method
     */
    public function run(): void {
        $method = $this->request->method();
        $path = $this->request->path();

        $handler = $this->router->match($method, $path);

        if ($handler === null) {
            http_response_code(404);
            echo "404 Not Found";
            return;
        }

        [$controllerClass, $action] = $handler;

        $controller = new $controllerClass();
        $controller->$action();
    }
}