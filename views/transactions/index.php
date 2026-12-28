<?php
/**
 * Vue : transactions (dépôts ou retraits).
 * Variables : $type, $rows, $q, $status, $statusOptions, $title.
 */
$isDeposits = $type === 'deposits';
$baseRoute = $isDeposits ? 'transactions' : 'withdrawals';
?>
<div class="page-header">
    <div>
        <h1>Transactions</h1>
        <p class="text-muted">
            Consultation des <?= $isDeposits ? 'dépôts (table <code>payments</code>)' : 'retraits (table <code>withdrawals</code>)' ?>.
        </p>
    </div>
</div>

<div class="tabs">
    <a class="tab<?= $isDeposits ? ' active' : '' ?>" href="<?= e(url('transactions')) ?>">Dépôts</a>
    <a class="tab<?= !$isDeposits ? ' active' : '' ?>" href="<?= e(url('withdrawals')) ?>">Retraits</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="get" action="index.php" class="filters-form">
            <input type="hidden" name="r" value="<?= e($baseRoute) ?>">
            <span class="field-inline">
                <input type="search" name="q" class="input" placeholder="Rechercher (joueur, référence…)" value="<?= e($q) ?>">
            </span>
            <span class="field-inline">
                <select name="status" class="input">
                    <?php foreach ($statusOptions as $val => $lab): ?>
                        <option value="<?= e($val) ?>"<?= $status === $val ? ' selected' : '' ?>><?= e($lab) ?></option>
                    <?php endforeach; ?>
                </select>
            </span>
            <span class="field-inline date-range" title="Filtre sur la date de création">
                <input type="date" name="date_from" class="input" value="<?= e($dateFrom ?? '') ?>" aria-label="Du">
                <span class="text-muted">→</span>
                <input type="date" name="date_to" class="input" value="<?= e($dateTo ?? '') ?>" aria-label="Au">
            </span>
            <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
            <?php if ($q !== '' || $status !== '' || !empty($dateFrom) || !empty($dateTo)): ?>
                <a class="btn btn-ghost btn-sm" href="<?= e(url($baseRoute)) ?>">Réinitialiser</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body table-wrap">
        <?php if ($isDeposits): ?>
        <table class="table">
            <thead>
                <tr><th>Référence</th><th>Joueur</th><th>Méthode</th><th class="num">FCFA</th><th class="num">Coins</th><th class="num">Frais</th><th>Statut</th><th>Créé le</th><th>Confirmé le</th></tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="9" class="text-muted">Aucun dépôt.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><code><?= e($r['provider_reference']) ?></code></td>
                        <td>
                            <?php if ($r['user_id']): ?>
                                <a href="<?= e(url('player', ['id' => $r['user_id']])) ?>"><?= e($r['username']) ?></a>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td><?= e($r['method']) ?> <span class="text-muted small">(<?= e($r['provider']) ?>)</span></td>
                        <td class="num"><?= e(format_fcf($r['amount_xaf'])) ?></td>
                        <td class="num"><?= e(format_coins($r['coins_amount'])) ?></td>
                        <td class="num"><?= e(format_fcf($r['fee_xaf'] ?? 0)) ?></td>
                        <td><span class="badge badge-status <?= e(status_badge_class($r['status'])) ?>"><?= e($r['status']) ?></span></td>
                        <td><?= e(format_date($r['created_at'])) ?></td>
                        <td><?= e(format_date($r['confirmed_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>Référence</th><th>Joueur</th><th>Destinataire</th><th>Méthode</th><th class="num">FCFA</th><th class="num">Coins</th><th>Statut</th><th>Créé le</th><th>Complété le</th></tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="9" class="text-muted">Aucun retrait.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><code><?= e($r['provider_payout_id'] ?: ('#' . $r['id'])) ?></code></td>
                        <td>
                            <?php if ($r['user_id']): ?>
                                <a href="<?= e(url('player', ['id' => $r['user_id']])) ?>"><?= e($r['username']) ?></a>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td><?= e($r['recipient_msisdn']) ?></td>
                        <td><?= e($r['method']) ?> <span class="text-muted small">(<?= e($r['provider']) ?>)</span></td>
                        <td class="num"><?= e(format_fcf($r['amount_xaf'])) ?></td>
                        <td class="num"><?= e(format_coins($r['coins_amount'])) ?></td>
                        <td><span class="badge badge-status <?= e(status_badge_class($r['status'])) ?>"><?= e($r['status']) ?></span></td>
                        <td><?= e(format_date($r['created_at'])) ?></td>
                        <td><?= e(format_date($r['completed_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <div class="card-footer text-muted small">Affichage des 100 transactions les plus récentes (filtres appliqués).</div>
</div>
