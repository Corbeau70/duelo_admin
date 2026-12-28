-- =========================================================
-- Duelo Admin — Migration 002 : journal d'activité admin
-- Enregistre les opérations sensibles effectuées depuis l'interface
-- (suspension d'un joueur, activation d'un jeu, modification d'une bannière…).
-- =========================================================

CREATE TABLE IF NOT EXISTS `admin_activity_log` (
  `id`             bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id`       bigint UNSIGNED DEFAULT NULL,
  `admin_username` varchar(50)  DEFAULT NULL,
  `action`         varchar(80)  NOT NULL,
  `target_type`    varchar(40)  DEFAULT NULL,
  `target_id`      varchar(60)  DEFAULT NULL,
  `details`        text         DEFAULT NULL,
  `ip_address`     varchar(45)  DEFAULT NULL,
  `created_at`     datetime     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
