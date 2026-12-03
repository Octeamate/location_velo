<?php
require_once __DIR__ . "/../vendor/autoload.php";



$action = $_GET['action'] ?? 'index';


match ($action) {
    'index' => $controller->index(),
    'create' => $controller->create(),
    'edit' => $controller->edit(),
    'delete' => $controller->delete(),
    'categories' => $categorie->showCategories(),
    'createCategorie' => $categorie->createCategorie(),
    default => $controller->index()
};