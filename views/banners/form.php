<?php
/**
 * Vue : formulaire bannière (création / modification) avec aperçu en direct.
 * Variables : $old, $error, $action, $id, $title.
 */
$isEdit = $action === 'banner-edit';
$formAction = $isEdit ? url('banner-edit', ['id' => $id]) : url('banner-new');
$currentImg = upload_img('banners', $old['image'] ?? null);
?>
<div class="page-header">
    <div>
        <a href="<?= e(url('banners')) ?>" class="text-muted">← Retour aux bannières</a>
        <h1><?= e($title) ?></h1>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3>Contenu</h3></div>
        <div class="card-body">
            <form method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data" class="form" id="bannerForm">
                <?= \Duelo\Core\CSRF::field() ?>
                <div class="field">
                    <label for="pre_title">Petit texte (pill)</label>
                    <input type="text" id="pre_title" name="pre_title" maxlength="80" value="<?= e($old['pre_title']) ?>">
                </div>
                <div class="field">
                    <label for="title">Titre principal *</label>
                    <input type="text" id="title" name="title" maxlength="150" required value="<?= e($old['title']) ?>">
                </div>
                <div class="field">
                    <label for="text">Description</label>
                    <textarea id="text" name="text" rows="3" maxlength="500"><?= e($old['text']) ?></textarea>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="btn_msg">Texte du bouton</label>
                        <input type="text" id="btn_msg" name="btn_msg" maxlength="80" value="<?= e($old['btn_msg']) ?>">
                    </div>
                    <div class="field">
                        <label for="btn_direction">Destination du bouton</label>
                        <input type="text" id="btn_direction" name="btn_direction" maxlength="255" placeholder="/boutique" value="<?= e($old['btn_direction']) ?>">
                    </div>
                </div>
                <div class="field">
                    <label for="image">Image</label>
                    <?php if ($currentImg): ?>
                        <img class="img-upload-preview" src="<?= e($currentImg) ?>" alt="Image actuelle">
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                    <span class="text-muted small">JPG, PNG, WebP ou GIF — 5 Mo max. Laissez vide pour conserver l'image actuelle.</span>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="status">Statut</label>
                        <select id="status" name="status" class="input">
                            <option value="active"<?= $old['status'] === 'active' ? ' selected' : '' ?>>active</option>
                            <option value="inactive"<?= $old['status'] === 'inactive' ? ' selected' : '' ?>>inactive</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="position">Ordre d'affichage</label>
                        <input type="number" id="position" name="position" value="<?= e($old['position']) ?>">
                    </div>
                </div>
                <div class="card-actions">
                    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Enregistrer' : 'Créer la bannière' ?></button>
                    <a class="btn btn-ghost" href="<?= e(url('banners')) ?>">Annuler</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Aperçu (avant publication)</h3></div>
        <div class="card-body">
            <div class="banner-preview" id="bannerPreview">
                <div class="bp-image" id="bpImage">
                    <?php if ($currentImg): ?><img src="<?= e($currentImg) ?>" alt=""><?php endif; ?>
                </div>
                <div class="bp-content">
                    <span class="bp-pre" id="bpPre"></span>
                    <h3 class="bp-title" id="bpTitle"></h3>
                    <p class="bp-text" id="bpText"></p>
                    <span class="bp-btn" id="bpBtn"></span>
                </div>
            </div>
        </div>
    </div>
</div>
