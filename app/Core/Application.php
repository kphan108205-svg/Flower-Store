<?php
namespace App\Core;

use App\Exceptions\HttpException;

final class Application {
    public function __construct( private Router $router, private Request $request) {}
    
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