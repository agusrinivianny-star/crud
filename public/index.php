<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';

use Controllers\UserController;

$router = new Router();
$userController = new UserController();

// CRUD endpoint
$router->add('GET', '/users', [$userController, 'index']);
$router->add('GET', '/users/(\d+)', [$userController, 'show']);
$router->add('POST', '/users', [$userController, 'store']);
$router->add('PUT', '/users/(\d+)', [$userController, 'update']);
$router->add('DELETE', '/users/(\d+)', [$userController, 'delete']);

// Ambil URL asli
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// HAPUS prefix folder (otomatis)
$baseFolder = dirname($_SERVER['SCRIPT_NAME']);
$requestUri = str_replace($baseFolder, '', $requestUri);

// Jalankan router
$router->dispatch($requestUri, $requestMethod);
