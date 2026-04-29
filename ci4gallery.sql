-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Apr 2026 pada 08.02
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
-- Database: `ci4gallery`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `image_id` int(11) NOT NULL,
  `kreator_id` int(11) DEFAULT NULL,
  `nama_guest` varchar(150) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `isi_komentar` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `comments`
--

INSERT INTO `comments` (`id`, `image_id`, `kreator_id`, `nama_guest`, `parent_id`, `isi_komentar`, `created_at`) VALUES
(1, 4, NULL, 'Pengunjung Anonim', NULL, 'gambarnya biasa aja', '2026-04-26 14:35:18'),
(2, 4, NULL, 'Anonim', NULL, 'biasa aja', '2026-04-26 14:55:26'),
(3, 4, NULL, 'Anonim', 1, 'emanglu bisa', '2026-04-27 08:58:59'),
(4, 4, NULL, 'Anonim', 1, 'bisa itu cuma barcodekan', '2026-04-27 10:57:35'),
(5, 4, NULL, 'Anonim', 1, 'yang bener', '2026-04-27 10:57:44'),
(6, 4, NULL, 'Anonim', 1, '?', '2026-04-27 10:57:55'),
(7, 4, NULL, 'Anonim', NULL, 'halo', '2026-04-27 11:00:22'),
(8, 4, NULL, 'Anonim', 1, 'b aja', '2026-04-27 11:00:32'),
(9, 4, NULL, 'Anonim', 7, 'first', '2026-04-27 11:03:27'),
(10, 4, NULL, 'Anonim', NULL, 'halo', '2026-04-27 11:03:38'),
(11, 4, NULL, 'Anonim', NULL, 'holo', '2026-04-27 12:15:04'),
(12, 4, NULL, 'Anonim', NULL, 'first', '2026-04-27 12:21:49'),
(13, 4, NULL, 'Anonim', 11, 'halo kali', '2026-04-27 12:22:02'),
(14, 4, NULL, 'Anonim', 12, 'second', '2026-04-27 12:22:08'),
(15, 4, NULL, 'Anonim', 12, 'third', '2026-04-27 12:22:16'),
(16, 4, NULL, 'Anonim', 12, '1', '2026-04-27 12:22:45'),
(17, 4, NULL, 'Anonim', 12, '@Anonim asiuuu', '2026-04-27 12:36:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `kreator_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_size` int(11) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `terjual` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `images`
--

INSERT INTO `images` (`id`, `kreator_id`, `title`, `description`, `filename`, `original_name`, `file_size`, `mime_type`, `created_at`, `updated_at`, `deleted_at`, `terjual`) VALUES
(4, 1, 'barcode (1) 0000', 'c', '1777204885_251578259939e6230505.jpg', 'barcode (1)-0000.jpg', 8313, 'image/jpeg', '2026-04-26 12:01:25', '2026-04-29 04:08:41', NULL, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kreators`
--

CREATE TABLE `kreators` (
  `id` int(11) NOT NULL,
  `nama_kreator` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nomor_hp` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kreators`
--

INSERT INTO `kreators` (`id`, `nama_kreator`, `username`, `email`, `nomor_hp`, `password`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin1', 'admin@gmail.com', '081234567', '$2y$10$7bICItJlMbI2Z5kkCop12.s5uOmQ78an0HTMwQV32Q04W7oqQrFHe', '2026-04-26 09:43:10', '2026-04-26 09:43:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `image_id` int(11) NOT NULL,
  `kreator_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `likes`
--

INSERT INTO `likes` (`id`, `image_id`, `kreator_id`, `ip_address`, `created_at`) VALUES
(5, 4, 1, NULL, '2026-04-27 15:40:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id` int(11) NOT NULL,
  `image_id` int(11) NOT NULL,
  `nama_pembeli` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id`, `image_id`, `nama_pembeli`, `no_hp`, `created_at`) VALUES
(1, 4, 'sando', '0812345678', '2026-04-29 11:03:37'),
(2, 4, 'sandor', '0812365437', '2026-04-29 11:08:41');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_comment_img` (`image_id`),
  ADD KEY `fk_comment_user` (`kreator_id`);

--
-- Indeks untuk tabel `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kreator` (`kreator_id`) USING BTREE;

--
-- Indeks untuk tabel `kreators`
--
ALTER TABLE `kreators`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_like_img` (`image_id`),
  ADD KEY `fk_like_user` (`kreator_id`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `kreators`
--
ALTER TABLE `kreators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_comment_img` FOREIGN KEY (`image_id`) REFERENCES `images` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comment_user` FOREIGN KEY (`kreator_id`) REFERENCES `kreators` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `fk_kreator` FOREIGN KEY (`kreator_id`) REFERENCES `kreators` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `fk_like_img` FOREIGN KEY (`image_id`) REFERENCES `images` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_like_user` FOREIGN KEY (`kreator_id`) REFERENCES `kreators` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
