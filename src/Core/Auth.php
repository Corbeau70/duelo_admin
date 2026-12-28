<?php

declare(strict_types=1);

namespace Duelo\Core;

/**
 * Authentification des administrateurs.
 * Utilise la table `admin_users`, distincte de la table `users` des joueurs.
 */
final class Auth
{
    /** Retourne l'administrateur connecté, ou null. */
    public static function check(): ?array
    {
        if (empty($_SESSION['admin_id'])) {
            return null;
        }
        return [
            'id'       => (int)$_SESSION['admin_id'],
            'username' => (string)($_SESSION['admin_username'] ?? ''),
        ];
    }

    /** Exige une session administrateur, redirige vers la connexion sinon. */
    public static function require(): array
    {
        $admin = self::check();
        if ($admin === null) {
            redirect(url('login'));
        }
        return $admin;
    }

    /** Tentative de connexion avec identifiant + mot de passe. */
    public static function attempt(string $username, string $password): bool
    {
        $user = db_one(
            "SELECT * FROM admin_users WHERE username = :u AND status = 'active' LIMIT 1",
            ['u' => $username]
        );

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']       = (int)$user['id'];
            $_SESSION['admin_username'] = $user['username'];
            db_exec('UPDATE admin_users SET last_login_at = NOW() WHERE id = :id', ['id' => $user['id']]);
            return true;
        }
        return false;
    }

    /** Déconnexion et destruction de la session. */
    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
