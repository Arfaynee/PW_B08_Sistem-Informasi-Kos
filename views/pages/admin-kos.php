<?php
use KosHub\Models\Kos;

$rows = (new Kos($pdo))->catalog();
?>
<section class="page-heading"><div><span class="eyebrow">PEMANTAUAN DATA</span><h1>Data Kos Terdaftar</h1><p>Seluruh informasi kos yang dimasukkan oleh pemilik kos.</p></div></section>
<section class="panel section-panel"><div class="section-heading"><div><h2>Daftar seluruh kos</h2><p><?= count($rows) ?> kos terdaftar dalam sistem.</p></div></div>
<?php if (!$rows): ?><div class="empty-state">Belum ada kos terdaftar.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Nama Kos</th><th>Pemilik</th><th>Alamat</th><th>Total Kamar</th><th>Tersedia</th><th>Deskripsi</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><strong><?= e($r['nama_kos']) ?></strong></td><td><?= e($r['nama_pemilik']) ?></td><td><?= e($r['alamat']) ?></td><td><?= (int)$r['jumlah_kamar'] ?></td><td><?= (int)$r['kamar_tersedia'] ?></td><td><?= e($r['deskripsi']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
