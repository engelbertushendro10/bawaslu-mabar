<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminAuth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\LeaveRepository;
use App\Models\UserRepository;

final class LeaveController
{
    public function index(): void
    {
        AdminAuth::requireLogin();
        $status = Request::input('status');
        $type = Request::input('type');
        $rows = (new LeaveRepository())->listAllWithType(
            is_string($status) ? $status : null,
            is_string($type) ? $type : null
        );
        Response::html(View::render('admin/leaves/index', [
            'rows' => $rows,
            'status' => is_string($status) ? $status : '',
            'type' => is_string($type) ? $type : '',
            'csrf' => Csrf::token(),
        ]));
    }

    public function create(): void
    {
        AdminAuth::requireLogin();
        $users = (new UserRepository())->list(500);
        Response::html(View::render('admin/leaves/create', [
            'users' => $users,
            'csrf' => Csrf::token(),
        ]));
    }

    public function store(): void
    {
        AdminAuth::requireLogin();
        Csrf::verify();

        $userId = (int) Request::input('user_id', 0);
        $type = (string) Request::input('type', '');
        $start = (string) Request::input('start_date', '');
        $end = (string) Request::input('end_date', '');
        $reason = Request::input('reason');

        if ($userId <= 0 || !$this->isDate($start) || !$this->isDate($end)) {
            Response::redirect('/admin/leaves/create');
        }
        if (!in_array($type, ['izin', 'sakit', 'cuti', 'perjalanan_dinas', 'libur', 'alpa'], true)) {
            Response::redirect('/admin/leaves/create');
        }

        (new LeaveRepository())->create($userId, $type, $start, $end, is_string($reason) ? $reason : null);
        Response::redirect('/admin/leaves');
    }

    public function action(): void
    {
        $adminId = AdminAuth::requireLogin();
        Csrf::verify();

        $id = (int) Request::input('id', 0);
        $action = (string) Request::input('action', '');
        $note = Request::input('admin_note');

        if ($id <= 0 || !in_array($action, ['approved', 'rejected'], true)) {
            Response::redirect('/admin/leaves');
        }

        (new LeaveRepository())->decide($id, $action, $adminId, is_string($note) ? $note : null);
        Response::redirect('/admin/leaves');
    }

    private function isDate(string $s): bool
    {
        $dt = \DateTimeImmutable::createFromFormat('Y-m-d', $s);
        return $dt instanceof \DateTimeImmutable && $dt->format('Y-m-d') === $s;
    }
}
