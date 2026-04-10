<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class AttendanceRepository
{
    public function todayForUser(int $userId, string $workDate): ?array
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT * FROM attendance WHERE user_id=:u AND work_date=:d LIMIT 1');
        $st->execute([':u' => $userId, ':d' => $workDate]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public function ensureRow(int $userId, string $workDate): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('INSERT IGNORE INTO attendance (user_id, work_date) VALUES (:u,:d)');
        $st->execute([':u' => $userId, ':d' => $workDate]);
    }

    public function setCheckin(int $userId, string $workDate, string $ts, float $lat, float $lng, int $distanceM, int $inRadius): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('UPDATE attendance SET checkin_at=:ts, checkin_lat=:lat, checkin_lng=:lng, checkin_distance_m=:dist, checkin_in_radius=:inr, updated_at=NOW() WHERE user_id=:u AND work_date=:d');
        $st->execute([
            ':ts' => $ts,
            ':lat' => $lat,
            ':lng' => $lng,
            ':dist' => $distanceM,
            ':inr' => $inRadius,
            ':u' => $userId,
            ':d' => $workDate,
        ]);
    }

    public function setCheckout(int $userId, string $workDate, string $ts, float $lat, float $lng, int $distanceM, int $inRadius): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('UPDATE attendance SET checkout_at=:ts, checkout_lat=:lat, checkout_lng=:lng, checkout_distance_m=:dist, checkout_in_radius=:inr, updated_at=NOW() WHERE user_id=:u AND work_date=:d');
        $st->execute([
            ':ts' => $ts,
            ':lat' => $lat,
            ':lng' => $lng,
            ':dist' => $distanceM,
            ':inr' => $inRadius,
            ':u' => $userId,
            ':d' => $workDate,
        ]);
    }

    public function listWithUsers(?string $fromDate, ?string $toDate, int $limit = 500): array
    {
        $pdo = Database::pdo();

        $where = [];
        $params = [];
        if ($fromDate) {
            $where[] = 'a.work_date >= :from';
            $params[':from'] = $fromDate;
        }
        if ($toDate) {
            $where[] = 'a.work_date <= :to';
            $params[':to'] = $toDate;
        }
        $sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sql = "SELECT a.*, u.nip, u.full_name
                FROM attendance a
                JOIN users u ON u.id=a.user_id
                {$sqlWhere}
                ORDER BY a.work_date DESC, a.id DESC
                LIMIT " . (int) $limit;
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function listForUser(int $userId, ?string $fromDate, ?string $toDate, int $limit = 60): array
    {
        $pdo = Database::pdo();

        $where = ['user_id = :u'];
        $params = [':u' => $userId];
        if ($fromDate) {
            $where[] = 'work_date >= :from';
            $params[':from'] = $fromDate;
        }
        if ($toDate) {
            $where[] = 'work_date <= :to';
            $params[':to'] = $toDate;
        }
        $sqlWhere = 'WHERE ' . implode(' AND ', $where);

        $sql = "SELECT * FROM attendance {$sqlWhere} ORDER BY work_date DESC LIMIT " . (int) $limit;
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }
}
