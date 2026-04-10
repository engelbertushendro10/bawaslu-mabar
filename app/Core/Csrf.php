<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        $config = require __DIR__ . '/../Config/config.php';
        $key = $config['security']['csrf_key'];

        if (empty($_SESSION[$key]) || !is_string($_SESSION[$key])) {
            $_SESSION[$key] = bin2hex(random_bytes(16));
        }
        return $_SESSION[$key];
    }

    public static function verify(): void
    {
        $config = require __DIR__ . '/../Config/config.php';
        $key = $config['security']['csrf_key'];
        $sent = $_POST['_csrf'] ?? '';
        $valid = is_string($sent) && isset($_SESSION[$key]) && hash_equals((string) $_SESSION[$key], $sent);
        if (!$valid) {
            Response::html('<h1>419</h1><p>CSRF token invalid</p>', 419);
        }
    }
}

