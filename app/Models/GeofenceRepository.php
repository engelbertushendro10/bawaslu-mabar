<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class GeofenceRepository
{
    public function active(): ?array
    {
        $pdo = Database::pdo();
        $st = $pdo->query('SELECT * FROM geofences WHERE is_active=1 ORDER BY id DESC LIMIT 1');
        $row = $st->fetch();
        return $row ?: null;
    }

    public function updateActive(string $name, float $lat, float $lng, int $radiusM): void
    {
        $pdo = Database::pdo();
        $pdo->exec('UPDATE geofences SET is_active=0');
        $st = $pdo->prepare('INSERT INTO geofences (name, center_lat, center_lng, radius_m, is_active, updated_at) VALUES (:n,:lat,:lng,:r,1,NOW())');
        $st->execute([
            ':n' => $name,
            ':lat' => $lat,
            ':lng' => $lng,
            ':r' => $radiusM,
        ]);
    }
}

