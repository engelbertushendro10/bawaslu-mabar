<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    public static function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function text(string $text, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/plain; charset=utf-8');
        echo $text;
        exit;
    }

    public static function html(string $html, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        exit;
    }

    public static function redirect(string $to): void
    {
        if (!preg_match('#^https?://#i', $to)) {
            $to = App::url($to);
        }
        header('Location: ' . $to, true, 302);
        exit;
    }

    public static function error(\Throwable $e): void
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = App::pathWithoutBase($path);
        $wantsJson = str_starts_with($path, '/api/');

        if ($wantsJson) {
            self::json(
                [
                    'ok' => false,
                    'error' => 'server_error',
                    'message' => $e->getMessage(),
                ],
                500
            );
        }

        $safe = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        self::html("<h1>500</h1><pre>{$safe}</pre>", 500);
    }
}
