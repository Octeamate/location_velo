<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BikesRepository;

class HomeController extends Controller
{
    public function index(): void
    {
        $BikesRepository = new BikesRepository;

        $bikes = $BikesRepository->findAll();

        $this->render('home/home', ['bikes' => $bikes]); // $this->render('home') : demande l'affichage de la vue home.php
    }
}
