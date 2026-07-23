<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contract;
use App\Services\FileUploadService;

/**
 * Sozlesmeler varsayilan olarak yalnizca panelde gorunur. Bir sozlesme
 * `is_public` olarak isaretlenirse bu uc nokta uzerinden indirilebilir hale gelir.
 */
final class ContractController extends Controller
{
    public function download(int $id): void
    {
        $contract = Contract::findById($id);

        if ($contract === null || !$contract['is_public'] || !$contract['is_active'] || empty($contract['file_path'])) {
            http_response_code(404);
            require BASE_PATH . '/resources/views/frontend/404.php';

            return;
        }

        $path = FileUploadService::absolutePath($contract['file_path']);
        if (!is_file($path)) {
            http_response_code(404);
            require BASE_PATH . '/resources/views/frontend/404.php';

            return;
        }

        $filename = FileUploadService::safeDownloadFilename($contract['title'], pathinfo($path, PATHINFO_EXTENSION));

        header('Content-Type: ' . FileUploadService::mimeForExtension($path));
        header('Content-Disposition: inline; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }
}
