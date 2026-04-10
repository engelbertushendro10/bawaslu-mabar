<?php
declare(strict_types=1);
use function App\Support\e;

$title = 'Management User';
$u = fn (string $path): string => \App\Core\App::url($path);
ob_start();
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">User</h4>
  <a class="btn btn-primary btn-sm" href="<?= e($u('/admin/users/create')) ?>">Tambah User</a>
</div>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>NIP</th>
          <th>Nama</th>
          <th>Role</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= e((string)$r['nip']) ?></td>
          <td><?= e((string)$r['full_name']) ?></td>
          <td><span class="badge text-bg-secondary"><?= e((string)$r['role']) ?></span></td>
          <td><?= ((int)$r['is_active'] === 1) ? '<span class="badge text-bg-success">aktif</span>' : '<span class="badge text-bg-danger">nonaktif</span>' ?></td>
          <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="<?= e($u('/admin/users/edit')) ?>?id=<?= (int)$r['id'] ?>">Edit</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
