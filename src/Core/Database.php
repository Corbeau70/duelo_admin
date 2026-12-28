<?php

declare(strict_types=1);

/**
 * Helpers d'accès base de données (requêtes préparées PDO).
 */

/** Exécute une requête et retourne toutes les lignes. */
function db_all(string $sql, array $params = []): array
{
    $stmt = duel_db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Exécute une requête et retourne la première ligne (ou null). */
function db_one(string $sql, array $params = []): ?array
{
    $stmt = duel_db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

/** Exécute une requête INSERT/UPDATE/DELETE et retourne le nombre de lignes affectées. */
function db_exec(string $sql, array $params = []): int
{
    $stmt = duel_db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

/** Retourne l'identifiant du dernier INSERT. */
function db_last_id(): string
{
    return duel_db()->lastInsertId();
}
