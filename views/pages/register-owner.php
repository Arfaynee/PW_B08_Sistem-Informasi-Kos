<section class="auth-wrap"><div class="auth-intro"><span class="eyebrow">REGISTRASI PEMILIK KOS</span><h1>Kelola kos<br><em>milikmu.</em></h1><p>Buat akun pemilik kos agar dapat menambahkan informasi kos, mengelola kamar dan penghuni, serta menangani keluhan.</p></div>
  <div class="panel auth-card"><div class="panel-heading"><h2>Daftar pemilik kos</h2><p>Buat akun terlebih dahulu. Data kos dapat ditambahkan setelah login.</p></div>
    <form method="post" class="form-stack" data-validate><?= csrf_field() ?><input type="hidden" name="action" value="register-owner"><input type="hidden" name="return_page" value="register-owner">
      <label class="field"><span>Nama lengkap</span><input name="nama_pemilik" required maxlength="100" placeholder="Nama pemilik kos"></label>
      <label class="field"><span>Username</span><input name="username" required minlength="4" maxlength="50" pattern="[A-Za-z0-9_.\-]{4,50}" placeholder="Contoh: pemilikbaru"></label>
      <label class="field"><span>Nomor HP</span><input name="no_hp" required maxlength="20" inputmode="tel" pattern="[0-9+ \-]{8,20}" placeholder="08xxxxxxxxxx"></label>
      <label class="field"><span>Password</span><input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter"></label>
      <button class="button button-primary button-full" type="submit">Buat Akun Pemilik <span>→</span></button>
    </form><div class="auth-links"><span>Sudah memiliki akun?</span><a href="<?= e(url('login', ['role'=>'owner'])) ?>">Login pemilik kos</a></div>
  </div>
</section>
