<?php

declare(strict_types=1);

namespace Duelo\Controllers;

use Duelo\Core\Auth;
use Duelo\Core\CSRF;
use Duelo\Core\View;

/**
 * Connexion / déconnexion des administrateurs.
 */
final class AuthController
{
    public static function login(): void
    {
        if (Auth::check() !== null) {
            redirect(url('dashboard'));
        }

        $error    = null;
        $username = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validate()) {
                $error = 'Session expirée. Veuillez réessayer.';
            } else {
                $username = trim((string)($_POST['username'] ?? ''));
                $password = (string)($_POST['password'] ?? '');

                if ($username === '' || $password === '') {
                    $error = 'Identifiant et mot de passe requis.';
                } elseif (Auth::attempt($username, $password)) {
                    redirect(url('dashboard'));
                } else {
                    $error = 'Identifiants incorrects.';
                }
            }
        }

        View::render('login', [
            'title'    => 'Connexion',
            'error'    => $error,
            'username' => $username,
        ]);
    }

    public static function logout(): void
    {
        Auth::logout();
        redirect(url('login'));
    }
}
