CREATE DATABASE  IF NOT EXISTS `db_slip_gaji` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_slip_gaji`;
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_slip_gaji
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `default_komponen_karyawan`
--

DROP TABLE IF EXISTS `default_komponen_karyawan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `default_komponen_karyawan` (
  `id_default` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_karyawan` bigint unsigned NOT NULL,
  `id_komponen` bigint unsigned NOT NULL,
  `nominal_default` decimal(15,2) NOT NULL DEFAULT '0.00',
  `berlaku_mulai` date NOT NULL,
  `berlaku_sampai` date DEFAULT NULL,
  `dibuat_oleh` bigint unsigned DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_default`),
  UNIQUE KEY `uq_default_mulai` (`id_karyawan`,`id_komponen`,`berlaku_mulai`),
  KEY `idx_default_karyawan_komponen_tanggal` (`id_karyawan`,`id_komponen`,`berlaku_mulai`,`berlaku_sampai`),
  KEY `idx_default_pembuat` (`dibuat_oleh`),
  KEY `fk_default_komponen` (`id_komponen`),
  CONSTRAINT `fk_default_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_default_komponen` FOREIGN KEY (`id_komponen`) REFERENCES `komponen_gaji` (`id_komponen`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_default_pembuat` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `default_komponen_karyawan`
--

LOCK TABLES `default_komponen_karyawan` WRITE;
/*!40000 ALTER TABLE `default_komponen_karyawan` DISABLE KEYS */;
INSERT INTO `default_komponen_karyawan` VALUES (1,4,1,4680000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(2,4,2,0.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(3,4,3,200000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(4,4,8,13600.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(5,4,4,104000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(6,4,6,54500.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(7,4,7,52000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(8,2,1,4680000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(9,2,2,900000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(10,2,3,400000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(11,2,8,13600.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(12,2,4,104000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(13,2,6,54500.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(14,2,7,52000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(15,3,1,4680000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(16,3,2,400000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(17,3,3,300000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(18,3,8,13600.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(19,3,4,104000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(20,3,6,54500.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(21,3,7,52000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(22,1,1,4680000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(23,1,2,1500000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(24,1,3,500000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(25,1,8,13600.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(26,1,4,104000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(27,1,6,54500.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57'),(28,1,7,52000.00,'2026-12-01',NULL,1,'2026-12-13 13:05:57');
/*!40000 ALTER TABLE `default_komponen_karyawan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_slip_gaji`
--

DROP TABLE IF EXISTS `detail_slip_gaji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_slip_gaji` (
  `id_detail` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_slip` bigint unsigned NOT NULL,
  `id_komponen` bigint unsigned NOT NULL,
  `nama_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_snapshot` enum('PENDAPATAN','POTONGAN') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `sumber_nilai` enum('DEFAULT','MANUAL') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DEFAULT',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail`),
  UNIQUE KEY `uq_detail_slip_komponen` (`id_slip`,`id_komponen`),
  KEY `idx_detail_komponen` (`id_komponen`),
  CONSTRAINT `fk_detail_komponen` FOREIGN KEY (`id_komponen`) REFERENCES `komponen_gaji` (`id_komponen`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_slip` FOREIGN KEY (`id_slip`) REFERENCES `slip_gaji` (`id_slip`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_slip_gaji`
--

LOCK TABLES `detail_slip_gaji` WRITE;
/*!40000 ALTER TABLE `detail_slip_gaji` DISABLE KEYS */;
INSERT INTO `detail_slip_gaji` VALUES (36,4,1,'Gaji Pokok','PENDAPATAN',4680000.00,'DEFAULT','2026-12-13 13:14:03'),(37,4,2,'Tunjangan Jabatan','PENDAPATAN',0.00,'DEFAULT','2026-12-13 13:14:03'),(38,4,3,'Tunjangan Makan','PENDAPATAN',200000.00,'DEFAULT','2026-12-13 13:14:03'),(39,4,4,'THT','POTONGAN',104000.00,'DEFAULT','2026-12-13 13:14:03'),(40,4,6,'BPJS Kesehatan','POTONGAN',54500.00,'DEFAULT','2026-12-13 13:14:03'),(41,4,7,'BPJS Pensiun','POTONGAN',52000.00,'DEFAULT','2026-12-13 13:14:03'),(42,4,8,'PPh21','POTONGAN',13600.00,'DEFAULT','2026-12-13 13:14:03'),(43,2,1,'Gaji Pokok','PENDAPATAN',4680000.00,'DEFAULT','2026-12-13 13:16:39'),(44,2,2,'Tunjangan Jabatan','PENDAPATAN',900000.00,'DEFAULT','2026-12-13 13:16:39'),(45,2,3,'Tunjangan Makan','PENDAPATAN',400000.00,'DEFAULT','2026-12-13 13:16:39'),(46,2,4,'THT','POTONGAN',104000.00,'DEFAULT','2026-12-13 13:16:39'),(47,2,6,'BPJS Kesehatan','POTONGAN',54500.00,'DEFAULT','2026-12-13 13:16:39'),(48,2,7,'BPJS Pensiun','POTONGAN',52000.00,'DEFAULT','2026-12-13 13:16:39'),(49,2,8,'PPh21','POTONGAN',13600.00,'DEFAULT','2026-12-13 13:16:39'),(50,3,1,'Gaji Pokok','PENDAPATAN',4680000.00,'DEFAULT','2026-12-13 13:17:36'),(51,3,2,'Tunjangan Jabatan','PENDAPATAN',400000.00,'DEFAULT','2026-12-13 13:17:36'),(52,3,3,'Tunjangan Makan','PENDAPATAN',300000.00,'DEFAULT','2026-12-13 13:17:36'),(53,3,4,'THT','POTONGAN',104000.00,'DEFAULT','2026-12-13 13:17:36'),(54,3,6,'BPJS Kesehatan','POTONGAN',54500.00,'DEFAULT','2026-12-13 13:17:36'),(55,3,7,'BPJS Pensiun','POTONGAN',52000.00,'DEFAULT','2026-12-13 13:17:36'),(56,3,8,'PPh21','POTONGAN',13600.00,'DEFAULT','2026-12-13 13:17:36'),(64,1,1,'Gaji Pokok','PENDAPATAN',4680000.00,'DEFAULT','2026-12-13 13:20:40'),(65,1,2,'Tunjangan Jabatan','PENDAPATAN',1500000.00,'DEFAULT','2026-12-13 13:20:40'),(66,1,3,'Tunjangan Makan','PENDAPATAN',500000.00,'DEFAULT','2026-12-13 13:20:40'),(67,1,4,'THT','POTONGAN',104000.00,'DEFAULT','2026-12-13 13:20:40'),(68,1,6,'BPJS Kesehatan','POTONGAN',54500.00,'DEFAULT','2026-12-13 13:20:40'),(69,1,7,'BPJS Pensiun','POTONGAN',52000.00,'DEFAULT','2026-12-13 13:20:40'),(70,1,8,'PPh21','POTONGAN',13600.00,'DEFAULT','2026-12-13 13:20:40'),(71,5,1,'Gaji Pokok','PENDAPATAN',4680000.00,'DEFAULT','2026-12-15 03:44:40'),(72,5,2,'Tunjangan Jabatan','PENDAPATAN',1500000.00,'DEFAULT','2026-12-15 03:44:40'),(73,5,3,'Tunjangan Makan','PENDAPATAN',500000.00,'DEFAULT','2026-12-15 03:44:40'),(74,5,4,'THT','POTONGAN',104000.00,'DEFAULT','2026-12-15 03:44:40'),(75,5,6,'BPJS Kesehatan','POTONGAN',54500.00,'DEFAULT','2026-12-15 03:44:40'),(76,5,7,'BPJS Pensiun','POTONGAN',52000.00,'DEFAULT','2026-12-15 03:44:40'),(77,5,8,'PPh21','POTONGAN',13600.00,'DEFAULT','2026-12-15 03:44:40'),(78,6,1,'Gaji Pokok','PENDAPATAN',4680000.00,'DEFAULT','2026-12-15 03:44:40'),(79,6,2,'Tunjangan Jabatan','PENDAPATAN',900000.00,'DEFAULT','2026-12-15 03:44:40'),(80,6,3,'Tunjangan Makan','PENDAPATAN',400000.00,'DEFAULT','2026-12-15 03:44:40'),(81,6,4,'THT','POTONGAN',104000.00,'DEFAULT','2026-12-15 03:44:40'),(82,6,6,'BPJS Kesehatan','POTONGAN',54500.00,'DEFAULT','2026-12-15 03:44:40'),(83,6,7,'BPJS Pensiun','POTONGAN',52000.00,'DEFAULT','2026-12-15 03:44:40'),(84,6,8,'PPh21','POTONGAN',13600.00,'DEFAULT','2026-12-15 03:44:40'),(85,7,1,'Gaji Pokok','PENDAPATAN',4680000.00,'DEFAULT','2026-12-15 03:44:40'),(86,7,2,'Tunjangan Jabatan','PENDAPATAN',400000.00,'DEFAULT','2026-12-15 03:44:40'),(87,7,3,'Tunjangan Makan','PENDAPATAN',300000.00,'DEFAULT','2026-12-15 03:44:40'),(88,7,4,'THT','POTONGAN',104000.00,'DEFAULT','2026-12-15 03:44:40'),(89,7,6,'BPJS Kesehatan','POTONGAN',54500.00,'DEFAULT','2026-12-15 03:44:40'),(90,7,7,'BPJS Pensiun','POTONGAN',52000.00,'DEFAULT','2026-12-15 03:44:40'),(91,7,8,'PPh21','POTONGAN',13600.00,'DEFAULT','2026-12-15 03:44:40'),(92,8,1,'Gaji Pokok','PENDAPATAN',4680000.00,'DEFAULT','2026-12-15 03:44:40'),(93,8,2,'Tunjangan Jabatan','PENDAPATAN',0.00,'DEFAULT','2026-12-15 03:44:40'),(94,8,3,'Tunjangan Makan','PENDAPATAN',200000.00,'DEFAULT','2026-12-15 03:44:40'),(95,8,4,'THT','POTONGAN',104000.00,'DEFAULT','2026-12-15 03:44:40'),(96,8,6,'BPJS Kesehatan','POTONGAN',54500.00,'DEFAULT','2026-12-15 03:44:40'),(97,8,7,'BPJS Pensiun','POTONGAN',52000.00,'DEFAULT','2026-12-15 03:44:40'),(98,8,8,'PPh21','POTONGAN',13600.00,'DEFAULT','2026-12-15 03:44:40');
/*!40000 ALTER TABLE `detail_slip_gaji` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_transaksi_lain`
--

DROP TABLE IF EXISTS `detail_transaksi_lain`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_transaksi_lain` (
  `id_detail_transaksi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_slip` bigint unsigned NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_transaksi` enum('PENDAPATAN','POTONGAN') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'POTONGAN',
  `nominal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_detail_transaksi`),
  KEY `idx_transaksi_slip` (`id_slip`),
  KEY `idx_transaksi_jenis` (`jenis_transaksi`),
  CONSTRAINT `fk_transaksi_slip` FOREIGN KEY (`id_slip`) REFERENCES `slip_gaji` (`id_slip`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_transaksi_lain`
--

LOCK TABLES `detail_transaksi_lain` WRITE;
/*!40000 ALTER TABLE `detail_transaksi_lain` DISABLE KEYS */;
INSERT INTO `detail_transaksi_lain` VALUES (2,4,'Koperasi','POTONGAN',400000.00,'2026-12-13 13:14:03'),(3,3,'Koperasi','POTONGAN',1000000.00,'2026-12-13 13:17:36'),(5,1,'Koperasi','POTONGAN',500000.00,'2026-12-13 13:20:40');
/*!40000 ALTER TABLE `detail_transaksi_lain` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jabatan`
--

DROP TABLE IF EXISTS `jabatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jabatan` (
  `id_jabatan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_jabatan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tunjangan_jabatan_default` decimal(15,2) DEFAULT NULL,
  `status_aktif` tinyint unsigned NOT NULL DEFAULT '1',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jabatan`),
  UNIQUE KEY `uq_jabatan_nama` (`nama_jabatan`),
  KEY `idx_jabatan_status` (`status_aktif`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jabatan`
--

LOCK TABLES `jabatan` WRITE;
/*!40000 ALTER TABLE `jabatan` DISABLE KEYS */;
INSERT INTO `jabatan` VALUES (1,'Chief Of Store',1500000.00,1,'2026-12-13 12:30:46','2026-12-13 12:30:46'),(2,'Assistant Chief Of Store',900000.00,1,'2026-12-13 12:31:05','2026-12-13 12:31:05'),(3,'Merchandiser',400000.00,1,'2026-12-13 12:31:19','2026-12-13 12:31:19'),(4,'Crew',NULL,1,'2026-12-13 12:31:42','2026-12-13 13:15:20');
/*!40000 ALTER TABLE `jabatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `karyawan`
--

DROP TABLE IF EXISTS `karyawan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `karyawan` (
  `id_karyawan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_ptkp` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bagian` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_jabatan` bigint unsigned NOT NULL,
  `id_toko` bigint unsigned NOT NULL,
  `no_npwp` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `status_aktif` tinyint unsigned NOT NULL DEFAULT '1',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_karyawan`),
  UNIQUE KEY `uq_karyawan_nik` (`nik`),
  KEY `idx_karyawan_nama` (`nama`),
  KEY `idx_karyawan_jabatan` (`id_jabatan`),
  KEY `idx_karyawan_toko` (`id_toko`),
  KEY `idx_karyawan_status` (`status_aktif`),
  CONSTRAINT `fk_karyawan_jabatan` FOREIGN KEY (`id_jabatan`) REFERENCES `jabatan` (`id_jabatan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_karyawan_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `karyawan`
--

LOCK TABLES `karyawan` WRITE;
/*!40000 ALTER TABLE `karyawan` DISABLE KEYS */;
INSERT INTO `karyawan` VALUES (1,'01122601','YANTO DISUM','TK/0','AREA (BRANCH)',1,1,'501350193952000','2026-12-13',NULL,1,'2026-12-13 12:45:54','2026-12-13 12:45:54'),(2,'01122602','SYAHRUL PUK','TK/0','AREA (BRANCH)',2,1,'501360703952000','2026-12-13',NULL,1,'2026-12-13 12:47:22','2026-12-13 12:47:22'),(3,'01122603','UDIN','TK/0','AREA (BRANCH)',3,1,'501850223952000','2026-12-13',NULL,1,'2026-12-13 12:48:32','2026-12-13 12:48:32'),(4,'01122604','GLORIA SINTIN','TK/0','AREA (BRANCH)',4,1,'501450173982000','2026-12-13',NULL,1,'2026-12-13 12:49:36','2026-12-13 12:49:36');
/*!40000 ALTER TABLE `karyawan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `komponen_gaji`
--

DROP TABLE IF EXISTS `komponen_gaji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `komponen_gaji` (
  `id_komponen` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_komponen` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_komponen` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('PENDAPATAN','POTONGAN') COLLATE utf8mb4_unicode_ci NOT NULL,
  `wajib_diisi` tinyint unsigned NOT NULL DEFAULT '0',
  `urutan_tampil` smallint unsigned NOT NULL DEFAULT '0',
  `status_aktif` tinyint unsigned NOT NULL DEFAULT '1',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_komponen`),
  UNIQUE KEY `uq_komponen_kode` (`kode_komponen`),
  UNIQUE KEY `uq_komponen_nama_jenis` (`nama_komponen`,`jenis`),
  KEY `idx_komponen_jenis_status` (`jenis`,`status_aktif`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `komponen_gaji`
--

LOCK TABLES `komponen_gaji` WRITE;
/*!40000 ALTER TABLE `komponen_gaji` DISABLE KEYS */;
INSERT INTO `komponen_gaji` VALUES (1,'TKG-1','Gaji Pokok','PENDAPATAN',1,1,1,'2026-12-13 12:39:59','2026-12-13 12:52:26'),(2,'TKG-2','Tunjangan Jabatan','PENDAPATAN',0,2,1,'2026-12-13 12:40:24','2026-12-13 13:15:05'),(3,'TKG-3','Tunjangan Makan','PENDAPATAN',1,3,1,'2026-12-13 12:40:53','2026-12-13 12:52:57'),(4,'TKG-4','THT','POTONGAN',1,5,1,'2026-12-13 12:41:18','2026-12-13 12:41:18'),(6,'TKG-5','BPJS Kesehatan','POTONGAN',1,6,1,'2026-12-13 12:42:33','2026-12-13 12:42:33'),(7,'TKG-6','BPJS Pensiun','POTONGAN',1,7,1,'2026-12-13 12:42:53','2026-12-13 12:42:53'),(8,'TKG-7','PPh21','POTONGAN',1,4,1,'2026-12-13 12:53:48','2026-12-13 12:53:58'),(9,'TKG-8','NSB/Hutang','POTONGAN',0,8,1,'2026-12-13 13:11:45','2026-12-13 13:11:45');
/*!40000 ALTER TABLE `komponen_gaji` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `koordinator`
--

DROP TABLE IF EXISTS `koordinator`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `koordinator` (
  `id_koordinator` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_koordinator` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint unsigned NOT NULL DEFAULT '1',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_koordinator`),
  KEY `idx_koordinator_nama` (`nama_koordinator`),
  KEY `idx_koordinator_status` (`status_aktif`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `koordinator`
--

LOCK TABLES `koordinator` WRITE;
/*!40000 ALTER TABLE `koordinator` DISABLE KEYS */;
INSERT INTO `koordinator` VALUES (1,'SALMAN',1,'2026-12-13 12:33:24','2026-12-13 12:33:24'),(2,'DARWIS',1,'2026-12-13 12:33:52','2026-12-13 12:33:52'),(3,'SETIAWAN',1,'2026-12-13 12:34:52','2026-12-13 12:34:52');
/*!40000 ALTER TABLE `koordinator` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lokasi`
--

DROP TABLE IF EXISTS `lokasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lokasi` (
  `id_lokasi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_lokasi` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lokasi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint unsigned NOT NULL DEFAULT '1',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_lokasi`),
  UNIQUE KEY `uq_lokasi_kode` (`kode_lokasi`),
  KEY `idx_lokasi_nama` (`nama_lokasi`),
  KEY `idx_lokasi_status` (`status_aktif`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lokasi`
--

LOCK TABLES `lokasi` WRITE;
/*!40000 ALTER TABLE `lokasi` DISABLE KEYS */;
INSERT INTO `lokasi` VALUES (1,'TP','PAPUA',1,'2026-12-13 12:32:08','2026-12-13 12:32:08');
/*!40000 ALTER TABLE `lokasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id_pengguna` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint unsigned NOT NULL DEFAULT '1',
  `terakhir_login` datetime DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `uq_pengguna_username` (`username`),
  KEY `idx_pengguna_status` (`status_aktif`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,'Wowo','admin','$2y$12$Ge.HkYCMCxxLjSvuGjlKOebQm3dhorZIqT7IrItEsxv2WDmsmc/Ee',1,'2026-12-15 21:03:57','2026-12-12 21:29:07','2026-12-15 21:03:57');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `periode_gaji`
--

DROP TABLE IF EXISTS `periode_gaji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `periode_gaji` (
  `id_periode` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bulan` tinyint unsigned NOT NULL,
  `tahun` smallint unsigned NOT NULL,
  `status_periode` enum('TERBUKA','DITUTUP') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TERBUKA',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_periode`),
  UNIQUE KEY `uq_periode_bulan_tahun` (`tahun`,`bulan`),
  KEY `idx_periode_status` (`status_periode`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `periode_gaji`
--

LOCK TABLES `periode_gaji` WRITE;
/*!40000 ALTER TABLE `periode_gaji` DISABLE KEYS */;
INSERT INTO `periode_gaji` VALUES (1,1,2027,'DITUTUP',NULL,'2026-12-13 13:06:41','2026-12-15 03:43:58'),(2,12,2026,'TERBUKA',NULL,'2026-12-15 03:43:01','2026-12-15 03:43:01');
/*!40000 ALTER TABLE `periode_gaji` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_perubahan_slip`
--

DROP TABLE IF EXISTS `riwayat_perubahan_slip`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_perubahan_slip` (
  `id_riwayat` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_slip` bigint unsigned NOT NULL,
  `id_pengguna` bigint unsigned NOT NULL,
  `aksi` enum('DIBUAT','DIUBAH','FINALISASI','DIBUKA_KEMBALI','DIBATALKAN') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_sebelum` enum('DRAFT','FINAL') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_sesudah` enum('DRAFT','FINAL') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_riwayat`),
  KEY `idx_riwayat_slip_tanggal` (`id_slip`,`dibuat_pada`),
  KEY `idx_riwayat_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_riwayat_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_riwayat_slip` FOREIGN KEY (`id_slip`) REFERENCES `slip_gaji` (`id_slip`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_perubahan_slip`
--

LOCK TABLES `riwayat_perubahan_slip` WRITE;
/*!40000 ALTER TABLE `riwayat_perubahan_slip` DISABLE KEYS */;
INSERT INTO `riwayat_perubahan_slip` VALUES (1,1,1,'DIBUAT',NULL,'DRAFT','Draft dibuat melalui proses massal','2026-12-13 13:06:57'),(2,2,1,'DIBUAT',NULL,'DRAFT','Draft dibuat melalui proses massal','2026-12-13 13:06:57'),(3,3,1,'DIBUAT',NULL,'DRAFT','Draft dibuat melalui proses massal','2026-12-13 13:06:57'),(4,4,1,'DIBUAT',NULL,'DRAFT','Draft dibuat melalui proses massal','2026-12-13 13:06:57'),(5,4,1,'DIUBAH','DRAFT','DRAFT','Rincian slip diperbarui.','2026-12-13 13:13:40'),(6,4,1,'DIUBAH','DRAFT','DRAFT','Rincian slip diperbarui.','2026-12-13 13:14:03'),(7,4,1,'FINALISASI','DRAFT','FINAL','Slip difinalisasi oleh Admin.','2026-12-13 13:15:37'),(8,2,1,'DIUBAH','DRAFT','DRAFT','Rincian slip diperbarui.','2026-12-13 13:16:39'),(9,2,1,'FINALISASI','DRAFT','FINAL','Slip difinalisasi oleh Admin.','2026-12-13 13:16:45'),(10,3,1,'DIUBAH','DRAFT','DRAFT','Rincian slip diperbarui.','2026-12-13 13:17:36'),(11,3,1,'FINALISASI','DRAFT','FINAL','Slip difinalisasi oleh Admin.','2026-12-13 13:17:53'),(12,1,1,'DIUBAH','DRAFT','DRAFT','Rincian slip diperbarui.','2026-12-13 13:18:59'),(13,1,1,'DIUBAH','DRAFT','DRAFT','Rincian slip diperbarui.','2026-12-13 13:20:40'),(14,1,1,'FINALISASI','DRAFT','FINAL','Slip difinalisasi oleh Admin.','2026-12-13 13:20:45'),(15,5,1,'DIBUAT',NULL,'DRAFT','Draft dibuat melalui proses massal','2026-12-15 03:44:40'),(16,6,1,'DIBUAT',NULL,'DRAFT','Draft dibuat melalui proses massal','2026-12-15 03:44:40'),(17,7,1,'DIBUAT',NULL,'DRAFT','Draft dibuat melalui proses massal','2026-12-15 03:44:40'),(18,8,1,'DIBUAT',NULL,'DRAFT','Draft dibuat melalui proses massal','2026-12-15 03:44:40');
/*!40000 ALTER TABLE `riwayat_perubahan_slip` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `slip_gaji`
--

DROP TABLE IF EXISTS `slip_gaji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `slip_gaji` (
  `id_slip` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_slip` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_karyawan` bigint unsigned NOT NULL,
  `id_periode` bigint unsigned NOT NULL,
  `id_pengguna` bigint unsigned NOT NULL,
  `nik_snapshot` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_ptkp_snapshot` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bagian_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_toko_snapshot` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_toko_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_lokasi_snapshot` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_lokasi_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_koordinator_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_npwp_snapshot` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gaji_bruto` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_potongan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `gaji_diterima` decimal(15,2) NOT NULL DEFAULT '0.00',
  `saldo_nsb` decimal(15,2) DEFAULT NULL,
  `status_slip` enum('DRAFT','FINAL') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'DRAFT',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `finalized_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_slip`),
  UNIQUE KEY `uq_slip_nomor` (`nomor_slip`),
  UNIQUE KEY `uq_slip_karyawan_periode` (`id_karyawan`,`id_periode`),
  KEY `idx_slip_periode_status` (`id_periode`,`status_slip`),
  KEY `idx_slip_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_slip_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_slip_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_slip_periode` FOREIGN KEY (`id_periode`) REFERENCES `periode_gaji` (`id_periode`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `slip_gaji`
--

LOCK TABLES `slip_gaji` WRITE;
/*!40000 ALTER TABLE `slip_gaji` DISABLE KEYS */;
INSERT INTO `slip_gaji` VALUES (1,'SG-202701-01122601',1,1,1,'01122601','YANTO DISUM','TK/0','AREA (BRANCH)','Chief Of Store','TJ-02','Hamadi','TP','PAPUA','SALMAN','501350193952000',6680000.00,724100.00,5955900.00,900000.00,'FINAL','','2026-12-13 13:06:57','2026-12-13 13:20:45','2026-12-13 13:20:45'),(2,'SG-202701-01122602',2,1,1,'01122602','SYAHRUL PUK','TK/0','AREA (BRANCH)','Assistant Chief Of Store','TJ-02','Hamadi','TP','PAPUA','SALMAN','501360703952000',5980000.00,224100.00,5755900.00,900000.00,'FINAL','','2026-12-13 13:06:57','2026-12-13 13:16:45','2026-12-13 13:16:45'),(3,'SG-202701-01122603',3,1,1,'01122603','UDIN','TK/0','AREA (BRANCH)','Merchandiser','TJ-02','Hamadi','TP','PAPUA','SALMAN','501850223952000',5380000.00,1224100.00,4155900.00,900000.00,'FINAL','','2026-12-13 13:06:57','2026-12-13 13:17:53','2026-12-13 13:17:53'),(4,'SG-202701-01122604',4,1,1,'01122604','GLORIA SINTIN','TK/0','AREA (BRANCH)','Crew','TJ-02','Hamadi','TP','PAPUA','SALMAN','501450173982000',4880000.00,624100.00,4255900.00,900000.00,'FINAL','','2026-12-13 13:06:57','2026-12-13 13:15:37','2026-12-13 13:15:37'),(5,'SG-202612-01122601',1,2,1,'01122601','YANTO DISUM','TK/0','AREA (BRANCH)','Chief Of Store','TJ-02','Hamadi','TP','PAPUA','SALMAN','501350193952000',0.00,0.00,0.00,NULL,'DRAFT',NULL,'2026-12-15 03:44:40','2026-12-15 03:44:40',NULL),(6,'SG-202612-01122602',2,2,1,'01122602','SYAHRUL PUK','TK/0','AREA (BRANCH)','Assistant Chief Of Store','TJ-02','Hamadi','TP','PAPUA','SALMAN','501360703952000',0.00,0.00,0.00,NULL,'DRAFT',NULL,'2026-12-15 03:44:40','2026-12-15 03:44:40',NULL),(7,'SG-202612-01122603',3,2,1,'01122603','UDIN','TK/0','AREA (BRANCH)','Merchandiser','TJ-02','Hamadi','TP','PAPUA','SALMAN','501850223952000',0.00,0.00,0.00,NULL,'DRAFT',NULL,'2026-12-15 03:44:40','2026-12-15 03:44:40',NULL),(8,'SG-202612-01122604',4,2,1,'01122604','GLORIA SINTIN','TK/0','AREA (BRANCH)','Crew','TJ-02','Hamadi','TP','PAPUA','SALMAN','501450173982000',0.00,0.00,0.00,NULL,'DRAFT',NULL,'2026-12-15 03:44:40','2026-12-15 03:44:40',NULL);
/*!40000 ALTER TABLE `slip_gaji` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `toko`
--

DROP TABLE IF EXISTS `toko`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `toko` (
  `id_toko` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_toko` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_toko` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_lokasi` bigint unsigned DEFAULT NULL,
  `id_koordinator` bigint unsigned DEFAULT NULL,
  `status_aktif` tinyint unsigned NOT NULL DEFAULT '1',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_toko`),
  UNIQUE KEY `uq_toko_kode` (`kode_toko`),
  KEY `idx_toko_lokasi` (`id_lokasi`),
  KEY `idx_toko_koordinator` (`id_koordinator`),
  KEY `idx_toko_nama` (`nama_toko`),
  KEY `idx_toko_status` (`status_aktif`),
  CONSTRAINT `fk_toko_koordinator` FOREIGN KEY (`id_koordinator`) REFERENCES `koordinator` (`id_koordinator`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_toko_lokasi` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id_lokasi`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `toko`
--

LOCK TABLES `toko` WRITE;
/*!40000 ALTER TABLE `toko` DISABLE KEYS */;
INSERT INTO `toko` VALUES (1,'TJ-02','Hamadi','Hamadi',1,1,1,'2026-12-13 12:35:40','2026-12-13 12:36:46'),(2,'TJ-01','Padang Bulan','Padang Bulan',1,2,1,'2026-12-13 12:36:33','2026-12-13 12:36:33'),(3,'TJ-03','Waena','Waena',1,2,1,'2026-12-13 12:37:09','2026-12-13 12:37:09'),(4,'TJ-04','Polimak','Polimak',1,3,1,'2026-12-13 12:37:33','2026-12-13 12:37:33');
/*!40000 ALTER TABLE `toko` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18 21:18:54
