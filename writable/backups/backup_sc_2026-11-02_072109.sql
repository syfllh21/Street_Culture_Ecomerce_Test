-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: street_culture_test
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `diskon`
--

DROP TABLE IF EXISTS `diskon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `diskon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_promo` varchar(100) NOT NULL,
  `tipe_diskon` enum('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai_diskon` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diskon`
--

LOCK TABLES `diskon` WRITE;
/*!40000 ALTER TABLE `diskon` DISABLE KEYS */;
INSERT INTO `diskon` VALUES (25,'NEW YEAR','persen',9,'2026-10-28','2026-11-04',1,'2026-10-28 11:33:04');
/*!40000 ALTER TABLE `diskon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diskon_produk`
--

DROP TABLE IF EXISTS `diskon_produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `diskon_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `diskon_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `diskon_id` (`diskon_id`),
  KEY `produk_id` (`produk_id`),
  CONSTRAINT `fk_dp_diskon` FOREIGN KEY (`diskon_id`) REFERENCES `diskon` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_dp_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diskon_produk`
--

LOCK TABLES `diskon_produk` WRITE;
/*!40000 ALTER TABLE `diskon_produk` DISABLE KEYS */;
INSERT INTO `diskon_produk` VALUES (25,25,45);
/*!40000 ALTER TABLE `diskon_produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (3,'Tshirt','2026-02-23 16:00:22',NULL),(4,'Pants','2026-02-23 16:00:22',NULL),(5,'Accessories','2026-02-23 16:00:22',NULL);
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-10-28-123553','App\\Database\\Migrations\\AddProductMultiPhotos','default','App',1793190986,1),(2,'2026-10-29-030806','App\\Database\\Migrations\\CreateMidtransPaymentTables','default','App',1793243313,2),(3,'2026-10-29-060000','App\\Database\\Migrations\\CreateUpsellingTables','default','App',1793253628,3),(4,'2026-10-31-113000','App\\Database\\Migrations\\AddKualitasBahanToProduk','default','App',1793446569,4),(5,'2026-10-31-113000','App\\Database\\Migrations\\OverhaulEngineUpsellingAutomatic','default','App',1793449281,5),(6,'2026-11-01-013000','App\\Database\\Migrations\\CreatePengaturanUpselling','default','App',1793471576,6),(7,'2026-11-02-090000','App\\Database\\Migrations\\AddPerformanceIndexes','default','App',1793600016,7);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengaturan_upselling`
--

DROP TABLE IF EXISTS `pengaturan_upselling`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengaturan_upselling` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `persentase_kenaikan` int(5) NOT NULL DEFAULT 30,
  `upgrade_tipis` varchar(50) NOT NULL DEFAULT 'Sedang',
  `upgrade_sedang` varchar(50) NOT NULL DEFAULT 'Tebal',
  `upgrade_tebal` varchar(50) NOT NULL DEFAULT 'Eksklusif',
  `upgrade_eksklusif` varchar(50) NOT NULL DEFAULT 'Eksklusif',
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaturan_upselling`
--

LOCK TABLES `pengaturan_upselling` WRITE;
/*!40000 ALTER TABLE `pengaturan_upselling` DISABLE KEYS */;
INSERT INTO `pengaturan_upselling` VALUES (1,20,'Sedang','Tebal','Eksklusif','Tebal','2026-10-31 18:43:47');
/*!40000 ALTER TABLE `pengaturan_upselling` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT 'Pelanggan Umum',
  `email_pelanggan` varchar(100) DEFAULT NULL,
  `nomor_telepon` varchar(20) DEFAULT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `catatan_pembayaran` varchar(255) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `midtrans_order_id` varchar(100) DEFAULT NULL,
  `midtrans_snap_token` varchar(255) DEFAULT NULL,
  `status` enum('pending','lunas','proses','dikirim','selesai','dibatalkan') DEFAULT 'pending',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `nomor_resi` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pesanan_user` (`user_id`),
  KEY `idx_pesanan_status` (`status`),
  KEY `idx_pesanan_tanggal` (`tanggal`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES (16,10,'2026-04-13','jilli zildjian','jillizildjian4@gmail.com','08197314348','cipaku','Bandung',NULL,130000.00,NULL,NULL,'lunas',NULL,'-','2026-04-13 13:25:41','2026-10-29 03:40:36'),(17,10,'2026-07-31','wdohqwd','jillizildjian4@gmail.com','qwdqhwdh','jd0whqd0h','Subang',NULL,260000.00,NULL,NULL,'lunas',NULL,'8658877','2026-07-31 14:28:59','2026-07-31 14:29:45'),(19,12,'2026-10-29','dasda','zidan@gmail.com','dasa','dasad','Subang','SC-1CDA0',330000.00,'SC-19-1793247034','MOCK-SNAP-TOKEN-9E7D3C683064C2E698557362','lunas',NULL,'-','2026-10-29 04:10:34','2026-10-29 04:10:39'),(20,10,'2026-10-29','jilli zildjian','jillizildjian4@gmail.com','08197314348','cipaku','Bandung','UPGRADE-FROM-#ORD-0016',35000.00,'SC-20-1793257002','MOCK-SNAP-TOKEN-EBA754A6E62CD7825BBD38BA','pending',NULL,'-','2026-10-29 06:56:42','2026-10-29 06:56:43'),(21,12,'2026-10-29','sadad','zidan@gmail.com','dsadas','dasdsa','Subang','SC-99BCB',20000.00,'SC-21-1793257026','MOCK-SNAP-TOKEN-8E5B1AC4BC065094E1BE78F7','lunas',NULL,'-','2026-10-29 06:57:06','2026-10-29 06:57:11'),(22,12,'2026-10-29','dsaasda','zidan@gmail.com','dsadad','das','Bandung','SC-F834D',130000.00,'SC-22-1793257332','MOCK-SNAP-TOKEN-65ACCBC6780D679930AF9574','lunas',NULL,'-','2026-10-29 07:02:12','2026-10-29 07:02:43'),(23,12,'2026-10-29','dsaasda','zidan@gmail.com','dsadad','das','Bandung','UPGRADE-FROM-#ORD-0022',35000.00,'SC-23-1793257377','MOCK-SNAP-TOKEN-A9091EF220A1CA048B80DA18','lunas',NULL,'-','2026-10-29 07:02:57','2026-10-29 07:03:13'),(24,12,'2026-10-29','DSADAS','zidan@gmail.com','SDAD','DASDA','Jakarta','SC-826B7',130000.00,'SC-24-1793257799','MOCK-SNAP-TOKEN-0A5A861A6800EE04CA6AE890','lunas',NULL,'-','2026-10-29 07:09:59','2026-10-29 07:10:02'),(25,10,'2026-10-29','jilli zildjian','jillizildjian4@gmail.com','08197314348','cipaku','Bandung','UPGRADE-FROM-#ORD-0016',35000.00,'SC-25-1793260020','MOCK-SNAP-TOKEN-8A2F0D95B0DD59EED489477D','pending',NULL,'-','2026-10-29 07:46:59','2026-10-29 07:47:01'),(26,12,'2026-10-29','dasda','zidan@gmail.com','dsad','dasd','Bandung','SC-A6558',130000.00,'SC-26-1793267305','MOCK-SNAP-TOKEN-E4C827F5DBF86A1893FF5823','lunas',NULL,'-','2026-10-29 09:48:25','2026-10-29 09:48:28'),(27,12,'2026-10-29','dasd','zidan@gmail.com','ddasd','dasds','Jakarta','SC-D2D75',40000.00,'SC-27-1793267417','MOCK-SNAP-TOKEN-BD00314B622B352C50CCC9EF','lunas',NULL,'-','2026-10-29 09:50:17','2026-10-29 09:50:20'),(28,12,'2026-10-29','asdas','zidan@gmail.com','dasda','dasda','Subang','SC-04499',180000.00,'SC-28-1793267468','MOCK-SNAP-TOKEN-2C59BD2665D6AC472B1B0D8D','lunas',NULL,'333333333333333','2026-10-29 09:51:08','2026-10-29 10:19:07'),(29,12,'2026-10-29','dasda','zidan@gmail.com','das','da','Bandung','SC-899AC',130000.00,'SC-29-1793269726','MOCK-SNAP-TOKEN-40D8D343BF1E771879C4FDD5','lunas',NULL,'-','2026-10-29 10:28:46','2026-10-29 10:28:48'),(30,13,'2026-10-31','dsaas','zidan2@gmail.com','dss','aaa','Jakarta','SC-66836',130000.00,'SC-30-1793450514','MOCK-SNAP-TOKEN-A6D4127BCF8894054A7CB474','lunas',NULL,'-','2026-10-31 12:41:54','2026-10-31 12:41:56'),(31,12,'2026-10-31','12121','zidan@gmail.com','21121','212121','Jakarta','SC-47479',130000.00,'SC-31-1793452569','MOCK-SNAP-TOKEN-5EB8F0F272E2BFF8E2711DE7','lunas',NULL,'-','2026-10-31 13:16:09','2026-10-31 13:16:11'),(32,13,'2026-10-31','543','zidan2@gmail.com','121','aaaaaaa','Bandung','SC-E7F8B',182000.00,'SC-32-1793470529','MOCK-SNAP-TOKEN-A55BCCF58735909261C8A2BF','lunas',NULL,'-','2026-10-31 18:15:29','2026-10-31 18:15:32'),(33,13,'2026-10-31','aaa','zidan2@gmail.com','aa','aa','Bandung','SC-62671',70000.00,'SC-33-1793470567','MOCK-SNAP-TOKEN-D6FD998F620A03D3F73A5C58','lunas',NULL,'-','2026-10-31 18:16:07','2026-10-31 18:16:09'),(34,13,'2026-10-31','aa','zidan2@gmail.com','ss','ff','Bandung','SC-2E0ED',130000.00,'SC-34-1793471230','MOCK-SNAP-TOKEN-A2A62BE1B96CDDC922CAA84E','lunas',NULL,'-','2026-10-31 18:27:10','2026-10-31 18:27:12'),(35,13,'2026-10-31','ss','zidan2@gmail.com','dd','sdada','Jakarta','SC-46597',200000.00,'SC-35-1793471255','MOCK-SNAP-TOKEN-F6C7D9CA68763611154F2D4A','lunas',NULL,'-','2026-10-31 18:27:35','2026-10-31 18:27:37'),(36,13,'2026-10-31','1234566','zidan2@gmail.com','9999','bkhg','Subang','SC-C81D6',250000.00,'SC-36-1793472513','MOCK-SNAP-TOKEN-9FBB3A514F28604448C42B04','lunas',NULL,'-','2026-10-31 18:48:33','2026-10-31 18:48:35'),(37,12,'2026-11-01','dsa','zidan@gmail.com','das','dasdasd','Semarang','SC-2FBF6',20000.00,'SC-37-1793514489','MOCK-SNAP-TOKEN-383230A4F36FB4D9AD48C377','selesai',NULL,'-321321321312','2026-11-01 06:28:09','2026-11-01 07:07:59'),(42,12,'2026-11-01','sasa','zidan@gmail.com','sas','sa','Subang','SC-7866E',200000.00,'SC-42-1793518276','875f9ccc-854c-4744-95eb-6ea5b9c540d8','selesai',NULL,'2222112121','2026-11-01 07:31:16','2026-11-01 07:41:49'),(43,12,'2026-11-01','aaaaaaaaaaaaaa','zidan@gmail.com','aaaaaaaaaaaaa','aaaaaaaaaaaaaaaaaaaaaaa','Surabaya','SC-874A6',70000.00,'SC-43-1793518939','c437c068-d8ee-47ff-8917-974793f7ec23','selesai',NULL,'13123112131231313','2026-11-01 07:42:19','2026-11-01 07:44:08'),(44,12,'2026-11-01','hhhh','zidan@gmail.com','123344','kokkok','Bandung','SC-B5E68',70000.00,'SC-44-1793537773','2b38d368-1509-4ad4-8add-57766fd53f91','selesai',NULL,'333333333333333','2026-11-01 12:56:13','2026-11-01 12:58:05'),(45,12,'2026-11-01','gjghgj','zidan@gmail.com','909880','ggkj','Jakarta','SC-6E91D',130000.00,'SC-45-1793538703','12d3e3bd-ba76-4554-a362-2697b5250ef7','selesai',NULL,'67687686886787888','2026-11-01 13:11:43','2026-11-01 13:13:20'),(46,12,'2026-11-01','sasas','zidan@gmail.com','sasa','sasa','Subang','SC-AFE16',250000.00,'SC-46-1793539565','4f568083-309e-468a-9217-0f0a820c4c65','selesai',NULL,'-','2026-11-01 13:26:05','2026-11-01 13:26:49'),(47,12,'2026-11-01','adsad','zidan@gmail.com','dasdasd','dsadasdas','Bandung','SC-39688',200000.00,'SC-47-1793539741','923ab750-f49f-4272-a26f-f25947119183','selesai',NULL,'-','2026-11-01 13:29:01','2026-11-01 13:29:40'),(48,12,'2026-11-01','huui','zidan@gmail.com','gygyu','ighuojo','Bandung','SC-03DC5',200000.00,'SC-48-1793544294','05a0c89f-cfc1-4db6-b1da-6791f325fafc','pending',NULL,'-','2026-11-01 14:44:54','2026-11-01 14:44:55');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan_detail`
--

DROP TABLE IF EXISTS `pesanan_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pesanan_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(11) DEFAULT NULL,
  `produk_name` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  CONSTRAINT `pesanan_detail_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan_detail`
--

LOCK TABLES `pesanan_detail` WRITE;
/*!40000 ALTER TABLE `pesanan_detail` DISABLE KEYS */;
INSERT INTO `pesanan_detail` VALUES (14,16,'T-shirt Street Culture \"Homies\"','1773246842_ad65e51c81dbac1635bc.png',130000,1,'M'),(15,17,'Street Culture Bundle Pack','1773344751_9e224afe7baa78e65965.png',260000,1,'accessories_only'),(19,19,'Street Culture Bundle Pack','1773344751_9e224afe7baa78e65965.png',330000,1,'XL'),(20,20,'[UPGRADE PREMIUM] T-shirt Street Culture \"Artifical\" Limited Heavyweight','1773247023_6a727be32210d55ff54f.png',35000,1,'M'),(21,21,'Gelang Black Street Culture \"SC New\"','1773247476_40625320f102b840b282.png',20000,1,'L'),(22,22,'T-shirt Street Culture \"Homies\"','1773246842_ad65e51c81dbac1635bc.png',130000,1,'M'),(23,23,'[UPGRADE PREMIUM] T-shirt Street Culture \"Artifical\" Limited Heavyweight','1773247023_6a727be32210d55ff54f.png',35000,1,'M'),(24,24,'T-shirt Street Culture \"Not Party\"','1773246870_16cd4af0b0a681f0515b.png',130000,1,'L'),(25,25,'[UPGRADE PREMIUM] T-shirt Street Culture \"Artifical\" Limited Heavyweight','1773247023_6a727be32210d55ff54f.png',35000,1,'M'),(26,26,'T-shirt Street Culture\"Street\"','1773247047_34a537fb4240d4c680b1.png',130000,1,'L'),(27,27,'Gelang Black Street Culture \"Street Culture\"','1773247444_dcf356413eaaf6316082.png',20000,2,'L'),(28,28,'Jort Pants Black Street Culture \"Street Culture\"','1773247209_57a71ec66c82bb379369.png',180000,1,'S'),(29,29,'T-shirt Street Culture \"Crhome\"','1773246983_cc3281a1970ece4d7bbf.png',130000,1,'S'),(30,30,'T-shirt Street Culture \"Homies\"','1773246842_ad65e51c81dbac1635bc.png',130000,1,'L'),(31,31,'T-shirt Street Culture \"Homies\"','1773246842_ad65e51c81dbac1635bc.png',130000,1,'XL'),(32,32,'Baggy Pants Blue Street Culture\"Street Culture\"','1773247155_f276c90f1bcd8e226055.png',182000,1,'XL'),(33,33,'Trucker Hat Blue Street Culture \"SC\"','1773247293_1215dc1508d8cc8fb1af.png',70000,1,'M'),(34,34,'T-shirt Street Culture \"Not Party\"','1773246870_16cd4af0b0a681f0515b.png',130000,1,'S'),(35,35,'T-shirt Street Culture \"Artifical\" Limited Heavyweight','1773247023_6a727be32210d55ff54f.png',200000,1,'XL'),(36,36,'T-shirt Street Culture \"Brutallity\"','1773246906_501f3b73774b7921aa87.png',250000,1,'M'),(37,37,'Gelang Black Street Culture \"Street Culture\"','1773247444_dcf356413eaaf6316082.png',20000,1,'M'),(42,42,'T-shirt Street Culture \"Artifical\" Limited Heavyweight','1773247023_6a727be32210d55ff54f.png',200000,1,'M'),(43,43,'Trucker Hat Blue Street Culture \"SC\"','1773247293_1215dc1508d8cc8fb1af.png',70000,1,'S'),(44,44,'Trucker Hat Black Street Culture \"Street Culture\"','1773247336_faede3acd97360acd0af.png',70000,1,'M'),(45,45,'T-shirt Street Culture \"Homies\"','1773246842_ad65e51c81dbac1635bc.png',130000,1,'L'),(46,46,'T-shirt Street Culture \"Brutallity\"','1773246906_501f3b73774b7921aa87.png',250000,1,'M'),(47,47,'T-shirt Street Culture \"Artifical\" Limited Heavyweight','1773247023_6a727be32210d55ff54f.png',200000,1,'S'),(48,48,'T-shirt Street Culture \"Artifical\" Limited Heavyweight','1773247023_6a727be32210d55ff54f.png',200000,1,'S');
/*!40000 ALTER TABLE `pesanan_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(150) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `foto_belakang` varchar(255) DEFAULT NULL,
  `foto_detail` varchar(255) DEFAULT NULL,
  `gambar2` varchar(255) DEFAULT NULL,
  `gambar3` varchar(255) DEFAULT NULL,
  `gambar4` varchar(255) DEFAULT NULL,
  `gambar5` varchar(255) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deskripsi` text DEFAULT NULL,
  `bahan` varchar(150) DEFAULT NULL,
  `kategori_bahan` enum('Tipis','Sedang','Tebal','Eksklusif') NOT NULL DEFAULT 'Sedang',
  `tingkatan` enum('reguler','premium','eksklusif') NOT NULL DEFAULT 'reguler',
  `sizes` varchar(50) NOT NULL DEFAULT 'S,M,L,XL',
  PRIMARY KEY (`id`),
  KEY `fk_produk_kategori` (`id_kategori`),
  KEY `idx_produk_nama` (`nama_produk`),
  CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES (39,'T-shirt Street Culture \"Homies\"','1773246842_ad65e51c81dbac1635bc.png',NULL,NULL,NULL,NULL,NULL,NULL,3,130000,7,'2026-03-11 16:34:02','2026-11-01 13:11:43','T- shirt Street Culture “Homies”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker','Heavyweight 18s 100% Cotton','Sedang','reguler','S,M,L,XL'),(40,'T-shirt Street Culture \"Not Party\"','1773246870_16cd4af0b0a681f0515b.png',NULL,NULL,NULL,NULL,NULL,NULL,3,130000,7,'2026-03-11 16:34:30','2026-10-31 18:27:10','T- shirt Street Culture “Not Party”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker','Heavyweight 18s 100% Cotton','Sedang','reguler','S,M,L,XL'),(41,'T-shirt Street Culture \"Brutallity\"','1773246906_501f3b73774b7921aa87.png',NULL,NULL,NULL,NULL,NULL,NULL,3,250000,5,'2026-03-11 16:35:06','2026-11-01 13:26:05','T- shirt Street Culture “Brutallity”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker','Heavyweight 18s 100% Cotton','Tebal','eksklusif','S,M,L,XL'),(42,'T-shirt Street Culture \"Crhome\"','1773246983_cc3281a1970ece4d7bbf.png',NULL,NULL,NULL,NULL,NULL,NULL,3,130000,7,'2026-03-11 16:36:23','2026-10-29 10:28:46','T- shirt Street Culture “Crhome”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker','Heavyweight 18s 100% Cotton','Sedang','reguler','S,M,L,XL'),(43,'T-shirt Street Culture \"Artifical\" Limited Heavyweight','1773247023_6a727be32210d55ff54f.png',NULL,NULL,NULL,NULL,NULL,NULL,3,200000,1,'2026-03-11 16:37:03','2026-11-01 14:44:54','T- shirt Street Culture “Liquid”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker','Heavyweight 18s 100% Cotton USA (Super Tebal 230 GSM), High Density Plastisol Printed','Tebal','premium','S,M,L,XL'),(44,'T-shirt Street Culture\"Street\"','1773247047_34a537fb4240d4c680b1.png',NULL,NULL,NULL,NULL,NULL,NULL,3,130000,9,'2026-03-11 16:37:27','2026-10-29 09:48:25','T- shirt Street Culture “Street”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker','Heavyweight 18s 100% Cotton','Sedang','reguler','S,M,L,XL'),(45,'Baggy Pants Blue Street Culture\"Street Culture\"','1773247155_f276c90f1bcd8e226055.png',NULL,NULL,NULL,NULL,NULL,NULL,4,200000,3,'2026-03-11 16:39:15','2026-11-01 06:58:35','Baggy Pants Blue Street Culture “Street Culture”\r\nInfo Produk\r\n-12 oz Non Stretch Jeans\r\n-Color Blue\r\n-4 Pocket Pants\r\n-Free Sticker','12 oz Non-Stretch Denim Jeans','Tebal','reguler','S,M,L,XL'),(46,'Jort Pants Black Street Culture \"Street Culture\"','1773247209_57a71ec66c82bb379369.png',NULL,NULL,NULL,NULL,NULL,NULL,4,180000,2,'2026-03-11 16:40:09','2026-11-01 07:29:39','Jorts Pants Blue Street Culture “Street Culture”\r\nInfo Produk\r\n-12 oz Non Stretch Jeans\r\n-Color Black\r\n-4 Pocket Pants\r\n-Free Sticker','12 oz Non-Stretch Denim Jeans','Tebal','reguler','S,M,L,XL'),(47,'Sweatpants Black Street Culture \"Street Culture\"','1773247254_289a2daaa22d0fac2178.png',NULL,NULL,NULL,NULL,NULL,NULL,4,120000,6,'2026-03-11 16:40:54','2026-10-31 11:36:49','Sweatpants Blue Street Culture “Street Culture”\r\nInfo Produk\r\n-Heavyweight Fleece 330gsm\r\n-Color Black\r\n-All Size ( L )\r\n-Free Sticker','12 oz Non-Stretch Denim Jeans','Tebal','reguler','S,M,L,XL'),(48,'Trucker Hat Blue Street Culture \"SC\"','1773247293_1215dc1508d8cc8fb1af.png',NULL,NULL,NULL,NULL,NULL,NULL,5,70000,3,'2026-03-11 16:41:33','2026-11-01 07:42:19','Trucker Hat Blue Street Culture “SC”\r\nInfo Produk\r\n-100%Twill\r\n-Color Blue\r\n-All Size (L)\r\n-Free Sticker','100% Premium Twill','Tipis','reguler','S,M,L,XL'),(49,'Trucker Hat Black Street Culture \"Street Culture\"','1773247336_faede3acd97360acd0af.png',NULL,NULL,NULL,NULL,NULL,NULL,5,70000,3,'2026-03-11 16:42:16','2026-11-01 12:56:13','Trucker Hat Black Street Culture “Steet Cultuure”\r\nInfo Produk\r\n-100%Twill\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker','100% Premium Twill','Tipis','reguler','S,M,L,XL'),(50,'Trucker Hat Green Street Culture \"Grafiti\"','1773247376_1b0caadbf30167b91850.png',NULL,NULL,NULL,NULL,NULL,NULL,5,70000,5,'2026-03-11 16:42:56','2026-10-31 11:36:49','Trucker Hat Green Street Culture “Steet Cultuure”\r\nInfo Produk\r\n-100%Twill\r\n-Color Green\r\n-All Size (L)\r\n-Free Sticker','100% Premium Twill','Tipis','reguler','S,M,L,XL'),(51,'Gelang Black Street Culture \"SC\"','1773247411_4c164e52a5ae91ba44fa.png',NULL,NULL,NULL,NULL,NULL,NULL,5,20000,6,'2026-03-11 16:43:31','2026-10-31 11:36:49','Gelang Black Street Culture “SC”\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker','High Quality Latex Rubber','Tipis','reguler','S,M,L,XL'),(52,'Gelang Black Street Culture \"Street Culture\"','1773247444_dcf356413eaaf6316082.png',NULL,NULL,NULL,NULL,NULL,NULL,5,20000,1,'2026-03-11 16:44:04','2026-11-01 06:56:40','Gelang Black Street Culture “Street Culture”\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker','High Quality Latex Rubber','Tipis','reguler','S,M,L,XL'),(53,'Gelang Black Street Culture \"SC New\"','1773247476_40625320f102b840b282.png',NULL,NULL,NULL,NULL,NULL,NULL,5,20000,4,'2026-03-11 16:44:36','2026-10-31 11:36:49','Gelang Black Street Culture “SC”\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker','High Quality Latex Rubber','Tipis','reguler','S,M,L,XL');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk_bundle`
--

DROP TABLE IF EXISTS `produk_bundle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produk_bundle` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `main_product_id` int(11) NOT NULL,
  `bundle_product_id` int(11) NOT NULL,
  `bundle_image` varchar(255) DEFAULT NULL,
  `keterangan_bundle` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `harga_bundle_acc` int(11) DEFAULT 0,
  `harga_bundle_full` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `main_product_id` (`main_product_id`),
  KEY `bundle_product_id` (`bundle_product_id`),
  CONSTRAINT `produk_bundle_ibfk_1` FOREIGN KEY (`main_product_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `produk_bundle_ibfk_2` FOREIGN KEY (`bundle_product_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk_bundle`
--

LOCK TABLES `produk_bundle` WRITE;
/*!40000 ALTER TABLE `produk_bundle` DISABLE KEYS */;
INSERT INTO `produk_bundle` VALUES (28,40,47,'1773247593_7bd83a5d3f91dffe2334.png','','2026-03-11 16:46:33',0,0),(29,42,48,'1773247657_d9ea78d8d9f11f8d7146.png','','2026-03-11 16:47:37',0,0),(30,42,51,'1773247657_0278ba053135ef89166a.png','','2026-03-11 16:47:37',0,0),(31,43,46,'1773247699_3bb3f115c5cc0deac141.png','','2026-03-11 16:48:19',0,0),(32,43,53,'1773247699_e888df055d81dd125d35.png','','2026-03-11 16:48:19',0,0),(37,45,39,'1773341747_8eb3c3090098b0c53865.png','','2026-03-12 18:55:47',0,0),(38,45,49,'1773341747_93278618bd6b08cbd0d5.png','','2026-03-12 18:55:47',0,0),(39,44,47,'1773344751_9e224afe7baa78e65965.png','','2026-03-12 19:45:51',0,0),(40,44,50,'1773344751_5f081cffbcbdf1aba515.png','','2026-03-12 19:45:51',0,0),(41,46,43,'1773344854_5a226170145aa621fa19.png','','2026-03-12 19:47:34',0,0),(42,46,53,'1773344854_e2bc52dbf0273256eeac.png','','2026-03-12 19:47:34',0,0),(45,48,42,'1773344930_0f92d6c41208c64a2d75.png','','2026-03-12 19:48:50',0,0),(46,48,51,'1773344930_392a81d5abc74d40fa8b.png','','2026-03-12 19:48:50',0,0),(47,49,39,'1773344966_6cc2ca4ead6edd42fe5e.png','','2026-03-12 19:49:26',0,0),(48,49,45,'1773344966_ff206d3e35b2bc1b5cb9.png','','2026-03-12 19:49:26',0,0),(49,50,44,'1773344997_d5b322b3050191bbb03d.png','','2026-03-12 19:49:57',0,0),(50,50,47,'1773344997_2ceccaf563284cb41dc1.png','','2026-03-12 19:49:57',0,0),(51,51,42,'1773345039_0216ec666bea0cb37fa2.png','','2026-03-12 19:50:39',0,0),(52,51,48,'1773345039_68e7b9edecec02a54b10.png','','2026-03-12 19:50:39',0,0),(53,53,43,'1773345078_2b41f2d589371e960924.png','','2026-03-12 19:51:18',0,0),(54,53,46,'1773345078_3e415f1057f043843e1d.png','','2026-03-12 19:51:18',0,0),(55,41,45,'1773365780_3431f72e7f391afef722.png','','2026-03-13 01:36:20',0,0),(58,39,45,'1773371478_550f7e051cf4a3a25854.png','','2026-03-13 03:11:18',0,0),(59,39,49,'1773371478_0b95b329e95ece662e20.png','','2026-03-13 03:11:18',0,0),(64,47,44,'1773344888_db30d49d9fcdeeb67443.png','','2026-10-29 08:16:58',0,0),(65,47,48,NULL,'','2026-10-29 08:16:58',0,0),(66,47,50,'1773344888_9b61542c9c1320fcf232.png','','2026-10-29 08:16:58',0,0);
/*!40000 ALTER TABLE `produk_bundle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk_upsell`
--

DROP TABLE IF EXISTS `produk_upsell`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produk_upsell` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `produk_id_asal` int(11) NOT NULL,
  `produk_id_tujuan` int(11) NOT NULL,
  `tingkatan_asal` varchar(30) DEFAULT 'reguler',
  `tingkatan_tujuan` varchar(30) DEFAULT 'premium',
  `keunggulan_bahan` text DEFAULT NULL,
  `selisih_harga` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pu_asal` (`produk_id_asal`),
  KEY `idx_pu_tujuan` (`produk_id_tujuan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk_upsell`
--

LOCK TABLES `produk_upsell` WRITE;
/*!40000 ALTER TABLE `produk_upsell` DISABLE KEYS */;
/*!40000 ALTER TABLE `produk_upsell` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parameter` varchar(50) DEFAULT NULL,
  `nilai` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `parameter` (`parameter`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_background','1793167260_4e5c6260bd895540b479.jpg'),(2,'upsell_selesai_produk_1','43'),(3,'upsell_selesai_produk_2','45'),(4,'upsell_selesai_produk_3','48');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaksi_pembayaran`
--

DROP TABLE IF EXISTS `transaksi_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transaksi_pembayaran` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(11) NOT NULL,
  `midtrans_order_id` varchar(100) DEFAULT NULL,
  `midtrans_transaction_id` varchar(100) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `gross_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `transaction_status` varchar(50) NOT NULL,
  `settlement_time` datetime DEFAULT NULL,
  `raw_response` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  KEY `midtrans_order_id` (`midtrans_order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaksi_pembayaran`
--

LOCK TABLES `transaksi_pembayaran` WRITE;
/*!40000 ALTER TABLE `transaksi_pembayaran` DISABLE KEYS */;
INSERT INTO `transaksi_pembayaran` VALUES (1,16,'SC-16-1700000000','TX-TEST-1793245008','qris',130000.00,'settlement','2026-10-29 03:36:48','{\"order_id\":\"SC-16-1700000000\",\"status_code\":\"200\",\"gross_amount\":\"130000.00\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\",\"transaction_id\":\"TX-TEST-1793245008\"}','2026-10-29 03:36:48'),(2,16,'SC-16-1700000000','TX-TEST-1793245008','qris',130000.00,'settlement','2026-10-29 03:36:49','{\"order_id\":\"SC-16-1700000000\",\"status_code\":\"200\",\"gross_amount\":\"130000.00\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\",\"transaction_id\":\"TX-TEST-1793245008\"}','2026-10-29 03:36:49'),(3,16,'SC-16-1700000000','TX-TEST-EXPIRE-1793245235','qris',130000.00,'expire','2026-10-29 03:40:36','{\"order_id\":\"SC-16-1700000000\",\"status_code\":\"202\",\"gross_amount\":\"130000.00\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"expire\",\"payment_type\":\"qris\",\"transaction_id\":\"TX-TEST-EXPIRE-1793245235\"}','2026-10-29 03:40:36'),(4,19,'SC-19-1793247034','','qris',330000.00,'settlement','2026-10-29 04:10:39','{\"order_id\":\"SC-19-1793247034\",\"status_code\":\"200\",\"gross_amount\":\"330000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-29 04:10:39'),(5,21,'SC-21-1793257026','','qris',20000.00,'settlement','2026-10-29 06:57:11','{\"order_id\":\"SC-21-1793257026\",\"status_code\":\"200\",\"gross_amount\":\"20000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-29 06:57:11'),(6,22,'SC-22-1793257332','','qris',130000.00,'settlement','2026-10-29 07:02:43','{\"order_id\":\"SC-22-1793257332\",\"status_code\":\"200\",\"gross_amount\":\"130000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-29 07:02:43'),(7,23,'SC-23-1793257377','','qris',35000.00,'settlement','2026-10-29 07:03:13','{\"order_id\":\"SC-23-1793257377\",\"status_code\":\"200\",\"gross_amount\":\"35000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-29 07:03:13'),(8,24,'SC-24-1793257799','','qris',130000.00,'settlement','2026-10-29 07:10:02','{\"order_id\":\"SC-24-1793257799\",\"status_code\":\"200\",\"gross_amount\":\"130000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-29 07:10:02'),(9,26,'SC-26-1793267305','','qris',130000.00,'settlement','2026-10-29 09:48:28','{\"order_id\":\"SC-26-1793267305\",\"status_code\":\"200\",\"gross_amount\":\"130000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-29 09:48:28'),(10,27,'SC-27-1793267417','','qris',40000.00,'settlement','2026-10-29 09:50:20','{\"order_id\":\"SC-27-1793267417\",\"status_code\":\"200\",\"gross_amount\":\"40000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-29 09:50:20'),(11,29,'SC-29-1793269726','','qris',130000.00,'settlement','2026-10-29 10:28:48','{\"order_id\":\"SC-29-1793269726\",\"status_code\":\"200\",\"gross_amount\":\"130000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-29 10:28:48'),(12,30,'SC-30-1793450514','','qris',130000.00,'settlement','2026-10-31 12:41:56','{\"order_id\":\"SC-30-1793450514\",\"status_code\":\"200\",\"gross_amount\":\"130000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-31 12:41:56'),(13,31,'SC-31-1793452569','','qris',130000.00,'settlement','2026-10-31 13:16:11','{\"order_id\":\"SC-31-1793452569\",\"status_code\":\"200\",\"gross_amount\":\"130000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-31 13:16:11'),(14,32,'SC-32-1793470529','','qris',182000.00,'settlement','2026-10-31 18:15:32','{\"order_id\":\"SC-32-1793470529\",\"status_code\":\"200\",\"gross_amount\":\"182000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-31 18:15:32'),(15,33,'SC-33-1793470567','','qris',70000.00,'settlement','2026-10-31 18:16:09','{\"order_id\":\"SC-33-1793470567\",\"status_code\":\"200\",\"gross_amount\":\"70000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-31 18:16:09'),(16,34,'SC-34-1793471230','','qris',130000.00,'settlement','2026-10-31 18:27:12','{\"order_id\":\"SC-34-1793471230\",\"status_code\":\"200\",\"gross_amount\":\"130000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-31 18:27:12'),(17,35,'SC-35-1793471255','','qris',200000.00,'settlement','2026-10-31 18:27:37','{\"order_id\":\"SC-35-1793471255\",\"status_code\":\"200\",\"gross_amount\":\"200000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-31 18:27:37'),(18,36,'SC-36-1793472513','','qris',250000.00,'settlement','2026-10-31 18:48:35','{\"order_id\":\"SC-36-1793472513\",\"status_code\":\"200\",\"gross_amount\":\"250000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-10-31 18:48:35'),(19,37,'SC-37-1793514489','','qris',20000.00,'settlement','2026-11-01 06:28:11','{\"order_id\":\"SC-37-1793514489\",\"status_code\":\"200\",\"gross_amount\":\"20000\",\"signature_key\":\"MOCK-SIGNATURE\",\"transaction_status\":\"settlement\",\"payment_type\":\"qris\"}','2026-11-01 06:28:11'),(20,41,'SC-41-1793518179','ed7eb654-1301-4a52-afaa-994bf4b16a38','qris',180000.00,'pending','2026-11-01 07:30:16','{\"status_code\":\"201\",\"transaction_id\":\"ed7eb654-1301-4a52-afaa-994bf4b16a38\",\"gross_amount\":\"180000.00\",\"currency\":\"IDR\",\"order_id\":\"SC-41-1793518179\",\"payment_type\":\"qris\",\"signature_key\":\"9c417b560da2fbd9558ef46fbd354b5e8a3ca4c784e38239036cb7ba56773544ccfd19e4d54c5f4b6d2ab9fec902bf2e365d06e2fba366e18e3dc5dcf9342c25\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"status_message\":\"Success, transaction is found\",\"merchant_id\":\"M739705926\",\"transaction_time\":\"2026-11-01 14:29:43\",\"expiry_time\":\"2026-11-01 14:44:43\"}','2026-11-01 07:30:16'),(21,41,'SC-41-1793518179','ed7eb654-1301-4a52-afaa-994bf4b16a38','qris',180000.00,'pending','2026-11-01 07:30:29','{\"status_code\":\"201\",\"transaction_id\":\"ed7eb654-1301-4a52-afaa-994bf4b16a38\",\"gross_amount\":\"180000.00\",\"currency\":\"IDR\",\"order_id\":\"SC-41-1793518179\",\"payment_type\":\"qris\",\"signature_key\":\"9c417b560da2fbd9558ef46fbd354b5e8a3ca4c784e38239036cb7ba56773544ccfd19e4d54c5f4b6d2ab9fec902bf2e365d06e2fba366e18e3dc5dcf9342c25\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"status_message\":\"Success, transaction is found\",\"merchant_id\":\"M739705926\",\"transaction_time\":\"2026-11-01 14:29:43\",\"expiry_time\":\"2026-11-01 14:44:43\"}','2026-11-01 07:30:29'),(22,42,'SC-42-1793518276','7a8fbf05-2f95-42b7-b2a4-b4758f205930','bank_transfer',200000.00,'settlement','2026-11-01 07:33:03','{\"status_code\":\"200\",\"transaction_id\":\"7a8fbf05-2f95-42b7-b2a4-b4758f205930\",\"gross_amount\":\"200000.00\",\"currency\":\"IDR\",\"order_id\":\"SC-42-1793518276\",\"payment_type\":\"bank_transfer\",\"signature_key\":\"bed6bd4fc63578d7e6a1dcd0fcefebe08fc461d98a22f97d6a11eb01f22aba4a686dc1e26521ed873e1b380bce1edc1d216e4c929df1787c19801d925c608784\",\"transaction_status\":\"settlement\",\"fraud_status\":\"accept\",\"status_message\":\"Success, transaction is found\",\"merchant_id\":\"M739705926\",\"va_numbers\":[{\"bank\":\"bca\",\"va_number\":\"05926672616553757999189\"}],\"payment_amounts\":[],\"transaction_time\":\"2026-11-01 14:31:20\",\"settlement_time\":\"2026-11-01 14:32:44\",\"expiry_time\":\"2026-11-02 14:31:20\"}','2026-11-01 07:33:03'),(23,41,'SC-41-1793518179','ed7eb654-1301-4a52-afaa-994bf4b16a38','qris',180000.00,'pending','2026-11-01 07:33:10','{\"status_code\":\"201\",\"transaction_id\":\"ed7eb654-1301-4a52-afaa-994bf4b16a38\",\"gross_amount\":\"180000.00\",\"currency\":\"IDR\",\"order_id\":\"SC-41-1793518179\",\"payment_type\":\"qris\",\"signature_key\":\"9c417b560da2fbd9558ef46fbd354b5e8a3ca4c784e38239036cb7ba56773544ccfd19e4d54c5f4b6d2ab9fec902bf2e365d06e2fba366e18e3dc5dcf9342c25\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"status_message\":\"Success, transaction is found\",\"merchant_id\":\"M739705926\",\"transaction_time\":\"2026-11-01 14:29:43\",\"expiry_time\":\"2026-11-01 14:44:43\"}','2026-11-01 07:33:10'),(24,42,'SC-42-1793518276','7a8fbf05-2f95-42b7-b2a4-b4758f205930','bank_transfer',200000.00,'settlement','2026-11-01 07:41:22','{\"status_code\":\"200\",\"transaction_id\":\"7a8fbf05-2f95-42b7-b2a4-b4758f205930\",\"gross_amount\":\"200000.00\",\"currency\":\"IDR\",\"order_id\":\"SC-42-1793518276\",\"payment_type\":\"bank_transfer\",\"signature_key\":\"bed6bd4fc63578d7e6a1dcd0fcefebe08fc461d98a22f97d6a11eb01f22aba4a686dc1e26521ed873e1b380bce1edc1d216e4c929df1787c19801d925c608784\",\"transaction_status\":\"settlement\",\"fraud_status\":\"accept\",\"status_message\":\"Success, transaction is found\",\"merchant_id\":\"M739705926\",\"va_numbers\":[{\"bank\":\"bca\",\"va_number\":\"05926672616553757999189\"}],\"payment_amounts\":[],\"transaction_time\":\"2026-11-01 14:31:20\",\"settlement_time\":\"2026-11-01 14:32:44\",\"expiry_time\":\"2026-11-02 14:31:20\"}','2026-11-01 07:41:22'),(25,43,'SC-43-1793518939','9895f228-2da8-4cbf-8c14-ccf28bfefc09','qris',70000.00,'settlement','2026-11-01 07:43:39','{\"status_code\":\"200\",\"transaction_id\":\"9895f228-2da8-4cbf-8c14-ccf28bfefc09\",\"gross_amount\":\"70000.00\",\"currency\":\"IDR\",\"order_id\":\"SC-43-1793518939\",\"payment_type\":\"qris\",\"signature_key\":\"89d8242bb12218808114cec54fb16957c06d5a3083b382533642173bf2846f0115c5b3db15bbd052d626b5bb7f87cd7b646cb3eb69c74736f02f723a41d83e76\",\"transaction_status\":\"settlement\",\"fraud_status\":\"accept\",\"status_message\":\"Success, transaction is found\",\"merchant_id\":\"M739705926\",\"transaction_type\":\"on-us\",\"issuer\":\"Airpay Shopee\",\"acquirer\":\"airpay shopee\",\"reference_id\":\"QR1793518943681x8mKTf0hYa\",\"shopeepay_reference_number\":\"850974282612980905\",\"transaction_time\":\"2026-11-01 14:42:23\",\"settlement_time\":\"2026-11-01 14:43:22\",\"expiry_time\":\"2026-11-01 14:57:23\"}','2026-11-01 07:43:39');
/*!40000 ALTER TABLE `transaksi_pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ulasan`
--

DROP TABLE IF EXISTS `ulasan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ulasan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ulasan_pesanan` (`pesanan_id`),
  KEY `idx_ulasan_produk` (`produk_id`),
  KEY `idx_ulasan_user` (`user_id`),
  CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ulasan`
--

LOCK TABLES `ulasan` WRITE;
/*!40000 ALTER TABLE `ulasan` DISABLE KEYS */;
INSERT INTO `ulasan` VALUES (1,16,39,9,5,'Bahan katun combed 24s sangat lembut dan adem, potongan oversized pas banget dengan streetwear style!','2026-11-01 12:19:02'),(2,43,48,12,5,'asa','2026-11-01 05:32:58'),(3,42,43,12,5,'keren','2026-11-01 05:38:10');
/*!40000 ALTER TABLE `ulasan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `upsell_log`
--

DROP TABLE IF EXISTS `upsell_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `upsell_log` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_asal_id` int(11) NOT NULL,
  `pesanan_baru_id` int(11) DEFAULT NULL,
  `produk_upsell_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `status` varchar(30) DEFAULT 'offered',
  `created_at` datetime DEFAULT NULL,
  `responded_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ul_asal` (`pesanan_asal_id`),
  KEY `idx_ul_baru` (`pesanan_baru_id`),
  KEY `idx_ul_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `upsell_log`
--

LOCK TABLES `upsell_log` WRITE;
/*!40000 ALTER TABLE `upsell_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `upsell_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (7,'Admin Utama','admin@gmail.com','$2y$10$ZrVu.5MTGVtD8nEzKX.lgOLWUAxroMSP4Xi9mGZf5V6sbblq8g6j6','admin','2026-03-01 19:56:36','2026-03-01 19:56:36'),(8,'Owner Toko','owner@gmail.com','$2y$10$OgeIF/gqBy9XsiAHm/UrRuKZt3ndlJOdQOo//sx5UPw3Uengciep6','owner','2026-03-01 19:56:36','2026-03-01 19:56:36'),(9,'User Customer','user@gmail.com','$2y$10$vURSOYkfGm79ukZSxlIsXeatvPUsOn8aaV3mOSx3UEgg49W6OfSGi','user','2026-03-01 19:56:36','2026-03-01 19:56:36'),(10,'jillizildjian4','jillizildjian4@gmail.com','$2y$10$w/O0OAqOBTNhCAyGUcmeveC8KBlbZQ//kTLPO2MRSP8uzAC96T0rW','user',NULL,NULL),(12,'zidan','zidan@gmail.com','$2y$10$gAKnieqGs3hWd3TdyZFD/e75ANYl6lqIy1HTqP8m8RitQshCPm7EO','user',NULL,NULL),(13,'zidann','zidan2@gmail.com','$2y$10$hMc/gChkK0Cpj1BLZk0MvuZsDewY7Mf/b/Gx4lOxtP6v3t3ow5tji','user','2026-10-31 05:41:26','2026-10-31 05:41:26');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-02 14:21:09
