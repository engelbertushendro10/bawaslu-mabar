<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminAuth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\UserRepository;

final class AuthController
{
    public function showLogin(): void
    {
        $repo = new UserRepository();
        $hasAdmin = $repo->countAdmins() > 0;
        $html = View::render('admin/auth/login', [
            'csrf' => Csrf::token(),
            'hasAdmin' => $hasAdmin,
        ]);
        Response::html($html);
    }

    public function login(): void
    {
        Csrf::verify();

        $nip = trim((string) Request::input('nip', ''));
        $password = (string) Request::input('password', '');

        $repo = new UserRepository();
        $user = $repo->findByNip($nip);
        if ($user === null || (int) $user['is_active'] !== 1 || (string) $user['role'] !== 'admin') {
            Response::redirect('/admin/login');
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            Response::redirect('/admin/login');
        }

        AdminAuth::login((int) $user['id']);
        Response::redirect('/admin');
    }

    public function logout(): void
    {
        Csrf::verify();
        AdminAuth::logout();
        Response::redirect('/admin/login');
    }
}

