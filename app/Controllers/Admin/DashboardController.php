<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminAuth;
use App\Core\Csrf;
use App\Core\Response;
use App\Core\View;
use App\Models\UserRepository;

final class DashboardController
{
    public function index(): void
    {
        $adminId = AdminAuth::requireLogin();
        $admin = (new UserRepository())->findById($adminId);
        $html = View::render('admin/dashboard/index', [
            'admin' => $admin,
            'csrf' => Csrf::token(),
        ]);
        Response::html($html);
    }
}

