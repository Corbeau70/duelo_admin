<?php

declare(strict_types=1);

namespace Duelo\Models;

/**
 * Accès aux données des jeux (table `games`).
 */
final class Game
{
    /** Tous les jeux avec leur nombre de parties jouées (les plus joués d'abord). */
    public static function allWithStats(): array
    {
        return db_all(
            "SELECT g.*, COUNT(m.id) AS matches_count
             FROM games g
             LEFT JOIN matches m ON m.game_id = g.id
             GROUP BY g.id
             ORDER BY matches_count DESC, g.name ASC"
        );
    }

    /** Un jeu par identifiant, avec son nombre de parties. */
    public static function find(int $id): ?array
    {
        return db_one(
            "SELECT g.*, COUNT(m.id) AS matches_count
             FROM games g
             LEFT JOIN matches m ON m.game_id = g.id
             WHERE g.id = :id
             GROUP BY g.id",
            ['id' => $id]
        );
    }

    /** Bascule le statut active/inactive. Retourne le nouveau statut, ou null si introuvable. */
    public static function toggleStatus(int $id): ?string
    {
        $game = db_one('SELECT status FROM games WHERE id = :id', ['id' => $id]);
        if (!$game) {
            return null;
        }
        $new = $game['status'] === 'active' ? 'inactive' : 'active';
        db_exec('UPDATE games SET status = :s WHERE id = :id', ['s' => $new, 'id' => $id]);
        return $new;
    }
}
