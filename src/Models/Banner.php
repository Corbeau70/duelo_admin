<?php

declare(strict_types=1);

namespace Duelo\Models;

/**
 * Accès aux données des bannières du carousel (table `banners`).
 */
final class Banner
{
    /** Toutes les bannières, dans l'ordre d'affichage. */
    public static function all(): array
    {
        return db_all('SELECT * FROM banners ORDER BY position ASC, id ASC');
    }

    public static function find(int $id): ?array
    {
        return db_one('SELECT * FROM banners WHERE id = :id', ['id' => $id]);
    }

    public static function create(array $d): int
    {
        db_exec(
            'INSERT INTO banners (pre_title, title, text, btn_direction, btn_msg, image, status, position)
             VALUES (:pre, :title, :text, :bdir, :bmsg, :image, :status, :position)',
            [
                'pre' => $d['pre_title'], 'title' => $d['title'], 'text' => $d['text'],
                'bdir' => $d['btn_direction'], 'bmsg' => $d['btn_msg'], 'image' => $d['image'],
                'status' => $d['status'], 'position' => $d['position'],
            ]
        );
        return (int) db_last_id();
    }

    public static function update(int $id, array $d): void
    {
        db_exec(
            'UPDATE banners SET pre_title = :pre, title = :title, text = :text,
                btn_direction = :bdir, btn_msg = :bmsg, image = :image,
                status = :status, position = :position
             WHERE id = :id',
            [
                'pre' => $d['pre_title'], 'title' => $d['title'], 'text' => $d['text'],
                'bdir' => $d['btn_direction'], 'bmsg' => $d['btn_msg'], 'image' => $d['image'],
                'status' => $d['status'], 'position' => $d['position'], 'id' => $id,
            ]
        );
    }

    public static function delete(int $id): void
    {
        db_exec('DELETE FROM banners WHERE id = :id', ['id' => $id]);
    }

    /** Bascule le statut active/inactive. Retourne le nouveau statut, ou null si introuvable. */
    public static function toggleStatus(int $id): ?string
    {
        $b = db_one('SELECT status FROM banners WHERE id = :id', ['id' => $id]);
        if (!$b) {
            return null;
        }
        $new = $b['status'] === 'active' ? 'inactive' : 'active';
        db_exec('UPDATE banners SET status = :s WHERE id = :id', ['s' => $new, 'id' => $id]);
        return $new;
    }
}
