<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\UsersRepository;

class AuthController extends Controller
{
    public function login(): void
    {
        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!empty($login) && !empty($password)) {
                $usersRepository = new UsersRepository();
                $user = $usersRepository->findByLogin((int) $login);

                // password_verify() permet de contrôler le mot de passe au moment de la connexion
                if ($user !== null && password_verify($password, $user->getPassword())) {
                    $_SESSION['user_id'] = $user->getUserId();
                    $_SESSION['login'] = $user->getLogin();

                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'Login ou mot de passe incorrect.';
                }
            } else {
                $error = 'Login ou mot de passe incorrect.';
            }
        }

        $this->render('auth/login', [
            'error' => $error,
            'success' => $success
        ]);
    }

    public function logout(): void
    {
        session_unset(); // supprime les variables de session.
        session_destroy(); // détruit la session.

        header('Location: index.php?page=login');
        exit;
    }
}
