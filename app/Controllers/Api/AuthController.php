<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Request;
use App\Core\Response;
use App\Models\TokenRepository;
use App\Models\UserRepository;

final class AuthController
{
    public function login(): void
    {
        $nip = trim((string) Request::input('nip', ''));
        $password = (string) Request::input('password', '');
        $deviceName = Request::input('device_name');

        if ($nip === '' || $password === '') {
            Response::json(['ok' => false, 'error' => 'validation', 'message' => 'nip dan password wajib'], 422);
        }

        $userRepo = new UserRepository();
        $user = $userRepo->findByNip($nip);
        if ($user === null || (int) $user['is_active'] !== 1) {
            Response::json(['ok' => false, 'error' => 'invalid_credentials'], 401);
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            Response::json(['ok' => false, 'error' => 'invalid_credentials'], 401);
        }

        $tokenRepo = new TokenRepository();
        $token = $tokenRepo->create((int) $user['id'], is_string($deviceName) ? $deviceName : null);

        Response::json([
            'ok' => true,
            'token' => $token,
            'user' => [
                'id' => (int) $user['id'],
                'nip' => (string) $user['nip'],
                'full_name' => (string) $user['full_name'],
                'role' => (string) $user['role'],
            ],
        ]);
    }

    public function logout(): void
    {
        $token = Request::bearerToken();
        if ($token) {
            (new TokenRepository())->revoke($token);
        }
        Response::json(['ok' => true]);
    }
}

