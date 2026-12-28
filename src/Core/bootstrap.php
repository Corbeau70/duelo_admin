<?php

declare(strict_types=1);

/**
 * Initialisation commune : constantes, configuration, autoload, session, sécurité.
 */

define('ROOT', dirname(__DIR__, 2));

// Configuration globale accessible via config($key).
$GLOBALS['config'] = require ROOT . '/config/config.php';

// Autoload des classes : namespace Duelo\ => dossier src/
spl_autoload_register(function (string $class): void {
    $prefix = 'Duelo\\';
    if (str_starts_with($class, $prefix)) {
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = ROOT . '/src/' . $relative . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

// Fonctions utilitaires et accès base de données (espace global).
require_once __DIR__ . '/helpers.php';
require_once ROOT . '/config/database.php';
require_once __DIR__ . '/Database.php';

// En-têtes de sécurité
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Session admin sécurisée
if (session_status() === PHP_SESSION_NONE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $secure,
    ]);
    session_start();
}

// Fuseau horaire applicatif
date_default_timezone_set(config('timezone', 'UTC'));

// Mode d'affichage des erreurs
if (config('app_env') === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}
