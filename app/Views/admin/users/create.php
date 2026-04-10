<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Tambah User';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="card p-4">
  <h4 class="mb-3">Tambah User</h4>
  <form method="post" action="<?= e($u('/admin/users/create')) ?>">
    <input type="hidden" name="_csrf" value="<?= e((string) $csrf) ?>">
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">NIP</label>
        <input class="form-control" name="nip" required>
      </div>
      <div class="col-md-5 mb-3">
        <label class="form-label">Nama</label>
        <input class="form-control" name="full_name" required>
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label">Role</label>
        <select class="form-select" name="role">
          <option value="employee">employee</option>
          <option value="admin">admin</option>
        </select>
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input class="form-control" type="password" name="password" required>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="<?= e($u('/admin/users')) ?>">Batal</a>
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
