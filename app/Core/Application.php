<?php
declare(strict_types=1);

namespace App\Core;

use App\Exceptions\HttpException;
use App\Core\LoggerService;

final class Application {
    private Router $router;
    private Request $request;

    public function __construct(Router $router, Request $request) {
        $this->router = $router;
        $this->request = $request;
    }
    
    public function run(): void {
        try {
            $method = $this->request->method();
            $path = $this->request->path();

            $handler = $this->router->match($method, $path);

            if ($handler === null) {
                throw new HttpException(404, 'Page Not Found');
            }

            [$controllerClass, $action] = $handler;

            $controller = new $controllerClass();
            $controller->$action();

        } catch (HttpException $e) {
            http_response_code($e->getStatusCode());

            LoggerService::instance()->warning($e->getMessage());

            echo "<h1>{$e->getStatusCode()}</h1>";
            echo "<p>{$e->getMessage()}</p>";
            
        } catch (\Throwable $e) {
            http_response_code(500);

            LoggerService::instance()->error($e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            echo "Internal Server Error";
        }
    }
}