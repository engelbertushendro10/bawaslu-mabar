<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\ApiAuth;
use App\Core\Response;

final class MeController
{
    public function me(): void
    {
        $user = ApiAuth::requireUser();
        Response::json([
            'ok' => true,
            'user' => [
                'id' => (int) $user['id'],
                'nip' => (string) $user['nip'],
                'full_name' => (string) $user['full_name'],
                'role' => (string) $user['role'],
            ],
        ]);
    }
}

