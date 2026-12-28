<?php

declare(strict_types=1);

namespace Duelo\Core;

/**
 * Téléversement sécurisé d'images.
 * Valide le type (via getimagesize), la taille, génère un nom de fichier
 * aléatoire (anti-traversée / anti-écrasement) et déplace le fichier.
 */
final class Upload
{
    private const MAX_SIZE = 5 * 1024 * 1024; // 5 Mo

    private const MIME_EXT = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /**
     * Enregistre l'image du champ $field dans $targetDir.
     * Retourne ['ok'=>bool, 'filename'=>?string, 'error'=>?string, 'no_file'=>bool].
     */
    public static function saveImage(string $field, string $targetDir): array
    {
        if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return ['ok' => false, 'filename' => null, 'error' => null, 'no_file' => true];
        }

        $file = $_FILES[$field];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'filename' => null, 'error' => 'Erreur lors du téléversement.', 'no_file' => false];
        }
        if ($file['size'] > self::MAX_SIZE) {
            return ['ok' => false, 'filename' => null, 'error' => 'Image trop volumineuse (5 Mo maximum).', 'no_file' => false];
        }

        $info = @getimagesize($file['tmp_name']);
        if ($info === false || !isset(self::MIME_EXT[$info['mime']])) {
            return ['ok' => false, 'filename' => null, 'error' => 'Format non autorisé (JPG, PNG, WebP, GIF).', 'no_file' => false];
        }

        $ext = self::MIME_EXT[$info['mime']];
        $filename = bin2hex(random_bytes(8)) . '.' . $ext;
        $dest = rtrim($targetDir, '/') . '/' . $filename;

        if (!is_dir($targetDir) || !move_uploaded_file($file['tmp_name'], $dest)) {
            return ['ok' => false, 'filename' => null, 'error' => "Impossible d'enregistrer le fichier.", 'no_file' => false];
        }

        return ['ok' => true, 'filename' => $filename, 'error' => null, 'no_file' => false];
    }
}
