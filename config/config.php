<?php

declare(strict_types=1);

/**
 * Configuration générale de Duelo Admin.
 */

return [
    'app_name' => 'Duelo Admin',
    // 'development' pour afficher les erreurs détaillées (ne jamais laisser en production).
    'app_env'  => 'production',

    // Fuseau horaire utilisé pour les filtres « aujourd'hui / cette semaine / ce mois ».
    // Les montants sont en FCFA (XAF, zone CEMAC). Adaptez si besoin ('UTC', 'Africa/Douala', ...).
    'timezone' => 'Africa/Douala',

    // Conversion Coins <-> FCFA.
    // Confirmé par la table `payments` : 1 000 FCFA => 17 000 Coins (soit 17 Coins pour 1 FCFA).
    'coins_per_fcf' => 17,

    // Taux applied aux retraits (Coins => FCFA).
    // NON identifiable dans la base fournie (table `withdrawals` vide).
    // Laissez `null` tant que vous ne l'avez pas vérifié dans le code de l'application principale.
    'coins_per_fcf_withdraw' => null,

    // Nombre de minutes sans signe de vie pour considérer un joueur comme « connecté ».
    'online_last_seen_minutes' => 5,
];
