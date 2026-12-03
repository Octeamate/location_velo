<?php

function render(string $views, array $donnees=[])
{
    extract($donnees);

    ob_start();

    require_once __DIR__ . "/../Views" . $views ."php";

    $content = ob_get_clean();
}