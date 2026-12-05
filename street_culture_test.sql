-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 06, 2026 at 11:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `street_culture`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(3, 'Tshirt', '2026-02-23 16:00:22', NULL),
(4, 'Pants', '2026-02-23 16:00:22', NULL),
(5, 'Accessories', '2026-02-23 16:00:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT 'Pelanggan Umum',
  `email_pelanggan` varchar(100) DEFAULT NULL,
  `nomor_telepon` varchar(20) DEFAULT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `catatan_pembayaran` varchar(255) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','lunas','proses','dikirim','selesai','dibatalkan') DEFAULT 'pending',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `nomor_resi` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `user_id`, `tanggal`, `nama_pelanggan`, `email_pelanggan`, `nomor_telepon`, `alamat_lengkap`, `kota`, `catatan_pembayaran`, `total`, `status`, `bukti_pembayaran`, `nomor_resi`, `created_at`, `updated_at`) VALUES
(16, 10, '2026-04-13', 'jilli zildjian', 'jillizildjian4@gmail.com', '08197314348', 'cipaku', 'Bandung', NULL, 130000.00, '', NULL, '-', '2026-04-13 13:25:41', '2026-04-13 13:26:02'),
(17, 10, '2026-07-31', 'wdohqwd', 'jillizildjian4@gmail.com', 'qwdqhwdh', 'jd0whqd0h', 'Subang', NULL, 260000.00, 'lunas', NULL, '8658877', '2026-07-31 14:28:59', '2026-07-31 14:29:45');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_detail`
--

CREATE TABLE `pesanan_detail` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) DEFAULT NULL,
  `produk_name` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan_detail`
--

INSERT INTO `pesanan_detail` (`id`, `pesanan_id`, `produk_name`, `gambar`, `harga`, `qty`, `size`) VALUES
(14, 16, 'T-shirt Street Culture \"Homies\"', '1773246842_ad65e51c81dbac1635bc.png', 130000, 1, 'M'),
(15, 17, 'Street Culture Bundle Pack', '1773344751_9e224afe7baa78e65965.png', 260000, 1, 'accessories_only');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(150) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `gambar2` varchar(255) DEFAULT NULL,
  `gambar3` varchar(255) DEFAULT NULL,
  `gambar4` varchar(255) DEFAULT NULL,
  `gambar5` varchar(255) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `gambar`, `gambar2`, `gambar3`, `gambar4`, `gambar5`, `id_kategori`, `harga`, `stok`, `created_at`, `updated_at`, `deskripsi`) VALUES
(39, 'T-shirt Street Culture \"Homies\"', '1773246842_ad65e51c81dbac1635bc.png', NULL, NULL, NULL, NULL, 3, 130000, 10, '2026-03-11 16:34:02', NULL, 'T- shirt Street Culture “Homies”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker'),
(40, 'T-shirt Street Culture \"Not Party\"', '1773246870_16cd4af0b0a681f0515b.png', NULL, NULL, NULL, NULL, 3, 130000, 9, '2026-03-11 16:34:30', NULL, 'T- shirt Street Culture “Not Party”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker'),
(41, 'T-shirt Street Culture \"Brutallity\"', '1773246906_501f3b73774b7921aa87.png', NULL, NULL, NULL, NULL, 3, 130000, 7, '2026-03-11 16:35:06', NULL, 'T- shirt Street Culture “Brutallity”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker'),
(42, 'T-shirt Street Culture \"Crhome\"', '1773246983_cc3281a1970ece4d7bbf.png', NULL, NULL, NULL, NULL, 3, 130000, 8, '2026-03-11 16:36:23', NULL, 'T- shirt Street Culture “Crhome”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker'),
(43, 'T-shirt Street Culture \"Liquid\"', '1773247023_6a727be32210d55ff54f.png', NULL, NULL, NULL, NULL, 3, 130000, 8, '2026-03-11 16:37:03', NULL, 'T- shirt Street Culture “Liquid”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker'),
(44, 'T-shirt Street Culture\"Street\"', '1773247047_34a537fb4240d4c680b1.png', NULL, NULL, NULL, NULL, 3, 130000, 10, '2026-03-11 16:37:27', NULL, 'T- shirt Street Culture “Street”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker'),
(45, 'Baggy Pants Blue Street Culture\"Street Culture\"', '1773247155_f276c90f1bcd8e226055.png', NULL, NULL, NULL, NULL, 4, 200000, 5, '2026-03-11 16:39:15', NULL, 'Baggy Pants Blue Street Culture “Street Culture”\r\nInfo Produk\r\n-12 oz Non Stretch Jeans\r\n-Color Blue\r\n-4 Pocket Pants\r\n-Free Sticker'),
(46, 'Jort Pants Black Street Culture \"Street Culture\"', '1773247209_57a71ec66c82bb379369.png', NULL, NULL, NULL, NULL, 4, 180000, 4, '2026-03-11 16:40:09', '2026-03-12 19:13:38', 'Jorts Pants Blue Street Culture “Street Culture”\r\nInfo Produk\r\n-12 oz Non Stretch Jeans\r\n-Color Black\r\n-4 Pocket Pants\r\n-Free Sticker'),
(47, 'Sweatpants Black Street Culture \"Street Culture\"', '1773247254_289a2daaa22d0fac2178.png', NULL, NULL, NULL, NULL, 4, 120000, 6, '2026-03-11 16:40:54', NULL, 'Sweatpants Blue Street Culture “Street Culture”\r\nInfo Produk\r\n-Heavyweight Fleece 330gsm\r\n-Color Black\r\n-All Size ( L )\r\n-Free Sticker'),
(48, 'Trucker Hat Blue Street Culture \"SC\"', '1773247293_1215dc1508d8cc8fb1af.png', NULL, NULL, NULL, NULL, 5, 70000, 5, '2026-03-11 16:41:33', NULL, 'Trucker Hat Blue Street Culture “SC”\r\nInfo Produk\r\n-100%Twill\r\n-Color Blue\r\n-All Size (L)\r\n-Free Sticker'),
(49, 'Trucker Hat Black Street Culture \"Street Culture\"', '1773247336_faede3acd97360acd0af.png', NULL, NULL, NULL, NULL, 5, 70000, 5, '2026-03-11 16:42:16', NULL, 'Trucker Hat Black Street Culture “Steet Cultuure”\r\nInfo Produk\r\n-100%Twill\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker'),
(50, 'Trucker Hat Green Street Culture \"Grafiti\"', '1773247376_1b0caadbf30167b91850.png', NULL, NULL, NULL, NULL, 5, 70000, 5, '2026-03-11 16:42:56', NULL, 'Trucker Hat Green Street Culture “Steet Cultuure”\r\nInfo Produk\r\n-100%Twill\r\n-Color Green\r\n-All Size (L)\r\n-Free Sticker'),
(51, 'Gelang Black Street Culture \"SC\"', '1773247411_4c164e52a5ae91ba44fa.png', NULL, NULL, NULL, NULL, 5, 20000, 6, '2026-03-11 16:43:31', NULL, 'Gelang Black Street Culture “SC”\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker'),
(52, 'Gelang Black Street Culture \"Street Culture\"', '1773247444_dcf356413eaaf6316082.png', NULL, NULL, NULL, NULL, 5, 20000, 5, '2026-03-11 16:44:04', NULL, 'Gelang Black Street Culture “Street Culture”\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker'),
(53, 'Gelang Black Street Culture \"SC New\"', '1773247476_40625320f102b840b282.png', NULL, NULL, NULL, NULL, 5, 20000, 5, '2026-03-11 16:44:36', NULL, 'Gelang Black Street Culture “SC”\r\nInfo Produk\r\n-Lateks\r\n-Color Black\r\n-All Size (L)\r\n-Free Sticker');

-- --------------------------------------------------------

--
-- Table structure for table `produk_bundle`
--

CREATE TABLE `produk_bundle` (
  `id` int(11) NOT NULL,
  `main_product_id` int(11) NOT NULL,
  `bundle_product_id` int(11) NOT NULL,
  `bundle_image` varchar(255) DEFAULT NULL,
  `keterangan_bundle` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `harga_bundle_acc` int(11) DEFAULT 0,
  `harga_bundle_full` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk_bundle`
--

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
(43, 47, 44, '1773344888_db30d49d9fcdeeb67443.png', '', '2026-03-12 19:48:08', 0, 0),
(44, 47, 50, '1773344888_9b61542c9c1320fcf232.png', '', '2026-03-12 19:48:08', 0, 0),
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
(59, 39, 49, '1773371478_0b95b329e95ece662e20.png', '', '2026-03-13 03:11:18', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `parameter` varchar(50) DEFAULT NULL,
  `nilai` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `parameter`, `nilai`) VALUES
(1, 'site_background', 'default_bg.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(7, 'Admin Utama', 'admin@gmail.com', '$2y$10$ArAGcjzK/eBt/B/ark2IRe8jNHop7cQXvW/f4IpHY8jdVdgr2mDcG', 'admin', '2026-03-01 19:56:36', '2026-03-01 19:56:36'),
(8, 'Owner Toko', 'owner@gmail.com', '$2y$10$OgeIF/gqBy9XsiAHm/UrRuKZt3ndlJOdQOo//sx5UPw3Uengciep6', 'owner', '2026-03-01 19:56:36', '2026-03-01 19:56:36'),
(9, 'User Customer', 'user@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9l/KN1hC1rKQ6CkQe9G7Ga', 'user', '2026-03-01 19:56:36', '2026-03-01 19:56:36'),
(10, NULL, 'jillizildjian4@gmail.com', '$2y$10$P993EdFs4Dd28ByTb2qnLeTIKNtU2oiBfJygofhVPPcQUnGf0WonK', 'user', NULL, NULL),
(12, 'zidan', 'zidan@gmail.com', '$2y$10$gAKnieqGs3hWd3TdyZFD/e75ANYl6lqIy1HTqP8m8RitQshCPm7EO', 'user', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_produk_kategori` (`id_kategori`);

--
-- Indexes for table `produk_bundle`
--
ALTER TABLE `produk_bundle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `main_product_id` (`main_product_id`),
  ADD KEY `bundle_product_id` (`bundle_product_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parameter` (`parameter`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `produk_bundle`
--
ALTER TABLE `produk_bundle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD CONSTRAINT `pesanan_detail_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `produk_bundle`
--
ALTER TABLE `produk_bundle`
  ADD CONSTRAINT `produk_bundle_ibfk_1` FOREIGN KEY (`main_product_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `produk_bundle_ibfk_2` FOREIGN KEY (`bundle_product_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
