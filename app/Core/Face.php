<?php
declare(strict_types=1);

namespace App\Core;

final class Face
{
    /**
     * Accepts:
     * - embedding_b64: base64 of Float32 little-endian bytes (recommended)
     * - embedding: array of floats (fallback)
     *
     * @return float[]
     */
    public static function parseEmbedding(mixed $embeddingB64, mixed $embeddingArray): array
    {
        if (is_string($embeddingB64) && $embeddingB64 !== '') {
            $bytes = base64_decode($embeddingB64, true);
            if ($bytes === false || $bytes === '') {
                return [];
            }
            if (strlen($bytes) % 4 !== 0) {
                return [];
            }
            // 'g' = float (little endian)
            $floats = @unpack('g*', $bytes);
            if (!is_array($floats) || count($floats) < 16) {
                return [];
            }
            return array_values(array_map('floatval', $floats));
        }

        if (is_array($embeddingArray) && count($embeddingArray) >= 16) {
            $out = [];
            foreach ($embeddingArray as $v) {
                if (!is_numeric($v)) {
                    return [];
                }
                $out[] = (float) $v;
            }
            return $out;
        }

        return [];
    }

    /**
     * @param float[] $a
     * @param float[] $b
     */
    public static function cosineSimilarity(array $a, array $b): float
    {
        $n = min(count($a), count($b));
        if ($n === 0) {
            return 0.0;
        }
        $dot = 0.0;
        $na = 0.0;
        $nb = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $av = (float) $a[$i];
            $bv = (float) $b[$i];
            $dot += $av * $bv;
            $na += $av * $av;
            $nb += $bv * $bv;
        }
        $den = sqrt($na) * sqrt($nb);
        if ($den <= 0.0) {
            return 0.0;
        }
        return $dot / $den;
    }

    /**
     * @param float[] $embedding
     */
    public static function toBytesLittleEndian(array $embedding): string
    {
        $bytes = '';
        foreach ($embedding as $f) {
            // pack 'g' float little-endian
            $bytes .= pack('g', (float) $f);
        }
        return $bytes;
    }

    /**
     * @return float[]
     */
    public static function fromBytesLittleEndian(string $bytes): array
    {
        if ($bytes === '' || (strlen($bytes) % 4 !== 0)) {
            return [];
        }
        $floats = @unpack('g*', $bytes);
        if (!is_array($floats)) {
            return [];
        }
        return array_values(array_map('floatval', $floats));
    }
}

