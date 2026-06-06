<?php

use App\Controllers\HomeController;
use App\Router;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);
$router->get('/posts/{id}', [HomeController::class, 'post']);

return $router;
