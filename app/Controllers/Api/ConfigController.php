<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\ApiAuth;
use App\Core\Geo;
use App\Core\Request;
use App\Core\Response;
use App\Models\GeofenceRepository;

final class ConfigController
{
    public function geofence(): void
    {
        $geo = (new GeofenceRepository())->active();
        if ($geo === null) {
            Response::json(['ok' => false, 'error' => 'no_geofence'], 404);
        }

        Response::json([
            'ok' => true,
            'geofence' => [
                'name' => (string) $geo['name'],
                'center_lat' => (float) $geo['center_lat'],
                'center_lng' => (float) $geo['center_lng'],
                'radius_m' => (int) $geo['radius_m'],
            ],
        ]);
    }

    public function geofenceCheck(): void
    {
        ApiAuth::requireUser();

        $lat = Request::input('lat');
        $lng = Request::input('lng');
        if (!is_numeric($lat) || !is_numeric($lng)) {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'lat/lng wajib angka'], 422);
        }

        $geo = (new GeofenceRepository())->active();
        if ($geo === null) {
            Response::json(['ok' => false, 'error' => 'no_geofence'], 409);
        }

        $distanceM = Geo::distanceMeters((float) $lat, (float) $lng, (float) $geo['center_lat'], (float) $geo['center_lng']);
        $inRadius = $distanceM <= (int) $geo['radius_m'];

        Response::json([
            'ok' => true,
            'in_radius' => $inRadius,
            'distance_m' => $distanceM,
            'radius_m' => (int) $geo['radius_m'],
        ]);
    }
}
