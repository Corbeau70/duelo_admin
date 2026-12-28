<?php

declare(strict_types=1);

namespace Duelo\Core;

/**
 * Jetons anti-CSRF.
 */
final class CSRF
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** Champ caché HTML à insérer dans les formulaires. */
    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::token() . '">';
    }

    /** Vérifie le jeton envoyé (POST). */
    public static function validate(): bool
    {
        $sent   = $_POST['csrf_token'] ?? '';
        $stored = $_SESSION['csrf_token'] ?? '';
        return is_string($sent) && $stored !== '' && hash_equals($stored, $sent);
    }
}
