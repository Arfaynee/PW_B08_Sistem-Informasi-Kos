<?php
use KosHub\Core\Auth;
use KosHub\Models\{Kamar, Keluhan, Kos, Penghuni};

$id = Auth::id();
$kosModel = new Kos($pdo);
$keluhanModel = new Keluhan($pdo);
$stats = [
  ['⌂', 'Kos Saya', $kosModel->countByOwner($id)],
  ['▤', 'Total Kamar', (new Kamar($pdo))->countByOwner($id)],
  ['♙', 'Penghuni', (new Penghuni($pdo))->countByOwner($id)],
  ['✉', 'Keluhan Masuk', $keluhanModel->countByOwner($id)],
];
$myKos = $kosModel->forOwner($id);
$recentRows = $keluhanModel->forOwner($id, 5);
?>
<section class="page-heading"><div><span class="eyebrow">AREA PEMILIK KOS</span><h1>Halo, <?= e($user['name']) ?>.</h1><p>Kelola hanya data kos, kamar, penghuni, dan keluhan yang terhubung dengan akunmu.</p></div><a class="button button-primary" href="<?= e(url('owner-kos')) ?>">+ Tambah Informasi Kos</a></section>
<div class="stats-grid"><?php foreach ($stats as [$icon, $label, $value]): ?><article class="stat-card"><span class="stat-icon"><?= e($icon) ?></span><div><span class="stat-label"><?= e($label) ?></span><strong><?= (int)$value ?></strong></div></article><?php endforeach; ?></div>
<section class="panel section-panel"><div class="section-heading"><div><h2>Kos yang dikelola</h2><p>Data kos milik akun lain tidak dapat dilihat atau diubah dari akun ini.</p></div><a class="text-link" href="<?= e(url('owner-kos')) ?>">Kelola kos →</a></div>
<?php if (!$myKos): ?><div class="empty-state">Kamu belum menambahkan data kos. <a href="<?= e(url('owner-kos')) ?>">Tambah kos pertama</a>.</div><?php else: ?><div class="kos-list-grid"><?php foreach ($myKos as $kos): ?><article class="kos-list-card"><img class="kos-list-photo" src="<?= e($kos['foto_kos'] ?: 'assets/img/kos/kos-default.jpg') ?>" alt="Foto <?= e($kos['nama_kos']) ?>" loading="lazy"><h3><?= e($kos['nama_kos']) ?></h3><p><?= e($kos['alamat']) ?></p><small><?= e($kos['deskripsi']) ?></small></article><?php endforeach; ?></div><?php endif; ?></section>
<section class="panel section-panel"><div class="section-heading"><div><h2>Keluhan terbaru</h2><p>Keluhan dari penghuni kos yang kamu kelola.</p></div><a class="text-link" href="<?= e(url('owner-complaints')) ?>">Lihat semua →</a></div>
<?php if (!$recentRows): ?><div class="empty-state">Belum ada keluhan dari penghuni.</div><?php else: ?><div class="simple-list"><?php foreach ($recentRows as $r): ?><div class="simple-list-item"><div><strong><?= e($r['nama_penghuni']) ?> · <?= e($r['nama_kos']) ?></strong><p><?= e(excerpt($r['isi_keluhan'])) ?></p><small><?= e($r['tanggal']) ?></small></div><?= status_badge($r['status']) ?></div><?php endforeach; ?></div><?php endif; ?></section>
