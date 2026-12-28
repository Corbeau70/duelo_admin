<?php
/**
 * Vue : profil d'un joueur.
 * Variables : $player, $deposits, $withdrawals, $matches.
 */
$p = $player;
$resultLabels = ['win' => 'Victoire', 'loss' => 'Défaite', 'draw' => 'Nul'];
?>
<div class="page-header">
    <div>
        <a href="<?= e(url('players')) ?>" class="text-muted">← Retour aux joueurs</a>
        <h1><?= e($p['username']) ?></h1>
        <p class="text-muted"><?= e($p['email']) ?></p>
    </div>
    <div class="card-actions">
        <span class="badge badge-status <?= e(status_badge_class($p['status'])) ?>"><?= e($p['status']) ?></span>
        <?php if ($p['status'] === 'active' || $p['status'] === 'suspended'): ?>
        <form method="post" action="<?= e(url('player-toggle')) ?>" class="inline">
            <?= \Duelo\Core\CSRF::field() ?>
            <input type="hidden" name="id" value="<?= e($p['id']) ?>">
            <input type="hidden" name="next" value="player">
            <button type="submit" class="btn <?= $p['status'] === 'active' ? 'btn-ghost' : 'btn-primary' ?>">
                <?= $p['status'] === 'active' ? 'Suspendre le compte' : 'Réactiver le compte' ?>
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3>Informations du compte</h3></div>
        <div class="card-body">
            <dl class="detail-list">
                <dt>Inscription</dt><dd><?= e(format_date($p['created_at'], 'd/m/Y H:i')) ?></dd>
                <dt>Dernière activité</dt><dd><?= e(format_date($p['last_seen_at'])) ?></dd>
                <dt>Email vérifié</dt>
                <dd><?= $p['email_verified_at'] ? 'Oui (' . e(format_date($p['email_verified_at'], 'd/m/Y')) . ')' : 'Non' ?></dd>
                <dt>Mis à jour</dt><dd><?= e(format_date($p['updated_at'])) ?></dd>
            </dl>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Solde &amp; statistiques</h3></div>
        <div class="card-body">
            <dl class="detail-list">
                <dt>Solde disponible</dt><dd><?= e(format_coins($p['balance_available'] ?? 0)) ?></dd>
                <dt>Solde réservé</dt><dd><?= e(format_coins($p['balance_reserved'] ?? 0)) ?></dd>
                <dt>Parties jouées</dt><dd><?= e(format_number($p['games_played'])) ?></dd>
                <dt>Victoires / Défaites / Nuls</dt>
                <dd><?= e($p['victories']) ?> / <?= e($p['defeats']) ?> / <?= e($p['draws']) ?></dd>
            </dl>
        </div>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3>Derniers dépôts</h3></div>
        <div class="card-body table-wrap">
            <table class="table">
                <thead><tr><th>Date</th><th class="num">FCFA</th><th class="num">Coins</th><th>Statut</th></tr></thead>
                <tbody>
                <?php if (empty($deposits)): ?>
                    <tr><td colspan="4" class="text-muted">Aucun dépôt.</td></tr>
                <?php else: ?>
                    <?php foreach ($deposits as $d): ?>
                        <tr>
                            <td><?= e(format_date($d['confirmed_at'] ?? $d['created_at'])) ?></td>
                            <td class="num"><?= e(format_fcf($d['amount_xaf'])) ?></td>
                            <td class="num"><?= e(format_coins($d['coins_amount'])) ?></td>
                            <td><span class="badge badge-status <?= e(status_badge_class($d['status'])) ?>"><?= e($d['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Derniers retraits</h3></div>
        <div class="card-body table-wrap">
            <table class="table">
                <thead><tr><th>Date</th><th class="num">FCFA</th><th class="num">Coins</th><th>Statut</th></tr></thead>
                <tbody>
                <?php if (empty($withdrawals)): ?>
                    <tr><td colspan="4" class="text-muted">Aucun retrait.</td></tr>
                <?php else: ?>
                    <?php foreach ($withdrawals as $w): ?>
                        <tr>
                            <td><?= e(format_date($w['completed_at'] ?? $w['created_at'])) ?></td>
                            <td class="num"><?= e(format_fcf($w['amount_xaf'])) ?></td>
                            <td class="num"><?= e(format_coins($w['coins_amount'])) ?></td>
                            <td><span class="badge badge-status <?= e(status_badge_class($w['status'])) ?>"><?= e($w['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Dernières parties</h3></div>
    <div class="card-body table-wrap">
        <table class="table">
            <thead><tr><th>Date</th><th>Jeu</th><th>Résultat</th><th class="num">Engagement</th><th class="num">Récompense</th><th>Statut</th></tr></thead>
            <tbody>
            <?php if (empty($matches)): ?>
                <tr><td colspan="6" class="text-muted">Aucune partie.</td></tr>
            <?php else: ?>
                <?php foreach ($matches as $m): ?>
                    <?php $res = $m['player_result'] ?? ''; ?>
                    <tr>
                        <td><?= e(format_date($m['finished_at'] ?? $m['created_at'])) ?></td>
                        <td><?= e($m['game']) ?></td>
                        <td>
                            <?php if ($res !== ''): ?>
                                <span class="badge badge-status <?= e(status_badge_class($res)) ?>"><?= e($resultLabels[$res] ?? $res) ?></span>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td class="num"><?= e(format_coins($m['entry_amount'])) ?></td>
                        <td class="num"><?= e(format_coins($m['reward_amount'])) ?></td>
                        <td><span class="badge badge-status <?= e(status_badge_class($m['status'])) ?>"><?= e($m['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
