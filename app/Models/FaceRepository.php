<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class FaceRepository
{
    public function getForUser(int $userId): ?array
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT * FROM user_faces WHERE user_id=:u LIMIT 1');
        $st->execute([':u' => $userId]);
        $row = $st->fetch();
        return $row ?: null;
    }

    /**
     * @return array<int, array{model:string, embedding:string, created_at:string|null}>
     */
    public function listSamplesForUser(int $userId): array
    {
        $pdo = Database::pdo();

        // Auto-migrate legacy single-sample row if present and no samples exist yet.
        $samples = $this->listSamplesForUserNoMigrate($pdo, $userId);
        if (count($samples) > 0) {
            return $samples;
        }

        $legacy = $this->getForUser($userId);
        if ($legacy !== null && isset($legacy['embedding'], $legacy['model'])) {
            $this->replaceSamples($userId, (string) $legacy['model'], [(string) $legacy['embedding']]);
            return $this->listSamplesForUserNoMigrate($pdo, $userId);
        }

        return [];
    }

    public function countSamplesForUser(int $userId): int
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT COUNT(*) AS c FROM user_face_embeddings WHERE user_id=:u');
        $st->execute([':u' => $userId]);
        $row = $st->fetch();
        return (int) ($row['c'] ?? 0);
    }

    /**
     * Replace all samples for a user in one transaction.
     *
     * @param string[] $embeddingBytesList
     */
    public function replaceSamples(int $userId, string $model, array $embeddingBytesList): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $del = $pdo->prepare('DELETE FROM user_face_embeddings WHERE user_id=:u');
            $del->execute([':u' => $userId]);

            $ins = $pdo->prepare('INSERT INTO user_face_embeddings (user_id, model, embedding, created_at) VALUES (:u,:m,:e,NOW())');
            foreach ($embeddingBytesList as $bytes) {
                $ins->execute([':u' => $userId, ':m' => $model, ':e' => $bytes]);
            }
            $pdo->commit();
        } catch (\Throwable $t) {
            $pdo->rollBack();
            throw $t;
        }
    }

    /**
     * Legacy upsert retained (single sample).
     */
    public function upsert(int $userId, string $model, string $embeddingBytes): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare(
            'INSERT INTO user_faces (user_id, model, embedding, updated_at) VALUES (:u,:m,:e,NOW())
             ON DUPLICATE KEY UPDATE model=VALUES(model), embedding=VALUES(embedding), updated_at=NOW()'
        );
        $st->execute([
            ':u' => $userId,
            ':m' => $model,
            ':e' => $embeddingBytes,
        ]);
    }

    /**
     * @return array<int, array{model:string, embedding:string, created_at:string|null}>
     */
    private function listSamplesForUserNoMigrate(\PDO $pdo, int $userId): array
    {
        $st = $pdo->prepare('SELECT model, embedding, created_at FROM user_face_embeddings WHERE user_id=:u ORDER BY id ASC');
        $st->execute([':u' => $userId]);
        $rows = $st->fetchAll();
        if (!is_array($rows)) {
            return [];
        }
        return array_values(array_filter($rows, fn ($r) => is_array($r) && isset($r['model'], $r['embedding'])));
    }
}
