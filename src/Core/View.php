<?php

declare(strict_types=1);

namespace Duelo\Core;

/**
 * Rendu des vues avec le layout approprié.
 * Layout admin si un administrateur est connecté, layout épuré sinon (connexion).
 */
final class View
{
    public static function render(string $view, array $data = []): void
    {
        $viewFile = \ROOT . '/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            http_response_code(404);
            echo 'Page introuvable';
            return;
        }

        $admin  = Auth::check();
        $flash  = \flash_get();
        $layout = $admin !== null ? 'layout.php' : 'auth_layout.php';

        extract($data, EXTR_SKIP);
        require \ROOT . '/views/' . $layout;
    }
}
