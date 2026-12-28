<?php

declare(strict_types=1);

namespace Duelo\Core;

/**
 * Journal des opérations d'administration (table `admin_activity_log`).
 * Les erreurs (table absente, droits…) sont ignorées pour ne pas bloquer
 * l'action principale.
 */
final class ActivityLog
{
    public static function record(string $action, ?string $targetType = null, ?string $targetId = null, ?string $details = null): void
    {
        try {
            db_exec(
                'INSERT INTO admin_activity_log (admin_id, admin_username, action, target_type, target_id, details, ip_address)
                 VALUES (:aid, :auser, :action, :ttype, :tid, :details, :ip)',
                [
                    'aid'     => $_SESSION['admin_id'] ?? null,
                    'auser'   => $_SESSION['admin_username'] ?? null,
                    'action'  => $action,
                    'ttype'   => $targetType,
                    'tid'     => $targetId,
                    'details' => $details,
                    'ip'      => $_SERVER['REMOTE_ADDR'] ?? null,
                ]
            );
        } catch (\PDOException $ex) {
            error_log('ActivityLog: ' . $ex->getMessage());
        }
    }
}
