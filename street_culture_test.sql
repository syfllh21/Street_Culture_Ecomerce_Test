-- Street Culture E-Commerce — Complete Clean Database Schema & Demo Seed
-- Compatible with MySQL 8+ / MariaDB 10.4+
-- Contains all 15 application tables (including diskon_produk pivot and audit_log; no real customer orders, phones, emails, or payment logs).
-- TIDAK ada akun demo. Buat akun admin/owner dengan password acak lewat:  php spark app:create-admin

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table: `kategori`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(3, 'Tshirt', '2026-02-23 16:00:22', NULL),
(4, 'Pants', '2026-02-23 16:00:22', NULL),
(5, 'Accessories', '2026-02-23 16:00:22', NULL);

-- --------------------------------------------------------
-- Table: `users` (tanpa akun bawaan — buat admin lewat `php spark app:create-admin`)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `totp_secret` varchar(255) DEFAULT NULL,
  `totp_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `password_changed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `password_resets` (token reset sekali pakai, 1 jam)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `token_hash` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_reset_token_hash` (`token_hash`),
  KEY `idx_reset_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `audit_log` (jejak aksi admin/owner)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `audit_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `aksi` varchar(60) NOT NULL,
  `entitas` varchar(60) NOT NULL,
  `entitas_id` varchar(64) DEFAULT NULL,
  `sebelum` mediumtext DEFAULT NULL,
  `sesudah` mediumtext DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `waktu` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_audit_waktu` (`waktu`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_entitas` (`entitas`, `entitas_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `produk`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk` (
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
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `produk` (`id`, `nama_produk`, `gambar`, `foto_belakang`, `foto_detail`, `gambar2`, `gambar3`, `gambar4`, `gambar5`, `id_kategori`, `harga`, `stok`, `created_at`, `updated_at`, `deskripsi`, `bahan`, `kategori_bahan`, `tingkatan`, `sizes`) VALUES
(39, 'T-shirt Street Culture "Homies"', '1773246842_ad65e51c81dbac1635bc.png', NULL, NULL, NULL, NULL, NULL, NULL, 3, 130000, 10, '2026-03-11 16:34:02', NULL, 'T- shirt Street Culture "Homies"\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker', 'Heavyweight 18s 100% Cotton', 'Sedang', 'reguler', 'S,M,L,XL'),
(40, 'T-shirt Street Culture "Not Party"', '1773246870_16cd4af0b0a681f0515b.png', NULL, NULL, NULL, NULL, NULL, NULL, 3, 130000, 9, '2026-03-11 16:34:30', NULL, 'T- shirt Street Culture "Not Party"\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker', 'Heavyweight 18s 100% Cotton', 'Sedang', 'reguler', 'S,M,L,XL'),
(41, 'T-shirt Street Culture "Brutallity"', '1773246906_501f3b73774b7921aa87.png', NULL, NULL, NULL, NULL, NULL, NULL, 3, 250000, 7, '2026-03-11 16:35:06', NULL, 'T- shirt Street Culture "Brutallity"\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker', 'Heavyweight 18s 100% Cotton', 'Tebal', 'eksklusif', 'S,M,L,XL'),
(42, 'T-shirt Street Culture "Crhome"', '1773246983_cc3281a1970ece4d7bbf.png', NULL, NULL, NULL, NULL, NULL, NULL, 3, 130000, 8, '2026-03-11 16:36:23', NULL, 'T- shirt Street Culture "Crhome"\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker', 'Heavyweight 18s 100% Cotton', 'Sedang', 'reguler', 'S,M,L,XL'),
(43, 'T-shirt Street Culture "Artifical" Limited Heavyweight', '1773247023_6a727be32210d55ff54f.png', NULL, NULL, NULL, NULL, NULL, NULL, 3, 200000, 8, '2026-03-11 16:37:03', NULL, 'T- shirt Street Culture "Liquid"\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker', 'Heavyweight 18s 100% Cotton USA (Super Tebal 230 GSM), High Density Plastisol Printed', 'Tebal', 'premium', 'S,M,L,XL'),
(44, 'T-shirt Street Culture"Street"', '1773247047_34a537fb4240d4c680b1.png', NULL, NULL, NULL, NULL, NULL, NULL, 3, 130000, 10, '2026-03-11 16:37:27', NULL, 'T- shirt Street Culture "Street"\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker', 'Heavyweight 18s 100% Cotton', 'Sedang', 'reguler', 'S,M,L,XL'),
(45, 'Baggy Pants Blue Street Culture"Street Culture"', '1773247155_f276c90f1bcd8e226055.png', NULL, NULL, NULL, NULL, NULL, NULL, 4, 200000, 5, '2026-03-11 16:39:15', NULL, 'Baggy Pants Blue Street Culture "Street Culture"\r\nInfo Produk\r\n-12 oz Non Stretch Jeans\r\n-Color Blue\r\n-4 Pocket Pants\r\n-Free Sticker', '12 oz Non-Stretch Denim Jeans', 'Tebal', 'reguler', 'S,M,L,XL'),
(46, 'Jort Pants Black Street Culture "Street Culture"', '1773247209_57a71ec66c82bb379369.png', NULL, NULL, NULL, NULL, NULL, NULL, 4, 180000, 4, '2026-03-11 16:40:09', NULL, 'Jorts Pants Blue Street Culture "Street Culture"\r\nInfo Produk\r\n-12 oz Non Stretch Jeans\r\n-Color Black\r\n-4 Pocket Pants\r\n-Free Sticker', '12 oz Non-Stretch Denim Jeans', 'Tebal', 'reguler', 'S,M,L,XL'),
(47, 'Sweatpants Black Street Culture "Street Culture"', '1773247254_289a2daaa22d0fac2178.png', NULL, NULL, NULL, NULL, NULL, NULL, 4, 120000, 6, '2026-03-11 16:40:54', NULL, 'Sweatpants Blue Street Culture "Street Culture"\r\nInfo Produk\r\n-Heavyweight Fleece 330gsm\r\n-Color Black\r\n-All Size ( L )\r\n-Free Sticker', 'Heavyweight Fleece 330gsm', 'Tebal', 'reguler', 'S,M,L,XL'),
(48, 'Trucker Hat Blue Street Culture "SC"', '1773247293_1215dc1508d8cc8fb1af.png', NULL, NULL, NULL, NULL, NULL, NULL, 5, 70000, 5, '2026-03-11 16:41:33', NULL, 'Trucker Hat Blue Street Culture "SC"\r\nInfo Produk\r\n-100%Twill\r\n-Color Blue\r\n-All Size (L)\r\n-Free Sticker', '100% Premium Twill', 'Tipis', 'reguler', 'ALL SIZE'),
(49, 'Trucker Hat Black Street Culture "Street Culture"', '1773247336_faede3acd97360acd0af.png', NULL, NULL, NULL, NULL, NULL, NULL, 5, 70000, 5, '2026-03-11 16:42:16', NULL, 'Trucker Hat Black Street Culture "Street Culture"\r\nInfo Produk\r\n-100%Twill\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker', '100% Premium Twill', 'Tipis', 'reguler', 'ALL SIZE'),
(50, 'Trucker Hat Green Street Culture "Grafiti"', '1773247376_1b0caadbf30167b91850.png', NULL, NULL, NULL, NULL, NULL, NULL, 5, 70000, 5, '2026-03-11 16:42:56', NULL, 'Trucker Hat Green Street Culture "Grafiti"\r\nInfo Produk\r\n-100%Twill\r\n-Color Green\r\n-All Size (L)\r\n-Free Sticker', '100% Premium Twill', 'Tipis', 'reguler', 'ALL SIZE'),
(51, 'Gelang Black Street Culture "SC"', '1773247411_4c164e52a5ae91ba44fa.png', NULL, NULL, NULL, NULL, NULL, NULL, 5, 20000, 6, '2026-03-11 16:43:31', NULL, 'Gelang Black Street Culture "SC"\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker', 'High Quality Latex Rubber', 'Tipis', 'reguler', 'ALL SIZE'),
(52, 'Gelang Black Street Culture "Street Culture"', '1773247444_dcf356413eaaf6316082.png', NULL, NULL, NULL, NULL, NULL, NULL, 5, 20000, 5, '2026-03-11 16:44:04', NULL, 'Gelang Black Street Culture "Street Culture"\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker', 'High Quality Latex Rubber', 'Tipis', 'reguler', 'ALL SIZE'),
(53, 'Gelang Black Street Culture "SC New"', '1773247476_40625320f102b840b282.png', NULL, NULL, NULL, NULL, NULL, NULL, 5, 20000, 5, '2026-03-11 16:44:36', NULL, 'Gelang Black Street Culture "SC New"\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker', 'High Quality Latex Rubber', 'Tipis', 'reguler', 'ALL SIZE');

-- --------------------------------------------------------
-- Table: `produk_bundle`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk_bundle` (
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
  UNIQUE KEY `uk_bundle_pair` (`main_product_id`,`bundle_product_id`),
  CONSTRAINT `produk_bundle_ibfk_1` FOREIGN KEY (`main_product_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `produk_bundle_ibfk_2` FOREIGN KEY (`bundle_product_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `produk_bundle` (`id`, `main_product_id`, `bundle_product_id`, `bundle_image`, `keterangan_bundle`, `created_at`, `harga_bundle_acc`, `harga_bundle_full`) VALUES
(28, 40, 47, '1773247593_7bd83a5d3f91dffe2334.png', '', '2026-03-11 16:46:33', 0, 0),
(29, 42, 48, '1773247657_d9ea78d8d9f11f8d7146.png', '', '2026-03-11 16:47:37', 0, 0),
(30, 42, 51, '1773247657_0278ba053135ef89166a.png', '', '2026-03-11 16:47:37', 0, 0),
(31, 43, 46, '1773247699_3bb3f115c5cc0deac141.png', '', '2026-03-11 16:48:19', 0, 0),
(32, 43, 53, '1773247699_e888df055d81dd125d35.png', '', '2026-03-11 16:48:19', 0, 0),
(37, 45, 39, '1773341747_8eb3c3090098b0c53865.png', '', '2026-03-12 18:55:47', 0, 0),
(38, 45, 49, '1773341747_93278618bd6b08cbd0d5.png', '', '2026-03-12 18:55:47', 0, 0),
(39, 44, 47, '1773344751_9e224afe7baa78e65965.png', '', '2026-03-12 19:45:51', 0, 0),
(40, 44, 50, '1773344751_5f081cffbcbdf1aba515.png', '', '2026-03-12 19:45:51', 0, 0),
(41, 46, 43, '1773344854_5a226170145aa621fa19.png', '', '2026-03-12 19:47:34', 0, 0),
(42, 46, 53, '1773344854_e2bc52dbf0273256eeac.png', '', '2026-03-12 19:47:34', 0, 0),
(45, 48, 42, '1773344930_0f92d6c41208c64a2d75.png', '', '2026-03-12 19:48:50', 0, 0),
(46, 48, 51, '1773344930_392a81d5abc74d40fa8b.png', '', '2026-03-12 19:48:50', 0, 0),
(47, 49, 39, '1773344966_6cc2ca4ead6edd42fe5e.png', '', '2026-03-12 19:49:26', 0, 0),
(48, 49, 45, '1773344966_ff206d3e35b2bc1b5cb9.png', '', '2026-03-12 19:49:26', 0, 0),
(49, 50, 44, '1773344997_d5b322b3050191bbb03d.png', '', '2026-03-12 19:49:57', 0, 0),
(50, 50, 47, '1773344997_2ceccaf563284cb41dc1.png', '', '2026-03-12 19:49:57', 0, 0),
(51, 51, 42, '1773345039_0216ec666bea0cb37fa2.png', '', '2026-03-12 19:50:39', 0, 0),
(52, 51, 48, '1773345039_68e7b9edecec02a54b10.png', '', '2026-03-12 19:50:39', 0, 0),
(53, 53, 43, '1773345078_2b41f2d589371e960924.png', '', '2026-03-12 19:51:18', 0, 0),
(54, 53, 46, '1773345078_3e415f1057f043843e1d.png', '', '2026-03-12 19:51:18', 0, 0),
(55, 41, 45, '1773365780_3431f72e7f391afef722.png', '', '2026-03-13 01:36:20', 0, 0),
(58, 39, 45, '1773371478_550f7e051cf4a3a25854.png', '', '2026-03-13 03:11:18', 0, 0),
(59, 39, 49, '1773371478_0b95b329e95ece662e20.png', '', '2026-03-13 03:11:18', 0, 0),
(64, 47, 44, '1773344888_db30d49d9fcdeeb67443.png', '', '2026-10-29 08:16:58', 0, 0),
(65, 47, 48, NULL, '', '2026-10-29 08:16:58', 0, 0),
(66, 47, 50, '1773344888_9b61542c9c1320fcf232.png', '', '2026-10-29 08:16:58', 0, 0);

-- --------------------------------------------------------
-- Table: `diskon`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `diskon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_promo` varchar(100) NOT NULL,
  `tipe_diskon` enum('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai_diskon` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `diskon_produk`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `diskon_produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `diskon_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `diskon_id` (`diskon_id`),
  KEY `produk_id` (`produk_id`),
  CONSTRAINT `fk_dp_diskon` FOREIGN KEY (`diskon_id`) REFERENCES `diskon` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_dp_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `pesanan`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pesanan` (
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
  `stock_restored` tinyint(1) NOT NULL DEFAULT 0,
  `payment_flag` varchar(40) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `nomor_resi` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pesanan_user` (`user_id`),
  KEY `idx_pesanan_status` (`status`),
  KEY `idx_pesanan_tanggal` (`tanggal`),
  KEY `idx_pesanan_created` (`created_at`),
  UNIQUE KEY `uk_pesanan_midtrans_order` (`midtrans_order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `pesanan_detail`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pesanan_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(11) DEFAULT NULL,
  `produk_id` int(11) DEFAULT NULL,
  `produk_name` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `bundle_components` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  KEY `idx_detail_produk` (`produk_id`),
  CONSTRAINT `pesanan_detail_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `transaksi_pembayaran`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transaksi_pembayaran` (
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
  KEY `midtrans_order_id` (`midtrans_order_id`),
  UNIQUE KEY `uk_transaksi_order_status` (`midtrans_order_id`,`transaction_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `ulasan`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ulasan` (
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
  UNIQUE KEY `uk_ulasan_per_pesanan` (`pesanan_id`,`produk_id`,`user_id`),
  CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: `pengaturan_upselling`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pengaturan_upselling` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `persentase_kenaikan` int(5) NOT NULL DEFAULT 30,
  `upgrade_tipis` varchar(50) NOT NULL DEFAULT 'Sedang',
  `upgrade_sedang` varchar(50) NOT NULL DEFAULT 'Tebal',
  `upgrade_tebal` varchar(50) NOT NULL DEFAULT 'Eksklusif',
  `upgrade_eksklusif` varchar(50) NOT NULL DEFAULT 'Eksklusif',
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pengaturan_upselling` (`id`, `persentase_kenaikan`, `upgrade_tipis`, `upgrade_sedang`, `upgrade_tebal`, `upgrade_eksklusif`, `updated_at`) VALUES
(1, 30, 'Sedang', 'Tebal', 'Eksklusif', 'Eksklusif', NULL);

-- --------------------------------------------------------
-- Table: `produk_upsell`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk_upsell` (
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

-- --------------------------------------------------------
-- Table: `upsell_log`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `upsell_log` (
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

-- --------------------------------------------------------
-- Table: `settings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parameter` varchar(50) DEFAULT NULL,
  `nilai` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `parameter` (`parameter`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `settings` (`id`, `parameter`, `nilai`) VALUES
(1, 'site_background', 'default_bg.jpg'),
(2, 'upsell_selesai_produk_1', '43'),
(3, 'upsell_selesai_produk_2', '45'),
(4, 'upsell_selesai_produk_3', '48');

COMMIT;
SET FOREIGN_KEY_CHECKS = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
