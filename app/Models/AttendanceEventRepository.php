<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class AttendanceEventRepository
{
    public function exists(string $eventId): bool
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT 1 FROM attendance_events WHERE event_id=:e LIMIT 1');
        $st->execute([':e' => $eventId]);
        return (bool) $st->fetchColumn();
    }

    public function insert(array $row): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare(
            'INSERT INTO attendance_events
            (event_id,user_id,type,client_time,lat,lng,accuracy_m,distance_m,in_radius,face_score,face_match,status,reject_reason)
            VALUES
            (:event_id,:user_id,:type,:client_time,:lat,:lng,:accuracy_m,:distance_m,:in_radius,:face_score,:face_match,:status,:reject_reason)'
        );
        $st->execute([
            ':event_id' => $row['event_id'],
            ':user_id' => $row['user_id'],
            ':type' => $row['type'],
            ':client_time' => $row['client_time'],
            ':lat' => $row['lat'],
            ':lng' => $row['lng'],
            ':accuracy_m' => $row['accuracy_m'],
            ':distance_m' => $row['distance_m'],
            ':in_radius' => $row['in_radius'],
            ':face_score' => $row['face_score'],
            ':face_match' => $row['face_match'],
            ':status' => $row['status'],
            ':reject_reason' => $row['reject_reason'],
        ]);
    }
}

