<?php
declare(strict_types=1);

ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Env;
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\FichaController;
use App\Controllers\PublicController;
use App\Controllers\ReportController;
use App\Controllers\ShopController;



Env::load(__DIR__ . '/../.env');


$router = new Router();

// Públicas
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);

$router->get('/', [HomeController::class, 'index']);
$router->get('/logout', [AuthController::class, 'logout']);


// Vista pública
$router->getWithParam('/user/{id}', [PublicController::class, 'show']);


// Fichas
$router->get('/fichas', [FichaController::class, 'index']);
$router->get('/fichas/create', [FichaController::class, 'create']);
$router->post('/fichas', [FichaController::class, 'store']);

$router->getWithParam('/fichas/{id}/edit', [FichaController::class, 'edit']);
$router->postWithParam('/fichas/{id}/update', [FichaController::class, 'update']);
$router->getWithParam('/fichas/{id}/delete', [FichaController::class, 'delete']);


$router->get('/reportes', [ReportController::class, 'index']);
$router->get('/reportes/export', [ReportController::class, 'export']);
$router->get('/reportes/visitas', [ReportController::class, 'visits']);


$router->get('/tienda', [ShopController::class, 'index']);
$router->get('/checkout', [ShopController::class, 'checkout']);


$router->dispatch();
