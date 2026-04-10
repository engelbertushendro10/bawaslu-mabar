<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Manajemen Izin/Sakit/Cuti/Perdin';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">Pengajuan</h4>
  <div class="d-flex gap-2">
    <a class="btn btn-primary btn-sm" href="<?= e($u('/admin/leaves/create')) ?>">Tambah</a>
    <form class="d-flex gap-2">
    <select class="form-select form-select-sm" name="status">
      <option value="">Semua</option>
      <option value="pending" <?= ($status === 'pending') ? 'selected' : '' ?>>pending</option>
      <option value="approved" <?= ($status === 'approved') ? 'selected' : '' ?>>approved</option>
      <option value="rejected" <?= ($status === 'rejected') ? 'selected' : '' ?>>rejected</option>
    </select>
    <select class="form-select form-select-sm" name="type">
      <option value="">Semua type</option>
      <?php foreach (['izin','sakit','cuti','perjalanan_dinas','libur','alpa'] as $tp): ?>
        <option value="<?= e($tp) ?>" <?= ($type === $tp) ? 'selected' : '' ?>><?= e($tp) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-primary btn-sm" type="submit">Filter</button>
    </form>
  </div>
</div>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Pegawai</th>
          <th>Type</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td>
            <div class="fw-semibold"><?= e((string)$r['full_name']) ?></div>
            <div class="text-muted small"><?= e((string)$r['nip']) ?></div>
          </td>
          <td><span class="badge text-bg-secondary"><?= e((string)$r['type']) ?></span></td>
          <td><?= e((string)$r['start_date']) ?> s/d <?= e((string)$r['end_date']) ?></td>
          <td><?= e((string)$r['status']) ?></td>
          <td class="text-end">
            <?php if ($r['status'] === 'pending'): ?>
              <form method="post" action="<?= e($u('/admin/leaves/action')) ?>" class="d-inline">
                <input type="hidden" name="_csrf" value="<?= e((string)$csrf) ?>">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="action" value="approved">
                <button class="btn btn-success btn-sm" type="submit">Approve</button>
              </form>
              <form method="post" action="<?= e($u('/admin/leaves/action')) ?>" class="d-inline">
                <input type="hidden" name="_csrf" value="<?= e((string)$csrf) ?>">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="action" value="rejected">
                <button class="btn btn-danger btn-sm" type="submit">Reject</button>
              </form>
            <?php else: ?>
              <span class="text-muted">-</span>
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
