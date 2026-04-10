<?php
declare(strict_types=1);

return [

    // 'db' => [
    //     'host' => getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: 'localhost',
    //     'port' => (int)(getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: 3306),
    //     'name' => getenv('DB_NAME') ?: getenv('MYSQLDATABASE') ?: 'bawaslu_db',
    //     'user' => getenv('DB_USER') ?: getenv('MYSQLUSER') ?: 'root',
    //     'pass' => getenv('DB_PASS') ?: getenv('MYSQLPASSWORD') ?: '',
    //     'charset' => 'utf8mb4'
    // ],
    'db' => [
        // getenv akan membaca variabel otomatis dari Railway
        'host' => getenv('MYSQLHOST') ?: 'crossover.proxy.rlwy.net',
        'port' => getenv('MYSQLPORT') ?: 38559,
        'user' => getenv('MYSQLUSER') ?: 'root',
        'pass' => getenv('MYSQLPASSWORD') ?: 'knnvcsYRZfZoDjktpNumTzFrAQEzjJCy',
        'name' => getenv('MYSQLDATABASE') ?: 'railway',
        'charset' => 'utf8mb4'
    ],
    'app' => [
        'url' => getenv('APP_URL') ?: 'http://localhost:8080',
        'name' => getenv('APP_NAME') ?: 'Bawaslu Mabar Absensi'
    ],
    'security' => [
        'admin_session_key' => 'admin_user_id',
        'csrf_key' => 'csrf_token',
        'api_token_ttl_days' => 30,
    ],
];
