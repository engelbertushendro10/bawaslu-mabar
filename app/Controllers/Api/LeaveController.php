<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\ApiAuth;
use App\Core\Request;
use App\Core\Response;
use App\Models\LeaveRepository;

final class LeaveController
{
    private const TYPES = ['izin', 'sakit', 'cuti', 'perjalanan_dinas', 'libur', 'alpa'];

    public function request(): void
    {
        $user = ApiAuth::requireUser();
        $type = (string) Request::input('type', '');
        $start = (string) Request::input('start_date', '');
        $end = (string) Request::input('end_date', '');
        $reason = Request::input('reason');

        if (!in_array($type, self::TYPES, true)) {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'type tidak valid'], 422);
        }
        if (!$this->isDate($start) || !$this->isDate($end)) {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'format tanggal Y-m-d'], 422);
        }

        $id = (new LeaveRepository())->create((int) $user['id'], $type, $start, $end, is_string($reason) ? $reason : null);

        Response::json(['ok' => true, 'id' => $id, 'status' => 'pending']);
    }

    public function mine(): void
    {
        $user = ApiAuth::requireUser();
        $rows = (new LeaveRepository())->listMine((int) $user['id']);
        Response::json(['ok' => true, 'data' => $rows]);
    }

    private function isDate(string $s): bool
    {
        $dt = \DateTimeImmutable::createFromFormat('Y-m-d', $s);
        return $dt instanceof \DateTimeImmutable && $dt->format('Y-m-d') === $s;
    }
}

