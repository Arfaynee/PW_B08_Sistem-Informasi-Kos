<?php
use KosHub\Core\{Auth, Request};
use KosHub\Models\{Kamar, Kos, Penghuni};

$kosRows = (new Kos($pdo))->catalog();
$roomsByKos = (new Kamar($pdo))->groupedByKos();
$myRoom = (new Penghuni($pdo))->currentRoom(Auth::id());
$selectedKos = Request::queryInt('kos');
?>
<section class="page-heading"><div><span class="eyebrow">KATALOG KOS</span><h1>Informasi Kos dan Kamar</h1><p>Lihat nama kos, alamat, deskripsi, foto, kontak pemilik, serta daftar kamar beserta harga dan statusnya.</p></div></section>
<?php if (!$kosRows): ?><div class="empty-state">Belum ada kos yang terdaftar.</div><?php else: ?><div class="tenant-catalog-grid tenant-catalog-grid-full"><?php foreach ($kosRows as $kos): $rooms = $roomsByKos[(int)$kos['id_kos']] ?? []; $isMine = $myRoom && (int)$myRoom['id_kos'] === (int)$kos['id_kos']; ?>
<article class="tenant-catalog-card <?= $selectedKos === (int)$kos['id_kos'] ? 'is-highlighted' : '' ?>" id="kos-<?= (int)$kos['id_kos'] ?>"><div class="tenant-catalog-photo"><img src="<?= e($kos['foto_kos'] ?: 'assets/img/kos/kos-default.jpg') ?>" alt="Foto <?= e($kos['nama_kos']) ?>" loading="lazy"><span class="photo-chip"><?= (int)$kos['kamar_tersedia'] ?> kamar tersedia</span></div><div class="tenant-catalog-body"><span class="eyebrow"><?= $isMine ? 'KOS YANG KAMU TEMPATI' : 'INFORMASI KOS' ?></span><h2><?= e($kos['nama_kos']) ?></h2><p class="tenant-catalog-address">⌖ <?= e($kos['alamat']) ?></p><p class="tenant-catalog-description"><?= e($kos['deskripsi'] ?: 'Informasi kos belum ditambahkan oleh pemilik.') ?></p><div class="tenant-catalog-meta"><span>Pemilik: <strong><?= e($kos['nama_pemilik']) ?></strong></span><span>Kontak: <strong><?= e($kos['hp_pemilik']) ?></strong></span></div>
<?php if ($rooms): ?><div class="table-wrap room-table"><table><thead><tr><th>Kamar</th><th>Harga / bulan</th><th>Status</th></tr></thead><tbody><?php foreach ($rooms as $room): ?><tr><td><strong><?= e($room['nomor_kamar']) ?></strong><?= $isMine && (int)$myRoom['id_kamar'] === (int)$room['id_kamar'] ? ' <small class="muted-text">(kamarmu)</small>' : '' ?></td><td><?= e(money($room['harga'])) ?></td><td><?= status_badge($room['status']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><p class="muted-text">Belum ada data kamar untuk kos ini.</p><?php endif; ?>
<div class="tenant-catalog-footer"><span><?= (int)$kos['jumlah_kamar'] ?> kamar terdaftar · <?= (int)$kos['kamar_tersedia'] ?> tersedia</span><?php if ($isMine): ?><a class="text-link" href="<?= e(url('tenant-complaints')) ?>">Laporkan masalah →</a><?php endif; ?></div></div></article>
<?php endforeach; ?></div><?php endif; ?>
