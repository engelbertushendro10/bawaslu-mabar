<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class UserRepository
{
    public function findById(int $id): ?array
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT id,nip,full_name,role,is_active,created_at FROM users WHERE id=:id LIMIT 1');
        $st->execute([':id' => $id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public function findByNip(string $nip): ?array
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT * FROM users WHERE nip=:nip LIMIT 1');
        $st->execute([':nip' => $nip]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public function list(int $limit = 200): array
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT id,nip,full_name,role,is_active,created_at FROM users ORDER BY id DESC LIMIT ' . (int) $limit);
        $st->execute();
        return $st->fetchAll();
    }

    public function create(string $nip, string $fullName, string $password, string $role): int
    {
        $pdo = Database::pdo();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $st = $pdo->prepare('INSERT INTO users (nip, full_name, password_hash, role, is_active) VALUES (:nip,:full_name,:password_hash,:role,1)');
        $st->execute([
            ':nip' => $nip,
            ':full_name' => $fullName,
            ':password_hash' => $hash,
            ':role' => $role,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, string $nip, string $fullName, string $role, int $isActive): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('UPDATE users SET nip=:nip, full_name=:full_name, role=:role, is_active=:is_active, updated_at=NOW() WHERE id=:id');
        $st->execute([
            ':id' => $id,
            ':nip' => $nip,
            ':full_name' => $fullName,
            ':role' => $role,
            ':is_active' => $isActive,
        ]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $pdo = Database::pdo();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $st = $pdo->prepare('UPDATE users SET password_hash=:hash, updated_at=NOW() WHERE id=:id');
        $st->execute([':id' => $id, ':hash' => $hash]);
    }

    public function countAdmins(): int
    {
        $pdo = Database::pdo();
        $st = $pdo->query("SELECT COUNT(*) AS c FROM users WHERE role='admin'");
        $row = $st->fetch();
        return (int) ($row['c'] ?? 0);
    }
}

