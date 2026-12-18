-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: db_sistem_informasi_kos
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `db_sistem_informasi_kos`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_sistem_informasi_kos` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `db_sistem_informasi_kos`;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES
(1,'Administrator KosHub','admin','$2y$12$BsgGvYg8ucB01Yxp9RVFrezsX/r4id5Pg9oWFmIFOhXp2J2GFnQj.');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;

--
-- Table structure for table `kamar`
--

DROP TABLE IF EXISTS `kamar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kamar` (
  `id_kamar` int(11) NOT NULL AUTO_INCREMENT,
  `id_kos` int(11) NOT NULL,
  `nomor_kamar` varchar(30) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'tersedia',
  PRIMARY KEY (`id_kamar`),
  UNIQUE KEY `uq_kamar_nomor_per_kos` (`id_kos`,`nomor_kamar`),
  KEY `idx_kamar_status` (`status`),
  CONSTRAINT `fk_kamar_kos` FOREIGN KEY (`id_kos`) REFERENCES `kos` (`id_kos`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kamar`
--

/*!40000 ALTER TABLE `kamar` DISABLE KEYS */;
INSERT INTO `kamar` VALUES
(1,1,'A-101',750000.00,'tersedia'),
(2,1,'A-102',800000.00,'terisi'),
(3,1,'A-103',850000.00,'perbaikan'),
(4,2,'B-101',700000.00,'tersedia'),
(5,2,'B-102',900000.00,'tersedia'),
(6,3,'C-101',650000.00,'terisi'),
(7,3,'C-102',675000.00,'tersedia');
/*!40000 ALTER TABLE `kamar` ENABLE KEYS */;

--
-- Table structure for table `keluhan`
--

DROP TABLE IF EXISTS `keluhan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `keluhan` (
  `id_keluhan` int(11) NOT NULL AUTO_INCREMENT,
  `id_penghuni` int(11) NOT NULL,
  `id_pemilik` int(11) NOT NULL,
  `id_kos` int(11) DEFAULT NULL,
  `isi_keluhan` text NOT NULL,
  `tanggal` date NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Baru',
  PRIMARY KEY (`id_keluhan`),
  KEY `idx_keluhan_pemilik_status` (`id_pemilik`,`status`),
  KEY `idx_keluhan_penghuni` (`id_penghuni`),
  KEY `idx_keluhan_kos` (`id_kos`),
  CONSTRAINT `fk_keluhan_kos` FOREIGN KEY (`id_kos`) REFERENCES `kos` (`id_kos`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_keluhan_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik_kos` (`id_pemilik`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_keluhan_penghuni` FOREIGN KEY (`id_penghuni`) REFERENCES `penghuni` (`id_penghuni`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keluhan`
--

/*!40000 ALTER TABLE `keluhan` DISABLE KEYS */;
INSERT INTO `keluhan` VALUES
(1,1,1,1,'Lampu kamar mandi perlu diperiksa karena beberapa kali mati.','2026-12-18','Diproses'),
(2,2,2,3,'Mohon periksa keran air di area kamar.','2026-12-18','Baru');
/*!40000 ALTER TABLE `keluhan` ENABLE KEYS */;

--
-- Table structure for table `kos`
--

DROP TABLE IF EXISTS `kos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kos` (
  `id_kos` int(11) NOT NULL AUTO_INCREMENT,
  `id_pemilik` int(11) NOT NULL,
  `nama_kos` varchar(120) NOT NULL,
  `alamat` text NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto_kos` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_kos`),
  KEY `idx_kos_pemilik` (`id_pemilik`),
  CONSTRAINT `fk_kos_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik_kos` (`id_pemilik`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kos`
--

/*!40000 ALTER TABLE `kos` DISABLE KEYS */;
INSERT INTO `kos` VALUES
(1,1,'Kos Harmoni','Jl. Ketintang No. 12, Surabaya','Kos nyaman dekat kampus dan fasilitas umum.','assets/img/kos/kos-harmoni.jpg'),
(2,1,'Kos Cendekia','Jl. Gayungan No. 8, Surabaya','Kos dengan lingkungan tenang dan akses mudah.','assets/img/kos/kos-cendekia.jpg'),
(3,2,'Kos Asri','Jl. Jemursari No. 20, Surabaya','Hunian kos bersih dengan suasana kekeluargaan.','assets/img/kos/kos-asri.jpg');
/*!40000 ALTER TABLE `kos` ENABLE KEYS */;

--
-- Table structure for table `pemilik_kos`
--

DROP TABLE IF EXISTS `pemilik_kos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemilik_kos` (
  `id_pemilik` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pemilik` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  PRIMARY KEY (`id_pemilik`),
  UNIQUE KEY `uq_pemilik_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemilik_kos`
--

/*!40000 ALTER TABLE `pemilik_kos` DISABLE KEYS */;
INSERT INTO `pemilik_kos` VALUES
(1,'Budi Santoso','pemilik1','$2y$12$P02exgW0H8RmDdnBhTIEfO2PAKZ74729M8dRBBuhv/1iguuiHckXK','081234567801'),
(2,'Siti Rahma','pemilik2','$2y$12$P02exgW0H8RmDdnBhTIEfO2PAKZ74729M8dRBBuhv/1iguuiHckXK','081234567802');
/*!40000 ALTER TABLE `pemilik_kos` ENABLE KEYS */;

--
-- Table structure for table `penghuni`
--

DROP TABLE IF EXISTS `penghuni`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `penghuni` (
  `id_penghuni` int(11) NOT NULL AUTO_INCREMENT,
  `id_kamar` int(11) DEFAULT NULL,
  `id_pemilik` int(11) DEFAULT NULL,
  `nama_penghuni` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  PRIMARY KEY (`id_penghuni`),
  UNIQUE KEY `uq_penghuni_username` (`username`),
  UNIQUE KEY `uq_penghuni_satu_kamar` (`id_kamar`),
  KEY `idx_penghuni_pemilik` (`id_pemilik`),
  CONSTRAINT `fk_penghuni_kamar` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON UPDATE CASCADE,
  CONSTRAINT `fk_penghuni_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `pemilik_kos` (`id_pemilik`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penghuni`
--

/*!40000 ALTER TABLE `penghuni` DISABLE KEYS */;
INSERT INTO `penghuni` VALUES
(1,2,1,'Rina Putri','penghuni1','$2y$12$P02exgW0H8RmDdnBhTIEfO2PAKZ74729M8dRBBuhv/1iguuiHckXK','081234567811'),
(2,6,2,'Dimas Pratama','penghuni2','$2y$12$P02exgW0H8RmDdnBhTIEfO2PAKZ74729M8dRBBuhv/1iguuiHckXK','081234567812');
/*!40000 ALTER TABLE `penghuni` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
