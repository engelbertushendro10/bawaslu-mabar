<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Setup Admin';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h4 class="mb-2">Setup Admin Pertama</h4>
      <p class="text-muted mb-4">Halaman ini hanya aktif jika belum ada user admin di database.</p>
      <form method="post" action="<?= e($u('/admin/setup')) ?>">
        <input type="hidden" name="_csrf" value="<?= e((string) $csrf) ?>">
        <div class="mb-3">
          <label class="form-label">Username (NIP)</label>
          <input class="form-control" name="nip" value="admin" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input class="form-control" name="full_name" value="Administrator" required>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Ulangi Password</label>
            <input class="form-control" type="password" name="password2" required>
          </div>
        </div>
        <button class="btn btn-success w-100" type="submit">Buat Admin</button>
      </form>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
