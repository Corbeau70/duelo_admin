<?php

declare(strict_types=1);

/**
 * Front controller : point d'entrée unique de l'application.
 * Toutes les routes passent par index.php?r=<route>.
 */

require_once __DIR__ . '/../src/Core/bootstrap.php';

$route = isset($_GET['r']) ? (string)$_GET['r'] : 'dashboard';

// Routes publiques
if ($route === 'login') {
    \Duelo\Controllers\AuthController::login();
    exit;
}

if ($route === 'logout') {
    // La déconnexion exige une requête POST avec jeton CSRF valide.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !\Duelo\Core\CSRF::validate()) {
        http_response_code(400);
        echo 'Requête invalide';
        exit;
    }
    \Duelo\Controllers\AuthController::logout();
    exit;
}

// Toutes les autres routes exigent une session administrateur
\Duelo\Core\Auth::require();

switch ($route) {
    case 'dashboard':
        \Duelo\Controllers\DashboardController::index();
        break;
    default:
        http_response_code(404);
        echo 'Page introuvable';
}
