<?php

declare(strict_types=1);

namespace Duelo\Controllers;

use Duelo\Core\View;
use Duelo\Services\StatsService;

/**
 * Tableau de bord général.
 */
final class DashboardController
{
    public static function index(): void
    {
        $period  = (string)($_GET['period'] ?? '30d');
        $allowed = ['today', '7d', '30d', 'month', 'custom'];
        if (!in_array($period, $allowed, true)) {
            $period = '30d';
        }

        $customFrom = isset($_GET['date_from']) ? (string)$_GET['date_from'] : null;
        $customTo   = isset($_GET['date_to'])   ? (string)$_GET['date_to']   : null;

        [$from, $to] = period_range($period, $customFrom, $customTo);

        $stats    = new StatsService();
        $topGames = $stats->topGames($from, $to);

        View::render('dashboard', [
            'title'         => 'Tableau de bord',
            'period'        => $period,
            'periodLabel'   => period_label($period),
            'dateFrom'      => $customFrom,
            'dateTo'        => $customTo,
            'players'       => $stats->playerOverview(),
            'matchOverview' => $stats->matchOverview(),
            'economy'       => $stats->economyOverview(),
            'newUsers'      => $stats->newUsers($from, $to),
            'matchesPeriod' => $stats->matchesInPeriod($from, $to),
            'deposits'      => $stats->depositsInPeriod($from, $to),
            'withdrawals'   => $stats->withdrawalsInPeriod($from, $to),
            'coinsFlow'     => $stats->coinsFlow($from, $to),
            'depositsChart' => $stats->depositsChart($from, $to),
            'topGames'      => $topGames,
            'topGamesChart' => [
                'labels' => array_map(fn($g) => $g['name'], $topGames),
                'data'   => array_map(fn($g) => (int)$g['matches'], $topGames),
            ],
            'topQueues'     => $stats->topQueues($from, $to),
        ]);
    }
}
