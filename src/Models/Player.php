<?php

declare(strict_types=1);

namespace Duelo\Models;

/**
 * Accès aux données des joueurs (table `users`).
 * Les statistiques (parties, V/D/N) sont calculées depuis `match_players`
 * pour refléter les parties réellement jouées.
 */
final class Player
{
    private const STATS_JOIN = "LEFT JOIN (
            SELECT user_id, COUNT(*) AS games_played,
                   COALESCE(SUM(result = 'win'), 0)  AS victories,
                   COALESCE(SUM(result = 'loss'), 0) AS defeats,
                   COALESCE(SUM(result = 'draw'), 0) AS draws
            FROM match_players GROUP BY user_id
        ) mp ON mp.user_id = u.id";

    /** Recherche de joueurs (pseudo/email + filtre de statut). */
    public static function search(string $q, string $status): array
    {
        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'u.status = :status';
            $params['status'] = $status;
        }
        if ($q !== '') {
            // Placeholders distincts : les requêtes préparées natives
            // n'autorisent pas la réutilisation d'un même nom.
            $where[] = '(u.username LIKE :q_user OR u.email LIKE :q_email)';
            $params['q_user']  = '%' . $q . '%';
            $params['q_email'] = '%' . $q . '%';
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        return db_all(
            "SELECT u.id, u.username, u.email, u.status, u.created_at, u.last_seen_at, u.email_verified_at,
                    w.balance_available, w.balance_reserved,
                    COALESCE(mp.games_played, 0) AS games_played,
                    COALESCE(mp.victories, 0) AS victories,
                    COALESCE(mp.defeats, 0) AS defeats,
                    COALESCE(mp.draws, 0) AS draws
             FROM users u
             LEFT JOIN wallets w ON w.user_id = u.id
             " . self::STATS_JOIN . "
             $whereSql
             ORDER BY u.created_at DESC",
            $params
        );
    }

    /** Profil complet d'un joueur (compte + portefeuille + statistiques). */
    public static function find(int $id): ?array
    {
        return db_one(
            "SELECT u.id, u.username, u.email, u.status, u.avatar, u.created_at, u.updated_at,
                    u.last_seen_at, u.email_verified_at,
                    w.balance_available, w.balance_reserved,
                    COALESCE(mp.games_played, 0) AS games_played,
                    COALESCE(mp.victories, 0) AS victories,
                    COALESCE(mp.defeats, 0) AS defeats,
                    COALESCE(mp.draws, 0) AS draws
             FROM users u
             LEFT JOIN wallets w ON w.user_id = u.id
             " . self::STATS_JOIN . "
             WHERE u.id = :id",
            ['id' => $id]
        );
    }

    public static function getStatus(int $id): ?string
    {
        $row = db_one('SELECT status FROM users WHERE id = :id', ['id' => $id]);
        return $row ? $row['status'] : null;
    }

    public static function setStatus(int $id, string $status): void
    {
        db_exec('UPDATE users SET status = :s, updated_at = NOW() WHERE id = :id', ['s' => $status, 'id' => $id]);
    }
}
