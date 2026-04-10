<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminAuth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\AttendanceRepository;

final class AttendanceController
{
    public function index(): void
    {
        AdminAuth::requireLogin();
        $from = Request::input('from_date');
        $to = Request::input('to_date');
        $rows = (new AttendanceRepository())->listWithUsers(is_string($from) ? $from : null, is_string($to) ? $to : null);
        Response::html(View::render('admin/attendance/index', [
            'rows' => $rows,
            'from' => is_string($from) ? $from : '',
            'to' => is_string($to) ? $to : '',
            'csrf' => Csrf::token(),
        ]));
    }
}
