<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Lokasi & Radius Absensi';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="card p-4">
  <h4 class="mb-3">Lokasi Titik Tengah & Radius</h4>
  <p class="text-muted">Android akan memakai konfigurasi ini untuk validasi radius saat absen datang/pulang.</p>
  <form method="post" action="<?= e($u('/admin/geofence')) ?>">
    <input type="hidden" name="_csrf" value="<?= e((string)$csrf) ?>">
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Nama Lokasi</label>
        <input class="form-control" name="name" value="<?= e((string)($geofence['name'] ?? 'Kantor')) ?>" required>
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Center Lat</label>
        <input class="form-control" name="center_lat" value="<?= e((string)($geofence['center_lat'] ?? '')) ?>" required>
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Center Lng</label>
        <input class="form-control" name="center_lng" value="<?= e((string)($geofence['center_lng'] ?? '')) ?>" required>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Radius (meter)</label>
        <input class="form-control" name="radius_m" value="<?= e((string)($geofence['radius_m'] ?? '200')) ?>" required>
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
  </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
