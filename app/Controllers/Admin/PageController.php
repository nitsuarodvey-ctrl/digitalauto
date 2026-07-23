<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Helpers\Str;
use App\Models\Page;
use App\Services\ActivityLogger;

final class PageController extends Controller
{
    public function index(): void
    {
        $this->render('admin/layouts/app', 'admin/pages/index', [
            'pageTitle' => 'Sayfalar',
            'activeMenu' => 'pages',
            'pages' => Page::all(),
        ]);
    }

    public function create(): void
    {
        $this->render('admin/layouts/app', 'admin/pages/form', [
            'pageTitle' => 'Yeni Sayfa',
            'activeMenu' => 'pages',
            'page' => null,
        ]);
    }

    public function store(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sayfalar/yeni'));

            return;
        }

        $title = trim((string) $request->post('title', ''));
        if ($title === '') {
            Flash::error('Sayfa başlığı zorunludur.');
            $this->redirect(base_url('/admin/sayfalar/yeni'));

            return;
        }

        $slugInput = trim((string) $request->post('slug', ''));
        $slug = Str::slug($slugInput !== '' ? $slugInput : $title);
        if ($slug === '' || Page::slugExists($slug)) {
            $slug .= '-' . substr(Str::randomToken(2), 0, 4);
        }

        $id = Page::create([
            'slug' => $slug,
            'title' => $title,
            'content' => (string) $request->post('content', ''),
            'seo_title' => $this->nullable($request->post('seo_title')),
            'seo_description' => $this->nullable($request->post('seo_description')),
            'is_published' => $request->post('is_published') !== null ? 1 : 0,
            'sort_order' => (int) $request->post('sort_order', 0),
        ]);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'page_created', 'page', $id, $title);
        Flash::success('Sayfa oluşturuldu.');
        $this->redirect(base_url('/admin/sayfalar'));
    }

    public function edit(int $id): void
    {
        $page = Page::findById($id);
        if ($page === null) {
            Flash::error('Sayfa bulunamadı.');
            $this->redirect(base_url('/admin/sayfalar'));

            return;
        }

        $this->render('admin/layouts/app', 'admin/pages/form', [
            'pageTitle' => 'Sayfa Düzenle: ' . $page['title'],
            'activeMenu' => 'pages',
            'page' => $page,
        ]);
    }

    public function update(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sayfalar/' . $id . '/duzenle'));

            return;
        }

        $page = Page::findById($id);
        if ($page === null) {
            Flash::error('Sayfa bulunamadı.');
            $this->redirect(base_url('/admin/sayfalar'));

            return;
        }

        $title = trim((string) $request->post('title', ''));
        if ($title === '') {
            Flash::error('Sayfa başlığı zorunludur.');
            $this->redirect(base_url('/admin/sayfalar/' . $id . '/duzenle'));

            return;
        }

        $slugInput = trim((string) $request->post('slug', ''));
        $slug = Str::slug($slugInput !== '' ? $slugInput : $title);
        if ($slug !== $page['slug'] && Page::slugExists($slug, $id)) {
            $slug .= '-' . substr(Str::randomToken(2), 0, 4);
        }

        Page::update($id, [
            'slug' => $slug,
            'title' => $title,
            'content' => (string) $request->post('content', ''),
            'seo_title' => $this->nullable($request->post('seo_title')),
            'seo_description' => $this->nullable($request->post('seo_description')),
            'is_published' => $request->post('is_published') !== null ? 1 : 0,
            'sort_order' => (int) $request->post('sort_order', 0),
        ]);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'page_updated', 'page', $id, $title);
        Flash::success('Sayfa güncellendi.');
        $this->redirect(base_url('/admin/sayfalar/' . $id . '/duzenle'));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sayfalar'));

            return;
        }

        Page::delete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'page_deleted', 'page', $id, null);
        Flash::success('Sayfa silindi.');
        $this->redirect(base_url('/admin/sayfalar'));
    }

    private function nullable(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
