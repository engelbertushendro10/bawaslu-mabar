<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/autoload.php';
use App\Core\Router;
use App\Core\Response;

$router = new Router();

// Health
$router->get('/', fn () => Response::text("backend-absensi-bawaslu-mabar OK\n"));

// API v1
$router->post('/api/v1/auth/login', [App\Controllers\Api\AuthController::class, 'login']);
$router->post('/api/v1/auth/logout', [App\Controllers\Api\AuthController::class, 'logout']);
$router->get('/api/v1/me', [App\Controllers\Api\MeController::class, 'me']);

$router->get('/api/v1/config/geofence', [App\Controllers\Api\ConfigController::class, 'geofence']);
$router->post('/api/v1/geofence/check', [App\Controllers\Api\ConfigController::class, 'geofenceCheck']);

$router->post('/api/v1/attendance/checkin', [App\Controllers\Api\AttendanceController::class, 'checkin']);
$router->post('/api/v1/attendance/checkout', [App\Controllers\Api\AttendanceController::class, 'checkout']);
$router->get('/api/v1/attendance/today', [App\Controllers\Api\AttendanceController::class, 'today']);
$router->get('/api/v1/attendance/history', [App\Controllers\Api\AttendanceController::class, 'history']);
$router->post('/api/v1/attendance/events', [App\Controllers\Api\AttendanceEventsController::class, 'ingest']);

$router->get('/api/v1/face/me', [App\Controllers\Api\FaceController::class, 'me']);
$router->post('/api/v1/face/enroll', [App\Controllers\Api\FaceController::class, 'enroll']);

$router->post('/api/v1/leave/request', [App\Controllers\Api\LeaveController::class, 'request']);
$router->get('/api/v1/leave/mine', [App\Controllers\Api\LeaveController::class, 'mine']);

// Admin
$router->get('/admin', [App\Controllers\Admin\DashboardController::class, 'index']);
$router->get('/admin/login', [App\Controllers\Admin\AuthController::class, 'showLogin']);
$router->post('/admin/login', [App\Controllers\Admin\AuthController::class, 'login']);
$router->post('/admin/logout', [App\Controllers\Admin\AuthController::class, 'logout']);
$router->get('/admin/setup', [App\Controllers\Admin\SetupController::class, 'index']);
$router->post('/admin/setup', [App\Controllers\Admin\SetupController::class, 'run']);

$router->get('/admin/users', [App\Controllers\Admin\UserController::class, 'index']);
$router->get('/admin/users/create', [App\Controllers\Admin\UserController::class, 'create']);
$router->post('/admin/users/create', [App\Controllers\Admin\UserController::class, 'store']);
$router->get('/admin/users/edit', [App\Controllers\Admin\UserController::class, 'edit']);
$router->post('/admin/users/edit', [App\Controllers\Admin\UserController::class, 'update']);

$router->get('/admin/geofence', [App\Controllers\Admin\GeofenceController::class, 'edit']);
$router->post('/admin/geofence', [App\Controllers\Admin\GeofenceController::class, 'update']);

$router->get('/admin/attendance', [App\Controllers\Admin\AttendanceController::class, 'index']);

$router->get('/admin/leaves', [App\Controllers\Admin\LeaveController::class, 'index']);
$router->get('/admin/leaves/create', [App\Controllers\Admin\LeaveController::class, 'create']);
$router->post('/admin/leaves/create', [App\Controllers\Admin\LeaveController::class, 'store']);
$router->post('/admin/leaves/action', [App\Controllers\Admin\LeaveController::class, 'action']);

$router->get('/admin/reports/attendance', [App\Controllers\Admin\ReportController::class, 'attendance']);
$router->get('/admin/reports/attendance.csv', [App\Controllers\Admin\ReportController::class, 'attendanceCsv']);

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    Response::error($e);
}
