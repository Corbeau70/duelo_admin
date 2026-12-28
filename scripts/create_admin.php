<?php

declare(strict_types=1);

/**
 * Script CLI pour créer le premier administrateur.
 *
 * Usage : php scripts/create_admin.php
 * Prérequis : la table `admin_users` doit exister (migration 001).
 */

if (PHP_SAPI !== 'cli') {
    echo "Ce script doit être exécuté en ligne de commande.\n";
    exit(1);
}

// Charger uniquement la connexion base de données (pas de session ni d'en-têtes HTTP).
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Core/Database.php';

function prompt(string $label): string
{
    echo $label;
    $line = fgets(STDIN);
    return $line === false ? '' : trim($line);
}

$username = prompt('Identifiant administrateur : ');
$email    = prompt('Email (optionnel) : ');
$password = prompt('Mot de passe : ');

if ($username === '' || $password === '') {
    echo "Identifiant et mot de passe sont requis.\n";
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    db_exec(
        'INSERT INTO admin_users (username, email, password_hash) VALUES (:u, :e, :h)',
        ['u' => $username, 'e' => $email !== '' ? $email : null, 'h' => $hash]
    );
    echo "Administrateur '{$username}' créé avec succès.\n";
} catch (PDOException $ex) {
    echo 'Erreur : ' . $ex->getMessage() . "\n";
    exit(1);
}
