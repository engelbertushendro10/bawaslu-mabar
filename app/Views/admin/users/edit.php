<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Edit User';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="card p-4">
  <h4 class="mb-3">Edit User #<?= (int)$row['id'] ?></h4>
  <form method="post" action="<?= e($u('/admin/users/edit')) ?>">
    <input type="hidden" name="_csrf" value="<?= e((string) $csrf) ?>">
    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">NIP</label>
        <input class="form-control" name="nip" value="<?= e((string)$row['nip']) ?>" required>
      </div>
      <div class="col-md-5 mb-3">
        <label class="form-label">Nama</label>
        <input class="form-control" name="full_name" value="<?= e((string)$row['full_name']) ?>" required>
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label">Role</label>
        <select class="form-select" name="role">
          <option value="employee" <?= ($row['role'] === 'employee') ? 'selected' : '' ?>>employee</option>
          <option value="admin" <?= ($row['role'] === 'admin') ? 'selected' : '' ?>>admin</option>
        </select>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3 mb-3">
        <label class="form-label">Status</label>
        <select class="form-select" name="is_active">
          <option value="1" <?= ((int)$row['is_active'] === 1) ? 'selected' : '' ?>>aktif</option>
          <option value="0" <?= ((int)$row['is_active'] === 0) ? 'selected' : '' ?>>nonaktif</option>
        </select>
      </div>
      <div class="col-md-9 mb-3">
        <label class="form-label">Password baru (opsional)</label>
        <input class="form-control" type="password" name="password" placeholder="Kosongkan jika tidak diubah">
      </div>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= e($u('/admin/users')) ?>">Kembali</a>
      <button class="btn btn-primary" type="submit">Update</button>
    </div>
  </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
