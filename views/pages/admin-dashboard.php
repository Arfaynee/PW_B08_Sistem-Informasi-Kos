<?php
use KosHub\Models\{Kamar, Keluhan, Kos, PemilikKos, Penghuni};

$kosModel = new Kos($pdo);
$stats = [
  'Pemilik Kos' => (new PemilikKos($pdo))->count(),
  'Kos Terdaftar' => $kosModel->count(),
  'Total Kamar' => (new Kamar($pdo))->count(),
  'Penghuni' => (new Penghuni($pdo))->count(),
  'Keluhan Masuk' => (new Keluhan($pdo))->count(),
];
$latestKos = $kosModel->latest(5);
?>
<section class="page-heading"><div><span class="eyebrow">AREA ADMINISTRATOR</span><h1>Dashboard Admin</h1><p>Pantau pengguna dan seluruh data kos yang terdaftar dalam sistem.</p></div></section>
<div class="stats-grid stats-five"><?php foreach ($stats as $label => $value): ?><article class="stat-card"><span class="stat-icon">▦</span><div><span class="stat-label"><?= e($label) ?></span><strong><?= $value ?></strong></div></article><?php endforeach; ?></div>
<section class="panel section-panel"><div class="section-heading"><div><h2>Kos terbaru terdaftar</h2><p>Data kos yang masuk ke dalam sistem.</p></div><a class="button button-secondary button-small" href="<?= e(url('admin-kos')) ?>">Lihat semua kos</a></div>
  <?php if (!$latestKos): ?><div class="empty-state">Belum ada data kos.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Nama Kos</th><th>Pemilik</th><th>Alamat</th><th>Jumlah Kamar</th></tr></thead><tbody><?php foreach ($latestKos as $row): ?><tr><td><strong><?= e($row['nama_kos']) ?></strong></td><td><?= e($row['nama_pemilik']) ?></td><td><?= e($row['alamat']) ?></td><td><?= (int)$row['jumlah_kamar'] ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</section>
