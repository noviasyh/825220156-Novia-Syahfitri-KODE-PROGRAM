-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 04:40 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `skripsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Staff') NOT NULL,
  `gender` enum('Laki-laki','Wanita') NOT NULL,
  `phone` varchar(30) NOT NULL,
  `alamat` text NOT NULL,
  `faculty` varchar(150) DEFAULT NULL,
  `program_studi` varchar(150) DEFAULT NULL,
  `photo` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`id`, `name`, `email`, `password`, `role`, `gender`, `phone`, `alamat`, `faculty`, `program_studi`, `photo`, `created_at`) VALUES
(1, 'Challa ', 'challa.test@gmail.com', '12345', 'Admin', 'Wanita', '08123456', 'jalah jalan', 'fakultas psikologi', 'psikologi', NULL, '2025-11-16 16:14:14'),
(2, 'Chako', 'chako.test@gmail.com', 'Chako_1', 'Staff', 'Laki-laki', '081234567', 'jalan jalan', 'Fakultas Teknik', 'teknik industri', 'akun_1763312937_1962.jpeg', '2025-11-16 17:08:57'),
(3, 'snowy', 'snowy.test@gmail.com', '$2y$10$4GV8f6VK1g6ADa0FgbJeNubPJ9EsjJZrHoldfXfkOpNvji88pLN8e', 'Admin', 'Wanita', '081234567', 'jalan jalan', 'Fsrd', 'Design Komunikasi Visual', NULL, '2025-11-17 00:09:25'),
(4, 'abu', 'abu.test@gmail.com', '$2y$10$/THirNTLnciGLjWNyQ5/weaaMJxovYS1KcDSLYcrBBkLtfSLZDqAq', 'Admin', 'Wanita', '081234567', 'jalan', 'Fakultas Teknologi Informasi', 'Sistem Informasi', NULL, '2025-11-19 03:42:00'),
(5, '', 'admin@local.test', '$2y$10$fc48CP4FrRRKZ9F2AHHpEOn5ZY52llAX.blopuJUHIGpVapYwPYd.', 'Admin', 'Laki-laki', '', '', NULL, NULL, NULL, '2025-11-19 23:59:59'),
(6, 'dino@test', 'dino@test', '$2y$10$R/p1XoIu8N9sfeXoaAUfFuof/VpqhETEorwcjGJOmip5nqPepBOEq', 'Staff', 'Laki-laki', '081234567', 'jalan', 'fakultas Ilmu Komunikasi', '', NULL, '2025-11-20 14:08:39'),
(7, 'dino@test', 'dino.test@gmail', '$2y$10$5fqNCDdz3a2hTBJgeF7gKuGy9zQDHs.0uPzTq3Itiw.tV87gOG1gC', 'Staff', 'Laki-laki', '081234567', 'jalan', 'fakultas Ilmu Komunikasi', '', NULL, '2025-11-20 14:09:00'),
(8, 'jax', 'jax@test', '$2y$10$13PUTww3nZKUpO32tpPa5ewByIkvnQwGq0Z2IK659/GG4UUrk9dHS', 'Admin', 'Wanita', '081234567', 'jalan', '', '', NULL, '2025-11-20 14:20:04'),
(9, 'Halo', 'halo@gmail.com', '$2y$10$i6bOisxOl7PYAJJqewbhIO80Ctv9T4V0lZkgDxBAGwY5yRn4qe1Zy', 'Admin', 'Laki-laki', '0812345', 'jalan jalan', '', '', NULL, '2025-12-10 09:20:12');

-- --------------------------------------------------------

--
-- Table structure for table `barang_status`
--

CREATE TABLE `barang_status` (
  `id` int(11) NOT NULL,
  `idkegiatan` int(11) DEFAULT NULL,
  `nama_barang` varchar(255) DEFAULT NULL,
  `stok_awal` int(11) DEFAULT NULL,
  `dipakai` int(11) DEFAULT NULL,
  `sisa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `datasiswa`
--

CREATE TABLE `datasiswa` (
  `idsekolah` int(11) NOT NULL,
  `namaSekolah` varchar(150) NOT NULL,
  `feb` int(11) NOT NULL DEFAULT 0,
  `fikom` int(11) NOT NULL DEFAULT 0,
  `fti` int(11) NOT NULL DEFAULT 0,
  `ft` int(11) NOT NULL DEFAULT 0,
  `fpsi` int(11) NOT NULL DEFAULT 0,
  `fh` int(11) NOT NULL DEFAULT 0,
  `fsrd` int(11) NOT NULL DEFAULT 0,
  `fk` int(11) NOT NULL DEFAULT 0,
  `totalSiswa` int(11) NOT NULL DEFAULT 0,
  `tanggalKegiatan` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `datasiswa`
--

INSERT INTO `datasiswa` (`idsekolah`, `namaSekolah`, `feb`, `fikom`, `fti`, `ft`, `fpsi`, `fh`, `fsrd`, `fk`, `totalSiswa`, `tanggalKegiatan`, `created_at`) VALUES
(2, 'SMA 5 Jakarta', 12, 10, 6, 0, 5, 8, 6, 0, 47, '2025-08-13', '2025-11-11 12:17:39'),
(12, 'SMA 48 Jakarta Timur', 0, 20, 6, 0, 10, 8, 0, 0, 44, '2025-11-28', '2025-11-11 12:38:58'),
(13, 'SMA 157 Jakarta', 0, 10, 4, 0, 9, 2, 1, 0, 26, '2025-09-09', '2025-11-11 12:39:47'),
(14, 'SMA 157 Jakarta', 0, 10, 4, 0, 9, 2, 1, 0, 26, '2025-11-12', '2025-11-11 13:39:02'),
(15, 'SMA 81 Jakarta', 3, 0, 5, 19, 0, 2, 1, 0, 30, '2025-09-19', '2025-11-12 18:36:47'),
(17, 'SMA Al Azhar 1', 8, 6, 10, 0, 0, 10, 9, 4, 47, '2025-08-14', '2025-11-12 19:59:49'),
(20, 'SMA 48 Jakarta Timur', 0, 20, 6, 0, 10, 8, 0, 0, 44, '2025-11-28', '2025-11-11 12:38:58');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan_progress`
--

CREATE TABLE `kegiatan_progress` (
  `kegiatan_id` int(11) NOT NULL,
  `tim_id` int(11) DEFAULT NULL,
  `barang_list` text DEFAULT NULL,
  `foto_peminjaman` varchar(255) DEFAULT NULL,
  `foto_barang` varchar(255) DEFAULT NULL,
  `senior_hadir` varchar(100) DEFAULT NULL,
  `foto_sekolah` varchar(255) DEFAULT NULL,
  `foto_dokumentasi` varchar(255) DEFAULT NULL,
  `foto_pengembalian` varchar(255) DEFAULT NULL,
  `lpj_file` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan_status`
--

CREATE TABLE `kegiatan_status` (
  `id` int(11) NOT NULL,
  `idschedule` int(11) DEFAULT NULL,
  `team` varchar(255) DEFAULT NULL,
  `tanggal_kegiatan` date DEFAULT NULL,
  `waktu_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schedulemark`
--

CREATE TABLE `schedulemark` (
  `idschedule` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `jam_mulai` varchar(10) NOT NULL,
  `jam_selesai` varchar(10) NOT NULL,
  `jenis_kegiatan` varchar(225) NOT NULL,
  `tim` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedulemark`
--

INSERT INTO `schedulemark` (`idschedule`, `tanggal`, `lokasi`, `jam_mulai`, `jam_selesai`, `jenis_kegiatan`, `tim`) VALUES
(1, '2025-11-28', 'Jakarta Edufair, JCC Senayan', '09.00', '13.00', 'Booth', 'Challa, Bowo, Chako'),
(2, '2025-12-05', 'Jakarta Warehouse Project', '12:00', '17:15', 'Presentasi & booth', 'Snowy, Dino'),
(5, '2025-11-20', 'SMAN 3 JAKTIM', '12:00', '18:00', 'Booth', 'lisa challa'),
(6, '2026-02-09', 'SMA Marsudirini Bekasi', '15:50', '18:00', 'Booth', 'panpan'),
(7, '2025-12-16', 'SMA 8 JAKPUS', '09:00', '12:00', 'Presentasi & Booth', NULL),
(8, '2025-12-31', 'SMA Labschool Cibubur', '07:00', '11:00', 'Booth', 'dinooo'),
(10, '2025-11-25', 'SMA 9 Bekasi', '15:20', '17:00', 'Booth', 'dino');

-- --------------------------------------------------------

--
-- Table structure for table `stokbarang`
--

CREATE TABLE `stokbarang` (
  `idBarang` int(11) NOT NULL,
  `namaBarang` varchar(100) NOT NULL,
  `deskripsiBarang` text DEFAULT NULL,
  `gambarBarang` varchar(255) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `tanggalTambah` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggalUpdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stokbarang`
--

INSERT INTO `stokbarang` (`idBarang`, `namaBarang`, `deskripsiBarang`, `gambarBarang`, `stok`, `tanggalTambah`, `tanggalUpdate`) VALUES
(1, 'Spanduk', 'sdjiudhew', 'uploads/barang_1_1762307085.jpg', 5, '2025-10-31 10:08:20', '2025-11-20 00:28:30'),
(2, 'Pulpen', 'untuk menulis', 'uploads/1761927385_pulpen.jpeg', 15, '2025-10-31 10:16:25', '2025-10-31 10:16:25'),
(3, 'Roll Banner', 'pesona jawir', 'uploads/barang_3_1762195774.webp', 200, '2025-10-31 10:41:03', '2025-11-20 00:28:30'),
(4, 'Gelas', 'buat minum', 'uploads/barang_4_1762195763.webp', 25, '2025-10-31 10:45:22', '2025-11-20 00:28:30'),
(5, 'kursi', 'kdifedf', 'uploads/barang_5_1762195732.jpg', 100, '2025-11-02 00:39:22', '2025-11-20 00:28:30'),
(6, 'Banner', 'Banner Promosi Untar adalah media visual berukuran besar yang digunakan untuk menampilkan informasi kegiatan,', 'uploads/barang_6_1762195671.webp', 3, '2025-10-31 15:00:24', '2025-11-20 00:28:30'),
(7, 'card holder', 'dompet', 'uploads/barang_7_1762195684.jpeg', 50, '2025-11-03 09:19:13', '2025-11-20 00:28:30'),
(10, 'kipas', 'biar ga gerah', 'uploads/1762184594_e7968e92.jpg', 167, '2025-11-03 09:43:14', '2025-11-03 09:43:14'),
(11, 'taplak meja', 'alas meja', 'uploads/barang_11_1762248469.jpg', 56, '2025-11-04 03:26:43', '2025-11-20 00:28:30'),
(15, 'totebag', 'merchandise vip', 'uploads/1765275782_a40889b2.webp', 50, '2025-12-09 04:23:02', '2025-12-09 04:23:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `barang_status`
--
ALTER TABLE `barang_status`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idkegiatan` (`idkegiatan`);

--
-- Indexes for table `datasiswa`
--
ALTER TABLE `datasiswa`
  ADD PRIMARY KEY (`idsekolah`);

--
-- Indexes for table `kegiatan_progress`
--
ALTER TABLE `kegiatan_progress`
  ADD PRIMARY KEY (`kegiatan_id`);

--
-- Indexes for table `kegiatan_status`
--
ALTER TABLE `kegiatan_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedulemark`
--
ALTER TABLE `schedulemark`
  ADD PRIMARY KEY (`idschedule`);

--
-- Indexes for table `stokbarang`
--
ALTER TABLE `stokbarang`
  ADD PRIMARY KEY (`idBarang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun`
--
ALTER TABLE `akun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `barang_status`
--
ALTER TABLE `barang_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `datasiswa`
--
ALTER TABLE `datasiswa`
  MODIFY `idsekolah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `kegiatan_status`
--
ALTER TABLE `kegiatan_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `schedulemark`
--
ALTER TABLE `schedulemark`
  MODIFY `idschedule` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `stokbarang`
--
ALTER TABLE `stokbarang`
  MODIFY `idBarang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_status`
--
ALTER TABLE `barang_status`
  ADD CONSTRAINT `barang_status_ibfk_1` FOREIGN KEY (`idkegiatan`) REFERENCES `kegiatan_status` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
