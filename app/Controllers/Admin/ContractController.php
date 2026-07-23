<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Models\Contract;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Throwable;

final class ContractController extends Controller
{
    public function index(): void
    {
        $this->render('admin/layouts/app', 'admin/contracts/index', [
            'pageTitle' => 'Sözleşmeler',
            'activeMenu' => 'contracts',
            'contracts' => Contract::all(),
            'types' => Contract::TYPES,
        ]);
    }

    public function store(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sozlesmeler'));

            return;
        }

        $title = trim((string) $request->post('title', ''));
        if ($title === '') {
            Flash::error('Sözleşme başlığı zorunludur.');
            $this->redirect(base_url('/admin/sozlesmeler'));

            return;
        }

        $data = [
            'title' => $title,
            'type' => $this->validType((string) $request->post('type', 'other')),
            'description' => $this->nullable($request->post('description')),
            'version' => trim((string) $request->post('version', '1.0')) ?: '1.0',
            'file_path' => null,
            'is_public' => $request->post('is_public') !== null ? 1 : 0,
            'is_active' => $request->post('is_active') !== null ? 1 : 0,
            'admin_note' => $this->nullable($request->post('admin_note')),
        ];

        $id = Contract::create($data);

        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $relativePath = FileUploadService::storeContractFile($_FILES['file']);
                Contract::updateFilePath($id, $relativePath);
            } catch (Throwable $e) {
                Flash::error('Sözleşme oluşturuldu ancak dosya yüklenemedi: ' . $e->getMessage());
                $this->redirect(base_url('/admin/sozlesmeler'));

                return;
            }
        }

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'contract_created', 'contract', $id, $title);
        Flash::success('Sözleşme eklendi.');
        $this->redirect(base_url('/admin/sozlesmeler'));
    }

    public function update(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sozlesmeler'));

            return;
        }

        $contract = Contract::findById($id);
        if ($contract === null) {
            Flash::error('Sözleşme bulunamadı.');
            $this->redirect(base_url('/admin/sozlesmeler'));

            return;
        }

        $title = trim((string) $request->post('title', ''));
        if ($title === '') {
            Flash::error('Sözleşme başlığı zorunludur.');
            $this->redirect(base_url('/admin/sozlesmeler'));

            return;
        }

        Contract::update($id, [
            'title' => $title,
            'type' => $this->validType((string) $request->post('type', 'other')),
            'description' => $this->nullable($request->post('description')),
            'version' => trim((string) $request->post('version', '1.0')) ?: '1.0',
            'is_public' => $request->post('is_public') !== null ? 1 : 0,
            'is_active' => $request->post('is_active') !== null ? 1 : 0,
            'admin_note' => $this->nullable($request->post('admin_note')),
        ]);

        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $relativePath = FileUploadService::storeContractFile($_FILES['file']);
                if (!empty($contract['file_path'])) {
                    FileUploadService::delete($contract['file_path']);
                }
                Contract::updateFilePath($id, $relativePath);
            } catch (Throwable $e) {
                Flash::error('Sözleşme güncellendi ancak yeni dosya yüklenemedi: ' . $e->getMessage());
                $this->redirect(base_url('/admin/sozlesmeler'));

                return;
            }
        }

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'contract_updated', 'contract', $id, $title);
        Flash::success('Sözleşme güncellendi.');
        $this->redirect(base_url('/admin/sozlesmeler'));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sozlesmeler'));

            return;
        }

        $contract = Contract::findById($id);
        if ($contract !== null && !empty($contract['file_path'])) {
            FileUploadService::delete($contract['file_path']);
        }

        Contract::delete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'contract_deleted', 'contract', $id, null);
        Flash::success('Sözleşme silindi.');
        $this->redirect(base_url('/admin/sozlesmeler'));
    }

    public function download(int $id): void
    {
        $contract = Contract::findById($id);
        if ($contract === null || empty($contract['file_path'])) {
            http_response_code(404);
            echo 'Dosya bulunamadı.';

            return;
        }

        $this->streamFile($contract);
    }

    /** @param array<string, mixed> $contract */
    private function streamFile(array $contract): void
    {
        $path = FileUploadService::absolutePath($contract['file_path']);
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Dosya bulunamadı.';

            return;
        }

        $filename = FileUploadService::safeDownloadFilename($contract['title'], pathinfo($path, PATHINFO_EXTENSION));

        header('Content-Type: ' . FileUploadService::mimeForExtension($path));
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
    }

    private function validType(string $type): string
    {
        return array_key_exists($type, Contract::TYPES) ? $type : 'other';
    }

    private function nullable(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
