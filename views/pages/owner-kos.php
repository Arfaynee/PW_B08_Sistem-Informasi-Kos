<?php
use KosHub\Core\{Auth, Request};
use KosHub\Models\Kos;

$kosModel = new Kos($pdo);
$editId = Request::queryInt('edit');
$editKos = $editId ? $kosModel->findForOwner($editId, Auth::id()) : null;
$kosRows = $kosModel->forOwner(Auth::id());
?>
<section class="page-heading"><div><span class="eyebrow">PENGELOLAAN INFORMASI</span><h1>Data Kos</h1><p>Kelola nama, alamat, deskripsi, dan foto kos yang terhubung dengan akunmu. Data kos milik pemilik lain tidak ditampilkan di sini.</p></div></section>
<div class="two-column-layout">
  <section class="panel section-panel form-panel"><div class="panel-heading"><h2><?= $editKos ? 'Ubah Informasi Kos Milik Saya' : 'Tambah Kos Milik Saya' ?></h2><p>Informasi ini akan disimpan dengan ID pemilik yang sedang login.</p></div>
    <form method="post" enctype="multipart/form-data" class="form-stack" data-validate><?= csrf_field() ?><input type="hidden" name="action" value="<?= $editKos ? 'update-kos' : 'create-kos' ?>"><input type="hidden" name="return_page" value="owner-kos"><?php if ($editKos): ?><input type="hidden" name="id_kos" value="<?= (int)$editKos['id_kos'] ?>"><?php endif; ?>
      <label class="field"><span>Nama Kos</span><input name="nama_kos" required maxlength="120" value="<?= e($editKos['nama_kos'] ?? '') ?>" placeholder="Contoh: Kos Melati"></label>
      <label class="field"><span>Alamat Kos</span><textarea name="alamat" required rows="3" placeholder="Alamat lengkap kos"><?= e($editKos['alamat'] ?? '') ?></textarea></label>
      <label class="field"><span>Deskripsi</span><textarea name="deskripsi" rows="4" placeholder="Jelaskan fasilitas dan informasi kos"><?= e($editKos['deskripsi'] ?? '') ?></textarea></label>
      <?php if (!empty($editKos['foto_kos'])): ?><div class="current-kos-photo"><img src="<?= e($editKos['foto_kos']) ?>" alt="Foto <?= e($editKos['nama_kos']) ?> saat ini"><span>Foto saat ini</span></div><?php endif; ?>
      <label class="field"><span>Foto Kos <?= $editKos ? '(opsional, jika ingin mengganti)' : '(opsional)' ?></span><input type="file" name="foto_kos" accept="image/jpeg,image/png,image/webp"><small>Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</small></label>
      <div class="form-actions"><button class="button button-primary" type="submit"><?= $editKos ? 'Simpan Perubahan' : 'Tambah Kos' ?></button><?php if ($editKos): ?><a class="button button-secondary" href="<?= e(url('owner-kos')) ?>">Batal</a><?php endif; ?></div>
    </form>
  </section>
  <section class="panel section-panel"><div class="panel-heading"><h2>Daftar Kos Milik Saya</h2><p><?= count($kosRows) ?> kos terhubung dengan akun ini. Kos pemilik lain tidak akan muncul.</p></div>
    <?php if (!$kosRows): ?><div class="empty-state">Belum ada data kos yang ditambahkan.</div><?php else: ?><div class="kos-owner-list"><?php foreach ($kosRows as $kos): ?><article class="kos-owner-item"><img class="kos-owner-thumb" src="<?= e($kos['foto_kos'] ?: 'assets/img/kos/kos-default.jpg') ?>" alt="Foto <?= e($kos['nama_kos']) ?>" loading="lazy"><div class="kos-owner-copy"><strong><?= e($kos['nama_kos']) ?></strong><p><?= e($kos['alamat']) ?></p><small><?= e($kos['deskripsi']) ?></small></div><div class="item-actions"><a class="button button-secondary button-xs" href="<?= e(url('owner-kos', ['edit'=>(int)$kos['id_kos']])) ?>">Edit</a><form method="post" data-confirm="Hapus kos ini? Kos yang masih memiliki data kamar tidak dapat dihapus."><?= csrf_field() ?><input type="hidden" name="action" value="delete-kos"><input type="hidden" name="return_page" value="owner-kos"><input type="hidden" name="id_kos" value="<?= (int)$kos['id_kos'] ?>"><button class="button button-danger button-xs">Hapus</button></form></div></article><?php endforeach; ?></div><?php endif; ?>
  </section>
</div>
