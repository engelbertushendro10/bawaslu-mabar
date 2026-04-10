<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    public static function json(): array
    {
        static $cache = null;
        if (is_array($cache)) {
            return $cache;
        }
        $raw = file_get_contents('php://input') ?: '';
        $data = json_decode($raw, true);
        $cache = is_array($data) ? $data : [];
        return $cache;
    }

    public static function input(string $key, mixed $default = null): mixed
    {
        if (isset($_POST[$key])) {
            return $_POST[$key];
        }
        if (isset($_GET[$key])) {
            return $_GET[$key];
        }
        $json = self::json();
        if (array_key_exists($key, $json)) {
            return $json[$key];
        }
        return $default;
    }

    public static function bearerToken(): ?string
    {
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['Authorization'] ?? '';
        if ((!is_string($auth) || $auth === '') && function_exists('getallheaders')) {
            $headers = getallheaders();
            if (is_array($headers)) {
                $auth = $headers['Authorization'] ?? $headers['authorization'] ?? $auth;
            }
        }
        if ((!is_string($auth) || $auth === '') && function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (is_array($headers)) {
                $auth = $headers['Authorization'] ?? $headers['authorization'] ?? $auth;
            }
        }
        if (!is_string($auth) || $auth === '') {
            return null;
        }
        if (!preg_match('/^Bearer\s+(.+)$/i', trim($auth), $m)) {
            return null;
        }
        return trim($m[1]);
    }
}
