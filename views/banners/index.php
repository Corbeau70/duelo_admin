<?php
/**
 * Vue : liste des bannières du carousel. Variable : $banners.
 */
?>
<div class="page-header">
    <div>
        <h1>Bannières</h1>
        <p class="text-muted">Carousel de la page d'accueil (table <code>banners</code>). Images stockées dans <code>public/uploads/banners/</code>.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('banner-new')) ?>">+ Nouvelle bannière</a>
</div>

<?php if (empty($banners)): ?>
    <div class="card"><div class="card-body text-muted">Aucune bannière pour le moment. Créez la première.</div></div>
<?php else: ?>
<div class="banner-list">
    <?php foreach ($banners as $b): ?>
        <?php $img = upload_img('banners', $b['image']); ?>
        <div class="card banner-item">
            <div class="banner-thumb">
                <?php if ($img): ?>
                    <img src="<?= e($img) ?>" alt="<?= e($b['title']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="game-thumb-placeholder"><?= icon('image', 24) ?></div>
                <?php endif; ?>
            </div>
            <div class="banner-info">
                <div class="banner-title-row">
                    <h3><?= e($b['title']) ?></h3>
                    <span class="badge badge-status badge-<?= e($b['status']) ?>"><?= e($b['status']) ?></span>
                </div>
                <?php if (!empty($b['pre_title'])): ?><p class="text-muted small">« <?= e($b['pre_title']) ?> »</p><?php endif; ?>
                <p class="text-muted small">
                    Position : <?= e($b['position']) ?><?= !empty($b['btn_msg']) ? ' · Bouton : ' . e($b['btn_msg']) : '' ?>
                </p>
            </div>
            <div class="banner-actions">
                <a class="btn btn-ghost btn-sm" href="<?= e(url('banner-edit', ['id' => $b['id']])) ?>">Modifier</a>
                <form method="post" action="<?= e(url('banner-toggle')) ?>" class="inline">
                    <?= \Duelo\Core\CSRF::field() ?>
                    <input type="hidden" name="id" value="<?= e($b['id']) ?>">
                    <button type="submit" class="btn btn-ghost btn-sm"><?= $b['status'] === 'active' ? 'Désactiver' : 'Activer' ?></button>
                </form>
                <form method="post" action="<?= e(url('banner-delete')) ?>" class="inline" onsubmit="return confirm('Supprimer définitivement cette bannière ?');">
                    <?= \Duelo\Core\CSRF::field() ?>
                    <input type="hidden" name="id" value="<?= e($b['id']) ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
