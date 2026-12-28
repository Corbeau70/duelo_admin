<?php
/**
 * Vue : Comptabilité.
 * Variables : $circulation, $flow, $history, $rentability, $dateFrom, $dateTo.
 */
$c = $circulation;
$f = $flow;
$r = $rentability;

$statCard = function (string $label, string $value, string $iconName, string $tone = 'primary', string $hint = ''): void {
    ?>
    <div class="card stat-card">
        <div class="stat-icon tone-<?= e($tone) ?>"><?= icon($iconName) ?></div>
        <div class="stat-body">
            <span class="stat-label"><?= e($label) ?></span>
            <span class="stat-value"><?= e($value) ?></span>
            <?php if ($hint !== ''): ?><span class="stat-hint"><?= e($hint) ?></span><?php endif; ?>
        </div>
    </div>
    <?php
};

$typeInfo = [
    'purchase_credit'     => ['Achat de Coins', 'in'],
    'match_refund'        => ['Remboursement de partie', 'in'],
    'reservation_release' => ['Libération de réservation', 'in'],
    'match_entry'         => ['Engagement dans une partie', 'out'],
    'match_reward'        => ['Récompense de partie', 'out'],
    'reservation'         => ['Réservation (file d\'attente)', 'out'],
    'correction'          => ['Correction', 'adj'],
];

// Détail des mouvements par type (pour le tableau du flux).
$breakdown = [];
foreach ($f['entries'] as $t => $amt) { $breakdown[] = ['type' => $t, 'sens' => 'in', 'amount' => $amt]; }
foreach ($f['exits'] as $t => $amt)   { $breakdown[] = ['type' => $t, 'sens' => 'out', 'amount' => $amt]; }
if ($f['corrections'] != 0)          { $breakdown[] = ['type' => 'correction', 'sens' => 'adj', 'amount' => $f['corrections']]; }

// Indicateurs de rentabilité (réel vs théorique).
$natureLabels = ['reel' => 'Réel', 'theorique' => 'Théorique', 'na' => 'Non calculable'];
$rrows = [
    ['Dépôts confirmés', format_fcf($r['encaisse']), 'reel', 'Argent réellement encaissé.'],
    ['Frais de paiement', format_fcf($r['frais']), 'reel', 'Coûts de transaction supportés par la plateforme.'],
    ['Retraits complétés', format_fcf($r['retraits']), 'reel', 'Argent réellement payé aux joueurs.'],
    ['Net de trésorerie', format_fcf($r['net_cash']), 'reel', 'Dépôts − retraits − frais.'],
    ['Coins en circulation', format_coins($r['coins_circulation']), 'reel', 'Dette en Coins détenue par les joueurs (pas un bénéfice).'],
    ['Valeur équivalente au taux d\'achat', $r['valeur_achat'] !== null ? format_fcf($r['valeur_achat']) : '—', 'reel', 'Coins en circulation ÷ taux d\'achat ('.format_number($r['purchase_rate']).' Coins = 1 FCFA).'],
];
if ($r['theoretical_available']) {
    $rrows[] = ['Valeur de retrait théorique', format_fcf($r['valeur_retrait']), 'theorique', 'Montant dû si tous les Coins en circulation étaient retirés.'];
    $rrows[] = ['Gain de conversion théorique', format_fcf($r['gain_conversion']), 'theorique', 'Valeur d\'achat − valeur de retrait.'];
    $rrows[] = ['Marge théorique (tous les Coins retirés)', format_fcf($r['marge_theorique']), 'theorique', 'Net de trésorerie − valeur de retrait.'];
} else {
    $rrows[] = ['Valeur de retrait théorique', '—', 'na', 'Non calculable : taux de conversion aux retraits inconnu.'];
    $rrows[] = ['Gain de conversion théorique', '—', 'na', 'Non calculable : taux de retrait inconnu.'];
    $rrows[] = ['Marge théorique', '—', 'na', 'Non calculable : taux de retrait inconnu.'];
}
?>

<div class="page-header">
    <div>
        <h1>Comptabilité</h1>
        <p class="text-muted">Circulation des Coins et rentabilité théorique de la plateforme.</p>
    </div>
    <form class="period-filter" method="get" action="index.php">
        <input type="hidden" name="r" value="accounting">
        <span class="date-range" title="Période pour le flux et l'historique">
            <input type="date" name="date_from" class="input" value="<?= e($dateFrom) ?>" aria-label="Du">
            <span class="text-muted">→</span>
            <input type="date" name="date_to" class="input" value="<?= e($dateTo) ?>" aria-label="Au">
        </span>
        <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
    </form>
</div>

<?php if (!$r['theoretical_available']): ?>
<div class="alert alert-warning">
    <strong>Indicateurs théoriques non calculables.</strong>
    Le taux de conversion aux <strong>retraits</strong> n'est pas identifiable dans la base actuelle
    (table <code>withdrawals</code> vide). Les Coins non retirés ne sont <strong>pas</strong> un bénéfice acquis.
    Pour activer ces indicateurs, renseignez <code>coins_per_fcf_withdraw</code> dans
    <code>config/config.php</code> une fois le taux vérifié, ou fournissez l'historique des retraits.
</div>
<?php endif; ?>

<h2 class="section-title">Circulation des Coins — état actuel</h2>
<div class="grid-cards">
    <?php $statCard('Coins achetés (total)', format_coins($c['purchased_coins']), 'coins', 'primary', '≡ ' . format_fcf($c['purchased_fcf']) . ' encaissés'); ?>
    <?php $statCard('Coins en circulation', format_coins($c['in_circulation']), 'wallet', 'info', 'détenus par les joueurs'); ?>
    <?php $statCard('Dont réservés / engagés', format_coins($c['reserved']), 'activity', 'warning', 'soldes réservés'); ?>
    <?php $statCard('Coins distribués (récompenses)', format_coins($c['rewards_coins']), 'trending', 'success'); ?>
    <?php $statCard('Coins retirés / convertis', format_coins($c['withdrawn_coins']), 'card', 'success', format_fcf($c['withdrawn_fcf'])); ?>
</div>

<h2 class="section-title">Flux des Coins — du <?= e(date('d/m/Y', strtotime($dateFrom))) ?> au <?= e(date('d/m/Y', strtotime($dateTo))) ?></h2>
<div class="grid-cards">
    <?php $statCard('Entrées (Coins)', format_coins($f['total_in']), 'trending', 'success', 'achats + remboursements + libérations'); ?>
    <?php $statCard('Sorties (Coins)', format_coins($f['total_out']), 'trending', 'danger', 'engagements + récompenses + réservations'); ?>
    <?php $statCard('Corrections', format_coins($f['corrections']), 'activity', 'primary'); ?>
</div>

<div class="card">
    <div class="card-header"><h3>Détail des mouvements par type</h3></div>
    <div class="card-body table-wrap">
        <table class="table">
            <thead><tr><th>Type de mouvement</th><th>Sens</th><th class="num">Montant (Coins)</th></tr></thead>
            <tbody>
            <?php if (empty($breakdown)): ?>
                <tr><td colspan="3" class="text-muted">Aucun mouvement sur cette période.</td></tr>
            <?php else: ?>
                <?php foreach ($breakdown as $b): ?>
                    <tr>
                        <td><?= e($typeInfo[$b['type']][0] ?? $b['type']) ?></td>
                        <td>
                            <?php if ($b['sens'] === 'in'): ?><span class="badge badge-active">Entrée</span>
                            <?php elseif ($b['sens'] === 'out'): ?><span class="badge badge-deleted">Sortie</span>
                            <?php else: ?><span class="badge badge-inactive">Ajustement</span><?php endif; ?>
                        </td>
                        <td class="num <?= $b['sens'] === 'in' ? 'amount-in' : ($b['sens'] === 'out' ? 'amount-out' : '') ?>"><?= e(format_coins($b['amount'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<h2 class="section-title">Rentabilité — réel vs théorique</h2>
<div class="card">
    <div class="card-body table-wrap">
        <table class="table">
            <thead><tr><th>Indicateur</th><th class="num">Montant</th><th>Nature</th><th>Note</th></tr></thead>
            <tbody>
            <?php foreach ($rrows as $rr): ?>
                <tr>
                    <td><?= e($rr[0]) ?></td>
                    <td class="num"><?= e($rr[1]) ?></td>
                    <td><span class="nature nature-<?= e($rr[2]) ?>"><?= e($natureLabels[$rr[2]]) ?></span></td>
                    <td class="text-muted small"><?= e($rr[3]) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<h2 class="section-title">Historique des mouvements de Coins</h2>
<div class="card">
    <div class="card-body table-wrap">
        <table class="table">
            <thead><tr><th>Date</th><th>Joueur</th><th>Type</th><th>Sens</th><th class="num">Montant (Coins)</th><th>Référence</th></tr></thead>
            <tbody>
            <?php if (empty($history)): ?>
                <tr><td colspan="6" class="text-muted">Aucun mouvement sur cette période.</td></tr>
            <?php else: ?>
                <?php foreach ($history as $h): ?>
                    <?php $info = $typeInfo[$h['type']] ?? [$h['type'], 'adj']; ?>
                    <?php $sign = $info[1] === 'in' ? '+' : ($info[1] === 'out' ? '−' : ''); ?>
                    <tr>
                        <td><?= e(format_date($h['created_at'])) ?></td>
                        <td>
                            <?php if ($h['user_id']): ?>
                                <a href="<?= e(url('player', ['id' => $h['user_id']])) ?>"><?= e($h['username']) ?></a>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td><?= e($info[0]) ?></td>
                        <td>
                            <?php if ($info[1] === 'in'): ?><span class="badge badge-active">Entrée</span>
                            <?php elseif ($info[1] === 'out'): ?><span class="badge badge-deleted">Sortie</span>
                            <?php else: ?><span class="badge badge-inactive">Ajustement</span><?php endif; ?>
                        </td>
                        <td class="num <?= $info[1] === 'in' ? 'amount-in' : ($info[1] === 'out' ? 'amount-out' : '') ?>"><?= e($sign . format_coins($h['amount'])) ?></td>
                        <td><code><?= e($h['reference']) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
