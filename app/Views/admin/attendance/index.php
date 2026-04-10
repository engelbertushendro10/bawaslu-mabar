<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Absensi Datang & Pulang';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">Absensi</h4>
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
      <a class="btn btn-outline-secondary" href="<?= e($u('/admin/attendance')) ?>">Reset</a>
    </div>
  </form>
</div>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>NIP</th>
          <th>Nama</th>
          <th>Datang</th>
          <th>Pulang</th>
          <th>Radius Datang</th>
          <th>Radius Pulang</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= e((string)$r['work_date']) ?></td>
          <td><?= e((string)$r['nip']) ?></td>
          <td><?= e((string)$r['full_name']) ?></td>
          <td><?= e((string)($r['checkin_at'] ?? '-')) ?></td>
          <td><?= e((string)($r['checkout_at'] ?? '-')) ?></td>
          <td><?= ((string)($r['checkin_in_radius'] ?? '') === '1') ? '<span class="badge text-bg-success">OK</span>' : '<span class="badge text-bg-danger">OUT</span>' ?></td>
          <td>
            <?php if (($r['checkout_at'] ?? null) === null): ?>
              <span class="text-muted">-</span>
            <?php else: ?>
              <?= ((string)($r['checkout_in_radius'] ?? '') === '1') ? '<span class="badge text-bg-success">OK</span>' : '<span class="badge text-bg-danger">OUT</span>' ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
