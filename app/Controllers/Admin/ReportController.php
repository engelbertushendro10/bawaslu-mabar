<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminAuth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\AttendanceRepository;

final class ReportController
{
    public function attendance(): void
    {
        AdminAuth::requireLogin();
        $from = Request::input('from_date');
        $to = Request::input('to_date');
        $rows = (new AttendanceRepository())->listWithUsers(is_string($from) ? $from : null, is_string($to) ? $to : null);
        Response::html(View::render('admin/reports/attendance', [
            'rows' => $rows,
            'from' => is_string($from) ? $from : '',
            'to' => is_string($to) ? $to : '',
            'csrf' => Csrf::token(),
        ]));
    }

    public function attendanceCsv(): void
    {
        AdminAuth::requireLogin();
        $from = Request::input('from_date');
        $to = Request::input('to_date');
        $rows = (new AttendanceRepository())->listWithUsers(is_string($from) ? $from : null, is_string($to) ? $to : null, 5000);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="attendance-report.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Tanggal', 'NIP', 'Nama', 'Checkin', 'Checkout', 'InRadiusIn', 'InRadiusOut', 'DistIn(m)', 'DistOut(m)']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['work_date'] ?? '',
                $r['nip'] ?? '',
                $r['full_name'] ?? '',
                $r['checkin_at'] ?? '',
                $r['checkout_at'] ?? '',
                $r['checkin_in_radius'] ?? '',
                $r['checkout_in_radius'] ?? '',
                $r['checkin_distance_m'] ?? '',
                $r['checkout_distance_m'] ?? '',
            ]);
        }
        fclose($out);
        exit;
    }
}
