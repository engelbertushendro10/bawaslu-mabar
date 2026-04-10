<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    public static function baseUrl(): string
    {
        $config = require __DIR__ . '/../Config/config.php';
        return (string) ($config['app']['base_url'] ?? '');
    }

    public static function basePath(): string
    {
        $baseUrl = self::baseUrl();
        $path = (string) (parse_url($baseUrl, PHP_URL_PATH) ?: '');
        $path = rtrim($path, '/');
        return $path === '' ? '' : $path;
    }

    public static function pathWithoutBase(string $path): string
    {
        $basePath = self::basePath();
        if ($basePath !== '' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
            return $path === '' ? '/' : $path;
        }
        return $path;
    }

    public static function url(string $path): string
    {
        if ($path === '') {
            $path = '/';
        }
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }
        return self::basePath() . $path;
    }
}

