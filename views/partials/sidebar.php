<?php
/**
 * Barre latérale de navigation.
 * Modules actifs : Tableau de bord, Jeux, Bannières, Joueurs, Transactions, Comptabilité.
 * Les modules à venir sont grisés (« bientôt »).
 */
$currentRoute = isset($_GET['r']) ? (string)$_GET['r'] : 'dashboard';

$gameRoutes        = ['games', 'game', 'game-toggle'];
$bannerRoutes      = ['banners', 'banner-new', 'banner-edit', 'banner-delete', 'banner-toggle'];
$playerRoutes      = ['players', 'player', 'player-toggle'];
$transactionRoutes = ['transactions', 'withdrawals'];
$accountingRoutes  = ['accounting'];

$soonItems = [
    ['label' => 'Saisons',           'icon' => 'trending'],
    ['label' => 'Files d\'attente',  'icon' => 'activity'],
    ['label' => 'Incidents',         'icon' => 'alert'],
    ['label' => 'Journal d\'activité', 'icon' => 'card'],
];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span class="brand-badge">D</span>
        <span class="brand-name">Duelo <strong>Admin</strong></span>
    </div>

    <nav class="sidebar-nav">
        <p class="nav-section">Principal</p>
        <a class="nav-link<?= $currentRoute === 'dashboard' ? ' active' : '' ?>" href="<?= e(url('dashboard')) ?>">
            <span class="nav-icon"><?= icon('grid') ?></span>
            <span>Tableau de bord</span>
        </a>

        <p class="nav-section">Gestion</p>
        <a class="nav-link<?= in_array($currentRoute, $gameRoutes, true) ? ' active' : '' ?>" href="<?= e(url('games')) ?>">
            <span class="nav-icon"><?= icon('gamepad') ?></span>
            <span>Jeux</span>
        </a>
        <a class="nav-link<?= in_array($currentRoute, $bannerRoutes, true) ? ' active' : '' ?>" href="<?= e(url('banners')) ?>">
            <span class="nav-icon"><?= icon('image') ?></span>
            <span>Bannières</span>
        </a>
        <a class="nav-link<?= in_array($currentRoute, $playerRoutes, true) ? ' active' : '' ?>" href="<?= e(url('players')) ?>">
            <span class="nav-icon"><?= icon('users') ?></span>
            <span>Joueurs</span>
        </a>
        <a class="nav-link<?= in_array($currentRoute, $transactionRoutes, true) ? ' active' : '' ?>" href="<?= e(url('transactions')) ?>">
            <span class="nav-icon"><?= icon('card') ?></span>
            <span>Transactions</span>
        </a>
        <a class="nav-link<?= in_array($currentRoute, $accountingRoutes, true) ? ' active' : '' ?>" href="<?= e(url('accounting')) ?>">
            <span class="nav-icon"><?= icon('coins') ?></span>
            <span>Comptabilité</span>
        </a>

        <p class="nav-section">Modules <span class="badge badge-soon">bientôt</span></p>
        <?php foreach ($soonItems as $item): ?>
            <span class="nav-link nav-disabled" aria-disabled="true">
                <span class="nav-icon"><?= icon($item['icon']) ?></span>
                <span><?= e($item['label']) ?></span>
            </span>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <span class="text-muted">Duelo Admin</span>
    </div>
</aside>
