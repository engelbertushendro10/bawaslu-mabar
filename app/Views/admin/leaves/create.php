<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Tambah Izin/Sakit/Cuti/Perdin/Alpa/Libur';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="card p-4">
  <h4 class="mb-3">Tambah Data (Admin)</h4>
  <form method="post" action="<?= e($u('/admin/leaves/create')) ?>">
    <input type="hidden" name="_csrf" value="<?= e((string)$csrf) ?>">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Pegawai</label>
        <select class="form-select" name="user_id" required>
          <option value="">Pilih pegawai</option>
          <?php foreach ($users as $us): ?>
            <?php if ($us['role'] === 'employee'): ?>
              <option value="<?= (int)$us['id'] ?>"><?= e((string)$us['nip']) ?> - <?= e((string)$us['full_name']) ?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Type</label>
        <select class="form-select" name="type" required>
          <?php foreach (['izin','sakit','cuti','perjalanan_dinas','libur','alpa'] as $tp): ?>
            <option value="<?= e($tp) ?>"><?= e($tp) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3 mb-3">
        <label class="form-label">Mulai</label>
        <input type="date" class="form-control" name="start_date" required>
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label">Selesai</label>
        <input type="date" class="form-control" name="end_date" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Keterangan (opsional)</label>
        <input class="form-control" name="reason" placeholder="Mis: Surat dokter / izin keluarga / dll">
      </div>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= e($u('/admin/leaves')) ?>">Batal</a>
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';

