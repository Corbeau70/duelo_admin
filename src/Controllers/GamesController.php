<?php

declare(strict_types=1);

namespace Duelo\Controllers;

use Duelo\Core\ActivityLog;
use Duelo\Core\CSRF;
use Duelo\Core\View;
use Duelo\Models\Game;

/**
 * Gestion des jeux : liste, détail, activation / désactivation (games.status).
 */
final class GamesController
{
    public static function index(): void
    {
        View::render('games/index', [
            'title' => 'Jeux',
            'games' => Game::allWithStats(),
        ]);
    }

    public static function view(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $game = Game::find($id);
        if (!$game) {
            http_response_code(404);
            echo 'Jeu introuvable';
            return;
        }
        View::render('games/view', [
            'title' => $game['name'],
            'game'  => $game,
        ]);
    }

    public static function toggle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validate()) {
            http_response_code(400);
            echo 'Requête invalide';
            return;
        }
        $id = (int)($_POST['id'] ?? 0);
        try {
            $new = Game::toggleStatus($id);
            if ($new === null) {
                flash_set('error', 'Jeu introuvable.');
            } else {
                flash_set('success', 'Jeu ' . ($new === 'active' ? 'activé' : 'désactivé') . '.');
                ActivityLog::record('game_status_change', 'game', (string)$id, 'Nouveau statut : ' . $new);
            }
        } catch (\PDOException $ex) {
            flash_set('error', 'Erreur base de données : ' . $ex->getMessage());
        }
        redirect(url('games'));
    }
}
