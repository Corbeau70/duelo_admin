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
    case 'games':
        \Duelo\Controllers\GamesController::index();
        break;
    case 'game':
        \Duelo\Controllers\GamesController::view();
        break;
    case 'game-toggle':
        \Duelo\Controllers\GamesController::toggle();
        break;
    case 'banners':
        \Duelo\Controllers\BannersController::index();
        break;
    case 'banner-new':
        \Duelo\Controllers\BannersController::create();
        break;
    case 'banner-edit':
        \Duelo\Controllers\BannersController::edit();
        break;
    case 'banner-delete':
        \Duelo\Controllers\BannersController::delete();
        break;
    case 'banner-toggle':
        \Duelo\Controllers\BannersController::toggle();
        break;
    case 'players':
        \Duelo\Controllers\PlayersController::index();
        break;
    case 'player':
        \Duelo\Controllers\PlayersController::view();
        break;
    case 'player-toggle':
        \Duelo\Controllers\PlayersController::toggle();
        break;
    case 'transactions':
        \Duelo\Controllers\TransactionsController::deposits();
        break;
    case 'withdrawals':
        \Duelo\Controllers\TransactionsController::withdrawals();
        break;
    case 'accounting':
        \Duelo\Controllers\AccountingController::index();
        break;
    default:
        http_response_code(404);
        echo 'Page introuvable';
}
