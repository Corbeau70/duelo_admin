<?php
/**
 * Layout épuré pour les pages d'authentification (connexion).
 * Variables disponibles : $viewFile, $title.
 */
$appName = config('app_name', 'Duelo Admin');
?><!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Connexion') ?> · <?= e($appName) ?></title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('duelo-theme');
                if (!t) { t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="brand-badge">D</span>
            <span class="brand-name">Duelo <strong>Admin</strong></span>
        </div>
        <?php require $viewFile; ?>
    </div>
    <p class="auth-footer">Accès réservé à l'administration de la plateforme Duelo.</p>
</div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
