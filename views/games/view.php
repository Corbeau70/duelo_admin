<?php
/**
 * Vue : détail d'un jeu. Variable : $game.
 */
$img = upload_img('games', $game['illustration']);
?>
<div class="page-header">
    <div>
        <a href="<?= e(url('games')) ?>" class="text-muted">← Retour aux jeux</a>
        <h1><?= e($game['name']) ?></h1>
        <p class="text-muted"><?= e($game['category']) ?> · <?= e(format_number($game['matches_count'])) ?> partie(s) jouée(s)</p>
    </div>
    <form method="post" action="<?= e(url('game-toggle')) ?>" class="inline">
        <?= \Duelo\Core\CSRF::field() ?>
        <input type="hidden" name="id" value="<?= e($game['id']) ?>">
        <button type="submit" class="btn <?= $game['status'] === 'active' ? 'btn-ghost' : 'btn-primary' ?>">
            <?= $game['status'] === 'active' ? 'Désactiver le jeu' : 'Activer le jeu' ?>
        </button>
    </form>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-body">
            <?php if ($img): ?>
                <img class="game-detail-img" src="<?= e($img) ?>" alt="<?= e($game['name']) ?>">
            <?php else: ?>
                <div class="game-thumb-placeholder big"><?= icon('gamepad', 40) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Informations</h3></div>
        <div class="card-body">
            <dl class="detail-list">
                <dt>Statut</dt>
                <dd><span class="badge badge-status badge-<?= e($game['status']) ?>"><?= e($game['status']) ?></span></dd>
                <dt>Catégorie</dt><dd><?= e($game['category']) ?></dd>
                <dt>Joueurs</dt><dd><?= e($game['min_players']) ?> à <?= e($game['max_players']) ?></dd>
                <dt>Durée moyenne</dt><dd><?= e($game['average_duration']) ?> min</dd>
                <dt>Parties jouées</dt><dd><?= e(format_number($game['matches_count'])) ?></dd>
            </dl>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Description</h3></div>
    <div class="card-body"><p><?= nl2br(e($game['description'])) ?></p></div>
</div>

<?php if (!empty($game['rules'])): ?>
<div class="card">
    <div class="card-header"><h3>Règles</h3></div>
    <div class="card-body"><div class="rules-text"><?= nl2br(e($game['rules'])) ?></div></div>
</div>
<?php endif; ?>
