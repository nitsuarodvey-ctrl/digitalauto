<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Models\Admin;
use App\Services\ActivityLogger;

final class UserController extends Controller
{
    private const ROLES = ['owner' => 'Sahip', 'admin' => 'Yönetici', 'editor' => 'Editör'];

    public function index(): void
    {
        $this->render('admin/layouts/app', 'admin/users/index', [
            'pageTitle' => 'Kullanıcılar',
            'activeMenu' => 'users',
            'admins' => Admin::all(),
            'roles' => self::ROLES,
        ]);
    }

    public function store(): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/kullanicilar'));

            return;
        }

        $name = trim((string) $request->post('name', ''));
        $email = mb_strtolower(trim((string) $request->post('email', '')));
        $password = (string) $request->post('password', '');
        $role = (string) $request->post('role', 'admin');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($password) < 8) {
            Flash::error('Ad, geçerli bir e-posta ve en az 8 karakterlik bir şifre girin.');
            $this->redirect(base_url('/admin/kullanicilar'));

            return;
        }

        if (!array_key_exists($role, self::ROLES)) {
            $role = 'admin';
        }

        if (Admin::emailExists($email)) {
            Flash::error('Bu e-posta adresi zaten kullanılıyor.');
            $this->redirect(base_url('/admin/kullanicilar'));

            return;
        }

        $id = Admin::create($name, $email, password_hash($password, PASSWORD_DEFAULT), $role);

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'user_created', 'admin', $id, $email);
        Flash::success('Kullanıcı oluşturuldu.');
        $this->redirect(base_url('/admin/kullanicilar'));
    }

    public function update(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/kullanicilar'));

            return;
        }

        $role = (string) $request->post('role', 'admin');
        if (!array_key_exists($role, self::ROLES)) {
            $role = 'admin';
        }
        $isActive = $request->post('is_active') !== null;

        if ($role !== 'owner' && !$isActive && Admin::countOwners() <= 1) {
            $admin = Admin::findById($id);
            if ($admin !== null && $admin['role'] === 'owner') {
                Flash::error('Son aktif sahip (owner) hesabı devre dışı bırakılamaz veya rolü değiştirilemez.');
                $this->redirect(base_url('/admin/kullanicilar'));

                return;
            }
        }

        Admin::updateRoleAndStatus($id, $role, $isActive);

        $newPassword = (string) $request->post('new_password', '');
        if ($newPassword !== '') {
            if (mb_strlen($newPassword) < 8) {
                Flash::error('Yeni şifre en az 8 karakter olmalıdır.');
                $this->redirect(base_url('/admin/kullanicilar'));

                return;
            }
            Admin::updatePassword($id, password_hash($newPassword, PASSWORD_DEFAULT));
        }

        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'user_updated', 'admin', $id, null);
        Flash::success('Kullanıcı güncellendi.');
        $this->redirect(base_url('/admin/kullanicilar'));
    }

    public function destroy(int $id): void
    {
        $request = new Request();

        if (!Csrf::verify($request->post('_csrf_token'))) {
            Flash::error('Oturum dogrulamasi basarisiz oldu.');
            $this->redirect(base_url('/admin/kullanicilar'));

            return;
        }

        if ($id === (int) ($_SESSION['admin_id'] ?? 0)) {
            Flash::error('Kendi hesabınızı silemezsiniz.');
            $this->redirect(base_url('/admin/kullanicilar'));

            return;
        }

        Admin::softDelete($id);
        ActivityLogger::log((int) ($_SESSION['admin_id'] ?? 0), 'user_deleted', 'admin', $id, null);
        Flash::success('Kullanıcı silindi.');
        $this->redirect(base_url('/admin/kullanicilar'));
    }
}
