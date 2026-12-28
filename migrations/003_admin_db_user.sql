-- =========================================================
-- Duelo Admin — Migration 003 (OPTIONNELLE) : utilisateur MySQL limité
-- Crée un compte MySQL dédié à Duelo Admin avec des privilèges LIMITÉS
-- sur la base `duelo` (principe du moindre privilège).
--
-- À exécuter avec un compte MySQL ADMINISTRATEUR (root), après avoir
-- adapté le mot de passe et les privilèges à vos besoins.
-- Ne l'exécutez que si vous souhaitez isoler les accès de l'admin.
-- =========================================================

CREATE USER IF NOT EXISTS 'duelo_admin'@'localhost' IDENTIFIED BY 'CHANGEZ_MOI_UN_MOT_DE_PASSE_FORT';

-- Lecture de toutes les tables de la base Duelo (nécessaire aux statistiques)
GRANT SELECT ON `duelo`.* TO 'duelo_admin'@'localhost';

-- Écritures strictement nécessaires aux modules d'administration :
--  - suspension / réactivation d'un joueur  -> users.status
--  - activation / désactivation d'un jeu    -> games.status
--  - gestion des bannières                  -> banners
--  - comptes admin et journal d'activité    -> admin_users, admin_activity_log
GRANT UPDATE (status) ON `duelo`.`users`   TO 'duelo_admin'@'localhost';
GRANT UPDATE (status) ON `duelo`.`games`   TO 'duelo_admin'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `duelo`.`banners`           TO 'duelo_admin'@'localhost';
GRANT SELECT, INSERT ON `duelo`.`admin_users`         TO 'duelo_admin'@'localhost';
GRANT SELECT, INSERT ON `duelo`.`admin_activity_log`  TO 'duelo_admin'@'localhost';

FLUSH PRIVILEGES;

-- Renseignez ensuite ces identifiants dans config/database.local.php
-- (ou les variables d'environnement DUEL_DB_USER / DUEL_DB_PASS).
