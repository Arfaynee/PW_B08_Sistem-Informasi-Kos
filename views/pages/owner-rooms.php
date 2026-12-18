<?php
use KosHub\Core\{Auth, Request};
use KosHub\Models\{Kamar, Kos};

$kamarModel = new Kamar($pdo);
$kosRows = (new Kos($pdo))->forOwner(Auth::id());
$roomRows = $kamarModel->forOwner(Auth::id());
$editId = Request::queryInt('edit');
$editRoom = $editId ? $kamarModel->findForOwner($editId, Auth::id()) : null;
?>
<section class="page-heading"><div><span class="eyebrow">PENGELOLAAN KAMAR</span><h1>Data Kamar</h1><p>Tambah kamar, ubah nomor dan harga, serta atur status kamar. Status <b>Terisi</b> diatur otomatis saat penghuni ditempatkan.</p></div></section>
<div class="two-column-layout rooms-layout">
  <section class="panel section-panel form-panel">
    <?php if ($editRoom): ?>
    <div class="panel-heading"><h2>Ubah Kamar <?= e($editRoom['nomor_kamar']) ?></h2><p><?= e($editRoom['nama_kos']) ?></p></div>
    <form method="post" class="form-stack" data-validate data-disable-submit><?= csrf_field() ?><input type="hidden" name="action" value="update-room"><input type="hidden" name="return_page" value="owner-rooms"><input type="hidden" name="id_kamar" value="<?= (int)$editRoom['id_kamar'] ?>">
      <label class="field"><span>Nomor Kamar</span><input name="nomor_kamar" required maxlength="30" pattern="[A-Za-z0-9 \-]{1,30}" value="<?= e($editRoom['nomor_kamar']) ?>"></label>
      <label class="field"><span>Harga per Bulan (Rp)</span><input name="harga" type="number" min="1" step="1000" required value="<?= (int)$editRoom['harga'] ?>"></label>
      <div class="form-actions"><button class="button button-primary" type="submit">Simpan Perubahan</button><a class="button button-secondary" href="<?= e(url('owner-rooms')) ?>">Batal</a></div>
    </form>
    <?php else: ?>
    <div class="panel-heading"><h2>Tambah Kamar</h2><p>Kamar akan terhubung dengan kos yang dipilih.</p></div>
    <?php if (!$kosRows): ?><div class="empty-state">Tambahkan informasi kos terlebih dahulu sebelum membuat kamar.</div><a class="button button-primary" href="<?= e(url('owner-kos')) ?>">Tambah Kos</a><?php else: ?>
    <form method="post" class="form-stack" data-validate data-disable-submit><?= csrf_field() ?><input type="hidden" name="action" value="create-room"><input type="hidden" name="return_page" value="owner-rooms">
      <label class="field"><span>Nama Kos</span><select name="id_kos" required><option value="">Pilih kos</option><?php foreach ($kosRows as $kos): ?><option value="<?= (int)$kos['id_kos'] ?>"><?= e($kos['nama_kos']) ?></option><?php endforeach; ?></select></label>
      <label class="field"><span>Nomor Kamar</span><input name="nomor_kamar" required maxlength="30" pattern="[A-Za-z0-9 \-]{1,30}" placeholder="Contoh: A-105"></label>
      <label class="field"><span>Harga per Bulan (Rp)</span><input name="harga" type="number" min="1" step="1000" required placeholder="750000"></label>
      <label class="field"><span>Status Awal</span><select name="status"><option value="tersedia">Tersedia</option><option value="perbaikan">Perbaikan</option></select></label>
      <button class="button button-primary" type="submit">Simpan Kamar</button>
    </form><?php endif; ?>
    <?php endif; ?>
  </section>
  <section class="panel section-panel"><div class="section-heading"><div><h2>Daftar Kamar Saya</h2><p><?= count($roomRows) ?> kamar dari seluruh kos milik kamu.</p></div></div>
    <?php if (!$roomRows): ?><div class="empty-state">Belum ada kamar. Tambahkan kamar menggunakan formulir.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Kos</th><th>Nomor</th><th>Harga</th><th>Status</th><th>Ubah Status</th><th>Aksi</th></tr></thead><tbody>
    <?php foreach ($roomRows as $room): $occupied = !empty($room['nama_penghuni']); ?>
      <tr><td><?= e($room['nama_kos']) ?></td><td><strong><?= e($room['nomor_kamar']) ?></strong></td><td><?= e(money($room['harga'])) ?></td><td><?= status_badge($room['status']) ?></td>
      <td><?php if ($occupied): ?><span class="muted-text">Dihuni <?= e($room['nama_penghuni']) ?></span><?php else: ?><form method="post" class="status-form"><?= csrf_field() ?><input type="hidden" name="action" value="update-room-status"><input type="hidden" name="return_page" value="owner-rooms"><input type="hidden" name="id_kamar" value="<?= (int)$room['id_kamar'] ?>"><select name="status" aria-label="Status <?= e($room['nomor_kamar']) ?>"><option value="tersedia" <?= $room['status']==='tersedia'?'selected':'' ?>>Tersedia</option><option value="perbaikan" <?= $room['status']==='perbaikan'?'selected':'' ?>>Perbaikan</option></select><button class="button button-secondary button-xs">Simpan</button></form><?php endif; ?></td>
      <td><div class="item-actions item-actions-flat"><a class="button button-secondary button-xs" href="<?= e(url('owner-rooms', ['edit' => (int)$room['id_kamar']])) ?>">Edit</a><?php if (!$occupied): ?><form method="post" data-confirm="Hapus kamar <?= e($room['nomor_kamar']) ?>?"><?= csrf_field() ?><input type="hidden" name="action" value="delete-room"><input type="hidden" name="return_page" value="owner-rooms"><input type="hidden" name="id_kamar" value="<?= (int)$room['id_kamar'] ?>"><button class="button button-danger button-xs">Hapus</button></form><?php endif; ?></div></td></tr>
    <?php endforeach; ?></tbody></table></div><?php endif; ?>
  </section>
</div>
