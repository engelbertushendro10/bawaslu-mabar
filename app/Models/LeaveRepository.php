<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class LeaveRepository
{
    public function create(int $userId, string $type, string $startDate, string $endDate, ?string $reason): int
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('INSERT INTO leave_requests (user_id, type, start_date, end_date, reason, status) VALUES (:u,:t,:s,:e,:r,\'pending\')');
        $st->execute([
            ':u' => $userId,
            ':t' => $type,
            ':s' => $startDate,
            ':e' => $endDate,
            ':r' => $reason,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function listMine(int $userId, int $limit = 200): array
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT * FROM leave_requests WHERE user_id=:u ORDER BY id DESC LIMIT ' . (int) $limit);
        $st->execute([':u' => $userId]);
        return $st->fetchAll();
    }

    public function listAll(?string $status, int $limit = 300): array
    {
        $pdo = Database::pdo();
        $params = [];
        $where = '';
        if ($status) {
            $where = 'WHERE lr.status=:st';
            $params[':st'] = $status;
        }
        $sql = "SELECT lr.*, u.nip, u.full_name
                FROM leave_requests lr
                JOIN users u ON u.id=lr.user_id
                {$where}
                ORDER BY lr.id DESC
                LIMIT " . (int) $limit;
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function listAllWithType(?string $status, ?string $type, int $limit = 300): array
    {
        $pdo = Database::pdo();
        $where = [];
        $params = [];
        if ($status) {
            $where[] = 'lr.status=:st';
            $params[':st'] = $status;
        }
        if ($type) {
            $where[] = 'lr.type=:tp';
            $params[':tp'] = $type;
        }
        $sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sql = "SELECT lr.*, u.nip, u.full_name
                FROM leave_requests lr
                JOIN users u ON u.id=lr.user_id
                {$sqlWhere}
                ORDER BY lr.id DESC
                LIMIT " . (int) $limit;
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function decide(int $id, string $status, int $adminId, ?string $note): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('UPDATE leave_requests SET status=:st, admin_note=:n, decided_by=:a, decided_at=NOW() WHERE id=:id');
        $st->execute([
            ':id' => $id,
            ':st' => $status,
            ':n' => $note,
            ':a' => $adminId,
        ]);
    }
}
