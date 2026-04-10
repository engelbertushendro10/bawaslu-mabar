<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class TokenRepository
{
    public function create(int $userId, ?string $deviceName): string
    {
        $config = require __DIR__ . '/../Config/config.php';
        $ttlDays = (int) $config['security']['api_token_ttl_days'];

        $plain = bin2hex(random_bytes(24));
        $hash = hash('sha256', $plain);
        $expiresAt = (new \DateTimeImmutable())->modify("+{$ttlDays} days")->format('Y-m-d H:i:s');

        $pdo = Database::pdo();
        $st = $pdo->prepare('INSERT INTO api_tokens (user_id, token_hash, device_name, expires_at) VALUES (:user_id,:token_hash,:device_name,:expires_at)');
        $st->execute([
            ':user_id' => $userId,
            ':token_hash' => $hash,
            ':device_name' => $deviceName,
            ':expires_at' => $expiresAt,
        ]);

        return $plain;
    }

    public function findValidByPlainToken(string $plain): ?array
    {
        $pdo = Database::pdo();
        $hash = hash('sha256', $plain);
        $st = $pdo->prepare("SELECT * FROM api_tokens WHERE token_hash=:h AND revoked_at IS NULL AND expires_at > NOW() LIMIT 1");
        $st->execute([':h' => $hash]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public function revoke(string $plain): void
    {
        $pdo = Database::pdo();
        $hash = hash('sha256', $plain);
        $st = $pdo->prepare('UPDATE api_tokens SET revoked_at=NOW() WHERE token_hash=:h');
        $st->execute([':h' => $hash]);
    }
}

