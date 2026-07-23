<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Services\AuthService;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            $this->redirect(base_url('/admin/panel'));
        }

        $this->view('admin/auth/login', ['error' => null]);
    }

    public function login(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            $this->view('admin/auth/login', ['error' => 'Oturum dogrulamasi basarisiz oldu, lutfen tekrar deneyin.']);

            return;
        }

        $email = trim((string) $request->post('email', ''));
        $password = (string) $request->post('password', '');

        if ($email === '' || $password === '') {
            $this->view('admin/auth/login', ['error' => 'E-posta ve sifre zorunludur.']);

            return;
        }

        $result = AuthService::attempt($email, $password, $request->ip());

        if (!$result['success']) {
            $this->view('admin/auth/login', ['error' => $result['message']]);

            return;
        }

        $this->redirect(base_url('/admin/panel'));
    }

    public function logout(): void
    {
        AuthService::logout();
        $this->redirect(base_url('/admin/giris'));
    }
}
