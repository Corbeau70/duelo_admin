<?php

declare(strict_types=1);

namespace Duelo\Services;

/**
 * Comptabilité : circulation des Coins et suivi de la rentabilité.
 *
 * Principe : distinguer strictement
 *   - les montants réellement encaissés / payés (FCFA) ;
 *   - les Coins actuellement en circulation (une DETTE, pas un bénéfice) ;
 *   - les indicateurs théoriques, qui nécessitent le taux de conversion
 *     aux retraits — non identifiable dans la base actuelle.
 * Aucune formule n'est inventée : si une information manque, l'indicateur
 * est signalé comme « non calculable ».
 */
final class AccountingService
{
    /** Circulation des Coins — état actuel (instantané, toutes périodes). */
    public function circulation(): array
    {
        $purchased = db_one(
            "SELECT COALESCE(SUM(coins_amount), 0) AS coins, COALESCE(SUM(amount_xaf), 0) AS fcf
             FROM payments WHERE status = 'confirmed'"
        );
        $wallets = db_one(
            "SELECT COALESCE(SUM(balance_available), 0) AS available,
                    COALESCE(SUM(balance_reserved), 0) AS reserved
             FROM wallets"
        );
        $rewards = db_one(
            "SELECT COALESCE(SUM(amount), 0) AS c FROM wallet_transactions WHERE type = 'match_reward'"
        );
        $withdrawn = db_one(
            "SELECT COALESCE(SUM(coins_amount), 0) AS coins, COALESCE(SUM(amount_xaf), 0) AS fcf
             FROM withdrawals WHERE status = 'completed'"
        );

        $available = (int)($wallets['available'] ?? 0);
        $reserved  = (int)($wallets['reserved'] ?? 0);

        return [
            'purchased_coins' => (int)($purchased['coins'] ?? 0),
            'purchased_fcf'   => (float)($purchased['fcf'] ?? 0),
            'in_circulation'  => $available + $reserved,
            'available'       => $available,
            'reserved'        => $reserved,
            'rewards_coins'   => (int)($rewards['c'] ?? 0),
            'withdrawn_coins' => (int)($withdrawn['coins'] ?? 0),
            'withdrawn_fcf'   => (float)($withdrawn['fcf'] ?? 0),
        ];
    }

    /** Flux des Coins sur une période, regroupés par type de mouvement. */
    public function flow(string $from, string $to): array
    {
        $rows = db_all(
            "SELECT type, COALESCE(SUM(amount), 0) AS total
             FROM wallet_transactions
             WHERE created_at BETWEEN :from AND :to
             GROUP BY type",
            ['from' => $from, 'to' => $to]
        );

        $entries = ['purchase_credit' => 0, 'match_refund' => 0, 'reservation_release' => 0];
        $exits   = ['match_entry' => 0, 'match_reward' => 0, 'reservation' => 0];
        $corrections = 0;
        $totalIn = 0;
        $totalOut = 0;

        foreach ($rows as $r) {
            $type = $r['type'];
            $amount = (int)$r['total'];
            if (array_key_exists($type, $entries)) {
                $entries[$type] += $amount;
                $totalIn += $amount;
            } elseif (array_key_exists($type, $exits)) {
                $exits[$type] += $amount;
                $totalOut += $amount;
            } elseif ($type === 'correction') {
                $corrections += $amount;
            }
        }

        return [
            'entries' => $entries, 'exits' => $exits, 'corrections' => $corrections,
            'total_in' => $totalIn, 'total_out' => $totalOut,
        ];
    }

    /** Historique récent des mouvements de Coins sur une période. */
    public function history(string $from, string $to, int $limit = 50): array
    {
        $limit = max(1, min(200, (int)$limit));
        return db_all(
            "SELECT wt.id, wt.type, wt.amount, wt.status, wt.reference, wt.created_at,
                    u.id AS user_id, u.username
             FROM wallet_transactions wt
             LEFT JOIN wallets w ON w.id = wt.wallet_id
             LEFT JOIN users u ON u.id = w.user_id
             WHERE wt.created_at BETWEEN :from AND :to
             ORDER BY wt.created_at DESC LIMIT $limit",
            ['from' => $from, 'to' => $to]
        );
    }

    /**
     * Rentabilité : distingue le réel (encaissé) du théorique.
     * Les indicateurs théoriques ne sont calculés que si le taux de
     * conversion aux retraits est connu (config coins_per_fcf_withdraw).
     */
    public function rentability(): array
    {
        $dep = db_one(
            "SELECT COALESCE(SUM(amount_xaf), 0) AS fcf, COALESCE(SUM(fee_xaf), 0) AS fees
             FROM payments WHERE status = 'confirmed'"
        );
        $wd = db_one(
            "SELECT COALESCE(SUM(amount_xaf), 0) AS fcf, COALESCE(SUM(coins_amount), 0) AS coins
             FROM withdrawals WHERE status = 'completed'"
        );
        $circ = db_one("SELECT COALESCE(SUM(balance_available + balance_reserved), 0) AS c FROM wallets");

        $encaisse = (float)($dep['fcf'] ?? 0);
        $frais    = (float)($dep['fees'] ?? 0);
        $retraits = (float)($wd['fcf'] ?? 0);
        $coinsCirc = (int)($circ['c'] ?? 0);

        $purchaseRate = (float)config('coins_per_fcf', 17);   // Coins pour 1 FCFA (achat)
        $withdrawRate = config('coins_per_fcf_withdraw');      // Coins pour 1 FCFA (retrait)
        $withdrawRate = ($withdrawRate !== null && (float)$withdrawRate > 0) ? (float)$withdrawRate : null;

        $netCash = $encaisse - $retraits - $frais;             // trésorerie réelle
        $valeurAchat = $purchaseRate > 0 ? $coinsCirc / $purchaseRate : null;

        $theoretical = $withdrawRate !== null;
        $valeurRetrait  = $theoretical ? $coinsCirc / $withdrawRate : null;
        $gainConversion = $theoretical && $purchaseRate > 0
            ? ($coinsCirc / $purchaseRate) - $valeurRetrait : null;
        $margeTheorique = $theoretical ? ($netCash - $valeurRetrait) : null;

        return [
            'encaisse' => $encaisse, 'frais' => $frais, 'retraits' => $retraits,
            'net_cash' => $netCash, 'coins_circulation' => $coinsCirc,
            'valeur_achat' => $valeurAchat,
            'purchase_rate' => $purchaseRate, 'withdraw_rate' => $withdrawRate,
            'theoretical_available' => $theoretical,
            'valeur_retrait' => $valeurRetrait,
            'gain_conversion' => $gainConversion,
            'marge_theorique' => $margeTheorique,
        ];
    }
}
