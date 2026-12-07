<?php

declare(strict_types=1);

namespace App\Models;

use App\Entity\Users;
use App\Database\Database;
use PDO;

require_once __DIR__ . "/../Helper/hydrate.php";

class UsersRepository
{
    private PDO $connexion;

    public function __construct()
    {
        $this->connexion = Database::getInstance()->getConnexion();
    }

    // findByLogin(int $login) reçoit le login à rechercher
    // ?Users = la méthode renvoie soit un objet Users, soit null
    // bindValue() associe proprement le login au paramètre SQL
    public function findByLogin(int $login): ?Users
    {
        $sql = "SELECT * FROM users WHERE login = :login";
        
        $stmt = $this->connexion->prepare($sql);
        $stmt->bindValue(':login', $login, PDO::PARAM_INT);
        $stmt->execute();

        $ligne = $stmt->fetch();

        if(!$ligne) {
            return null;
        }

        return hydrate(Users::class, $ligne);
    }
}