<section class="auth-wrap"><div class="auth-intro"><span class="eyebrow">REGISTRASI PENGHUNI</span><h1>Buat akun<br><em>dan jelajahi kos.</em></h1><p>Daftar menggunakan data diri terlebih dahulu. Setelah login, kamu dapat melihat informasi kos dan kamar. Berikan username-mu kepada pemilik kos agar ditempatkan di kamar.</p><div class="auth-side-note"><strong>Belum perlu memilih kamar</strong><span>Pemilik kos akan menempatkanmu ke kamar menggunakan username akun ini.</span></div></div>
  <div class="panel auth-card"><div class="panel-heading"><h2>Daftar akun penghuni</h2><p>Lengkapi data diri untuk membuat akun KosHub.</p></div>
    <form method="post" class="form-stack" data-validate><?= csrf_field() ?><input type="hidden" name="action" value="register-tenant"><input type="hidden" name="return_page" value="register-tenant">
      <label class="field"><span>Nama lengkap</span><input name="nama_penghuni" required maxlength="100" placeholder="Nama lengkap"></label>
      <label class="field"><span>Username</span><input name="username" required minlength="4" maxlength="50" pattern="[A-Za-z0-9_.\-]{4,50}" placeholder="Buat username"></label>
      <label class="field"><span>Nomor HP</span><input name="no_hp" required maxlength="20" inputmode="tel" pattern="[0-9+ \-]{8,20}" placeholder="08xxxxxxxxxx"></label>
      <label class="field"><span>Password</span><input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter"></label>
      <button class="button button-primary button-full" type="submit">Buat Akun Penghuni <span>→</span></button>
    </form><div class="auth-links"><span>Sudah memiliki akun?</span><a href="<?= e(url('login', ['role'=>'tenant'])) ?>">Login penghuni</a></div>
  </div>
</section>
