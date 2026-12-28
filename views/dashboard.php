<?php
/**
 * Vue du tableau de bord.
 * Variables : $players, $matchOverview, $economy, $newUsers, $matchesPeriod,
 * $deposits, $withdrawals, $coinsFlow, $depositsChart, $topGames, $topQueues,
 * $period, $periodLabel, $dateFrom, $dateTo.
 */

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

$resultsChart = [
    'labels' => ['Victoires', 'Défaites', 'Nuls'],
    'data'   => [(int)$matchOverview['wins'], (int)$matchOverview['losses'], (int)$matchOverview['draws']],
];
$coinsChart = [
    'labels' => ['Achetés', 'Récompensés', 'Engagés', 'Remboursés'],
    'data'   => [
        (int)$coinsFlow['purchased'], (int)$coinsFlow['rewards'],
        (int)$coinsFlow['entries'],   (int)$coinsFlow['refunds'],
    ],
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP;
?>

<div class="page-header">
    <div>
        <h1>Tableau de bord</h1>
        <p class="text-muted">Vue d'ensemble de l'activité de la plateforme Duelo.</p>
    </div>
    <form class="period-filter" method="get" action="index.php">
        <input type="hidden" name="r" value="dashboard">
        <select name="period" id="periodSelect" class="input" aria-label="Période">
            <?php
            $periodOptions = [
                'today' => "Aujourd'hui",
                '7d'    => '7 derniers jours',
                '30d'   => '30 derniers jours',
                'month' => 'Ce mois-ci',
                'custom'=> 'Période personnalisée',
            ];
            foreach ($periodOptions as $val => $lab):
            ?>
                <option value="<?= e($val) ?>"<?= $period === $val ? ' selected' : '' ?>><?= e($lab) ?></option>
            <?php endforeach; ?>
        </select>
        <span class="custom-dates" id="customDates"<?= $period === 'custom' ? '' : ' hidden' ?>>
            <input type="date" name="date_from" class="input" value="<?= e($dateFrom ?? '') ?>" aria-label="Du">
            <input type="date" name="date_to" class="input" value="<?= e($dateTo ?? '') ?>" aria-label="Au">
        </span>
        <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
    </form>
</div>

<h2 class="section-title">Joueurs</h2>
<div class="grid grid-4">
    <?php $statCard('Comptes au total', format_number($players['total']), 'users', 'primary'); ?>
    <?php $statCard('Comptes actifs', format_number($players['active']), 'check', 'success'); ?>
    <?php $statCard('Comptes suspendus', format_number($players['suspended']), 'alert', 'warning'); ?>
    <?php $statCard('Email vérifié', format_number($players['verified']), 'check', 'info'); ?>
    <?php $statCard('En ligne (récemment actifs)', format_number($players['online']), 'activity', 'success', 'd\'après last_seen_at'); ?>
    <?php $statCard('Nouveaux aujourd\'hui', format_number($players['new_today']), 'user', 'primary'); ?>
    <?php $statCard('Nouveaux cette semaine', format_number($players['new_week']), 'trending', 'info'); ?>
    <?php $statCard('Nouveaux ce mois-ci', format_number($players['new_month']), 'trending', 'primary'); ?>
</div>

<h2 class="section-title">Parties</h2>
<div class="grid grid-4">
    <?php $statCard('Parties au total', format_number($matchOverview['total']), 'gamepad', 'primary'); ?>
    <?php $statCard('En cours', format_number($matchOverview['in_progress']), 'activity', 'info'); ?>
    <?php $statCard('Terminées', format_number($matchOverview['finished']), 'check', 'success'); ?>
    <?php $statCard('Annulées', format_number($matchOverview['cancelled']), 'x', 'danger'); ?>
</div>

<h2 class="section-title">Économie</h2>
<div class="grid grid-4">
    <?php $statCard('Transactions en attente', format_number($economy['pending']), 'card', 'warning'); ?>
    <?php $statCard('Transactions échouées', format_number($economy['failed']), 'alert', 'danger'); ?>
    <?php $statCard('Frais de paiement', format_fcf($economy['fees']), 'card', 'primary'); ?>
    <?php $statCard('Coins en circulation', format_coins($economy['circulation']), 'coins', 'success', 'soldes des portefeuilles'); ?>
</div>

<h2 class="section-title">Activité — <?= e($periodLabel) ?></h2>
<div class="grid grid-4">
    <?php $statCard('Nouveaux inscrits', format_number($newUsers), 'users', 'primary'); ?>
    <?php $statCard('Parties créées', format_number($matchesPeriod['created']), 'gamepad', 'info'); ?>
    <?php $statCard('Parties terminées', format_number($matchesPeriod['finished']), 'check', 'success'); ?>
    <?php $statCard('Dépôts confirmés', format_fcf($deposits['xaf']), 'card', 'primary', format_number($deposits['count']) . ' opération(s)'); ?>
    <?php $statCard('Retraits complétés', format_fcf($withdrawals['xaf']), 'wallet', 'warning', format_number($withdrawals['count']) . ' opération(s)'); ?>
    <?php $statCard('Coins achetés', format_coins($deposits['coins']), 'coins', 'primary'); ?>
    <?php $statCard('Coins récompensés', format_coins($coinsFlow['rewards']), 'coins', 'success'); ?>
    <?php $statCard('Coins engagés', format_coins($coinsFlow['entries']), 'coins', 'warning'); ?>
</div>

<h2 class="section-title">Graphiques</h2>
<div class="grid grid-1">
    <div class="card">
        <div class="card-header"><h3>Dépôts confirmés par jour (FCFA)</h3></div>
        <div class="card-body"><div class="chart-box"><canvas id="chartDeposits"></canvas></div></div>
    </div>
</div>
<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3>Résultats des parties</h3></div>
        <div class="card-body"><div class="chart-box"><canvas id="chartResults"></canvas></div></div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Circulation des Coins — <?= e($periodLabel) ?></h3></div>
        <div class="card-body"><div class="chart-box"><canvas id="chartCoins"></canvas></div></div>
    </div>
</div>

<h2 class="section-title">Classements</h2>
<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3>Jeux les plus joués</h3></div>
        <div class="card-body table-wrap">
            <table class="table">
                <thead><tr><th>Jeu</th><th class="num">Parties</th></tr></thead>
                <tbody>
                <?php if (empty($topGames)): ?>
                    <tr><td colspan="2" class="text-muted">Aucune donnée sur cette période.</td></tr>
                <?php else: ?>
                    <?php foreach ($topGames as $g): ?>
                        <tr>
                            <td><?= e($g['name']) ?></td>
                            <td class="num"><?= e(format_number($g['matches'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Files d'attente populaires</h3></div>
        <div class="card-body table-wrap">
            <table class="table">
                <thead><tr><th>File</th><th>Jeu</th><th class="num">Parties</th></tr></thead>
                <tbody>
                <?php if (empty($topQueues)): ?>
                    <tr><td colspan="3" class="text-muted">Aucune donnée sur cette période.</td></tr>
                <?php else: ?>
                    <?php foreach ($topQueues as $q): ?>
                        <tr>
                            <td><?= e($q['name']) ?></td>
                            <td><?= e($q['game']) ?></td>
                            <td class="num"><?= e(format_number($q['matches'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
window.DUELO = {
    deposits: <?= json_encode($depositsChart, $jsonFlags) ?>,
    results:  <?= json_encode($resultsChart, $jsonFlags) ?>,
    coins:    <?= json_encode($coinsChart, $jsonFlags) ?>
};
</script>
