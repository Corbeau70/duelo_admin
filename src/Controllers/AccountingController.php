<?php

declare(strict_types=1);

namespace Duelo\Controllers;

use Duelo\Core\View;
use Duelo\Services\AccountingService;

/**
 * Comptabilité : circulation des Coins et rentabilité théorique.
 */
final class AccountingController
{
    public static function index(): void
    {
        // Période (pour le flux et l'historique) : 30 derniers jours par défaut.
        $dateFrom = self::cleanDate(trim((string)($_GET['date_from'] ?? '')));
        $dateTo   = self::cleanDate(trim((string)($_GET['date_to'] ?? '')));
        if ($dateFrom === '') {
            $dateFrom = date('Y-m-d', strtotime('-30 days'));
        }
        if ($dateTo === '') {
            $dateTo = date('Y-m-d');
        }

        $from = $dateFrom . ' 00:00:00';
        $to   = $dateTo . ' 23:59:59';

        $svc = new AccountingService();

        View::render('accounting/index', [
            'title'       => 'Comptabilité',
            'circulation' => $svc->circulation(),
            'flow'        => $svc->flow($from, $to),
            'history'     => $svc->history($from, $to),
            'rentability' => $svc->rentability(),
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
        ]);
    }

    private static function cleanDate(string $v): string
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : '';
    }
}
