<?php

declare(strict_types=1);

/**
 * Connexion PDO à la base de données MySQL de Duelo.
 *
 * Les identifiants sont lus dans les variables d'environnement
 * (DUEL_DB_HOST, DUEL_DB_PORT, DUEL_DB_NAME, DUEL_DB_USER, DUEL_DB_PASS).
 * Pour un usage local, copiez `database.local.php.example` en `database.local.php`
 * (ce fichier est ignoré par git).
 */

function duel_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $localFile = __DIR__ . '/database.local.php';
    $conf = is_file($localFile) ? (require $localFile) : [];

    $host = getenv('DUEL_DB_HOST') ?: ($conf['host'] ?? '127.0.0.1');
    $port = getenv('DUEL_DB_PORT') ?: ($conf['port'] ?? '3306');
    $name = getenv('DUEL_DB_NAME') ?: ($conf['name'] ?? 'duelo');
    $user = getenv('DUEL_DB_USER') ?: ($conf['user'] ?? 'duelo_admin');
    $pass = getenv('DUEL_DB_PASS') ?: ($conf['pass'] ?? '');

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $pdo;
}
