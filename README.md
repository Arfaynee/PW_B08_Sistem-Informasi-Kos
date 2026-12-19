<div align="center">

![KosHub](dokumen/Social_Preview_GitHub_KosHub_1280x640.png)

# KosHub — Sistem Informasi Manajemen Kos Berbasis Web

**Tugas Ujian Akhir Semester (UAS) Pemrograman Web**
Kelompok 8 · Kelas D4 Manajemen Informatika 2025 B · Universitas Negeri Surabaya

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-PSR--4-885630?logo=composer&logoColor=white)
![Framework](https://img.shields.io/badge/Framework-Tanpa%20Framework-success)

</div>

---

## Tentang Proyek

**KosHub** adalah sistem informasi berbasis web untuk mengelola kos. Pemilik kos dapat mengelola data kos, kamar, penghuni, dan keluhan dalam satu sistem. Penghuni dapat melihat informasi kos dan kamar serta mengajukan keluhan. Admin dapat mengelola pengguna dan memantau seluruh data kos yang terdaftar.

Sistem ini dibangun dengan **HTML, CSS, JavaScript, dan PHP berbasis class yang dikelola Composer**, dengan database **MySQL**, **tanpa framework PHP**.

| | |
|---|---|
| Video presentasi (YouTube) | [TEMPEL LINK YOUTUBE DI SINI] |
| Laporan UAS | [`dokumen/PW_B08_Sistem-Informasi-Kos.pdf`](dokumen/PW_B08_Sistem-Informasi-Kos.pdf) |
| Repository | https://github.com/Arfaynee/Website-Sistem-Informasi-Kos |

## Anggota Kelompok

| No | Nama | NIM |
|---|---|---|
| 1 | Farhan Bagas Firmansyah | 25091397039 |
| 2 | Muhammad Dava Desvilano | 25091397048 |
| 3 | Gerald Bimo | 25091397066 |

Pembagian pekerjaan masing-masing anggota dapat dilihat pada **BAB VI laporan**.

## Kesesuaian dengan Ketentuan UAS

| Ketentuan | Implementasi |
|---|---|
| HTML | Template halaman di folder `views/` |
| CSS | CSS murni di `assets/css/style.css` (tanpa Bootstrap/Tailwind) |
| JavaScript | JavaScript murni di `assets/js/app.js` (menu mobile, konfirmasi hapus, validasi form) |
| PHP | PHP 8.1+ native |
| Class PHP dengan Composer | 26 class bernamespace `KosHub\` di folder `src/`, dimuat oleh autoloader **Composer (PSR-4)** |
| Dilarang framework PHP | Tidak memakai Laravel, CodeIgniter, dan sejenisnya. Folder `vendor/` hanya berisi autoloader Composer |
| Hasil export database MySQL (.sql) | [`database/db_sistem_informasi_kos_export.sql`](database/db_sistem_informasi_kos_export.sql) |
| Bagan analisa dan desain | Folder [`dokumen/bagan/`](dokumen/bagan) |
| Laporan | Folder [`dokumen/`](dokumen) |

## Pengguna dan Fitur

### Admin / Pemilik Web
- Login dan dashboard ringkasan (jumlah pemilik, kos, kamar, penghuni, keluhan)
- Mengelola akun pemilik kos dan penghuni (ubah, hapus)
- Memantau seluruh data kos yang terdaftar

### Pemilik Kos
- Registrasi dan login
- Tambah, ubah, dan hapus kos beserta foto (JPG/PNG/WEBP, maksimal 2 MB)
- Tambah kamar, ubah nomor dan harga, ubah status (tersedia/perbaikan), hapus kamar
- Menempatkan penghuni ke kamar kosong berdasarkan username, ubah data penghuni, dan check-out
- Melihat keluhan dan mengubah statusnya (Baru → Diproses → Selesai)
- Hanya dapat mengakses data kos miliknya sendiri

### Penghuni
- Registrasi dan login
- Melihat informasi kos (foto, alamat, deskripsi, kontak pemilik) dan daftar kamar (nomor, harga, status)
- Melihat kamar yang sedang ditempati
- Mengajukan keluhan kepada pemilik kos yang ditempati dan memantau statusnya

**Aturan utama:** satu kamar hanya untuk satu penghuni; status kamar menjadi *Terisi* otomatis saat penghuni ditempatkan dan kembali *Tersedia* saat check-out; akun dan riwayat keluhan penghuni tetap tersimpan setelah check-out. Sistem tidak mencakup pembayaran online.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Frontend | HTML, CSS murni, JavaScript murni |
| Backend | PHP 8.1+ (OOP), akses database dengan PDO |
| Database | MySQL / MariaDB |
| Package manager | Composer (autoload PSR-4) |
| Server lokal | XAMPP (Apache + MySQL) |

## Struktur Folder

```text
├── index.php                      # Front controller: memuat autoload Composer, menjalankan App
├── composer.json / composer.lock  # Autoload PSR-4: namespace KosHub\ -> src/
├── vendor/                        # Hasil composer install (autoloader)
├── config/database.php            # Pengaturan koneksi MySQL
├── database/
│   ├── db_sistem_informasi_kos_export.sql   # Hasil export (struktur + data demo)
│   └── db_sistem_informasi_kos.sql          # Skrip alternatif, aman dijalankan ulang
├── src/
│   ├── helpers.php                # Fungsi bantu tampilan
│   ├── Core/                      # App, Router, ActionDispatcher, Auth, Csrf, Database, dll.
│   ├── Models/                    # Satu class per tabel (Admin, PemilikKos, Kos, Kamar, Penghuni, Keluhan)
│   ├── Controllers/               # Auth, Kos, Kamar, Penghuni, Keluhan, Admin
│   └── Services/                  # FotoKosUploader
├── views/
│   ├── layout.php                 # Kerangka halaman
│   └── pages/                     # Satu file per halaman
├── assets/                        # css, js, img, uploads
└── dokumen/                       # Proposal, laporan, script video, dan bagan UML/ERD
```

**Alur kerja:** semua request masuk ke `index.php` lalu `App::run()`. Form POST diproses `ActionDispatcher` (cek CSRF dan peran) kemudian diteruskan ke `Controller`, memanggil `Model`, lalu redirect. Request GET ditentukan oleh `Router` dan ditampilkan lewat `views/layout.php`.

## Cara Menjalankan (XAMPP)

**Kebutuhan:** XAMPP dengan PHP 8.1 atau lebih baru (ekstensi `pdo_mysql` dan `mbstring` aktif secara default).

1. **Ambil project.** Klik tombol hijau **Code → Download ZIP** di halaman repository lalu ekstrak, atau jalankan `git clone https://github.com/Arfaynee/Website-Sistem-Informasi-Kos.git`.
2. **Letakkan di htdocs.** Salin foldernya ke `C:\xampp\htdocs\`. Jika memakai Download ZIP, nama foldernya `Website-Sistem-Informasi-Kos-main` (boleh diganti).
3. **Aktifkan server.** Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
4. **Import database.** Buka `http://localhost/phpmyadmin`, pilih menu **Import**, pilih `database/db_sistem_informasi_kos_export.sql`, lalu klik **Go/Kirim**. File ini membuat database `db_sistem_informasi_kos` beserta data demo.
5. **Periksa konfigurasi.** Buka `config/database.php`. Bawaan: host `127.0.0.1`, port `3306`, user `root`, password kosong.
6. **Buka website.** Akses `http://localhost/NAMA-FOLDER/`, sesuaikan dengan nama folder di `htdocs`. Contoh: `http://localhost/Website-Sistem-Informasi-Kos-main/`.

Folder `vendor/` sudah disertakan. Jika terhapus, jalankan `composer install` di folder project.

Skrip alternatif `database/db_sistem_informasi_kos.sql` aman dijalankan pada database yang sudah berisi data (tidak ada DROP/TRUNCATE/DELETE).

## Akun Demo

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Pemilik Kos | `pemilik1` | `password123` |
| Pemilik Kos | `pemilik2` | `password123` |
| Penghuni | `penghuni1` | `password123` |
| Penghuni | `penghuni2` | `password123` |

## Alur Demo yang Disarankan

1. Daftar akun **penghuni baru**, lalu login. Dashboard menampilkan bahwa penghuni belum menempati kamar.
2. Login **`pemilik1`**, tambah kos (dengan foto) di menu *Data Kos*, lalu tambah kamar di menu *Data Kamar*.
3. Di menu *Data Penghuni*, isi username penghuni baru dan pilih kamar tersedia. Status kamar otomatis menjadi **Terisi**.
4. Login sebagai penghuni: dashboard menampilkan **Kamar Saya**. Kirim keluhan dari menu *Keluhan*.
5. Login pemilik: ubah status keluhan menjadi **Diproses** lalu **Selesai**.
6. Login **`admin`**: pantau ringkasan, kelola pengguna, dan lihat data kos.

## Perancangan Sistem

| Use Case Diagram | Activity Diagram |
|---|---|
| ![Use Case](dokumen/bagan/1_Use_Case_Diagram.png) | ![Activity](dokumen/bagan/2_Activity_Diagram.png) |

| Sequence Diagram | Class Diagram |
|---|---|
| ![Sequence](dokumen/bagan/3_Sequence_Diagram.png) | ![Class](dokumen/bagan/4_Class_Diagram.png) |

**Entity Relationship Diagram**

![ERD](dokumen/bagan/5_ERD.png)

## Basis Data

Enam tabel: `admin`, `pemilik_kos`, `kos`, `kamar`, `penghuni`, dan `keluhan`.

- Satu pemilik kos memiliki banyak kos, dan satu kos memiliki banyak kamar.
- Satu kamar ditempati maksimal satu penghuni (`penghuni.id_kamar` bernilai NULL sebelum ditempatkan).
- Keluhan menghubungkan penghuni, pemilik kos, dan kos tujuan.

Penyesuaian terhadap rancangan awal: kolom `kos.foto_kos`, `penghuni.id_pemilik`, `keluhan.id_pemilik`, dan `keluhan.id_kos`. Struktur tabel lengkap ada di **BAB III laporan**.

## Keamanan

- PDO *prepared statement* (mencegah SQL injection)
- Password disimpan dengan hash bcrypt (`password_hash` / `password_verify`)
- Token CSRF pada semua form dan `session_regenerate_id()` saat login
- Output di-escape dengan `htmlspecialchars` (mencegah XSS)
- Setiap query pemilik kos dibatasi `id_pemilik` dari session
- Validasi upload berdasarkan isi gambar, dan eksekusi PHP di folder upload diblokir lewat `.htaccess`

## Pengujian

Sistem diuji dengan metode **black box** pada 20 skenario (login, hak akses antar peran dan antar pemilik, CRUD kos/kamar/penghuni, keluhan, check-out, CSRF, dan lainnya). Seluruhnya sesuai harapan. Tabel hasil pengujian ada di **BAB V laporan**.

## Batasan Sistem

- Tiga peran: Admin/Pemilik Web, Pemilik Kos, dan Penghuni.
- Pemilik kos hanya mengelola data kosnya sendiri.
- Penghuni hanya dapat mengajukan keluhan setelah ditempatkan di kamar.
- Tidak mencakup pembayaran online.

## Referensi

- Budiman, A., Wahyuni, L. S., dan Bantun, S. (2019). Perancangan Sistem Informasi Pencarian dan Pemesanan Rumah Kos Berbasis Web (Studi Kasus: Kota Bandar Lampung). *Jurnal Tekno Kompak*, 13(2), 24–30.
- Selviana, R., dan Utari, L. D. (2019). Sistem Informasi Pencarian Kos Kosan di Sekitar Kecamatan Beji Berbasis Web. *Jurnal SPIRIT*, 11(1), 73–77.
- Usman, dan Masdi. (2018). Aplikasi Pencarian Lokasi Kos di Kota Tembilahan Berbasis Web Mobile. *Sistemasi: Jurnal Sistem Informasi*, 7(1), 38–47.

---

<div align="center">
Dibuat oleh Kelompok 8 · D4 Manajemen Informatika · Fakultas Vokasi · Universitas Negeri Surabaya · 2026
</div>
