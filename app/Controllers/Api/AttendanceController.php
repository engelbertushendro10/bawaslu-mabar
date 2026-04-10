<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\ApiAuth;
use App\Core\Geo;
use App\Core\Request;
use App\Core\Response;
use App\Models\AttendanceRepository;
use App\Models\GeofenceRepository;

final class AttendanceController
{
    public function checkin(): void
    {
        $user = ApiAuth::requireUser();
        $lat = Request::input('lat');
        $lng = Request::input('lng');

        if (!is_numeric($lat) || !is_numeric($lng)) {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'lat/lng wajib angka'], 422);
        }

        $geo = (new GeofenceRepository())->active();
        if ($geo === null) {
            Response::json(['ok' => false, 'error' => 'no_geofence'], 409);
        }

        $workDate = (new \DateTimeImmutable('now'))->format('Y-m-d');
        $ts = (new \DateTimeImmutable('now'))->format('Y-m-d H:i:s');

        $repo = new AttendanceRepository();
        $repo->ensureRow((int) $user['id'], $workDate);
        $row = $repo->todayForUser((int) $user['id'], $workDate);
        if ($row !== null && $row['checkin_at'] !== null) {
            Response::json(['ok' => false, 'error' => 'already_checkin'], 409);
        }

        $distanceM = Geo::distanceMeters((float) $lat, (float) $lng, (float) $geo['center_lat'], (float) $geo['center_lng']);
        $inRadius = $distanceM <= (int) $geo['radius_m'] ? 1 : 0;

        $repo->setCheckin((int) $user['id'], $workDate, $ts, (float) $lat, (float) $lng, $distanceM, $inRadius);

        Response::json([
            'ok' => true,
            'work_date' => $workDate,
            'checkin_at' => $ts,
            'distance_m' => $distanceM,
            'in_radius' => (bool) $inRadius,
        ]);
    }

    public function checkout(): void
    {
        $user = ApiAuth::requireUser();
        $lat = Request::input('lat');
        $lng = Request::input('lng');

        if (!is_numeric($lat) || !is_numeric($lng)) {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'lat/lng wajib angka'], 422);
        }

        $geo = (new GeofenceRepository())->active();
        if ($geo === null) {
            Response::json(['ok' => false, 'error' => 'no_geofence'], 409);
        }

        $workDate = (new \DateTimeImmutable('now'))->format('Y-m-d');
        $ts = (new \DateTimeImmutable('now'))->format('Y-m-d H:i:s');

        $repo = new AttendanceRepository();
        $row = $repo->todayForUser((int) $user['id'], $workDate);
        if ($row === null || $row['checkin_at'] === null) {
            Response::json(['ok' => false, 'error' => 'no_checkin'], 409);
        }
        if ($row['checkout_at'] !== null) {
            Response::json(['ok' => false, 'error' => 'already_checkout'], 409);
        }

        $distanceM = Geo::distanceMeters((float) $lat, (float) $lng, (float) $geo['center_lat'], (float) $geo['center_lng']);
        $inRadius = $distanceM <= (int) $geo['radius_m'] ? 1 : 0;

        $repo->setCheckout((int) $user['id'], $workDate, $ts, (float) $lat, (float) $lng, $distanceM, $inRadius);

        Response::json([
            'ok' => true,
            'work_date' => $workDate,
            'checkout_at' => $ts,
            'distance_m' => $distanceM,
            'in_radius' => (bool) $inRadius,
        ]);
    }

    public function today(): void
    {
        $user = ApiAuth::requireUser();
        $workDate = (new \DateTimeImmutable('now'))->format('Y-m-d');
        $repo = new AttendanceRepository();
        $row = $repo->todayForUser((int) $user['id'], $workDate);

        Response::json([
            'ok' => true,
            'work_date' => $workDate,
            'attendance' => $row,
        ]);
    }

    public function history(): void
    {
        $user = ApiAuth::requireUser();
        $from = Request::input('from_date');
        $to = Request::input('to_date');
        $rows = (new AttendanceRepository())->listForUser(
            (int) $user['id'],
            is_string($from) ? $from : null,
            is_string($to) ? $to : null,
            60,
        );
        Response::json(['ok' => true, 'data' => $rows]);
    }
}
