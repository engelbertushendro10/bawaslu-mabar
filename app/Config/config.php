<?php
declare(strict_types=1);

return [

    'db' => [
        'host' => 'sql100.infinityfree.com',
        'port' => 3306,
        'name' => 'if0_41610611_bws', 
        'user' => 'if0_41610611',
        'pass' => 'jsx16101577', // Gunakan password asli Anda
        'charset' => 'utf8mb4'
    ],
    'app' => [
        'url' => 'https://absensi-bws.great-site.net',
        'name' => 'Bawaslu Mabar Absensi'
    ],
    'security' => [
        'admin_session_key' => 'admin_user_id',
        'csrf_key' => 'csrf_token',
        'api_token_ttl_days' => 30,
    ],
];

