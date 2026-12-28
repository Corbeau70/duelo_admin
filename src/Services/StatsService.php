<?php

declare(strict_types=1);

namespace Duelo\Services;

/**
 * Agrégats statistiques pour le tableau de bord.
 * Toutes les requêtes sont préparées (PDO) sur la base Duelo.
 */
final class StatsService
{
    /** État actuel des comptes joueurs. */
    public function playerOverview(): array
    {
        $row = db_one(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'active'), 0)    AS active,
                    COALESCE(SUM(status = 'suspended'), 0) AS suspended,
                    COALESCE(SUM(status = 'deleted'), 0)   AS deleted,
                    COALESCE(SUM(email_verified_at IS NOT NULL), 0) AS verified
             FROM users"
        );

        $minutes     = (int) config('online_last_seen_minutes', 5);
        $onlineSince = (new \DateTime('now'))->modify("-{$minutes} minutes")->format('Y-m-d H:i:s');
        $online      = db_one(
            "SELECT COUNT(*) AS c FROM users WHERE status = 'active' AND last_seen_at >= :since",
            ['since' => $onlineSince]
        );

        return [
            'total'     => (int)($row['total'] ?? 0),
            'active'    => (int)($row['active'] ?? 0),
            'suspended' => (int)($row['suspended'] ?? 0),
            'deleted'   => (int)($row['deleted'] ?? 0),
            'verified'  => (int)($row['verified'] ?? 0),
            'online'    => (int)($online['c'] ?? 0),
            'new_today' => $this->countNewUsers('today'),
            'new_week'  => $this->countNewUsers('week'),
            'new_month' => $this->countNewUsers('month'),
        ];
    }

    private function countNewUsers(string $since): int
    {
        [$from, $to] = $this->namedRange($since);
        $row = db_one(
            'SELECT COUNT(*) AS c FROM users WHERE created_at BETWEEN :from AND :to',
            ['from' => $from, 'to' => $to]
        );
        return (int)($row['c'] ?? 0);
    }

    /** Bornes [from, to] pour today | week | month (fuseau applicatif). */
    private function namedRange(string $since): array
    {
        $now  = new \DateTime('now');
        $from = clone $now;
        if ($since === 'today') {
            $from->setTime(0, 0, 0);
        } elseif ($since === 'week') {
            $from->modify('monday this week')->setTime(0, 0, 0);
        } else {
            $from->modify('first day of this month')->setTime(0, 0, 0);
        }
        return [$from->format('Y-m-d H:i:s'), $now->format('Y-m-d H:i:s')];
    }

    /** État actuel des parties. */
    public function matchOverview(): array
    {
        $row = db_one(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'finished'), 0) AS finished,
                    COALESCE(SUM(status IN ('waiting','starting','playing')), 0) AS in_progress,
                    COALESCE(SUM(status = 'cancelled'), 0) AS cancelled
             FROM matches"
        );

        $results = db_one(
            "SELECT COALESCE(SUM(result = 'win'), 0)  AS wins,
                    COALESCE(SUM(result = 'loss'), 0) AS losses,
                    COALESCE(SUM(result = 'draw'), 0) AS draws
             FROM match_players"
        );

        return [
            'total'       => (int)($row['total'] ?? 0),
            'finished'    => (int)($row['finished'] ?? 0),
            'in_progress' => (int)($row['in_progress'] ?? 0),
            'cancelled'   => (int)($row['cancelled'] ?? 0),
            'wins'        => (int)($results['wins'] ?? 0),
            'losses'      => (int)($results['losses'] ?? 0),
            'draws'       => (int)($results['draws'] ?? 0),
        ];
    }

    /** État actuel de la comptabilité (statuts + frais + circulation). */
    public function economyOverview(): array
    {
        $pay = db_one(
            "SELECT COALESCE(SUM(status = 'pending'), 0) AS pending,
                    COALESCE(SUM(status = 'failed'), 0)  AS failed,
                    COALESCE(SUM(fee_xaf), 0)            AS fees
             FROM payments"
        );
        $wd = db_one(
            "SELECT COALESCE(SUM(status IN ('pending','processing')), 0) AS pending,
                    COALESCE(SUM(status = 'failed'), 0)                AS failed
             FROM withdrawals"
        );
        $circulation = db_one('SELECT COALESCE(SUM(balance_available + balance_reserved), 0) AS c FROM wallets');

        return [
            'pending'     => (int)($pay['pending'] ?? 0) + (int)($wd['pending'] ?? 0),
            'failed'      => (int)($pay['failed'] ?? 0) + (int)($wd['failed'] ?? 0),
            'fees'        => (float)($pay['fees'] ?? 0),
            'circulation' => (int)($circulation['c'] ?? 0),
        ];
    }

    /** Nouveaux inscrits sur la période. */
    public function newUsers(string $from, string $to): int
    {
        $row = db_one(
            'SELECT COUNT(*) AS c FROM users WHERE created_at BETWEEN :from AND :to',
            ['from' => $from, 'to' => $to]
        );
        return (int)($row['c'] ?? 0);
    }

    /** Parties créées / terminées sur la période. */
    public function matchesInPeriod(string $from, string $to): array
    {
        $created  = db_one('SELECT COUNT(*) AS c FROM matches WHERE created_at BETWEEN :from AND :to', ['from' => $from, 'to' => $to]);
        $finished = db_one(
            "SELECT COUNT(*) AS c FROM matches WHERE status = 'finished' AND finished_at BETWEEN :from AND :to",
            ['from' => $from, 'to' => $to]
        );
        return [
            'created'  => (int)($created['c'] ?? 0),
            'finished' => (int)($finished['c'] ?? 0),
        ];
    }

    /** Dépôts confirmés sur la période (FCFA + Coins). */
    public function depositsInPeriod(string $from, string $to): array
    {
        $row = db_one(
            "SELECT COUNT(*) AS c,
                    COALESCE(SUM(amount_xaf), 0)  AS xaf,
                    COALESCE(SUM(coins_amount), 0) AS coins
             FROM payments
             WHERE status = 'confirmed'
               AND COALESCE(confirmed_at, created_at) BETWEEN :from AND :to",
            ['from' => $from, 'to' => $to]
        );
        return [
            'count' => (int)($row['c'] ?? 0),
            'xaf'   => (float)($row['xaf'] ?? 0),
            'coins' => (int)($row['coins'] ?? 0),
        ];
    }

    /** Retraits complétés sur la période (FCFA + Coins). */
    public function withdrawalsInPeriod(string $from, string $to): array
    {
        $row = db_one(
            "SELECT COUNT(*) AS c,
                    COALESCE(SUM(amount_xaf), 0)  AS xaf,
                    COALESCE(SUM(coins_amount), 0) AS coins
             FROM withdrawals
             WHERE status = 'completed'
               AND COALESCE(completed_at, updated_at, created_at) BETWEEN :from AND :to",
            ['from' => $from, 'to' => $to]
        );
        return [
            'count' => (int)($row['c'] ?? 0),
            'xaf'   => (float)($row['xaf'] ?? 0),
            'coins' => (int)($row['coins'] ?? 0),
        ];
    }

    /** Circulation des Coins sur la période (mouvements du portefeuille). */
    public function coinsFlow(string $from, string $to): array
    {
        $row = db_one(
            "SELECT
                COALESCE(SUM(CASE WHEN type = 'purchase_credit' THEN amount END), 0) AS purchased,
                COALESCE(SUM(CASE WHEN type = 'match_reward'  THEN amount END), 0) AS rewards,
                COALESCE(SUM(CASE WHEN type = 'match_entry'   THEN amount END), 0) AS entries,
                COALESCE(SUM(CASE WHEN type = 'match_refund'  THEN amount END), 0) AS refunds
             FROM wallet_transactions
             WHERE created_at BETWEEN :from AND :to",
            ['from' => $from, 'to' => $to]
        );
        return [
            'purchased' => (int)($row['purchased'] ?? 0),
            'rewards'   => (int)($row['rewards'] ?? 0),
            'entries'   => (int)($row['entries'] ?? 0),
            'refunds'   => (int)($row['refunds'] ?? 0),
        ];
    }

    /** Dépôts confirmés par jour, prêts pour un graphique (labels + data). */
    public function depositsChart(string $from, string $to): array
    {
        $rows = db_all(
            "SELECT DATE(COALESCE(confirmed_at, created_at)) AS day, SUM(amount_xaf) AS total
             FROM payments
             WHERE status = 'confirmed'
               AND COALESCE(confirmed_at, created_at) BETWEEN :from AND :to
             GROUP BY DATE(COALESCE(confirmed_at, created_at))
             ORDER BY day",
            ['from' => $from, 'to' => $to]
        );
        return [
            'labels' => array_map(fn($r) => $r['day'], $rows),
            'data'   => array_map(fn($r) => (float)$r['total'], $rows),
        ];
    }

    /** Parties par jeu sur la période (lignes pour tableau + graphique). */
    public function topGames(string $from, string $to): array
    {
        return db_all(
            "SELECT g.id, g.name, COUNT(m.id) AS matches
             FROM matches m
             JOIN games g ON g.id = m.game_id
             WHERE m.created_at BETWEEN :from AND :to
             GROUP BY g.id, g.name
             ORDER BY matches DESC
             LIMIT 8",
            ['from' => $from, 'to' => $to]
        );
    }

    /** Files d'attente les plus utilisées sur la période. */
    public function topQueues(string $from, string $to): array
    {
        return db_all(
            "SELECT q.id, q.name, g.name AS game, COUNT(m.id) AS matches
             FROM matches m
             JOIN queues q ON q.id = m.queue_id
             JOIN games g ON g.id = q.game_id
             WHERE m.created_at BETWEEN :from AND :to
             GROUP BY q.id, q.name, g.name
             ORDER BY matches DESC
             LIMIT 8",
            ['from' => $from, 'to' => $to]
        );
    }
}
