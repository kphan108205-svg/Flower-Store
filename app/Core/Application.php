<?php
declare(strict_types=1);

namespace App\Core;

use App\Exceptions\HttpException;
use App\Core\LoggerService;
use App\Core\View;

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

            View::render('errors.404');
            
        } catch (\Throwable $e) {
            http_response_code(500);

            LoggerService::instance()->error($e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            View::render('errors.500');
        }
    }
}