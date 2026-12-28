<?php

declare(strict_types=1);

/**
 * Fonctions utilitaires globales (échappement, URL, formatage, périodes).
 */

/** Lit une valeur de configuration. */
function config(string $key, $default = null)
{
    return $GLOBALS['config'][$key] ?? $default;
}

/** Échappe une valeur pour l'affichage HTML (protection XSS). */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Construit l'URL d'une route via le front controller. */
function url(string $route, array $params = []): string
{
    $params = array_merge(['r' => $route], $params);
    return 'index.php?' . http_build_query($params);
}

/** Construit l'URL d'un asset (relatif au dossier public/). */
function asset(string $path): string
{
    return 'assets/' . ltrim($path, '/');
}

/** Redirection HTTP puis arrêt du script. */
function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

/** Ajoute un message flash (affiché une seule fois). */
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** Récupère et vide les messages flash. */
function flash_get(): array
{
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : [];
}

/** Formate un nombre avec espace comme séparateur de milliers. */
function format_number($value, int $decimals = 0): string
{
    return number_format((float)($value ?? 0), $decimals, ',', ' ');
}

/** Formate un montant en FCFA. */
function format_fcf($value): string
{
    return format_number($value, 0) . ' FCFA';
}

/** Formate une quantité de Coins. */
function format_coins($value): string
{
    return format_number($value, 0) . ' Coins';
}

/** Formate une date MySQL en date lisible (« — » si absente). */
function format_date(?string $datetime, string $format = 'd/m/Y H:i'): string
{
    if (empty($datetime)) {
        return '—';
    }
    $ts = strtotime($datetime);
    return $ts ? date($format, $ts) : '—';
}

/**
 * Calcule la borne [from, to] (au format MySQL) pour un filtre de période.
 * $period : today | 7d | 30d | month | custom
 */
function period_range(string $period, ?string $customFrom = null, ?string $customTo = null): array
{
    $now = new DateTime('now');
    $to = clone $now;

    switch ($period) {
        case 'today':
            $from = (clone $now)->setTime(0, 0, 0);
            break;
        case '7d':
            $from = (clone $now)->modify('-7 days');
            break;
        case '30d':
            $from = (clone $now)->modify('-30 days');
            break;
        case 'month':
            $from = (clone $now)->modify('first day of this month')->setTime(0, 0, 0);
            break;
        case 'custom':
            $from = $customFrom ? new DateTime($customFrom . ' 00:00:00') : (clone $now)->modify('-30 days');
            $to   = $customTo   ? new DateTime($customTo . ' 23:59:59') : clone $now;
            break;
        default:
            $from = (clone $now)->modify('-30 days');
    }

    return [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')];
}

/** Libellé lisible d'une période (pour les titres). */
function period_label(string $period): string
{
    $labels = [
        'today'  => "Aujourd'hui",
        '7d'     => '7 derniers jours',
        '30d'    => '30 derniers jours',
        'month'  => 'Ce mois-ci',
        'custom' => 'Période personnalisée',
    ];
    return $labels[$period] ?? '30 derniers jours';
}

/** Retourne une icône SVG (style « feather », couleur currentColor). */
function icon(string $name, int $size = 18): string
{
    $icons = [
        'grid'     => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'users'    => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user'     => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'gamepad'  => '<line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><line x1="15" y1="13" x2="15.01" y2="13"/><line x1="18" y1="11" x2="18.01" y2="11"/><rect x="2" y="6" width="20" height="12" rx="2"/>',
        'image'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>',
        'card'     => '<rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>',
        'coins'    => '<circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/>',
        'wallet'   => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4z"/>',
        'menu'     => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
        'sun'      => '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>',
        'moon'     => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'trending' => '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
        'activity' => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
        'check'    => '<polyline points="20 6 9 17 4 12"/>',
        'alert'    => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
        'x'        => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
    ];
    $body = $icons[$name] ?? $icons['grid'];
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

/**
 * URL relative d'une image uploadée (depuis public/uploads/<subdir>/),
 * ou null si le fichier est absent. basename() empêche la traversée de chemin.
 */
function upload_img(string $subdir, ?string $filename): ?string
{
    if (empty($filename)) {
        return null;
    }
    $filename = basename((string)$filename);
    $rel = 'uploads/' . trim($subdir, '/') . '/' . $filename;
    return is_file(ROOT . '/public/' . $rel) ? $rel : null;
}

/** Classe CSS de badge selon le statut (comptes, paiements, parties…). */
function status_badge_class(string $status): string
{
    $map = [
        'active' => 'badge-active', 'confirmed' => 'badge-active', 'completed' => 'badge-active', 'win' => 'badge-active',
        'suspended' => 'badge-suspended', 'pending' => 'badge-suspended', 'processing' => 'badge-suspended',
        'waiting' => 'badge-suspended', 'starting' => 'badge-suspended', 'playing' => 'badge-suspended',
        'deleted' => 'badge-deleted', 'failed' => 'badge-deleted', 'cancelled' => 'badge-deleted', 'loss' => 'badge-deleted',
        'inactive' => 'badge-inactive', 'draw' => 'badge-inactive', 'refunded' => 'badge-inactive',
    ];
    return $map[$status] ?? 'badge-inactive';
}
