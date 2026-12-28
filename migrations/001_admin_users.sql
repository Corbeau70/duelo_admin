-- =========================================================
-- Duelo Admin — Migration 001 : table des administrateurs
-- À exécuter SUR LA BASE DE DONNÉES DE DUELO (elle ne modifie
-- pas les tables existantes de l'application principale).
-- =========================================================

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id`            bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`      varchar(50)  NOT NULL,
  `email`         varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status`        enum('active','disabled') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL,
  `created_at`    datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pour créer le premier administrateur, exécutez en ligne de commande :
--   php scripts/create_admin.php
-- (Le mot de passe est haché avec password_hash(), jamais stocké en clair.)
