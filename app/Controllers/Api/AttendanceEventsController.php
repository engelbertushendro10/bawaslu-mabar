<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\ApiAuth;
use App\Core\Face;
use App\Core\Geo;
use App\Core\Request;
use App\Core\Response;
use App\Models\AttendanceEventRepository;
use App\Models\AttendanceRepository;
use App\Models\FaceRepository;
use App\Models\GeofenceRepository;

final class AttendanceEventsController
{
    private const TYPES = ['checkin', 'checkout'];
    private const MODEL_DIMS = [
        'mobilefacenet_192_v1' => 192,
        'arcface_112_v1' => 512,
    ];

    public function ingest(): void
    {
        $user = ApiAuth::requireUser();
        $payload = Request::json();
        $events = $payload['events'] ?? null;
        if (!is_array($events) || count($events) === 0) {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'events wajib array'], 422);
        }

        $geo = (new GeofenceRepository())->active();
        if ($geo === null) {
            Response::json(['ok' => false, 'error' => 'no_geofence'], 409);
        }

        try {
            $samples = (new FaceRepository())->listSamplesForUser((int) $user['id']);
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
        if (count($samples) < $this->minSamples()) {
            Response::json(['ok' => false, 'error' => 'no_face_enrolled'], 409);
        }
        $faceModel = (string) ($samples[0]['model'] ?? '');
        $expectedDims = self::MODEL_DIMS[$faceModel] ?? null;
        if ($expectedDims === null) {
            Response::json([
                'ok' => false,
                'error' => 'face_model_unsupported',
                'message' => 'Model wajah lama terdeteksi. Silakan daftar ulang wajah.',
            ], 409);
        }
        $serverEmbeddings = [];
        foreach ($samples as $s) {
            $emb = Face::fromBytesLittleEndian((string) $s['embedding']);
            if (count($emb) !== $expectedDims) {
                Response::json([
                    'ok' => false,
                    'error' => 'face_data_invalid',
                    'message' => "Embedding server tidak sesuai model ($faceModel). Silakan daftar ulang wajah.",
                ], 500);
            }
            $serverEmbeddings[] = $emb;
        }

        // Strict default; override via app/Config/.env -> FACE_THRESHOLD
        // With proper face-embedding models (e.g., MobileFaceNet), a threshold around 0.90–0.95 is typically strict.
        $threshold = $this->thresholdForModel($faceModel);
        $tz = new \DateTimeZone(getenv('APP_TIMEZONE') ?: 'Asia/Jakarta');

        $eventRepo = new AttendanceEventRepository();
        $attRepo = new AttendanceRepository();

        $results = [];
        foreach ($events as $ev) {
            $res = $this->handleOne(
                $eventRepo,
                $attRepo,
                (int) $user['id'],
                $ev,
                $tz,
                $geo,
                $serverEmbeddings,
                $expectedDims,
                $threshold,
            );
            $results[] = $res;
        }

        Response::json(['ok' => true, 'results' => $results]);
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

    /**
     * @param float[] $serverEmbedding
     */
    private function handleOne(
        AttendanceEventRepository $eventRepo,
        AttendanceRepository $attRepo,
        int $userId,
        mixed $ev,
        \DateTimeZone $tz,
        array $geo,
        array $serverEmbeddings,
        ?int $expectedDims,
        float $threshold,
    ): array {
        if (!is_array($ev)) {
            return ['ok' => false, 'error' => 'validation', 'message' => 'event invalid'];
        }

        $eventId = (string) ($ev['event_id'] ?? '');
        $type = (string) ($ev['type'] ?? '');
        $clientTime = (string) ($ev['client_time'] ?? '');
        $lat = $ev['lat'] ?? null;
        $lng = $ev['lng'] ?? null;
        $accuracy = $ev['accuracy_m'] ?? null;
        $embeddingB64 = $ev['embedding_b64'] ?? null;
        $embeddingArray = $ev['embedding'] ?? null;

        if (!preg_match('/^[0-9a-fA-F\\-]{16,64}$/', $eventId)) {
            return ['event_id' => $eventId, 'status' => 'rejected', 'reason' => 'invalid_event_id'];
        }
        if (!in_array($type, self::TYPES, true)) {
            return ['event_id' => $eventId, 'status' => 'rejected', 'reason' => 'invalid_type'];
        }
        if (!is_numeric($lat) || !is_numeric($lng)) {
            return ['event_id' => $eventId, 'status' => 'rejected', 'reason' => 'invalid_location'];
        }

        $dt = $this->parseClientTime($clientTime, $tz);
        if ($dt === null) {
            return ['event_id' => $eventId, 'status' => 'rejected', 'reason' => 'invalid_client_time'];
        }

        // Idempotency: if already ingested, return accepted as "duplicate"
        if ($eventRepo->exists($eventId)) {
            return ['event_id' => $eventId, 'status' => 'duplicate'];
        }

        $embedding = Face::parseEmbedding($embeddingB64, $embeddingArray);
        $clientDims = count($embedding);
        if ($clientDims < 16) {
            $eventRepo->insert([
                'event_id' => $eventId,
                'user_id' => $userId,
                'type' => $type,
                'client_time' => $dt->format('Y-m-d H:i:s'),
                'lat' => (float) $lat,
                'lng' => (float) $lng,
                'accuracy_m' => is_numeric($accuracy) ? (int) $accuracy : null,
                'distance_m' => null,
                'in_radius' => null,
                'face_score' => null,
                'face_match' => 0,
                'status' => 'rejected',
                'reject_reason' => 'invalid_embedding',
            ]);
            return ['event_id' => $eventId, 'status' => 'rejected', 'reason' => 'invalid_embedding'];
        }
        if ($expectedDims !== null && $clientDims !== $expectedDims) {
            $eventRepo->insert([
                'event_id' => $eventId,
                'user_id' => $userId,
                'type' => $type,
                'client_time' => $dt->format('Y-m-d H:i:s'),
                'lat' => (float) $lat,
                'lng' => (float) $lng,
                'accuracy_m' => is_numeric($accuracy) ? (int) $accuracy : null,
                'distance_m' => null,
                'in_radius' => null,
                'face_score' => null,
                'face_match' => 0,
                'status' => 'rejected',
                'reject_reason' => 'invalid_embedding_dims',
            ]);
            return ['event_id' => $eventId, 'status' => 'rejected', 'reason' => 'invalid_embedding_dims'];
        }

        $distanceM = Geo::distanceMeters((float) $lat, (float) $lng, (float) $geo['center_lat'], (float) $geo['center_lng']);
        $inRadius = $distanceM <= (int) $geo['radius_m'];

        $score = 0.0;
        foreach ($serverEmbeddings as $se) {
            if (!is_array($se) || count($se) < 16) {
                continue;
            }
            $score = max($score, Face::cosineSimilarity($embedding, $se));
        }
        $faceMatch = $score >= $threshold;

        $status = 'pending';
        $reason = null;
        $applied = false;

        if (!$inRadius) {
            $status = 'rejected';
            $reason = 'out_of_radius';
        } elseif (!$faceMatch) {
            $status = 'rejected';
            $reason = 'face_mismatch';
        } else {
            $status = 'accepted';
            $applied = $this->applyToAttendance($attRepo, $userId, $type, $dt, (float) $lat, (float) $lng, $distanceM, $inRadius);
            if (!$applied) {
                $status = 'rejected';
                $reason = ($type === 'checkout') ? 'no_checkin' : 'already_exists';
            }
        }

        $eventRepo->insert([
            'event_id' => $eventId,
            'user_id' => $userId,
            'type' => $type,
            'client_time' => $dt->format('Y-m-d H:i:s'),
            'lat' => (float) $lat,
            'lng' => (float) $lng,
            'accuracy_m' => is_numeric($accuracy) ? (int) $accuracy : null,
            'distance_m' => $distanceM,
            'in_radius' => $inRadius ? 1 : 0,
            'face_score' => $score,
            'face_match' => $faceMatch ? 1 : 0,
            'status' => $status,
            'reject_reason' => $reason,
        ]);

        return [
            'event_id' => $eventId,
            'type' => $type,
            'status' => $status,
            'reason' => $reason,
            'in_radius' => $inRadius,
            'distance_m' => $distanceM,
            'face_score' => $score,
            'applied' => $applied,
        ];
    }

    private function parseClientTime(string $s, \DateTimeZone $tz): ?\DateTimeImmutable
    {
        $s = trim($s);
        if ($s === '') {
            return null;
        }
        // Accept ISO 8601 or "Y-m-d H:i:s"
        try {
            if (str_contains($s, 'T')) {
                return (new \DateTimeImmutable($s))->setTimezone($tz);
            }
            $dt = \DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $s, $tz);
            if ($dt instanceof \DateTimeImmutable) {
                return $dt;
            }
        } catch (\Throwable) {
            return null;
        }
        return null;
    }

    private function thresholdForModel(string $model): float
    {
        if ($model === 'arcface_112_v1') {
            return (float) (getenv('FACE_THRESHOLD_ARCFACE') ?: getenv('FACE_THRESHOLD') ?: '0.35');
        }
        return (float) (getenv('FACE_THRESHOLD_MOBILE') ?: getenv('FACE_THRESHOLD') ?: '0.90');
    }

    private function applyToAttendance(
        AttendanceRepository $attRepo,
        int $userId,
        string $type,
        \DateTimeImmutable $dt,
        float $lat,
        float $lng,
        int $distanceM,
        bool $inRadius,
    ): bool {
        $workDate = $dt->format('Y-m-d');
        $ts = $dt->format('Y-m-d H:i:s');
        $attRepo->ensureRow($userId, $workDate);
        $row = $attRepo->todayForUser($userId, $workDate);
        if ($row === null) {
            return false;
        }

        if ($type === 'checkin') {
            if ($row['checkin_at'] !== null) {
                return false;
            }
            $attRepo->setCheckin($userId, $workDate, $ts, $lat, $lng, $distanceM, $inRadius ? 1 : 0);
            return true;
        }

        // checkout
        if ($row['checkin_at'] === null) {
            return false;
        }
        if ($row['checkout_at'] !== null) {
            return false;
        }
        $attRepo->setCheckout($userId, $workDate, $ts, $lat, $lng, $distanceM, $inRadius ? 1 : 0);
        return true;
    }
}
