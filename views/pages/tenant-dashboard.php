<?php
use KosHub\Core\Auth;
use KosHub\Models\{Kamar, Keluhan, Kos, Penghuni};

$kosRows = (new Kos($pdo))->catalog();
$availableRooms = (new Kamar($pdo))->countAvailable();
$complaintCount = (new Keluhan($pdo))->countByTenant(Auth::id());
$myRoom = (new Penghuni($pdo))->currentRoom(Auth::id());
?>
<section class="page-heading"><div><span class="eyebrow">AREA PENGHUNI</span><h1>Halo, <?= e($user['name']) ?>.</h1><p>Selamat datang di KosHub. Lihat informasi kamarmu, katalog kos, dan sampaikan keluhan kepada pemilik kos.</p></div><a class="button button-primary" href="<?= e(url('tenant-kos')) ?>">Jelajahi Semua Kos →</a></section>
<?php if ($myRoom): ?>
<section class="tenant-hero"><div><span class="eyebrow">KAMAR SAYA</span><h2><?= e($myRoom['nama_kos']) ?></h2><p>⌖ <?= e($myRoom['alamat']) ?> · Pemilik: <?= e($myRoom['nama_pemilik']) ?> (<?= e($myRoom['hp_pemilik']) ?>)</p></div><div class="tenant-room"><small>Nomor kamar</small><strong><?= e($myRoom['nomor_kamar']) ?></strong><small><?= e(money($myRoom['harga'])) ?> / bulan</small></div></section>
<?php else: ?>
<div class="empty-state notice-state">Kamu belum menempati kamar. Hubungi pemilik kos dan berikan username <b><?= e($user['username']) ?></b> agar pemilik dapat menempatkanmu ke kamar.</div>
<?php endif; ?>
<div class="stats-grid stats-three"><article class="stat-card"><span class="stat-icon">⌂</span><div><span class="stat-label">Kos Terdaftar</span><strong><?= count($kosRows) ?></strong></div></article><article class="stat-card"><span class="stat-icon">▤</span><div><span class="stat-label">Kamar Tersedia</span><strong><?= $availableRooms ?></strong></div></article><article class="stat-card"><span class="stat-icon">✉</span><div><span class="stat-label">Keluhan Saya</span><strong><?= $complaintCount ?></strong></div></article></div>
<section class="section-block tenant-catalog-section"><div class="section-heading"><div><span class="eyebrow">KATALOG HUNIAN</span><h2>Daftar kos untuk kamu</h2><p>Pilih kos untuk melihat informasi lengkap beserta daftar kamarnya.</p></div><a class="text-link" href="<?= e(url('tenant-kos')) ?>">Lihat semua kos →</a></div>
<?php if (!$kosRows): ?><div class="empty-state">Belum ada kos yang terdaftar. Silakan cek kembali nanti.</div><?php else: ?><div class="tenant-catalog-grid"><?php foreach ($kosRows as $kos): ?>
<article class="tenant-catalog-card"><div class="tenant-catalog-photo"><img src="<?= e($kos['foto_kos'] ?: 'assets/img/kos/kos-default.jpg') ?>" alt="Foto <?= e($kos['nama_kos']) ?>" loading="lazy"><span class="photo-chip"><?= (int)$kos['kamar_tersedia'] ?> kamar tersedia</span></div><div class="tenant-catalog-body"><span class="eyebrow">KOS TERDAFTAR</span><h3><?= e($kos['nama_kos']) ?></h3><p class="tenant-catalog-address">⌖ <?= e($kos['alamat']) ?></p><p class="tenant-catalog-description"><?= e($kos['deskripsi'] ?: 'Informasi kos belum ditambahkan oleh pemilik.') ?></p><div class="tenant-catalog-meta"><span>Pemilik: <strong><?= e($kos['nama_pemilik']) ?></strong></span><span><?= (int)$kos['jumlah_kamar'] ?> kamar total</span></div><a class="button button-secondary button-small" href="<?= e(url('tenant-kos', ['kos' => (int)$kos['id_kos']])) ?>#kos-<?= (int)$kos['id_kos'] ?>">Lihat Informasi Kos →</a></div></article>
<?php endforeach; ?></div><?php endif; ?></section>
