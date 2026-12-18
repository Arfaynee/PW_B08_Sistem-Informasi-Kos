<?php
use KosHub\Core\Auth;
use KosHub\Models\{Kamar, Penghuni};

$residents = (new Penghuni($pdo))->forOwner(Auth::id());
$availableRooms = (new Kamar($pdo))->availableForOwner(Auth::id());
?>
<section class="page-heading"><div><span class="eyebrow">DATA PENGHUNI</span><h1>Kelola Penghuni</h1><p>Tempatkan penghuni ke kamar, perbarui datanya, dan lakukan check-out ketika penghuni keluar.</p></div></section>
<div class="two-column-layout">
  <section class="panel section-panel form-panel"><div class="panel-heading"><h2>Tempatkan Penghuni</h2><p>Penghuni mendaftar sendiri di halaman registrasi, lalu memberikan username-nya kepada kamu.</p></div>
    <?php if (!$availableRooms): ?><div class="empty-state">Belum ada kamar berstatus tersedia. Tambahkan kamar atau ubah status kamar di menu Data Kamar.</div><?php else: ?>
    <form method="post" class="form-stack" data-validate data-disable-submit><?= csrf_field() ?><input type="hidden" name="action" value="assign-resident"><input type="hidden" name="return_page" value="owner-residents">
      <label class="field"><span>Username Penghuni</span><input name="username" required minlength="4" maxlength="50" pattern="[A-Za-z0-9_.\-]{4,50}" placeholder="Contoh: penghunibaru"><small>Akun penghuni harus sudah terdaftar dan belum menempati kamar.</small></label>
      <label class="field"><span>Kamar Tersedia</span><select name="id_kamar" required><option value="">Pilih kamar</option><?php foreach ($availableRooms as $room): ?><option value="<?= (int)$room['id_kamar'] ?>"><?= e($room['nama_kos']) ?> · <?= e($room['nomor_kamar']) ?> (<?= e(money($room['harga'])) ?>)</option><?php endforeach; ?></select></label>
      <button class="button button-primary" type="submit">Tempatkan ke Kamar</button>
    </form><?php endif; ?>
  </section>
  <section class="panel section-panel"><div class="section-heading"><div><h2>Daftar Penghuni</h2><p><?= count($residents) ?> penghuni menempati kos milikmu.</p></div></div>
  <?php if (!$residents): ?><div class="empty-state">Belum ada penghuni. Tempatkan penghuni melalui formulir di samping.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Penghuni</th><th>Kos / Kamar</th><th>Perbarui Data</th><th>Aksi</th></tr></thead><tbody><?php foreach ($residents as $r): ?><tr><td><strong><?= e($r['nama_penghuni']) ?></strong><br><small class="muted-text">@<?= e($r['username']) ?></small></td><td><?= e($r['nama_kos']) ?> · <?= e($r['nomor_kamar']) ?></td><td><form method="post" class="inline-edit-form"><?= csrf_field() ?><input type="hidden" name="action" value="update-resident"><input type="hidden" name="return_page" value="owner-residents"><input type="hidden" name="id_penghuni" value="<?= (int)$r['id_penghuni'] ?>"><input name="nama_penghuni" value="<?= e($r['nama_penghuni']) ?>" required aria-label="Nama penghuni"><input name="no_hp" value="<?= e($r['no_hp']) ?>" required aria-label="Nomor HP"><button class="button button-secondary button-xs">Simpan</button></form></td><td><form method="post" data-confirm="Check-out <?= e($r['nama_penghuni']) ?>? Kamar akan kembali tersedia, akun dan riwayat keluhan tetap tersimpan."><?= csrf_field() ?><input type="hidden" name="action" value="checkout-resident"><input type="hidden" name="return_page" value="owner-residents"><input type="hidden" name="id_penghuni" value="<?= (int)$r['id_penghuni'] ?>"><button class="button button-danger button-xs">Check-out</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
</div>
