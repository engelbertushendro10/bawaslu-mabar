<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\TokenRepository;
use App\Models\UserRepository;

final class ApiAuth
{
    public static function requireUser(): array
    {
        $token = Request::bearerToken();
        if ($token === null || $token === '') {
            Response::json(['ok' => false, 'error' => 'unauthorized'], 401);
        }

        $tokenRepo = new TokenRepository();
        $row = $tokenRepo->findValidByPlainToken($token);
        if ($row === null) {
            Response::json(['ok' => false, 'error' => 'unauthorized'], 401);
        }

        $userRepo = new UserRepository();
        $user = $userRepo->findById((int) $row['user_id']);
        if ($user === null || (int) $user['is_active'] !== 1) {
            Response::json(['ok' => false, 'error' => 'unauthorized'], 401);
        }

        return $user;
    }
}

