<?php

declare(strict_types=1);

namespace Duelo\Controllers;

use Duelo\Core\ActivityLog;
use Duelo\Core\CSRF;
use Duelo\Core\Upload;
use Duelo\Core\View;
use Duelo\Models\Banner;

/**
 * Gestion des bannières du carousel : liste, création, modification,
 * suppression, activation/désactivation, avec téléversement d'image.
 */
final class BannersController
{
    public static function index(): void
    {
        View::render('banners/index', [
            'title'   => 'Bannières',
            'banners' => Banner::all(),
        ]);
    }

    public static function create(): void
    {
        $result = self::processForm(null);
        if ($result['saved']) {
            redirect(url('banners'));
        }
        View::render('banners/form', [
            'title'  => 'Nouvelle bannière',
            'action' => 'banner-new',
            'id'     => null,
            'error'  => $result['error'],
            'old'    => $result['old'],
        ]);
    }

    public static function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $banner = Banner::find($id);
        if (!$banner) {
            http_response_code(404);
            echo 'Bannière introuvable';
            return;
        }
        $result = self::processForm($banner);
        if ($result['saved']) {
            redirect(url('banners'));
        }
        View::render('banners/form', [
            'title'  => 'Modifier la bannière',
            'action' => 'banner-edit',
            'id'     => $id,
            'error'  => $result['error'],
            'old'    => $result['old'],
        ]);
    }

    public static function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validate()) {
            http_response_code(400);
            echo 'Requête invalide';
            return;
        }
        $id = (int)($_POST['id'] ?? 0);
        try {
            Banner::delete($id);
            ActivityLog::record('banner_delete', 'banner', (string)$id);
            flash_set('success', 'Bannière supprimée.');
        } catch (\PDOException $ex) {
            flash_set('error', 'Erreur base de données : ' . $ex->getMessage());
        }
        redirect(url('banners'));
    }

    public static function toggle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validate()) {
            http_response_code(400);
            echo 'Requête invalide';
            return;
        }
        $id = (int)($_POST['id'] ?? 0);
        try {
            $new = Banner::toggleStatus($id);
            if ($new === null) {
                flash_set('error', 'Bannière introuvable.');
            } else {
                flash_set('success', 'Bannière ' . ($new === 'active' ? 'activée' : 'désactivée') . '.');
                ActivityLog::record('banner_status_change', 'banner', (string)$id, 'Nouveau statut : ' . $new);
            }
        } catch (\PDOException $ex) {
            flash_set('error', 'Erreur base de données : ' . $ex->getMessage());
        }
        redirect(url('banners'));
    }

    /**
     * Traite le formulaire (création ou modification).
     * Retourne ['saved'=>bool, 'error'=>?string, 'old'=>array].
     */
    private static function processForm(?array $existing): array
    {
        $old = $existing ? [
            'pre_title' => $existing['pre_title'], 'title' => $existing['title'],
            'text' => $existing['text'], 'btn_direction' => $existing['btn_direction'],
            'btn_msg' => $existing['btn_msg'], 'image' => $existing['image'],
            'status' => $existing['status'], 'position' => $existing['position'],
        ] : [
            'pre_title' => '', 'title' => '', 'text' => '', 'btn_direction' => '',
            'btn_msg' => '', 'image' => null, 'status' => 'active', 'position' => 0,
        ];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['saved' => false, 'error' => null, 'old' => $old];
        }

        if (!CSRF::validate()) {
            return ['saved' => false, 'error' => 'Session expirée. Veuillez réessayer.', 'old' => $old];
        }

        $old['pre_title']     = trim((string)($_POST['pre_title'] ?? ''));
        $old['title']         = trim((string)($_POST['title'] ?? ''));
        $old['text']          = trim((string)($_POST['text'] ?? ''));
        $old['btn_direction'] = trim((string)($_POST['btn_direction'] ?? ''));
        $old['btn_msg']       = trim((string)($_POST['btn_msg'] ?? ''));
        $old['status']        = (($_POST['status'] ?? 'active') === 'inactive') ? 'inactive' : 'active';
        $old['position']      = (int)($_POST['position'] ?? 0);

        if ($old['title'] === '') {
            return ['saved' => false, 'error' => 'Le titre est obligatoire.', 'old' => $old];
        }

        // Téléversement de la nouvelle image (conserve l'image existante sinon).
        $image = $old['image'];
        $up = Upload::saveImage('image', ROOT . '/public/uploads/banners');
        if (!empty($up['ok'])) {
            $image = $up['filename'];
        } elseif (empty($up['no_file'])) {
            return ['saved' => false, 'error' => $up['error'], 'old' => $old];
        }
        $old['image'] = $image;

        $data = [
            'pre_title' => $old['pre_title'], 'title' => $old['title'], 'text' => $old['text'],
            'btn_direction' => $old['btn_direction'], 'btn_msg' => $old['btn_msg'],
            'image' => $image, 'status' => $old['status'], 'position' => $old['position'],
        ];

        try {
            if ($existing) {
                Banner::update((int)$existing['id'], $data);
                ActivityLog::record('banner_update', 'banner', (string)$existing['id']);
                flash_set('success', 'Bannière mise à jour.');
            } else {
                $newId = Banner::create($data);
                ActivityLog::record('banner_create', 'banner', (string)$newId);
                flash_set('success', 'Bannière créée.');
            }
        } catch (\PDOException $ex) {
            return ['saved' => false, 'error' => 'Erreur base de données : ' . $ex->getMessage(), 'old' => $old];
        }

        return ['saved' => true, 'error' => null, 'old' => $old];
    }
}
