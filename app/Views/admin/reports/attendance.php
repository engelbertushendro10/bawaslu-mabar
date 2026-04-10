<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Report Absensi';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
$query = http_build_query([
  'from_date' => $from ?: null,
  'to_date' => $to ?: null,
]);
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">Report Absensi</h4>
  <a class="btn btn-outline-success btn-sm" href="<?= e($u('/admin/reports/attendance.csv')) ?><?= $query ? ('?' . e($query)) : '' ?>">Download CSV</a>
</div>

<div class="card p-3 mb-3">
  <form class="row g-2">
    <div class="col-md-3">
      <label class="form-label">Dari</label>
      <input type="date" class="form-control" name="from_date" value="<?= e((string)$from) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">Sampai</label>
      <input type="date" class="form-control" name="to_date" value="<?= e((string)$to) ?>">
    </div>
    <div class="col-md-3 d-flex align-items-end gap-2">
      <button class="btn btn-outline-primary" type="submit">Filter</button>
      <a class="btn btn-outline-secondary" href="<?= e($u('/admin/reports/attendance')) ?>">Reset</a>
    </div>
  </form>
</div>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Pegawai</th>
          <th>Datang</th>
          <th>Pulang</th>
          <th>Jarak Datang (m)</th>
          <th>Jarak Pulang (m)</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= e((string)$r['work_date']) ?></td>
          <td>
            <div class="fw-semibold"><?= e((string)$r['full_name']) ?></div>
            <div class="text-muted small"><?= e((string)$r['nip']) ?></div>
          </td>
          <td><?= e((string)($r['checkin_at'] ?? '-')) ?></td>
          <td><?= e((string)($r['checkout_at'] ?? '-')) ?></td>
          <td><?= e((string)($r['checkin_distance_m'] ?? '-')) ?></td>
          <td><?= e((string)($r['checkout_distance_m'] ?? '-')) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
