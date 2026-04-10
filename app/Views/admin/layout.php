<?php
declare(strict_types=1);
use function App\Support\e;

$title      = $title      ?? 'Admin';
$content    = $content    ?? '';
$csrf       = $csrf       ?? null;
$showLogout = ($csrf && \App\Core\AdminAuth::userId() !== null);
$u = fn(string $path): string => \App\Core\App::url($path);
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Sistem Absensi Bawaslu Mabar – Panel Admin">
  <title><?= e($title) ?> — Bawaslu Mabar</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Google Fonts: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* ── Design Tokens ──────────────────────────────── */
    :root {
      --nb-from:     #0d1b2a;
      --nb-to:       #1a3457;
      --nb-accent:   #38bdf8;
      --nb-text:     rgba(255, 255, 255, 0.82);
      --nb-hover:    #ffffff;
      --body-bg:     #f1f5f9;
      --card-radius: 16px;
      --card-shadow: 0 8px 32px rgba(15, 23, 42, 0.08);
    }

    /* ── Base ───────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--body-bg);
      min-height: 100vh;
      color: #0f172a;
    }

    /* ── Navbar ─────────────────────────────────────── */
    .site-navbar {
      background: linear-gradient(135deg, var(--nb-from) 0%, var(--nb-to) 100%);
      box-shadow: 0 4px 28px rgba(13, 27, 42, 0.45);
      padding: 0;
      position: sticky;
      top: 0;
      z-index: 1030;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    /* Brand */
    .site-navbar .navbar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 0;
      color: #fff !important;
      font-weight: 700;
      font-size: 0.95rem;
      text-decoration: none;
      transition: opacity .2s;
    }
    .site-navbar .navbar-brand:hover { opacity: .82; }

    .brand-logo {
      height: 44px;
      width: auto;
      object-fit: contain;
      flex-shrink: 0;
      /* white pill background so logo is visible on dark navbar */
      background: rgba(255, 255, 255, 0.94);
      border-radius: 10px;
      padding: 4px 10px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
      transition: opacity .2s;
    }

    /* Nav divider */
    .nav-sep {
      display: block;
      width: 1px;
      height: 26px;
      background: rgba(255, 255, 255, 0.12);
      margin: 0 6px;
    }

    /* Toggler */
    .site-navbar .navbar-toggler {
      border: 1px solid rgba(255, 255, 255, 0.22);
      padding: 6px 10px;
      color: rgba(255,255,255,.8);
    }
    .site-navbar .navbar-toggler:focus { box-shadow: 0 0 0 3px rgba(56,189,248,.3); }
    .site-navbar .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3E%3Cpath stroke='rgba%28255%2C255%2C255%2C0.85%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
    }

    /* Nav links */
    .site-navbar .nav-link {
      color: var(--nb-text) !important;
      font-size: 0.875rem;
      font-weight: 500;
      padding: 22px 13px !important;
      display: flex;
      align-items: center;
      gap: 6px;
      position: relative;
      transition: color .2s;
      white-space: nowrap;
    }
    .site-navbar .nav-link i { font-size: 15px; }

    /* Animated underline */
    .site-navbar .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0; left: 13px; right: 13px;
      height: 3px;
      border-radius: 3px 3px 0 0;
      background: var(--nb-accent);
      transform: scaleX(0);
      transform-origin: center;
      transition: transform .25s cubic-bezier(.4, 0, .2, 1);
    }
    .site-navbar .nav-link:hover,
    .site-navbar .nav-link.active {
      color: var(--nb-hover) !important;
    }
    .site-navbar .nav-link:hover::after,
    .site-navbar .nav-link.active::after {
      transform: scaleX(1);
    }

    /* ── Admin Dropdown ─────────────────────────────── */
    .admin-pill {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.09);
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 50px;
      padding: 6px 14px 6px 8px;
      color: #fff;
      font-size: 0.85rem;
      font-weight: 500;
      cursor: pointer;
      text-decoration: none !important;
      transition: background .2s, border-color .2s;
    }
    .admin-pill:hover, .admin-pill:focus {
      background: rgba(255, 255, 255, 0.16);
      color: #fff;
      border-color: rgba(255, 255, 255, 0.28);
      box-shadow: none;
    }
    .admin-pill::after { display: none !important; }

    .avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--nb-accent) 0%, #0ea5e9 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      color: #fff;
      flex-shrink: 0;
    }
    .chevron-icon { font-size: 11px; opacity: .65; transition: transform .2s; }
    .dropdown.show .chevron-icon { transform: rotate(180deg); }

    /* Dropdown menu */
    .admin-menu {
      min-width: 210px;
      border: 0;
      border-radius: 14px;
      box-shadow: 0 14px 44px rgba(15, 23, 42, 0.20);
      padding: 8px;
      margin-top: 8px !important;
      overflow: hidden;
    }
    .admin-menu::before {
      content: '';
      position: absolute;
      top: -6px; right: 22px;
      width: 12px; height: 12px;
      background: #fff;
      transform: rotate(45deg);
      border-radius: 2px;
    }
    .admin-menu .dropdown-item {
      border-radius: 8px;
      font-size: 0.875rem;
      padding: 9px 12px;
      display: flex;
      align-items: center;
      gap: 10px;
      color: #334155;
      transition: background .15s;
    }
    .admin-menu .dropdown-item i { font-size: 15px; color: #64748b; }
    .admin-menu .dropdown-item:hover { background: #f1f5f9; }
    .admin-menu .dropdown-item.danger { color: #ef4444; }
    .admin-menu .dropdown-item.danger i { color: #ef4444; }
    .admin-menu .dropdown-item.danger:hover { background: #fef2f2; }

    .menu-label {
      font-size: 10.5px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #94a3b8;
      padding: 6px 12px 4px;
    }

    /* Logout button masquerades as dropdown-item */
    .btn-logout {
      width: 100%;
      border: 0;
      background: none;
      border-radius: 8px;
      font-size: 0.875rem;
      padding: 9px 12px;
      display: flex;
      align-items: center;
      gap: 10px;
      color: #ef4444;
      font-weight: 500;
      cursor: pointer;
      transition: background .15s;
      text-align: left;
    }
    .btn-logout i { font-size: 15px; }
    .btn-logout:hover { background: #fef2f2; }
    form.logout-form { margin: 0; }

    /* ── Page Content ───────────────────────────────── */
    .site-main { padding: 2rem 0 3rem; }

    /* ── Cards ──────────────────────────────────────── */
    .card {
      border: 0;
      border-radius: var(--card-radius);
      box-shadow: var(--card-shadow);
    }
    .card-header {
      background: #fff;
      border-bottom: 1px solid #e2e8f0;
      border-radius: var(--card-radius) var(--card-radius) 0 0 !important;
      font-weight: 600;
      color: #0f172a;
      padding: 16px 20px;
    }

    /* ── Table ──────────────────────────────────────── */
    .table thead th {
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #64748b;
      background: #f8fafc;
      padding: 12px 16px;
      border-bottom: 1px solid #e2e8f0;
    }
    .table tbody td { padding: 13px 16px; vertical-align: middle; }
  </style>
</head>

<body>

<!-- ═══════════════════════ NAVBAR ═══════════════════════ -->
<nav class="navbar navbar-expand-lg site-navbar">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand" href="<?= e($u('/admin')) ?>">
      <img
        src="<?= e($u('/public/img/logo-bawaslu.png')) ?>"
        alt="Logo Bawaslu Kabupaten Manggarai Barat"
        class="brand-logo"
      >
    </a>

    <!-- Mobile toggler -->
    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse" data-bs-target="#mainNav"
      aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Collapsible area -->
    <div class="collapse navbar-collapse" id="mainNav">

      <!-- Left links -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="<?= e($u('/admin/users')) ?>">
            <i class="bi bi-people-fill"></i> User
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= e($u('/admin/attendance')) ?>">
            <i class="bi bi-calendar2-check-fill"></i> Absensi
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= e($u('/admin/leaves')) ?>">
            <i class="bi bi-file-medical-fill"></i> Izin / Sakit / Cuti
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= e($u('/admin/geofence')) ?>">
            <i class="bi bi-geo-alt-fill"></i> Lokasi &amp; Radius
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= e($u('/admin/reports/attendance')) ?>">
            <i class="bi bi-bar-chart-line-fill"></i> Report
          </a>
        </li>
      </ul>

      <!-- Separator (desktop) -->
      <span class="nav-sep d-none d-lg-inline-block"></span>

      <!-- Right: admin dropdown or login link -->
      <?php if ($showLogout): ?>
        <div class="dropdown admin-dropdown ms-lg-3 my-2 my-lg-0">
          <a class="admin-pill" href="#"
            id="adminMenuToggle" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <div class="avatar"><i class="bi bi-person-fill"></i></div>
            <span>Admin</span>
            <i class="bi bi-chevron-down chevron-icon"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end admin-menu" aria-labelledby="adminMenuToggle">
            <li><p class="menu-label mb-0">Akun</p></li>
            <li>
              <a class="dropdown-item" href="<?= e($u('/admin')) ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
              </a>
            </li>
            <li><hr class="dropdown-divider my-1"></li>
            <li>
              <form class="logout-form" method="post" action="<?= e($u('/admin/logout')) ?>">
                <input type="hidden" name="_csrf" value="<?= e((string) $csrf) ?>">
                <button type="submit" class="btn-logout">
                  <i class="bi bi-box-arrow-right"></i> Logout
                </button>
              </form>
            </li>
          </ul>
        </div>
      <?php else: ?>
        <a class="nav-link ms-lg-2 my-1 my-lg-0" href="<?= e($u('/admin/login')) ?>"
          style="color:rgba(255,255,255,.8)!important;">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
      <?php endif; ?>

    </div><!-- /collapse -->
  </div><!-- /container -->
</nav>

<!-- Auto-highlight active nav link based on URL path -->
<script>
  (function () {
    var path = location.pathname.replace(/\/$/, '') || '/';
    document.querySelectorAll('.site-navbar .nav-link[href]').forEach(function (el) {
      var href = el.getAttribute('href').replace(/\/$/, '') || '/';
      if (path === href || (href !== '/admin' && path.startsWith(href))) {
        el.classList.add('active');
      }
    });
  })();
</script>

<!-- ═══════════════════════ MAIN ═══════════════════════ -->
<main class="container site-main">
  <?= $content ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>