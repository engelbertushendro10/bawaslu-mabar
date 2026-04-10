<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\UserRepository;

final class AdminAuth
{
    public static function userId(): ?int
    {
        $config = require __DIR__ . '/../Config/config.php';
        $key = $config['security']['admin_session_key'];
        $id = $_SESSION[$key] ?? null;
        return is_numeric($id) ? (int) $id : null;
    }

    public static function requireLogin(): int
    {
        $id = self::userId();
        if ($id === null) {
            Response::redirect('/admin/login');
        }
        $repo = new UserRepository();
        $user = $repo->findById($id);
        if ($user === null || $user['role'] !== 'admin') {
            Response::redirect('/admin/login');
        }
        return $id;
    }

    public static function login(int $userId): void
    {
        $config = require __DIR__ . '/../Config/config.php';
        $_SESSION[$config['security']['admin_session_key']] = $userId;
    }

    public static function logout(): void
    {
        $config = require __DIR__ . '/../Config/config.php';
        unset($_SESSION[$config['security']['admin_session_key']]);
    }
}

