<?php
use KosHub\Core\Auth;
use KosHub\Models\{Keluhan, Penghuni};

$myComplaints = (new Keluhan($pdo))->forTenant(Auth::id());
$myRoom = (new Penghuni($pdo))->currentRoom(Auth::id());
?>
<section class="page-heading"><div><span class="eyebrow">LAYANAN PENGHUNI</span><h1>Keluhan Saya</h1><p>Sampaikan kendala kepada pemilik kos yang kamu tempati dan pantau status penanganannya.</p></div></section>
<div class="two-column-layout complaint-layout">
  <section class="panel section-panel form-panel"><div class="panel-heading"><h2>Ajukan Keluhan</h2><p>Keluhan otomatis dikirim ke pemilik kos tempat kamu tinggal.</p></div>
    <?php if (!$myRoom): ?><div class="empty-state">Kamu belum menempati kamar, sehingga keluhan belum dapat dikirim. Berikan username <b><?= e($user['username']) ?></b> kepada pemilik kos agar kamu ditempatkan di kamar.</div><?php else: ?>
    <form method="post" class="form-stack" data-validate data-disable-submit><?= csrf_field() ?><input type="hidden" name="action" value="submit-complaint"><input type="hidden" name="return_page" value="tenant-complaints">
      <label class="field"><span>Kos tujuan</span><input value="<?= e($myRoom['nama_kos']) ?> · Kamar <?= e($myRoom['nomor_kamar']) ?>" readonly></label>
      <label class="field"><span>Isi Keluhan</span><textarea name="isi_keluhan" rows="7" minlength="10" maxlength="2000" required placeholder="Jelaskan masalah secara singkat dan jelas."></textarea><small>Minimal 10 karakter dan maksimal 2.000 karakter.</small></label>
      <button class="button button-primary" type="submit">Kirim Keluhan</button>
    </form><?php endif; ?>
  </section>
  <section class="panel section-panel"><div class="panel-heading"><h2>Riwayat Keluhan</h2><p><?= count($myComplaints) ?> keluhan pernah kamu ajukan.</p></div>
    <?php if (!$myComplaints): ?><div class="empty-state">Kamu belum pernah mengajukan keluhan.</div><?php else: ?><div class="complaint-list"><?php foreach ($myComplaints as $c): ?><article class="complaint-card"><div class="complaint-head"><div><span class="complaint-id">#KEL-<?= (int)$c['id_keluhan'] ?> · <?= e($c['tanggal']) ?></span><h3><?= e($c['nama_kos'] ?: 'Kos terkait') ?></h3></div><?= status_badge($c['status']) ?></div><p><?= nl2br(e($c['isi_keluhan'])) ?></p></article><?php endforeach; ?></div><?php endif; ?>
  </section>
</div>
