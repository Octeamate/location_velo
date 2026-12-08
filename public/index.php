<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\AuthController;

function page404(): void
{
    http_response_code(404);
    echo 'Page introuvable';
}

$page = $_GET['page'] ?? 'index';

$homeController = new HomeController();
$authController = new AuthController();

match ($page) {
    'index' => $homeController->index(),
    'login' => $authController->login(),
    'logout' => $authController->logout(),
    'test' => print 'La deuxième route fonctionne !',
    default => page404()
};