<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;

function page404(): void
{
    http_response_code(404);
    echo 'Page introuvable';
}

$page = $_GET['page'] ?? 'index';

$homeController = new HomeController();

match ($page) {
    'index' => $homeController->index(),
    'test' => print 'La deuxième route fonctionne !',
    default => page404()
};