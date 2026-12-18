<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Koneksi Database | KosHub</title>
  <style>body{font-family:Arial,sans-serif;background:#FBF6ED;color:#45212D;display:grid;place-items:center;min-height:100vh;margin:0;padding:24px}.card{max-width:650px;background:#FFFCF6;border:1px solid #EADCCB;border-radius:18px;padding:32px;box-shadow:0 14px 40px #4A1E2E12}.pill{display:inline-block;background:#F5E7D1;color:#7A4C2A;padding:7px 11px;border-radius:20px;font-size:12px;font-weight:bold}h1{font-size:26px;margin:18px 0 10px}p,li{line-height:1.7;color:#765E62;font-size:14px}code{background:#F3E5D8;padding:3px 6px;border-radius:5px}.detail{font-size:12px;color:#9D8D85;overflow-wrap:anywhere;margin-top:22px}</style>
</head>
<body><main class="card"><span class="pill">Koneksi database belum tersedia</span><h1>KosHub belum dapat dibuka</h1><p><?= htmlspecialchars($dbMessage, ENT_QUOTES, 'UTF-8') ?></p><ol><li>Jalankan Apache dan MySQL pada XAMPP.</li><li>Buka phpMyAdmin dan import <code>database/db_sistem_informasi_kos.sql</code>.</li><li>Periksa host, port, username, dan password di <code>config/database.php</code>.</li><li>Refresh halaman setelah database siap.</li></ol><div class="detail">Detail teknis: <?= htmlspecialchars($details, ENT_QUOTES, 'UTF-8') ?></div></main></body></html>
