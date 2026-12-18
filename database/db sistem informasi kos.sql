-- ============================================================
-- KOSHUB - SISTEM INFORMASI MANAJEMEN KOS
-- Database induk tunggal untuk instalasi baru maupun pembaruan
-- database KosHub yang sudah terpasang.
-- Server target: MySQL 8+ / MariaDB 10.4+ (XAMPP).
--
-- CARA PAKAI:
-- 1. Buka phpMyAdmin.
-- 2. Pilih tab Import dari halaman utama atau database yang ada.
-- 3. Pilih file ini: database/db_sistem_informasi_kos.sql
-- 4. Klik Go/Kirim.
--
-- AMAN UNTUK DATA LAMA:
-- File ini tidak menjalankan DROP, TRUNCATE, atau DELETE.
-- Tabel dibuat hanya jika belum ada. Kolom/relasi yang diperlukan
-- ditambahkan hanya jika belum tersedia. Data demo memakai
-- INSERT IGNORE sehingga baris yang sudah ada tidak ditimpa.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_sistem_informasi_kos`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_sistem_informasi_kos`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- ------------------------------------------------------------
-- 1. ENAM TABEL UTAMA
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_admin` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pemilik_kos` (
  `id_pemilik` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_pemilik` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id_pemilik`),
  UNIQUE KEY `uq_pemilik_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kos` (
  `id_kos` INT(11) NOT NULL AUTO_INCREMENT,
  `id_pemilik` INT(11) NOT NULL,
  `nama_kos` VARCHAR(120) NOT NULL,
  `alamat` TEXT NOT NULL,
  `deskripsi` TEXT NULL,
  `foto_kos` VARCHAR(255) NULL,
  PRIMARY KEY (`id_kos`),
  KEY `idx_kos_pemilik` (`id_pemilik`),
  CONSTRAINT `fk_kos_pemilik` FOREIGN KEY (`id_pemilik`)
    REFERENCES `pemilik_kos` (`id_pemilik`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kamar` (
  `id_kamar` INT(11) NOT NULL AUTO_INCREMENT,
  `id_kos` INT(11) NOT NULL,
  `nomor_kamar` VARCHAR(30) NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'tersedia',
  PRIMARY KEY (`id_kamar`),
  UNIQUE KEY `uq_kamar_nomor_per_kos` (`id_kos`, `nomor_kamar`),
  KEY `idx_kamar_status` (`status`),
  CONSTRAINT `fk_kamar_kos` FOREIGN KEY (`id_kos`)
    REFERENCES `kos` (`id_kos`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `penghuni` (
  `id_penghuni` INT(11) NOT NULL AUTO_INCREMENT,
  `id_kamar` INT(11) NULL,
  `id_pemilik` INT(11) NULL,
  `nama_penghuni` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id_penghuni`),
  UNIQUE KEY `uq_penghuni_username` (`username`),
  UNIQUE KEY `uq_penghuni_satu_kamar` (`id_kamar`),
  KEY `idx_penghuni_pemilik` (`id_pemilik`),
  CONSTRAINT `fk_penghuni_kamar` FOREIGN KEY (`id_kamar`)
    REFERENCES `kamar` (`id_kamar`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_penghuni_pemilik` FOREIGN KEY (`id_pemilik`)
    REFERENCES `pemilik_kos` (`id_pemilik`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `keluhan` (
  `id_keluhan` INT(11) NOT NULL AUTO_INCREMENT,
  `id_penghuni` INT(11) NOT NULL,
  `id_pemilik` INT(11) NOT NULL,
  `id_kos` INT(11) NULL,
  `isi_keluhan` TEXT NOT NULL,
  `tanggal` DATE NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Baru',
  PRIMARY KEY (`id_keluhan`),
  KEY `idx_keluhan_pemilik_status` (`id_pemilik`, `status`),
  KEY `idx_keluhan_penghuni` (`id_penghuni`),
  KEY `idx_keluhan_kos` (`id_kos`),
  CONSTRAINT `fk_keluhan_penghuni` FOREIGN KEY (`id_penghuni`)
    REFERENCES `penghuni` (`id_penghuni`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_keluhan_pemilik` FOREIGN KEY (`id_pemilik`)
    REFERENCES `pemilik_kos` (`id_pemilik`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_keluhan_kos` FOREIGN KEY (`id_kos`)
    REFERENCES `kos` (`id_kos`)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. PENYESUAIAN OTOMATIS UNTUK DATABASE LAMA
--    Kolom ditambahkan hanya bila belum tersedia.
-- ------------------------------------------------------------

SET @koshub_schema = DATABASE();

-- Tabel kos: kolom foto_kos.
SELECT COUNT(*) INTO @koshub_has_column
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = @koshub_schema
  AND TABLE_NAME = 'kos' AND COLUMN_NAME = 'foto_kos';
SET @koshub_sql = IF(
  @koshub_has_column = 0,
  'ALTER TABLE `kos` ADD COLUMN `foto_kos` VARCHAR(255) NULL AFTER `deskripsi`',
  'SELECT ''Kolom kos.foto_kos sudah tersedia.'' AS `Status`'
);
PREPARE koshub_stmt FROM @koshub_sql;
EXECUTE koshub_stmt;
DEALLOCATE PREPARE koshub_stmt;

-- Tabel penghuni: akun baru boleh dibuat sebelum memilih kamar/pemilik.
SELECT COUNT(*) INTO @koshub_has_column
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = @koshub_schema
  AND TABLE_NAME = 'penghuni' AND COLUMN_NAME = 'id_pemilik';
SET @koshub_sql = IF(
  @koshub_has_column = 0,
  'ALTER TABLE `penghuni` ADD COLUMN `id_pemilik` INT(11) NULL AFTER `id_kamar`',
  'SELECT ''Kolom penghuni.id_pemilik sudah tersedia.'' AS `Status`'
);
PREPARE koshub_stmt FROM @koshub_sql;
EXECUTE koshub_stmt;
DEALLOCATE PREPARE koshub_stmt;

SELECT `IS_NULLABLE` INTO @koshub_nullable
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = @koshub_schema
  AND TABLE_NAME = 'penghuni' AND COLUMN_NAME = 'id_kamar'
LIMIT 1;
SET @koshub_sql = IF(
  @koshub_nullable = 'NO',
  'ALTER TABLE `penghuni` MODIFY COLUMN `id_kamar` INT(11) NULL',
  'SELECT ''Kolom penghuni.id_kamar sudah boleh NULL.'' AS `Status`'
);
PREPARE koshub_stmt FROM @koshub_sql;
EXECUTE koshub_stmt;
DEALLOCATE PREPARE koshub_stmt;

SELECT `IS_NULLABLE` INTO @koshub_nullable
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = @koshub_schema
  AND TABLE_NAME = 'penghuni' AND COLUMN_NAME = 'id_pemilik'
LIMIT 1;
SET @koshub_sql = IF(
  @koshub_nullable = 'NO',
  'ALTER TABLE `penghuni` MODIFY COLUMN `id_pemilik` INT(11) NULL',
  'SELECT ''Kolom penghuni.id_pemilik sudah boleh NULL.'' AS `Status`'
);
PREPARE koshub_stmt FROM @koshub_sql;
EXECUTE koshub_stmt;
DEALLOCATE PREPARE koshub_stmt;

-- Tabel keluhan: relasi id_pemilik dan id_kos untuk tujuan laporan.
SELECT COUNT(*) INTO @koshub_has_column
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = @koshub_schema
  AND TABLE_NAME = 'keluhan' AND COLUMN_NAME = 'id_pemilik';
SET @koshub_sql = IF(
  @koshub_has_column = 0,
  'ALTER TABLE `keluhan` ADD COLUMN `id_pemilik` INT(11) NULL AFTER `id_penghuni`',
  'SELECT ''Kolom keluhan.id_pemilik sudah tersedia.'' AS `Status`'
);
PREPARE koshub_stmt FROM @koshub_sql;
EXECUTE koshub_stmt;
DEALLOCATE PREPARE koshub_stmt;

SELECT COUNT(*) INTO @koshub_has_column
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = @koshub_schema
  AND TABLE_NAME = 'keluhan' AND COLUMN_NAME = 'id_kos';
SET @koshub_sql = IF(
  @koshub_has_column = 0,
  'ALTER TABLE `keluhan` ADD COLUMN `id_kos` INT(11) NULL AFTER `id_pemilik`',
  'SELECT ''Kolom keluhan.id_kos sudah tersedia.'' AS `Status`'
);
PREPARE koshub_stmt FROM @koshub_sql;
EXECUTE koshub_stmt;
DEALLOCATE PREPARE koshub_stmt;

SELECT `IS_NULLABLE` INTO @koshub_nullable
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = @koshub_schema
  AND TABLE_NAME = 'keluhan' AND COLUMN_NAME = 'id_kos'
LIMIT 1;
SET @koshub_sql = IF(
  @koshub_nullable = 'NO',
  'ALTER TABLE `keluhan` MODIFY COLUMN `id_kos` INT(11) NULL',
  'SELECT ''Kolom keluhan.id_kos sudah boleh NULL.'' AS `Status`'
);
PREPARE koshub_stmt FROM @koshub_sql;
EXECUTE koshub_stmt;
DEALLOCATE PREPARE koshub_stmt;

-- ------------------------------------------------------------
-- 3. DATA DEMO (INSERT IGNORE TIDAK MENIMPA DATA YANG SUDAH ADA)
-- ------------------------------------------------------------

-- Akun demo. Password disimpan sebagai hash bcrypt.
-- Admin: admin / admin123
-- Pemilik: pemilik1 / password123, pemilik2 / password123
-- Penghuni: penghuni1 / password123, penghuni2 / password123
INSERT IGNORE INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`) VALUES
(1, 'Administrator KosHub', 'admin', '$2y$12$BsgGvYg8ucB01Yxp9RVFrezsX/r4id5Pg9oWFmIFOhXp2J2GFnQj.');

INSERT IGNORE INTO `pemilik_kos` (`id_pemilik`, `nama_pemilik`, `username`, `password`, `no_hp`) VALUES
(1, 'Budi Santoso', 'pemilik1', '$2y$12$P02exgW0H8RmDdnBhTIEfO2PAKZ74729M8dRBBuhv/1iguuiHckXK', '081234567801'),
(2, 'Siti Rahma', 'pemilik2', '$2y$12$P02exgW0H8RmDdnBhTIEfO2PAKZ74729M8dRBBuhv/1iguuiHckXK', '081234567802');

INSERT IGNORE INTO `kos` (`id_kos`, `id_pemilik`, `nama_kos`, `alamat`, `deskripsi`, `foto_kos`) VALUES
(1, 1, 'Kos Harmoni', 'Jl. Ketintang No. 12, Surabaya', 'Kos nyaman dekat kampus dan fasilitas umum.', 'assets/img/kos/kos-harmoni.jpg'),
(2, 1, 'Kos Cendekia', 'Jl. Gayungan No. 8, Surabaya', 'Kos dengan lingkungan tenang dan akses mudah.', 'assets/img/kos/kos-cendekia.jpg'),
(3, 2, 'Kos Asri', 'Jl. Jemursari No. 20, Surabaya', 'Hunian kos bersih dengan suasana kekeluargaan.', 'assets/img/kos/kos-asri.jpg');

INSERT IGNORE INTO `kamar` (`id_kamar`, `id_kos`, `nomor_kamar`, `harga`, `status`) VALUES
(1, 1, 'A-101', 750000, 'tersedia'),
(2, 1, 'A-102', 800000, 'terisi'),
(3, 1, 'A-103', 850000, 'perbaikan'),
(4, 2, 'B-101', 700000, 'tersedia'),
(5, 2, 'B-102', 900000, 'tersedia'),
(6, 3, 'C-101', 650000, 'terisi'),
(7, 3, 'C-102', 675000, 'tersedia');

INSERT IGNORE INTO `penghuni` (`id_penghuni`, `id_kamar`, `id_pemilik`, `nama_penghuni`, `username`, `password`, `no_hp`) VALUES
(1, 2, 1, 'Rina Putri', 'penghuni1', '$2y$12$P02exgW0H8RmDdnBhTIEfO2PAKZ74729M8dRBBuhv/1iguuiHckXK', '081234567811'),
(2, 6, 2, 'Dimas Pratama', 'penghuni2', '$2y$12$P02exgW0H8RmDdnBhTIEfO2PAKZ74729M8dRBBuhv/1iguuiHckXK', '081234567812');

INSERT IGNORE INTO `keluhan` (`id_keluhan`, `id_penghuni`, `id_pemilik`, `id_kos`, `isi_keluhan`, `tanggal`, `status`) VALUES
(1, 1, 1, 1, 'Lampu kamar mandi perlu diperiksa karena beberapa kali mati.', CURDATE(), 'Diproses'),
(2, 2, 2, 3, 'Mohon periksa keran air di area kamar.', CURDATE(), 'Baru');

-- Isi data lama yang belum memiliki id_pemilik/id_kos berdasarkan relasi kamar.
UPDATE `penghuni` AS p
LEFT JOIN `kamar` AS r ON r.`id_kamar` = p.`id_kamar`
LEFT JOIN `kos` AS k ON k.`id_kos` = r.`id_kos`
SET p.`id_pemilik` = k.`id_pemilik`
WHERE p.`id_pemilik` IS NULL AND k.`id_pemilik` IS NOT NULL;

UPDATE `keluhan` AS l
LEFT JOIN `penghuni` AS p ON p.`id_penghuni` = l.`id_penghuni`
LEFT JOIN `kamar` AS r ON r.`id_kamar` = p.`id_kamar`
LEFT JOIN `kos` AS kos_kamar ON kos_kamar.`id_kos` = r.`id_kos`
LEFT JOIN `kos` AS kos_tujuan ON kos_tujuan.`id_kos` = l.`id_kos`
SET l.`id_kos` = COALESCE(l.`id_kos`, r.`id_kos`),
    l.`id_pemilik` = COALESCE(l.`id_pemilik`, p.`id_pemilik`, kos_tujuan.`id_pemilik`, kos_kamar.`id_pemilik`)
WHERE l.`id_kos` IS NULL OR l.`id_pemilik` IS NULL;

-- Foto demo hanya diisi jika masih kosong; foto yang sudah diunggah pemilik tidak ditimpa.
UPDATE `kos`
SET `foto_kos` = CASE
  WHEN `id_kos` = 1 AND `nama_kos` = 'Kos Harmoni' THEN 'assets/img/kos/kos-harmoni.jpg'
  WHEN `id_kos` = 2 AND `nama_kos` = 'Kos Cendekia' THEN 'assets/img/kos/kos-cendekia.jpg'
  WHEN `id_kos` = 3 AND `nama_kos` = 'Kos Asri' THEN 'assets/img/kos/kos-asri.jpg'
  ELSE `foto_kos`
END
WHERE (`foto_kos` IS NULL OR TRIM(`foto_kos`) = '')
  AND ((`id_kos` = 1 AND `nama_kos` = 'Kos Harmoni')
    OR (`id_kos` = 2 AND `nama_kos` = 'Kos Cendekia')
    OR (`id_kos` = 3 AND `nama_kos` = 'Kos Asri'));

-- Perbarui label admin demo lama tanpa mengubah akun admin lainnya.
UPDATE `admin`
SET `nama_admin` = 'Administrator KosHub'
WHERE `username` = 'admin' AND `nama_admin` = 'Administrator KosKita';

-- ------------------------------------------------------------
-- 4. PASTIKAN FOREIGN KEY PADA DATABASE LAMA
--    Relasi yang sudah ada tidak dibuat ulang.
-- ------------------------------------------------------------

SELECT COUNT(*) INTO @koshub_has_fk
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = @koshub_schema AND TABLE_NAME = 'kos'
  AND COLUMN_NAME = 'id_pemilik' AND REFERENCED_TABLE_NAME = 'pemilik_kos'
  AND REFERENCED_COLUMN_NAME = 'id_pemilik';
SET @koshub_sql = IF(@koshub_has_fk = 0,
  'ALTER TABLE `kos` ADD CONSTRAINT `fk_kos_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik_kos` (`id_pemilik`) ON UPDATE CASCADE ON DELETE CASCADE',
  'SELECT ''Relasi kos ke pemilik sudah tersedia.'' AS `Status`');
PREPARE koshub_stmt FROM @koshub_sql; EXECUTE koshub_stmt; DEALLOCATE PREPARE koshub_stmt;

SELECT COUNT(*) INTO @koshub_has_fk
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = @koshub_schema AND TABLE_NAME = 'kamar'
  AND COLUMN_NAME = 'id_kos' AND REFERENCED_TABLE_NAME = 'kos'
  AND REFERENCED_COLUMN_NAME = 'id_kos';
SET @koshub_sql = IF(@koshub_has_fk = 0,
  'ALTER TABLE `kamar` ADD CONSTRAINT `fk_kamar_kos` FOREIGN KEY (`id_kos`) REFERENCES `kos` (`id_kos`) ON UPDATE CASCADE ON DELETE CASCADE',
  'SELECT ''Relasi kamar ke kos sudah tersedia.'' AS `Status`');
PREPARE koshub_stmt FROM @koshub_sql; EXECUTE koshub_stmt; DEALLOCATE PREPARE koshub_stmt;

SELECT COUNT(*) INTO @koshub_has_fk
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = @koshub_schema AND TABLE_NAME = 'penghuni'
  AND COLUMN_NAME = 'id_kamar' AND REFERENCED_TABLE_NAME = 'kamar'
  AND REFERENCED_COLUMN_NAME = 'id_kamar';
SET @koshub_sql = IF(@koshub_has_fk = 0,
  'ALTER TABLE `penghuni` ADD CONSTRAINT `fk_penghuni_kamar` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON UPDATE CASCADE ON DELETE RESTRICT',
  'SELECT ''Relasi penghuni ke kamar sudah tersedia.'' AS `Status`');
PREPARE koshub_stmt FROM @koshub_sql; EXECUTE koshub_stmt; DEALLOCATE PREPARE koshub_stmt;

SELECT COUNT(*) INTO @koshub_has_fk
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = @koshub_schema AND TABLE_NAME = 'penghuni'
  AND COLUMN_NAME = 'id_pemilik' AND REFERENCED_TABLE_NAME = 'pemilik_kos'
  AND REFERENCED_COLUMN_NAME = 'id_pemilik';
SET @koshub_sql = IF(@koshub_has_fk = 0,
  'ALTER TABLE `penghuni` ADD CONSTRAINT `fk_penghuni_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik_kos` (`id_pemilik`) ON UPDATE CASCADE ON DELETE CASCADE',
  'SELECT ''Relasi penghuni ke pemilik sudah tersedia.'' AS `Status`');
PREPARE koshub_stmt FROM @koshub_sql; EXECUTE koshub_stmt; DEALLOCATE PREPARE koshub_stmt;

SELECT COUNT(*) INTO @koshub_has_fk
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = @koshub_schema AND TABLE_NAME = 'keluhan'
  AND COLUMN_NAME = 'id_penghuni' AND REFERENCED_TABLE_NAME = 'penghuni'
  AND REFERENCED_COLUMN_NAME = 'id_penghuni';
SET @koshub_sql = IF(@koshub_has_fk = 0,
  'ALTER TABLE `keluhan` ADD CONSTRAINT `fk_keluhan_penghuni` FOREIGN KEY (`id_penghuni`) REFERENCES `penghuni` (`id_penghuni`) ON UPDATE CASCADE ON DELETE RESTRICT',
  'SELECT ''Relasi keluhan ke penghuni sudah tersedia.'' AS `Status`');
PREPARE koshub_stmt FROM @koshub_sql; EXECUTE koshub_stmt; DEALLOCATE PREPARE koshub_stmt;

SELECT COUNT(*) INTO @koshub_has_fk
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = @koshub_schema AND TABLE_NAME = 'keluhan'
  AND COLUMN_NAME = 'id_pemilik' AND REFERENCED_TABLE_NAME = 'pemilik_kos'
  AND REFERENCED_COLUMN_NAME = 'id_pemilik';
SET @koshub_sql = IF(@koshub_has_fk = 0,
  'ALTER TABLE `keluhan` ADD CONSTRAINT `fk_keluhan_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik_kos` (`id_pemilik`) ON UPDATE CASCADE ON DELETE CASCADE',
  'SELECT ''Relasi keluhan ke pemilik sudah tersedia.'' AS `Status`');
PREPARE koshub_stmt FROM @koshub_sql; EXECUTE koshub_stmt; DEALLOCATE PREPARE koshub_stmt;

SELECT COUNT(*) INTO @koshub_has_fk
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = @koshub_schema AND TABLE_NAME = 'keluhan'
  AND COLUMN_NAME = 'id_kos' AND REFERENCED_TABLE_NAME = 'kos'
  AND REFERENCED_COLUMN_NAME = 'id_kos';
SET @koshub_sql = IF(@koshub_has_fk = 0,
  'ALTER TABLE `keluhan` ADD CONSTRAINT `fk_keluhan_kos` FOREIGN KEY (`id_kos`) REFERENCES `kos` (`id_kos`) ON UPDATE CASCADE ON DELETE SET NULL',
  'SELECT ''Relasi keluhan ke kos sudah tersedia.'' AS `Status`');
PREPARE koshub_stmt FROM @koshub_sql; EXECUTE koshub_stmt; DEALLOCATE PREPARE koshub_stmt;

-- Ringkasan hasil agar mudah diperiksa di phpMyAdmin.
SELECT 'KosHub database siap digunakan' AS `Status`;
SELECT
  (SELECT COUNT(*) FROM `admin`) AS `jumlah_admin`,
  (SELECT COUNT(*) FROM `pemilik_kos`) AS `jumlah_pemilik`,
  (SELECT COUNT(*) FROM `kos`) AS `jumlah_kos`,
  (SELECT COUNT(*) FROM `kamar`) AS `jumlah_kamar`,
  (SELECT COUNT(*) FROM `penghuni`) AS `jumlah_penghuni`,
  (SELECT COUNT(*) FROM `keluhan`) AS `jumlah_keluhan`;
