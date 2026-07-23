<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use App\Services\SettingsService;
use Throwable;

final class SettingsController extends Controller
{
    /** Metin/secim olarak duzenlenebilen ayarlar: anahtar => [tur, grup] */
    private const EDITABLE_SETTINGS = [
        'business_name' => ['string', 'business'],
        'business_mode' => ['string', 'business'],
        'phone' => ['string', 'business'],
        'whatsapp_number' => ['string', 'business'],
        'address' => ['text', 'business'],
        'city' => ['string', 'business'],
        'country' => ['string', 'business'],
        'service_area_description' => ['text', 'business'],
        'color_primary' => ['string', 'branding'],
        'color_secondary' => ['string', 'branding'],
        'color_accent' => ['string', 'branding'],
        'social_instagram' => ['string', 'social'],
        'social_facebook' => ['string', 'social'],
        'social_youtube' => ['string', 'social'],
        'social_tiktok' => ['string', 'social'],
    ];

    public function index(): void
    {
        $this->render('admin/layouts/app', 'admin/settings/index', [
            'pageTitle' => 'Ayarlar',
            'activeMenu' => 'settings',
            'settings' => SettingsService::all(),
        ]);
    }

    public function update(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/ayarlar'));

            return;
        }

        foreach (self::EDITABLE_SETTINGS as $key => [$type, $group]) {
            $value = trim((string) $request->post($key, ''));
            SettingsService::set($key, $value, $type, $group);
        }

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $logoPath = ImageUploadService::storeBrandingLogo($_FILES['logo']);
                SettingsService::set('logo_path', $logoPath, 'string', 'branding');
            } catch (Throwable $e) {
                Flash::error('Ayarlar kaydedildi ancak logo yüklenemedi: ' . $e->getMessage());
                $this->redirect(base_url('/admin/ayarlar'));

                return;
            }
        }

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'settings_updated', 'settings', null, null);
        Flash::success('Ayarlar güncellendi.');
        $this->redirect(base_url('/admin/ayarlar'));
    }
}
