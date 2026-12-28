<?php
/**
 * Barre latérale de navigation.
 * Seule la route « dashboard » est active pour l'instant ; les autres modules
 * sont affichés grisés avec un badge « bientôt » pour matérialiser l'organisation prévue.
 */
$currentRoute = isset($_GET['r']) ? (string)$_GET['r'] : 'dashboard';

$soonItems = [
    ['label' => 'Joueurs',      'icon' => 'users'],
    ['label' => 'Jeux',         'icon' => 'gamepad'],
    ['label' => 'Bannières',    'icon' => 'image'],
    ['label' => 'Transactions', 'icon' => 'card'],
    ['label' => 'Comptabilité', 'icon' => 'coins'],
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
