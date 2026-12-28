<?php
/**
 * Vue de connexion (utilisée dans le layout épuré auth_layout.php).
 * Variables : $error, $username, $title.
 */
?>
<h1 class="auth-title">Connexion</h1>
<p class="auth-subtitle">Connectez-vous avec votre compte administrateur.</p>

<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" action="<?= e(url('login')) ?>" class="form" novalidate>
    <?= \Duelo\Core\CSRF::field() ?>
    <div class="field">
        <label for="username">Identifiant</label>
        <input type="text" id="username" name="username" value="<?= e($username ?? '') ?>"
               required autocomplete="username" autofocus>
    </div>
    <div class="field">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">
    </div>
    <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
</form>
