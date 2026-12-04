<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home/home'); // $this->render('home') : demande l'affichage de la vue home.php
    }
}