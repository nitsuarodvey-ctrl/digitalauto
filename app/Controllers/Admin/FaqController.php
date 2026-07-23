<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Models\Faq;
use App\Services\ActivityLogger;

final class FaqController extends Controller
{
    public function index(): void
    {
        $this->render('admin/layouts/app', 'admin/faqs/index', [
            'pageTitle' => 'Sık Sorulan Sorular',
            'activeMenu' => 'faqs',
            'faqs' => Faq::all(),
        ]);
    }

    public function store(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sss'));

            return;
        }

        $question = trim((string) $request->post('question', ''));
        $answer = trim((string) $request->post('answer', ''));

        if ($question === '' || $answer === '') {
            Flash::error('Soru ve cevap alanları zorunludur.');
            $this->redirect(base_url('/admin/sss'));

            return;
        }

        $id = Faq::create($question, $answer, (int) $request->post('sort_order', 0), $request->post('is_active') !== null);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'faq_created', 'faq', $id, $question);
        Flash::success('Soru eklendi.');
        $this->redirect(base_url('/admin/sss'));
    }

    public function update(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sss'));

            return;
        }

        $question = trim((string) $request->post('question', ''));
        $answer = trim((string) $request->post('answer', ''));

        if ($question === '' || $answer === '') {
            Flash::error('Soru ve cevap alanları zorunludur.');
            $this->redirect(base_url('/admin/sss'));

            return;
        }

        Faq::update($id, $question, $answer, (int) $request->post('sort_order', 0), $request->post('is_active') !== null);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'faq_updated', 'faq', $id, $question);
        Flash::success('Soru güncellendi.');
        $this->redirect(base_url('/admin/sss'));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/sss'));

            return;
        }

        Faq::delete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'faq_deleted', 'faq', $id, null);
        Flash::success('Soru silindi.');
        $this->redirect(base_url('/admin/sss'));
    }
}
