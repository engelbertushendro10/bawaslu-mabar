<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Dashboard';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="row g-3">
  <div class="col-lg-7">
    <div class="card p-4">
      <h4 class="mb-1">Dashboard</h4>
      <p class="text-muted mb-0">Selamat datang, <?= e((string)($admin['full_name'] ?? 'Admin')) ?>.</p>
      <hr>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary btn-sm" href="<?= e($u('/admin/users')) ?>">Management User</a>
        <a class="btn btn-outline-primary btn-sm" href="<?= e($u('/admin/attendance')) ?>">Absensi Datang/Pulang</a>
        <a class="btn btn-outline-primary btn-sm" href="<?= e($u('/admin/leaves')) ?>">Izin/Sakit/Cuti/Perdin</a>
        <a class="btn btn-outline-primary btn-sm" href="<?= e($u('/admin/geofence')) ?>">Lokasi & Radius</a>
        <a class="btn btn-outline-primary btn-sm" href="<?= e($u('/admin/reports/attendance')) ?>">Laporan</a>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card p-4">
      <h6 class="text-uppercase text-muted mb-2">Quick Tips</h6>
      <ol class="mb-0">
        <li>Buat user pegawai di menu User</li>
        <li>Atur geofence kantor (titik tengah + radius)</li>
        <li>Android login pakai NIP + password</li>
      </ol>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
