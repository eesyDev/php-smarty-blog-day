<?php

declare(strict_types=1);

use App\Controller\CategoryController;
use App\Controller\HomeController;
use App\Controller\PostController;
use App\Core\NotFoundException;
use App\Core\Router;
use App\Core\View;

require __DIR__ . '/../vendor/autoload.php';

$view = new View(__DIR__ . '/../templates', __DIR__ . '/../templates_c');

$router = new Router($view);
$router->get('/', [HomeController::class, 'index']);
$router->get('/category/{id}', [CategoryController::class, 'show']);
$router->get('/post/{id}', [PostController::class, 'show']);

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (NotFoundException) {
    http_response_code(404);
    $view->render('errors/404.tpl');
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    $view->render('errors/500.tpl');
}
