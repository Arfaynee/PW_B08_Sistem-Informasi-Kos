<?php
use KosHub\Models\Kos;

$kosRows = (new Kos($pdo))->catalog();
?>
<section class="public-hero">
  <div class="hero-copy"><span class="eyebrow">SISTEM INFORMASI MANAJEMEN KOS</span><h1>Kelola kos dengan<br><em>lebih mudah dan teratur.</em></h1><p>Informasi kos, kamar, penghuni, dan keluhan berada dalam satu sistem berbasis web.</p></div>
  <div class="hero-illustration hero-brand-visual" aria-label="Identitas KosHub">
    <div class="hero-brand-orbit" aria-hidden="true"></div>
    <div class="hero-brand-card">
      <div class="hero-brand-kicker"><span></span> PLATFORM PENGELOLAAN KOS</div>
      <div class="hero-brand-lockup">
        <div class="hero-brand-logo"><img src="assets/img/koshub-logo.png" alt="Logo KosHub"></div>
        <div class="hero-brand-wording"><strong>KosHub</strong><small>SISTEM INFORMASI KOS</small></div>
      </div>
      <p>Kelola informasi kos, kamar, dan penghuni dari satu tempat.</p>
      <div class="hero-brand-divider"></div>
      <div class="hero-brand-features">
        <span><b>01</b> Informasi Kos</span>
        <span><b>02</b> Data Kamar</span>
        <span><b>03</b> Penghuni</span>
      </div>
    </div>
  </div>
</section>
<section class="section-block"><div class="section-heading"><div><span class="eyebrow">INFORMASI PUBLIK</span><h2>Kos yang terdaftar</h2><p>Informasi kos dan kamar yang tersedia untuk calon penghuni.</p></div><a class="text-link" href="<?= e(url('register-tenant')) ?>">Daftar sebagai penghuni →</a></div>
  <?php if (!$kosRows): ?><div class="empty-state">Belum ada kos yang terdaftar.</div><?php else: ?><div class="public-kos-grid">
    <?php foreach ($kosRows as $kos): ?>
      <article class="public-kos-card"><div class="public-kos-photo"><img src="<?= e($kos['foto_kos'] ?: 'assets/img/kos/kos-default.jpg') ?>" alt="Foto <?= e($kos['nama_kos']) ?>" loading="lazy"></div><div class="kos-card-top"><span class="kos-symbol">⌂</span><span class="badge badge-success"><?= (int)$kos['kamar_tersedia'] ?> tersedia</span></div><h3><?= e($kos['nama_kos']) ?></h3><p class="kos-address">⌖ <?= e($kos['alamat']) ?></p><p class="kos-description"><?= e($kos['deskripsi'] ?: 'Informasi kos dari pemilik.') ?></p><div class="kos-card-meta"><span><?= (int)$kos['jumlah_kamar'] ?> kamar</span><span>Pemilik: <?= e($kos['nama_pemilik']) ?></span></div></article>
    <?php endforeach; ?>
  </div><?php endif; ?>
</section>
