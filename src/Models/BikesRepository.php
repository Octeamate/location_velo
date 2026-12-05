<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Database;
use App\Entity\Bikes;
use PDO;

require_once __DIR__ . "/../Helper/hydrate.php";

class BikesRepository
{

    private PDO $connexion;

    public function __construct()
    {
        $this->connexion = Database::getInstance()->getConnexion();
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM bikes ORDER BY bike_id ASC";
        $stmt = $this->connexion->prepare($sql);
        $stmt->execute();

        $bikes = [];

        foreach ($stmt->fetchAll() as $ligne) {
            $bikes[] = hydrate(Bikes::class, $ligne);
        }
        return $bikes;
    }
}
