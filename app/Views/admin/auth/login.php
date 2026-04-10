<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Admin Login';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4">
      <h4 class="mb-3">Login Admin</h4>
      <?php if (!$hasAdmin): ?>
        <div class="alert alert-warning">
          Admin belum dibuat. Jalankan setup di <a href="<?= e($u('/admin/setup')) ?>">/admin/setup</a>.
        </div>
      <?php endif; ?>
      <form method="post" action="<?= e($u('/admin/login')) ?>">
        <input type="hidden" name="_csrf" value="<?= e((string) $csrf) ?>">
        <div class="mb-3">
          <label class="form-label">NIP / Username</label>
          <input class="form-control" name="nip" autocomplete="username" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input class="form-control" type="password" name="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Login</button>
      </form>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
