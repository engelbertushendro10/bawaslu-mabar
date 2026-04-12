<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\ApiAuth;
use App\Core\Face;
use App\Core\Request;
use App\Core\Response;
use App\Models\FaceRepository;

final class FaceController
{
    private const MODEL_DIMS = [
        'mobilefacenet_192_v1' => 192,
        'arcface_112_v1' => 512,
    ];

    public function me(): void
    {
        $user = ApiAuth::requireUser();
        try {
            $repo = new FaceRepository();
            $samples = $repo->listSamplesForUser((int) $user['id']);
            $model = $samples[0]['model'] ?? null;
            $sampleCount = count($samples);
        } catch (\PDOException $e) {
            if ($this->isMissingTable($e, 'user_face_embeddings')) {
                Response::json([
                    'ok' => false,
                    'error' => 'db_migration_required',
                    'message' => 'Database belum dimigrasi (tabel user_face_embeddings belum ada). Jalankan migrations/alter_add_face_embeddings.sql',
                ], 500);
            }
            throw $e;
        }
        $minSamples = $this->minSamples();
        Response::json([
            'ok' => true,
            'enrolled' => $sampleCount >= $minSamples && $this->isSupportedModel($model),
            'model' => $model,
            'sample_count' => $sampleCount,
        ]);
    }

    public function enroll(): void
    {
        $user = ApiAuth::requireUser();
        $model = (string) Request::input('model', 'mobilefacenet_192_v1');
        $embeddingB64 = Request::input('embedding_b64');
        $embeddingArray = Request::input('embedding');
        $embeddingsB64 = Request::input('embeddings_b64');

        $expectedDims = self::MODEL_DIMS[$model] ?? null;
        if ($expectedDims === null) {
            Response::json([
                'ok' => false,
                'error' => 'face_model_unsupported',
                'message' => 'Model wajah tidak didukung. Update aplikasi dan daftar ulang wajah.',
            ], 422);
        }

        $bytesList = [];
        if (is_array($embeddingsB64) && count($embeddingsB64) > 0) {
            foreach ($embeddingsB64 as $b64) {
                $embedding = Face::parseEmbedding($b64, null);
                $dims = count($embedding);
                if ($dims !== $expectedDims) {
                    Response::json(['ok' => false, 'error' => 'validation', 'message' => "embedding dims harus $expectedDims"], 422);
                }
                $bytesList[] = Face::toBytesLittleEndian($embedding);
            }
        } else {
            $embedding = Face::parseEmbedding($embeddingB64, $embeddingArray);
            $dims = count($embedding);
            if ($dims < 16) {
                Response::json(['ok' => false, 'error' => 'validation', 'message' => 'embedding tidak valid'], 422);
            }
            if ($dims !== $expectedDims) {
                Response::json(['ok' => false, 'error' => 'validation', 'message' => "embedding dims harus $expectedDims"], 422);
            }
            $bytesList[] = Face::toBytesLittleEndian($embedding);
        }
        if (count($bytesList) < 1) {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'embeddings_b64 wajib diisi'], 422);
        }
        if (count($bytesList) > 8) {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'maksimal 8 sample'], 422);
        }
        try {
            (new FaceRepository())->replaceSamples((int) $user['id'], $model, $bytesList);
        } catch (\PDOException $e) {
            if ($this->isMissingTable($e, 'user_face_embeddings')) {
                Response::json([
                    'ok' => false,
                    'error' => 'db_migration_required',
                    'message' => 'Database belum dimigrasi (tabel user_face_embeddings belum ada). Jalankan migrations/alter_add_face_embeddings.sql',
                ], 500);
            }
            throw $e;
        }

        Response::json(['ok' => true, 'enrolled' => true, 'model' => $model, 'dims' => $expectedDims, 'sample_count' => count($bytesList)]);
    }

    private function isMissingTable(\PDOException $e, string $table): bool
    {
        $msg = strtolower($e->getMessage());
        return str_contains($msg, "table") && str_contains($msg, strtolower($table)) && str_contains($msg, "doesn't exist");
    }

    private function minSamples(): int
    {
        // Default compatible. Override in app/Config/.env via FACE_MIN_SAMPLES.
        $v = (int) (getenv('FACE_MIN_SAMPLES') ?: '3');
        if ($v < 1) $v = 1;
        if ($v > 8) $v = 8;
        return $v;
    }

    private function isSupportedModel(?string $model): bool
    {
        return $model !== null && isset(self::MODEL_DIMS[$model]);
    }
}
