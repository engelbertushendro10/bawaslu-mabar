<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\AdminAuth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\GeofenceRepository;

final class GeofenceController
{
    public function edit(): void
    {
        AdminAuth::requireLogin();
        $geo = (new GeofenceRepository())->active();
        Response::html(View::render('admin/geofence/edit', [
            'geofence' => $geo,
            'csrf' => Csrf::token(),
        ]));
    }

    public function update(): void
    {
        AdminAuth::requireLogin();
        Csrf::verify();

        $name = trim((string) Request::input('name', 'Kantor'));
        $lat = Request::input('center_lat');
        $lng = Request::input('center_lng');
        $radius = Request::input('radius_m');

        if (!is_numeric($lat) || !is_numeric($lng) || !is_numeric($radius)) {
            Response::redirect('/admin/geofence');
        }

        (new GeofenceRepository())->updateActive($name, (float) $lat, (float) $lng, (int) $radius);
        Response::redirect('/admin/geofence');
    }
}

