<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\UserRepository;

final class SetupController
{
    public function index(): void
    {
        $repo = new UserRepository();
        if ($repo->countAdmins() > 0) {
            Response::redirect('/admin/login');
        }

        $html = View::render('admin/setup/index', [
            'csrf' => Csrf::token(),
        ]);
        Response::html($html);
    }

    public function run(): void
    {
        $repo = new UserRepository();
        if ($repo->countAdmins() > 0) {
            Response::redirect('/admin/login');
        }

        Csrf::verify();

        $nip = trim((string) Request::input('nip', 'admin'));
        $name = trim((string) Request::input('full_name', 'Administrator'));
        $pass = (string) Request::input('password', '');
        $pass2 = (string) Request::input('password2', '');

        if ($nip === '' || $name === '' || $pass === '' || $pass !== $pass2) {
            Response::redirect('/admin/setup');
        }

        $repo->create($nip, $name, $pass, 'admin');
        Response::redirect('/admin/login');
    }
}

