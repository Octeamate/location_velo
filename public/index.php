<?php

require_once __DIR__ . '/../vendor/autoload.php';

function page404(): void
{
    http_response_code(404);
    echo 'Page introuvable';
}

$page = $_GET['page'] ?? 'index';

match ($page) {
    'index' => print 'Bienvenue sur notre application de location de vélos !',
    'test' => print 'La deuxième route fonctionne !',
    default => page404()
};