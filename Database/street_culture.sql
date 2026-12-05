-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Mar 2026 pada 16.06
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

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
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(3, 'Tshirt', '2026-02-23 16:00:22', NULL),
(4, 'Pants', '2026-02-23 16:00:22', NULL),
(5, 'Accessories', '2026-02-23 16:00:22', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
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
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `user_id`, `tanggal`, `nama_pelanggan`, `email_pelanggan`, `nomor_telepon`, `alamat_lengkap`, `kota`, `catatan_pembayaran`, `total`, `status`, `bukti_pembayaran`, `nomor_resi`, `created_at`, `updated_at`) VALUES
(7, 4, '2026-03-07', 'Yudhit Rahmat Yanuar', 'yudhitryanuar@gmail.com', '085156965183', 'Jl. Sukamaju dekat pom sukamaju', 'Subang', NULL, 130000.00, 'pending', NULL, '-', '2026-03-07 17:30:56', '2026-03-07 17:30:56'),
(8, 4, '2026-03-10', 'Yudhit Rahmat Yanuar', 'yudhitryanuar@gmail.com', '085156965183', 'Jl. Sukamaju dekat pom sukamaju', 'Subang', NULL, 260000.00, 'lunas', NULL, '123456789100', '2026-03-10 22:37:19', '2026-03-10 22:47:05'),
(9, 4, '2026-03-11', 'Yudhit Rahmat Yanuar', 'yudhitryanuar@gmail.com', '085156965183', 'Jl. Sukamaju dekat pom sukamaju', 'Subang', NULL, 260000.00, 'lunas', NULL, '1212121213131314', '2026-03-11 00:56:53', '2026-03-11 07:41:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan_detail`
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
-- Dumping data untuk tabel `pesanan_detail`
--

INSERT INTO `pesanan_detail` (`id`, `pesanan_id`, `produk_name`, `gambar`, `harga`, `qty`, `size`) VALUES
(5, 7, 'Tshirt-Street Culture \"Homies\"', '1772815035_fcc39a7000f723e576c7.jpg', 130000, 1, 'L'),
(6, 8, 'Street Culture Bundle Pack', '1772815181_2d923534353d76f8f8d3.png', 260000, 1, 'accessories_only'),
(7, 9, 'Street Culture Bundle Pack', '1773189741_0e207a7728514ec6be2d.png', 260000, 1, 'accessories_only');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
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
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `gambar`, `gambar2`, `gambar3`, `gambar4`, `gambar5`, `id_kategori`, `harga`, `stok`, `created_at`, `updated_at`, `deskripsi`) VALUES
(18, 'Baggy Pant Blue Street Culture \"Street Culture\"', '1772648868_b5941df166208e24d2a3.png', NULL, NULL, NULL, NULL, 4, 130000, 10, '2026-03-04 18:27:48', NULL, 'Baggy Pants Blue Street Culture “Street Culture”\r\nInfo Produk\r\n-12 oz Non Stretch Jeans\r\n-Color Blue\r\n-4 Pocket Pants\r\n-Free Sticker'),
(23, 'Jorts Pants Black Street Culture \"Street Culture\"', '1772735251_e62bd86f51496d0d0f20.png', NULL, NULL, NULL, NULL, 4, 180000, 10, '2026-03-05 18:27:31', NULL, 'Jorts Pants Blue Street Culture “Street Culture”\r\n-12 oz Non Stretch Jeans\r\n-Color Black\r\n-4 Pocket Pants\r\n-Free Sticker'),
(24, 'Sweetpants Black Street Culture \"Street Culture\"', '1772735367_05a8312012bad8e44334.png', NULL, NULL, NULL, NULL, 4, 180000, 10, '2026-03-05 18:29:27', NULL, 'Sweatpants Blue Street Culture “Street Culture”\r\n-Heavyweight Fleece 330gsm\r\n-Color Black\r\n-All Size ( L )\r\n-Free Sticker'),
(25, 'Trucker Hat Blue Street Culture \"SC\"', '1772735471_1c8aaaf5bc3c643a44aa.png', NULL, NULL, NULL, NULL, 5, 70000, 10, '2026-03-05 18:31:11', NULL, 'Trucker Hat Blue Street Culture “SC”\r\n-100%Twill\r\n-Color Blue\r\n-All Size \r\n-Free Sticker'),
(26, 'Trucker Hat Black Street Culture \"Street Culture\"', '1772735543_21dc0900687ff86329dc.png', NULL, NULL, NULL, NULL, 5, 70000, 10, '2026-03-05 18:32:23', NULL, 'Trucker Hat Blue Street Culture “SC”\r\n-100%Twill\r\n-Color Blue\r\n-All Size \r\n-Free Sticker'),
(27, 'Trucker Hat Green Street Culture \"SC\"', '1772735584_603298849ca2e463e791.jpg', NULL, NULL, NULL, NULL, 5, 70000, 10, '2026-03-05 18:33:04', NULL, 'Trucker Hat Blue Street Culture “SC”\r\n-100%Twill\r\n-Color Blue\r\n-All Size \r\n-Free Sticker'),
(28, 'Gelang Black Street Culture \"SC\"', '1772735702_7b5a93bbcbbbc1f4ead6.png', NULL, NULL, NULL, NULL, 5, 20000, 10, '2026-03-05 18:35:02', NULL, 'Gelang Black Street Culture “SC”\r\n-Lateks\r\n-Color Black\r\n-All Size \r\n-Free Sticker'),
(29, 'Gelang Black Street Culture \"Street Culture\"', '1772735777_92d4c058e8f8d74b03b2.png', NULL, NULL, NULL, NULL, 5, 20000, 10, '2026-03-05 18:36:17', NULL, 'Gelang Black Street Culture “Street Culture”\r\n-Lateks\r\n-Color Black\r\n-All Size \r\n-Free Sticker'),
(30, 'Gelang Black V1 Street Culture \"SC\"', '1772735821_7df8cb9afc6d0086605e.png', NULL, NULL, NULL, NULL, 5, 20000, 10, '2026-03-05 18:37:01', NULL, 'Gelang Black V1 Street Culture “SC”\r\n-Lateks\r\n-Color Black\r\n-All Size \r\n-Free Sticker'),
(34, 'Tshirt-Street Culture \"Homies\"', '1772815035_fcc39a7000f723e576c7.jpg', NULL, NULL, NULL, NULL, 3, 130000, 10, '2026-03-06 16:37:15', NULL, 'T- shirt Street Culture “Homies”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker'),
(36, 'Tshirt-Street Culture \"Burtality\"', '1773090853_22bbbe41c4d2fa212117.jpg', NULL, NULL, NULL, NULL, 3, 130000, 10, '2026-03-09 21:14:13', NULL, 'T- shirt Street Culture \"Brutality”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker'),
(38, 'Tshirt-Street Culture \"Party Hot\"', '1773189485_e7cc06b2eceb0527caf0.png', NULL, NULL, NULL, NULL, 3, 130000, 10, '2026-03-11 00:38:05', NULL, 'T- shirt Street Culture “Party Hot”\r\nInfo Produk\r\n-Heavy Weight 18s Indonesia\r\n-100% cotton\r\n-Plastisol Ink Printed Front\r\n-Free Sticker');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk_bundle`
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
-- Dumping data untuk tabel `produk_bundle`
--

INSERT INTO `produk_bundle` (`id`, `main_product_id`, `bundle_product_id`, `bundle_image`, `keterangan_bundle`, `created_at`, `harga_bundle_acc`, `harga_bundle_full`) VALUES
(14, 18, 26, NULL, '', '2026-03-06 14:08:21', 0, 0),
(20, 34, 18, '1772815181_2d923534353d76f8f8d3.png', '', '2026-03-06 16:39:41', 0, 0),
(21, 34, 26, '1772815181_b60f5013b54d7402be5b.png', '', '2026-03-06 16:39:41', 0, 0),
(24, 38, 24, '1773189741_0e207a7728514ec6be2d.png', '', '2026-03-11 00:43:42', 0, 0),
(25, 38, 28, '1773189822_2176f46e720174b79f48.png', '', '2026-03-11 00:43:42', 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `parameter` varchar(50) DEFAULT NULL,
  `nilai` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `parameter`, `nilai`) VALUES
(1, 'site_background', 'default_bg.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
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
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(4, NULL, 'yudhitryanuar@gmail.com', '$2y$10$JA6ZAf/BSjrCoN8.dKI/2ueIyFkdfcp6L3HjuzJPgaApIfRlz8vSK', 'user', NULL, NULL),
(7, 'Admin Utama', 'admin@gmail.com', '$2y$10$ArAGcjzK/eBt/B/ark2IRe8jNHop7cQXvW/f4IpHY8jdVdgr2mDcG', 'admin', '2026-03-01 19:56:36', '2026-03-01 19:56:36'),
(8, 'Owner Toko', 'owner@gmail.com', '$2y$10$OgeIF/gqBy9XsiAHm/UrRuKZt3ndlJOdQOo//sx5UPw3Uengciep6', 'owner', '2026-03-01 19:56:36', '2026-03-01 19:56:36'),
(9, 'User Customer', 'user@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9l/KN1hC1rKQ6CkQe9G7Ga', 'user', '2026-03-01 19:56:36', '2026-03-01 19:56:36');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_produk_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `produk_bundle`
--
ALTER TABLE `produk_bundle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `main_product_id` (`main_product_id`),
  ADD KEY `bundle_product_id` (`bundle_product_id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `parameter` (`parameter`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `produk_bundle`
--
ALTER TABLE `produk_bundle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD CONSTRAINT `pesanan_detail_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk_bundle`
--
ALTER TABLE `produk_bundle`
  ADD CONSTRAINT `produk_bundle_ibfk_1` FOREIGN KEY (`main_product_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `produk_bundle_ibfk_2` FOREIGN KEY (`bundle_product_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
