# KosHub — Sistem Informasi Manajemen Kos Berbasis Web

Tugas UAS **Pemrograman Web** — Kelompok 8, Kelas 2025B, D4 Manajemen Informatika UNESA.

| Nama | NIM |
|---|---|
| Farhan Bagas Firmansyah | 25091397039 |
| Muhammad Dava Desvilano | 25091397048 |
| Gerald Bimo | 25091397066 |

## Teknologi (sesuai ketentuan UAS)

| Ketentuan | Implementasi |
|---|---|
| HTML | Template halaman di `views/` |
| CSS | CSS murni di `assets/css/style.css` (tanpa Bootstrap/Tailwind) |
| JavaScript | JavaScript murni di `assets/js/app.js` (menu mobile, konfirmasi hapus, validasi form) |
| PHP | PHP 8.1+ native |
| Class PHP dengan Composer | Semua class di `src/` dengan namespace `KosHub\`, dimuat otomatis oleh autoloader **Composer (PSR-4)** |
| Tanpa framework PHP | Tidak memakai Laravel, CodeIgniter, Slim, dsb. Composer hanya dipakai sebagai package manager dan autoloader |
| Database MySQL (.sql) | Hasil export: `database/db_sistem_informasi_kos_export.sql` (skrip alternatif: `db_sistem_informasi_kos.sql`) |

## Struktur kode program

```text
Website_Sistem_Informasi_Kos/
├── index.php                      # Front controller: memuat autoload Composer lalu menjalankan App
├── composer.json                  # Konfigurasi Composer (autoload PSR-4 namespace KosHub\ → src/)
├── composer.lock
├── vendor/                        # Hasil "composer install" (autoloader)
├── config/database.php            # Pengaturan koneksi MySQL
├── database/
│   ├── db_sistem_informasi_kos_export.sql   # Hasil export MySQL (struktur + data demo), cara termudah
│   └── db_sistem_informasi_kos.sql          # Skrip alternatif yang aman dijalankan ulang
├── src/
│   ├── helpers.php                # Fungsi bantu tampilan: e(), url(), money(), status_badge()
│   ├── Core/                      # Inti aplikasi
│   │   ├── App.php                # Alur utama: session → database → proses form → tampilkan halaman
│   │   ├── Database.php           # Koneksi PDO (singleton)
│   │   ├── Router.php             # Menentukan halaman (?page=) dan hak akses per peran
│   │   ├── ActionDispatcher.php   # Meneruskan form POST (field "action") ke controller
│   │   ├── Auth.php               # Login, logout, peran, dan otorisasi
│   │   ├── Csrf.php               # Token CSRF untuk setiap form
│   │   ├── Flash.php              # Pesan notifikasi sekali tampil
│   │   ├── Request.php            # Membaca $_GET, $_POST, $_FILES
│   │   ├── Response.php           # Redirect
│   │   ├── Session.php            # Memulai session
│   │   └── AppException.php       # Exception untuk pesan validasi
│   ├── Models/                    # Satu class per tabel (query PDO prepared statement)
│   │   ├── Model.php              # Class induk model
│   │   ├── Admin.php  PemilikKos.php  Kos.php  Kamar.php  Penghuni.php  Keluhan.php
│   ├── Controllers/               # Logika fitur per aktor
│   │   ├── Controller.php         # Class induk controller
│   │   ├── AuthController.php     # Login, logout, registrasi
│   │   ├── KosController.php      # Kelola kos (Pemilik Kos)
│   │   ├── KamarController.php    # Kelola kamar (Pemilik Kos)
│   │   ├── PenghuniController.php # Tempatkan penghuni, ubah data, check-out (Pemilik Kos)
│   │   ├── KeluhanController.php  # Ajukan keluhan (Penghuni) & tangani keluhan (Pemilik Kos)
│   │   └── AdminController.php    # Kelola pengguna (Admin)
│   └── Services/
│       └── FotoKosUploader.php    # Validasi & simpan foto kos
├── views/
│   ├── layout.php                 # Kerangka halaman (sidebar, header, footer)
│   ├── database-error.php
│   └── pages/                     # Satu file per halaman
├── assets/ (css, js, img, uploads)
└── dokumen/
    ├── Proposal_Sistem_Informasi_Kos_Kelompok8.pdf
    ├── Script_Video_Presentasi_KosHub_Kelompok8.pdf
    ├── PW_B08_Sistem-Informasi-Kos.pdf   # Laporan UAS final (letakkan di sini setelah selesai)
    └── bagan/                     # Use case, activity, sequence, class diagram, ERD
```

Alur request: `index.php` → `App::run()` → jika POST: `ActionDispatcher` → `Controller` → `Model` → redirect; jika GET: `Router` → `views/layout.php` + `views/pages/<halaman>.php`.

## Cara menjalankan di XAMPP

1. Extract folder `Website_Sistem_Informasi_Kos` ke `C:\xampp\htdocs\`. Jika nama folder diganti, sesuaikan alamat pada langkah 6.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin` → menu **Import** → pilih `database/db_sistem_informasi_kos_export.sql` → **Go/Kirim**. (File ini membuat database `db_sistem_informasi_kos` beserta data demo. Jika database sudah ada, tabelnya dibuat ulang.)
4. (Opsional) Folder `vendor/` sudah disertakan. Jika folder tersebut terhapus, jalankan di folder project:
   ```bash
   composer install
   ```
5. Periksa `config/database.php` (default: host `127.0.0.1`, port `3306`, user `root`, password kosong).
6. Buka `http://localhost/Website_Sistem_Informasi_Kos/`.

Kebutuhan: PHP 8.1 atau lebih baru (XAMPP 8.x) dengan ekstensi `pdo_mysql` dan `mbstring` (aktif secara default di XAMPP).

Skrip alternatif `database/db_sistem_informasi_kos.sql` aman dijalankan ulang pada database yang sudah berisi data: tidak ada DROP/TRUNCATE/DELETE, tabel dibuat bila belum ada, kolom/relasi ditambahkan bila belum tersedia, dan data demo memakai `INSERT IGNORE`.

## Akun demo

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Pemilik Kos 1 | `pemilik1` | `password123` |
| Pemilik Kos 2 | `pemilik2` | `password123` |
| Penghuni 1 | `penghuni1` | `password123` |
| Penghuni 2 | `penghuni2` | `password123` |

## Daftar fitur per pengguna

**Admin/Pemilik Web:** login; dashboard ringkasan (pemilik, kos, kamar, penghuni, keluhan); kelola data pemilik kos dan penghuni (ubah, hapus); memantau seluruh data kos terdaftar.

**Pemilik Kos:** registrasi dan login; tambah, ubah, hapus kos beserta foto (JPG/PNG/WEBP maks. 2 MB); tambah, ubah nomor/harga, ubah status, hapus kamar; menempatkan penghuni ke kamar berdasarkan username; ubah data penghuni dan check-out; melihat dan memperbarui status keluhan (Baru → Diproses → Selesai). Pemilik hanya bisa mengakses data miliknya sendiri.

**Penghuni:** registrasi dan login; melihat informasi kos (foto, alamat, deskripsi, kontak pemilik) dan daftar kamar (nomor, harga, status); melihat kamar yang ditempati; mengajukan keluhan ke pemilik kos yang ditempati dan memantau statusnya.

## Alur demo yang disarankan

1. Daftar akun penghuni baru → login → dashboard menampilkan "belum menempati kamar".
2. Login `pemilik1` → Data Kos → tambah kos → Data Kamar → tambah kamar.
3. Data Penghuni → isi username penghuni baru → pilih kamar → status kamar otomatis **Terisi**.
4. Login penghuni → dashboard menampilkan **Kamar Saya** → ajukan keluhan.
5. Login pemilik → Keluhan → ubah status menjadi **Selesai** → penghuni melihat status terbaru.
6. Login admin → pantau data kos dan pengguna.

## Basis data (6 tabel)

`admin`, `pemilik_kos`, `kos`, `kamar`, `penghuni`, `keluhan`.

Relasi: satu Pemilik Kos memiliki banyak Kos; satu Kos memiliki banyak Kamar; satu Kamar ditempati maksimal satu Penghuni (`id_kamar` boleh NULL sebelum ditempatkan); Keluhan menghubungkan Penghuni, Pemilik Kos, dan Kos tujuan.

Penyesuaian terhadap struktur tabel proposal: kolom `kos.foto_kos`, `penghuni.id_pemilik`, `keluhan.id_pemilik` (sesuai ERD), dan `keluhan.id_kos`.

## Keamanan

PDO prepared statement; `password_hash()`/`password_verify()` (bcrypt); token CSRF pada semua form; `session_regenerate_id()` saat login; output di-escape dengan `htmlspecialchars`; setiap query pemilik dibatasi `id_pemilik` dari session; validasi upload berdasarkan isi gambar; `.htaccess` mencegah eksekusi PHP di folder upload. Tidak ada pembayaran online, sesuai batasan proposal.
