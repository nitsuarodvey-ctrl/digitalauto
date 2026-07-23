<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Throwable;

/**
 * Arac medya yonetimi (fotograf yukleme, siralama, kapak secimi, video linki) icin
 * panel icinden AJAX ile cagrilan uc noktalar. Tumu JSON doner.
 */
final class VehicleImageController extends Controller
{
    public function upload(int $vehicleId): void
    {
        $request = new Request();

        if (!$this->verifyToken($request)) {
            $this->json(['success' => false, 'message' => 'Oturum dogrulamasi basarisiz oldu.'], 419);

            return;
        }

        if (Vehicle::findById($vehicleId) === null) {
            $this->json(['success' => false, 'message' => 'Araç bulunamadı.'], 404);

            return;
        }

        if (!isset($_FILES['photo'])) {
            $this->json(['success' => false, 'message' => 'Fotoğraf seçilmedi.'], 422);

            return;
        }

        try {
            $basePath = ImageUploadService::storeVehiclePhoto($_FILES['photo'], $vehicleId);
        } catch (Throwable $e) {
            $this->json(['success' => false, 'message' => $e->getMessage()], 422);

            return;
        }

        $sortOrder = VehicleImage::maxSortOrder($vehicleId) + 1;
        $imageId = VehicleImage::create(
            $vehicleId,
            'photo',
            $basePath,
            null,
            null,
            trim((string) $request->post('alt_text', '')) ?: null,
            $sortOrder
        );

        if ($sortOrder === 0) {
            VehicleImage::setCover($vehicleId, $imageId);
        }

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_image_uploaded', 'vehicle', $vehicleId, null);

        $image = VehicleImage::findById($imageId);

        $this->json([
            'success' => true,
            'image' => [
                'id' => $imageId,
                'url' => ImageUploadService::url($basePath, 'medium'),
                'is_cover' => (bool) ($image['is_cover'] ?? false),
            ],
        ]);
    }

    public function addVideo(int $vehicleId): void
    {
        $request = new Request();

        if (!$this->verifyToken($request)) {
            $this->json(['success' => false, 'message' => 'Oturum dogrulamasi basarisiz oldu.'], 419);

            return;
        }

        if (Vehicle::findById($vehicleId) === null) {
            $this->json(['success' => false, 'message' => 'Araç bulunamadı.'], 404);

            return;
        }

        $videoUrl = trim((string) $request->post('video_url', ''));
        if ($videoUrl === '' || !filter_var($videoUrl, FILTER_VALIDATE_URL)) {
            $this->json(['success' => false, 'message' => 'Geçerli bir video bağlantısı girin.'], 422);

            return;
        }

        $source = str_contains($videoUrl, 'youtu') ? 'youtube' : 'external';
        $sortOrder = VehicleImage::maxSortOrder($vehicleId) + 1;

        $imageId = VehicleImage::create($vehicleId, 'video', null, $videoUrl, $source, null, $sortOrder);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_video_added', 'vehicle', $vehicleId, $videoUrl);

        $this->json(['success' => true, 'image' => ['id' => $imageId, 'video_url' => $videoUrl]]);
    }

    public function reorder(int $vehicleId): void
    {
        $request = new Request();

        if (!$this->verifyToken($request, true)) {
            $this->json(['success' => false, 'message' => 'Oturum dogrulamasi basarisiz oldu.'], 419);

            return;
        }

        $payload = $request->json();
        $ids = array_map('intval', (array) ($payload['ids'] ?? []));

        VehicleImage::reorder($vehicleId, $ids);

        $this->json(['success' => true]);
    }

    public function setCover(int $vehicleId, int $imageId): void
    {
        $request = new Request();

        if (!$this->verifyToken($request, true)) {
            $this->json(['success' => false, 'message' => 'Oturum dogrulamasi basarisiz oldu.'], 419);

            return;
        }

        VehicleImage::setCover($vehicleId, $imageId);
        $this->json(['success' => true]);
    }

    public function destroy(int $vehicleId, int $imageId): void
    {
        $request = new Request();

        if (!$this->verifyToken($request, true)) {
            $this->json(['success' => false, 'message' => 'Oturum dogrulamasi basarisiz oldu.'], 419);

            return;
        }

        $image = VehicleImage::findById($imageId);
        if ($image === null || (int) $image['vehicle_id'] !== $vehicleId) {
            $this->json(['success' => false, 'message' => 'Görsel bulunamadı.'], 404);

            return;
        }

        if ($image['type'] === 'photo' && $image['file_path'] !== null) {
            ImageUploadService::deleteVehiclePhoto($image['file_path']);
        }

        VehicleImage::delete($imageId);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'vehicle_image_deleted', 'vehicle', $vehicleId, null);

        $this->json(['success' => true]);
    }

    /**
     * AJAX istekleri hem klasik form-post (multipart) hem de JSON govdesiyle gelebilir;
     * token her iki durumda da dogrulanir.
     */
    private function verifyToken(Request $request, bool $fromJson = false): bool
    {
        if ($fromJson) {
            $payload = $request->json();
            $token = $payload['_csrf_token'] ?? $request->header('X-CSRF-Token');
        } else {
            $token = $request->post('_csrf_token') ?? $request->header('X-CSRF-Token');
        }

        return Csrf::verify(is_string($token) ? $token : null);
    }
}
