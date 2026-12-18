<?php
use KosHub\Core\Auth;
use KosHub\Core\Router;

$role = Auth::role();
$navGroups = [
  'admin' => [
    ['label' => 'UTAMA', 'items' => [['admin-dashboard','Dashboard','▦'],['admin-users','Kelola Pengguna','♙'],['admin-kos','Data Kos','⌂']]],
  ],
  'owner' => [
    ['label' => 'PENGELOLAAN', 'items' => [['owner-dashboard','Dashboard','▦'],['owner-kos','Data Kos','⌂'],['owner-rooms','Data Kamar','▤'],['owner-residents','Data Penghuni','♙'],['owner-complaints','Keluhan','✉']]],
  ],
  'tenant' => [
    ['label' => 'LAYANAN PENGHUNI', 'items' => [['tenant-dashboard','Dashboard','▦'],['tenant-kos','Informasi Kos','⌂'],['tenant-complaints','Keluhan Saya','✉']]],
  ],
];
$nav = $role ? ($navGroups[$role] ?? []) : [];
$title = Router::title($page);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Sistem Informasi Manajemen Kos Berbasis Web">
  <title><?= e($title) ?> | KosHub</title>
  <link rel="icon" type="image/png" href="assets/img/koshub-logo.png">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/app.js" defer></script>
</head>
<body>
<?php if ($user): ?>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= e(url(Auth::dashboardPage())) ?>"><span class="brand-mark"><img src="assets/img/koshub-logo.png" alt="" aria-hidden="true"></span><span><b>KosHub</b><small>Sistem Informasi Kos</small></span></a>
    <div class="sidebar-caption">MENU UTAMA</div>
    <nav class="side-nav" aria-label="Navigasi utama">
      <?php foreach ($nav as $group): ?>
        <div class="nav-group-label"><?= e($group['label']) ?></div>
        <?php foreach ($group['items'] as [$target, $label, $icon]): ?>
          <a class="nav-item <?= $page === $target ? 'active' : '' ?>" href="<?= e(url($target)) ?>"><span class="nav-icon"><?= e($icon) ?></span><?= e($label) ?></a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-spacer"></div>
    <div class="sidebar-user"><div class="avatar"><?= e(strtoupper(mb_substr((string)$user['name'],0,1))) ?></div><div class="user-meta"><strong><?= e($user['name']) ?></strong><small><?= e(Auth::roleLabel()) ?></small></div></div>
    <form method="post" class="logout-form"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button class="logout-button" type="submit">↪ Keluar</button></form>
  </aside>
  <div class="sidebar-backdrop" id="sidebar-backdrop"></div>
  <section class="main-column">
    <header class="topbar"><button class="mobile-menu" id="mobile-menu" type="button" aria-label="Buka menu">☰</button><div class="breadcrumb"><span>Sistem Informasi Kos</span><b>/</b><strong><?= e($title) ?></strong></div><div class="topbar-right"><span class="date-label"><?= e(date('d F Y')) ?></span><span class="top-avatar"><?= e(strtoupper(mb_substr((string)$user['name'],0,1))) ?></span><span class="top-user"><strong><?= e($user['name']) ?></strong><small><?= e(Auth::roleLabel()) ?></small></span></div></header>
    <main class="content">
      <?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?>" role="status"><span><?= $flashMessage['type'] === 'success' ? '✓' : '!' ?></span><?= e($flashMessage['message']) ?><button type="button" class="alert-close" aria-label="Tutup">×</button></div><?php endif; ?>
      <?php include $pageFile; ?>
    </main>
    <footer class="footer"><span>KosHub · Sistem Informasi Manajemen Kos</span><span>Kelompok 8 · Pemrograman Web · 2025B</span></footer>
  </section>
</div>
<?php else: ?>
<header class="public-header"><a class="brand" href="<?= e(url('home')) ?>"><span class="brand-mark"><img src="assets/img/koshub-logo.png" alt="" aria-hidden="true"></span><span><b>KosHub</b><small>Sistem Informasi Kos</small></span></a><nav class="public-nav" aria-label="Navigasi utama"><a class="public-nav-home" href="<?= e(url('home')) ?>">Beranda</a><a class="button button-secondary button-small public-nav-login" href="<?= e(url('login', ['role' => 'owner'])) ?>">Login</a><a class="button button-secondary button-small public-nav-owner" href="<?= e(url('register-owner')) ?>">Daftar Pemilik Kos</a><a class="button button-primary button-small public-nav-tenant" href="<?= e(url('register-tenant')) ?>">Daftar Akun Penghuni</a></nav></header>
<main class="public-main">
  <?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?>" role="status"><span><?= $flashMessage['type'] === 'success' ? '✓' : '!' ?></span><?= e($flashMessage['message']) ?><button type="button" class="alert-close" aria-label="Tutup">×</button></div><?php endif; ?>
  <?php include $pageFile; ?>
</main>
<footer class="public-footer">KosHub · Sistem Informasi Manajemen Kos Berbasis Web</footer>
<?php endif; ?>
</body>
</html>
