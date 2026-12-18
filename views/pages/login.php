<section class="auth-wrap"><div class="auth-intro"><span class="eyebrow">SELAMAT DATANG KEMBALI</span><h1>Masuk ke<br><em>KosHub.</em></h1><p>Gunakan akun sesuai peran untuk mengakses layanan sistem informasi manajemen kos.</p><div class="auth-side-note"><strong>Akun demo tersedia</strong><span>Admin, Pemilik Kos, dan Penghuni dapat dicoba setelah database di-import.</span></div></div>
  <div class="panel auth-card"><div class="panel-heading"><h2>Login akun</h2><p>Masukkan username, password, dan jenis akun.</p></div>
    <form method="post" class="form-stack" data-validate><?= csrf_field() ?><input type="hidden" name="action" value="login"><input type="hidden" name="return_page" value="login">
      <label class="field"><span>Jenis akun</span><select name="role" required><option value="">Pilih jenis akun</option><option value="admin" <?= (($_GET['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin / Pemilik Web</option><option value="owner" <?= (($_GET['role'] ?? '') === 'owner') ? 'selected' : '' ?>>Pemilik Kos</option><option value="tenant" <?= (($_GET['role'] ?? '') === 'tenant') ? 'selected' : '' ?>>Penghuni</option></select></label>
      <label class="field"><span>Username</span><input type="text" name="username" autocomplete="username" required placeholder="Masukkan username"></label>
      <label class="field"><span>Password</span><input type="password" name="password" autocomplete="current-password" required placeholder="Masukkan password"></label>
      <button class="button button-primary button-full" type="submit">Masuk <span>→</span></button>
    </form>
    <div class="auth-links"><span>Belum memiliki akun?</span><a href="<?= e(url('register-owner')) ?>">Daftar pemilik kos</a><a href="<?= e(url('register-tenant')) ?>">Daftar penghuni</a></div>
    <details class="demo-accounts"><summary>Lihat akun demo</summary><div><p><b>Admin:</b> admin / admin123</p><p><b>Pemilik:</b> pemilik1 / password123</p><p><b>Penghuni:</b> penghuni1 / password123</p></div></details>
  </div>
</section>
