<?php

declare(strict_types=1);

namespace Duelo\Controllers;

use Duelo\Core\View;

/**
 * Transactions : consultation en lecture des dépôts (payments) et
 * des retraits (withdrawals), avec statuts, références et filtres.
 */
final class TransactionsController
{
    public static function deposits(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));
        $allowed = ['', 'pending', 'confirmed', 'failed', 'cancelled', 'refunded'];
        if (!in_array($status, $allowed, true)) {
            $status = '';
        }

        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'p.status = :status';
            $params['status'] = $status;
        }
        if ($q !== '') {
            $where[] = '(u.username LIKE :q_user OR p.provider_reference LIKE :q_ref)';
            $params['q_user'] = '%' . $q . '%';
            $params['q_ref']  = '%' . $q . '%';
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $rows = db_all(
            "SELECT p.id, p.amount_xaf, p.coins_amount, p.fee_xaf, p.status, p.provider, p.method,
                    p.provider_reference, p.provider_payment_id, p.created_at, p.confirmed_at,
                    u.id AS user_id, u.username
             FROM payments p
             LEFT JOIN users u ON u.id = p.user_id
             $whereSql
             ORDER BY p.created_at DESC LIMIT 100",
            $params
        );

        View::render('transactions/index', [
            'title'         => 'Dépôts',
            'type'          => 'deposits',
            'rows'          => $rows,
            'q'             => $q,
            'status'        => $status,
            'statusOptions' => [
                '' => 'Tous les statuts', 'pending' => 'En attente', 'confirmed' => 'Confirmés',
                'failed' => 'Échoués', 'cancelled' => 'Annulés', 'refunded' => 'Remboursés',
            ],
        ]);
    }

    public static function withdrawals(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));
        $allowed = ['', 'pending', 'processing', 'completed', 'failed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            $status = '';
        }

        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'w.status = :status';
            $params['status'] = $status;
        }
        if ($q !== '') {
            $where[] = '(u.username LIKE :q_user OR w.provider_payout_id LIKE :q_ref OR w.recipient_msisdn LIKE :q_msisdn)';
            $params['q_user']    = '%' . $q . '%';
            $params['q_ref']     = '%' . $q . '%';
            $params['q_msisdn']  = '%' . $q . '%';
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $rows = db_all(
            "SELECT w.id, w.amount_xaf, w.coins_amount, w.status, w.provider, w.method,
                    w.recipient_msisdn, w.provider_payout_id, w.created_at, w.completed_at,
                    u.id AS user_id, u.username
             FROM withdrawals w
             LEFT JOIN users u ON u.id = w.user_id
             $whereSql
             ORDER BY w.created_at DESC LIMIT 100",
            $params
        );

        View::render('transactions/index', [
            'title'         => 'Retraits',
            'type'          => 'withdrawals',
            'rows'          => $rows,
            'q'             => $q,
            'status'        => $status,
            'statusOptions' => [
                '' => 'Tous les statuts', 'pending' => 'En attente', 'processing' => 'En cours',
                'completed' => 'Complétés', 'failed' => 'Échoués', 'cancelled' => 'Annulés',
            ],
        ]);
    }
}
