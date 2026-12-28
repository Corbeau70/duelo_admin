<?php
/**
 * Vue : liste des jeux. Variable : $games (avec matches_count).
 */
?>
<div class="page-header">
    <div>
        <h1>Jeux</h1>
        <p class="text-muted">Jeux disponibles sur Duelo. L'activation dépend du champ <code>games.status</code>.</p>
    </div>
</div>

<?php if (empty($games)): ?>
    <div class="card"><div class="card-body text-muted">Aucun jeu trouvé.</div></div>
<?php else: ?>
<div class="game-grid">
    <?php foreach ($games as $g): ?>
        <?php $img = upload_img('games', $g['illustration']); ?>
        <div class="card game-card">
            <div class="game-thumb">
                <?php if ($img): ?>
                    <img src="<?= e($img) ?>" alt="<?= e($g['name']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="game-thumb-placeholder"><?= icon('gamepad', 28) ?></div>
                <?php endif; ?>
                <span class="badge badge-status badge-<?= e($g['status']) ?>"><?= e($g['status']) ?></span>
            </div>
            <div class="game-body">
                <h3 class="game-name"><?= e($g['name']) ?></h3>
                <p class="text-muted game-cat"><?= e($g['category']) ?></p>
                <p class="game-stats"><?= icon('activity', 15) ?> <?= e(format_number($g['matches_count'])) ?> partie(s) jouée(s)</p>
            </div>
            <div class="card-actions">
                <a class="btn btn-ghost btn-sm" href="<?= e(url('game', ['id' => $g['id']])) ?>">Voir</a>
                <form method="post" action="<?= e(url('game-toggle')) ?>" class="inline">
                    <?= \Duelo\Core\CSRF::field() ?>
                    <input type="hidden" name="id" value="<?= e($g['id']) ?>">
                    <button type="submit" class="btn btn-sm <?= $g['status'] === 'active' ? 'btn-ghost' : 'btn-primary' ?>">
                        <?= $g['status'] === 'active' ? 'Désactiver' : 'Activer' ?>
                    </button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
