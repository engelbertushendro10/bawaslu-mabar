<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminAuth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\UserRepository;

final class UserController
{
    public function index(): void
    {
        AdminAuth::requireLogin();
        $rows = (new UserRepository())->list();
        Response::html(View::render('admin/users/index', [
            'rows' => $rows,
            'csrf' => Csrf::token(),
        ]));
    }

    public function create(): void
    {
        AdminAuth::requireLogin();
        Response::html(View::render('admin/users/create', [
            'csrf' => Csrf::token(),
        ]));
    }

    public function store(): void
    {
        AdminAuth::requireLogin();
        Csrf::verify();

        $nip = trim((string) Request::input('nip', ''));
        $fullName = trim((string) Request::input('full_name', ''));
        $role = (string) Request::input('role', 'employee');
        $password = (string) Request::input('password', '');

        if ($nip === '' || $fullName === '' || $password === '' || !in_array($role, ['admin', 'employee'], true)) {
            Response::redirect('/admin/users/create');
        }

        (new UserRepository())->create($nip, $fullName, $password, $role);
        Response::redirect('/admin/users');
    }

    public function edit(): void
    {
        AdminAuth::requireLogin();
        $id = (int) Request::input('id', 0);
        $repo = new UserRepository();
        $row = $repo->findById($id);
        if ($row === null) {
            Response::redirect('/admin/users');
        }

        Response::html(View::render('admin/users/edit', [
            'row' => $row,
            'csrf' => Csrf::token(),
        ]));
    }

    public function update(): void
    {
        AdminAuth::requireLogin();
        Csrf::verify();

        $id = (int) Request::input('id', 0);
        $nip = trim((string) Request::input('nip', ''));
        $fullName = trim((string) Request::input('full_name', ''));
        $role = (string) Request::input('role', 'employee');
        $isActive = (int) Request::input('is_active', 1);
        $password = (string) Request::input('password', '');

        if ($id <= 0 || $nip === '' || $fullName === '' || !in_array($role, ['admin', 'employee'], true)) {
            Response::redirect('/admin/users');
        }

        $repo = new UserRepository();
        $repo->update($id, $nip, $fullName, $role, $isActive ? 1 : 0);
        if ($password !== '') {
            $repo->updatePassword($id, $password);
        }

        Response::redirect('/admin/users');
    }
}

