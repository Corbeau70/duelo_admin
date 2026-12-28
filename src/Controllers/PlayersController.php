<?php

declare(strict_types=1);

namespace Duelo\Controllers;

use Duelo\Core\ActivityLog;
use Duelo\Core\CSRF;
use Duelo\Core\View;
use Duelo\Models\Player;

/**
 * Gestion des joueurs : liste (recherche + filtres), profil,
 * suspension / réactivation de compte.
 */
final class PlayersController
{
    public static function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));
        if (!in_array($status, ['', 'active', 'suspended', 'deleted'], true)) {
            $status = '';
        }

        View::render('players/index', [
            'title'   => 'Joueurs',
            'players' => Player::search($q, $status),
            'q'       => $q,
            'status'  => $status,
        ]);
    }

    public static function view(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $player = Player::find($id);
        if (!$player) {
            http_response_code(404);
            echo 'Joueur introuvable';
            return;
        }

        $deposits = db_all(
            'SELECT id, amount_xaf, coins_amount, status, provider, method, created_at, confirmed_at
             FROM payments WHERE user_id = :id ORDER BY created_at DESC LIMIT 10',
            ['id' => $id]
        );
        $withdrawals = db_all(
            'SELECT id, amount_xaf, coins_amount, status, provider, method, created_at, completed_at
             FROM withdrawals WHERE user_id = :id ORDER BY created_at DESC LIMIT 10',
            ['id' => $id]
        );
        $matches = db_all(
            "SELECT m.id, m.status, m.created_at, m.finished_at, g.name AS game,
                    mp.result AS player_result, mp.entry_amount, mp.reward_amount
             FROM match_players mp
             JOIN matches m ON m.id = mp.match_id
             JOIN games g ON g.id = m.game_id
             WHERE mp.user_id = :id
             ORDER BY m.created_at DESC LIMIT 10",
            ['id' => $id]
        );

        View::render('players/view', [
            'title'       => $player['username'],
            'player'      => $player,
            'deposits'    => $deposits,
            'withdrawals' => $withdrawals,
            'matches'     => $matches,
        ]);
    }

    public static function toggle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validate()) {
            http_response_code(400);
            echo 'Requête invalide';
            return;
        }
        $id   = (int)($_POST['id'] ?? 0);
        $next = (string)($_POST['next'] ?? 'players');

        try {
            $status = Player::getStatus($id);
            if ($status === null) {
                flash_set('error', 'Joueur introuvable.');
            } elseif ($status === 'deleted') {
                flash_set('error', 'Un compte supprimé ne peut pas être modifié.');
            } else {
                $new = $status === 'active' ? 'suspended' : 'active';
                Player::setStatus($id, $new);
                flash_set('success', 'Compte ' . ($new === 'suspended' ? 'suspendu' : 'réactivé') . '.');
                ActivityLog::record('user_status_change', 'user', (string)$id, 'Nouveau statut : ' . $new);
            }
        } catch (\PDOException $ex) {
            flash_set('error', 'Erreur base de données : ' . $ex->getMessage());
        }

        if ($next === 'player') {
            redirect(url('player', ['id' => $id]));
        }
        redirect(url('players'));
    }
}
