<?php
/**
 * Vue : liste des joueurs. Variables : $players, $q, $status.
 */
$statusOptions = ['' => 'Tous les statuts', 'active' => 'Actifs', 'suspended' => 'Suspendus', 'deleted' => 'Supprimés'];
?>
<div class="page-header">
    <div>
        <h1>Joueurs</h1>
        <p class="text-muted">Comptes utilisateurs (table <code>users</code>). Solde = disponible + réservé.</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="get" action="index.php" class="filters-form">
            <input type="hidden" name="r" value="players">
            <span class="field-inline">
                <input type="search" name="q" class="input" placeholder="Rechercher par pseudo ou email…" value="<?= e($q) ?>">
            </span>
            <span class="field-inline">
                <select name="status" class="input">
                    <?php foreach ($statusOptions as $val => $lab): ?>
                        <option value="<?= e($val) ?>"<?= $status === $val ? ' selected' : '' ?>><?= e($lab) ?></option>
                    <?php endforeach; ?>
                </select>
            </span>
            <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
            <?php if ($q !== '' || $status !== ''): ?>
                <a class="btn btn-ghost btn-sm" href="<?= e(url('players')) ?>">Réinitialiser</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Joueur</th><th>Email</th><th>Statut</th>
                    <th class="num">Solde (Coins)</th>
                    <th class="num">Parties</th><th class="num">V / D / N</th>
                    <th>Inscription</th><th>Dernière activité</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($players)): ?>
                <tr><td colspan="9" class="text-muted">Aucun joueur trouvé.</td></tr>
            <?php else: ?>
                <?php foreach ($players as $p): ?>
                    <tr>
                        <td>
                            <span class="user-cell">
                                <span class="avatar avatar-sm"><?= e(strtoupper(substr($p['username'], 0, 1))) ?></span>
                                <a href="<?= e(url('player', ['id' => $p['id']])) ?>"><?= e($p['username']) ?></a>
                            </span>
                        </td>
                        <td><?= e($p['email']) ?></td>
                        <td><span class="badge badge-status <?= e(status_badge_class($p['status'])) ?>"><?= e($p['status']) ?></span></td>
                        <td class="num"><?= e(format_number(($p['balance_available'] ?? 0) + ($p['balance_reserved'] ?? 0))) ?></td>
                        <td class="num"><?= e(format_number($p['games_played'])) ?></td>
                        <td class="num"><?= e($p['victories']) ?> / <?= e($p['defeats']) ?> / <?= e($p['draws']) ?></td>
                        <td><?= e(format_date($p['created_at'], 'd/m/Y')) ?></td>
                        <td><?= e(format_date($p['last_seen_at'])) ?></td>
                        <td class="num">
                            <?php if ($p['status'] === 'active' || $p['status'] === 'suspended'): ?>
                            <form method="post" action="<?= e(url('player-toggle')) ?>" class="inline">
                                <?= \Duelo\Core\CSRF::field() ?>
                                <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                                <input type="hidden" name="next" value="players">
                                <button type="submit" class="btn btn-sm <?= $p['status'] === 'active' ? 'btn-ghost' : 'btn-primary' ?>">
                                    <?= $p['status'] === 'active' ? 'Suspendre' : 'Réactiver' ?>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
