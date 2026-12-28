<?php
/**
 * Layout principal (espace administrateur).
 * Variables disponibles : $viewFile, $admin, $flash, + données propres à la page.
 */
$appName = config('app_name', 'Duelo Admin');
?><!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Tableau de bord') ?> · <?= e($appName) ?></title>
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
<body>
<div class="app">
    <?php require ROOT . '/views/partials/sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Ouvrir le menu">
                <?= icon('menu') ?>
            </button>
            <div class="topbar-title"><?= e($title ?? '') ?></div>
            <div class="topbar-actions">
                <button class="icon-btn" id="themeToggle" aria-label="Basculer le thème clair/sombre">
                    <span class="theme-icon-light"><?= icon('sun') ?></span>
                    <span class="theme-icon-dark"><?= icon('moon') ?></span>
                </button>
                <div class="user-menu">
                    <span class="user-chip">
                        <span class="avatar"><?= e(strtoupper(substr((string)($admin['username'] ?? 'A'), 0, 1))) ?></span>
                        <span class="user-name"><?= e($admin['username'] ?? '') ?></span>
                    </span>
                    <form method="post" action="<?= e(url('logout')) ?>" class="logout-form">
                        <?= \Duelo\Core\CSRF::field() ?>
                        <button type="submit" class="btn btn-ghost btn-sm" title="Déconnexion">
                            <?= icon('logout', 16) ?> <span class="logout-label">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="content">
            <?php foreach ($flash as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
            <?php endforeach; ?>

            <?php require $viewFile; ?>
        </main>
    </div>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script src="<?= e(asset('js/vendor/chart.umd.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
