-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 12:36 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_waca`
--

-- --------------------------------------------------------

--
-- Table structure for table `karya`
--

CREATE TABLE `karya` (
  `id_karya` int NOT NULL,
  `id_penulis` int NOT NULL,
  `id_kategori` int NOT NULL,
  `judul_karya` varchar(200) NOT NULL,
  `deskripsi` text,
  `isi_karya` longtext,
  `file_karya` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','terbit','ditolak') DEFAULT 'menunggu',
  `tanggal_kirim` datetime DEFAULT CURRENT_TIMESTAMP,
  `tanggal_terbit` datetime DEFAULT CURRENT_TIMESTAMP,
  `alasan_penolakan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `karya`
--

INSERT INTO `karya` (`id_karya`, `id_penulis`, `id_kategori`, `judul_karya`, `deskripsi`, `isi_karya`, `file_karya`, `status`, `tanggal_kirim`, `tanggal_terbit`, `alasan_penolakan`) VALUES
(1, 2, 4, 'Singgah Tanpa Pulang', 'Untukmu yang sedang galau.', 'baru bgt', 'uploads/karya/1797579530_PUISI-FIB UNSOED 30.doc', 'ditolak', '2026-12-10 10:41:44', NULL, 'jenis file tdk sesuai'),
(3, 1, 3, 'Stop The Wedding', '', '', '', 'terbit', '2026-12-12 19:58:36', '2026-12-19 00:00:00', ''),
(5, 4, 5, 'Wapres Mana', 'aa', 'aba\r\n', 'uploads/karya/1797581781_TEKS Host Sekolah Riset 2026.doc', 'terbit', '2026-12-12 19:59:13', '2026-12-13 00:00:00', NULL),
(13, 2, 1, 'Cobalah', 's', 's', '', 'terbit', '2026-12-18 00:00:00', '2026-12-19 00:00:00', ''),
(14, 2, 4, 'Tebing', 'Tebing.', 'a', 'uploads/karya/1797572171_6b24c64b37776.jpg', 'terbit', '2026-12-18 00:00:00', '2026-12-18 00:00:00', ''),
(15, 2, 4, 'Tebing Kedua', 'uh', 'j', 'uploads/karya/1797586989_6b25002dce811.jpg', 'menunggu', '2026-12-18 00:00:00', NULL, NULL),
(16, 11, 2, 'Hujan', 'Hujan', 'Hujannn', 'uploads/karya/1797590337_6b250d41b31b4.doc', 'terbit', '2026-12-18 00:00:00', '2026-12-19 00:00:00', ''),
(18, 11, 4, 'Reda', 'reda', 'reda', 'uploads/karya/1797591497_6b2511c9cd6d3.jpg', 'terbit', '2026-12-18 17:58:17', '2026-12-19 00:00:00', ''),
(19, 11, 4, 'Singgah ', 'a', 'a', 'uploads/karya/1797591551_6b2511ff3c89c.jpg', 'menunggu', '2026-12-18 17:59:11', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_karya`
--

CREATE TABLE `kategori_karya` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori_karya`
--

INSERT INTO `kategori_karya` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Esai', 'Kumpulan tulisan esai menarik.'),
(2, 'Puisi', 'Kumpulan karya puisi'),
(3, 'Cerpen', 'Kumpulan cerita pendek'),
(4, 'Lukisan', 'Kumpulan karya seni visual'),
(5, 'Resensi Buku', 'Kumpulan resensi buku'),
(9, 'Poster', 'Posterrr');

-- --------------------------------------------------------

--
-- Table structure for table `penulis`
--

CREATE TABLE `penulis` (
  `id_penulis` int NOT NULL,
  `id_user` int NOT NULL,
  `nama_pena` varchar(50) DEFAULT NULL,
  `foto_profil` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penulis`
--

INSERT INTO `penulis` (`id_penulis`, `id_user`, `nama_pena`, `foto_profil`, `bio`) VALUES
(1, 2, 'sitta', '', 'Penulis andal.'),
(2, 3, 'lendraa', 'uploads/penulis/1797586874.jpg', 'Nalen Si Bukuu.'),
(4, 4, 'bang', 'uploads/penulis/1797472714_penulis1.jpg', 'Abang penulis.'),
(9, 9, 'intan', 'uploads/penulis/1797586263_penulis2.jpg', 'intan'),
(10, 10, 'Sit', NULL, NULL),
(11, 11, 'ismi', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Aryunda', 'aryunda@gmail.com', 'e00cf25ad42683b3df678c61f42c6bda', 'admin', '2026-12-10 03:37:43'),
(2, 'Sitta', 'sitta@gmail.com', '24c9e15e52afc47c225b757e7bee1f9d', 'user', '2026-12-10 03:39:00'),
(3, 'Nalendra Agus', 'nalendraa@gmail.com', '40f36eb1c7ae3989c03d7dd109416ed9', 'user', '2026-12-11 05:15:27'),
(4, 'bang', 'abang@gmail.com', '4451698661420be10e8148737cbfb444', 'user', '2026-12-17 01:58:08'),
(9, 'intan', 'intan@gmail.com', '0b36f699bc5157e8bbc6a28e4060fd87', 'user', '2026-12-18 09:30:25'),
(10, 'Siti', 'siti@gmail.com', 'ae668d18b246077d491f75c9794fede8', 'user', '2026-12-18 09:44:51'),
(11, 'bismillah123', 'bismillah@gmail.com', 'f2ee0636898ad07a06287fcb99dc2394', 'user', '2026-12-18 10:13:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `karya`
--
ALTER TABLE `karya`
  ADD PRIMARY KEY (`id_karya`),
  ADD KEY `id_penulis` (`id_penulis`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `kategori_karya`
--
ALTER TABLE `kategori_karya`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `penulis`
--
ALTER TABLE `penulis`
  ADD PRIMARY KEY (`id_penulis`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `karya`
--
ALTER TABLE `karya`
  MODIFY `id_karya` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kategori_karya`
--
ALTER TABLE `kategori_karya`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `penulis`
--
ALTER TABLE `penulis`
  MODIFY `id_penulis` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `karya`
--
ALTER TABLE `karya`
  ADD CONSTRAINT `karya_ibfk_1` FOREIGN KEY (`id_penulis`) REFERENCES `penulis` (`id_penulis`),
  ADD CONSTRAINT `karya_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_karya` (`id_kategori`);

--
-- Constraints for table `penulis`
--
ALTER TABLE `penulis`
  ADD CONSTRAINT `penulis_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
