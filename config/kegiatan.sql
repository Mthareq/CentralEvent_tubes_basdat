-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 04, 2026 at 09:27 AM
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
-- Database: `kegiatan`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota_divisi`
--

CREATE TABLE `anggota_divisi` (
  `id_anggota_divisi` int NOT NULL,
  `id_user` int NOT NULL,
  `id_divisi` int NOT NULL,
  `jabatan` enum('koordinator','anggota') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `tanggal_bergabung` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_permintaan`
--

CREATE TABLE `detail_permintaan` (
  `id_detail` int NOT NULL,
  `id_permintaan` int NOT NULL,
  `id_inventaris` int DEFAULT NULL,
  `nama_barang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL,
  `satuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `divisi`
--

CREATE TABLE `divisi` (
  `id_divisi` int NOT NULL,
  `nama_divisi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `divisi`
--

INSERT INTO `divisi` (`id_divisi`, `nama_divisi`, `deskripsi`) VALUES
(1, 'Logistik', 'Mengelola kebutuhan barang dan inventaris kegiatan.'),
(2, 'Acara', 'Merancang dan menjalankan rangkaian acara.'),
(3, 'Humas', 'Menangani komunikasi dan dokumentasi kegiatan.'),
(4, 'PDD', 'Bertugas pada publikasi dan dokumentasi kegiatan.'),
(5, 'Konsumsi', 'Mengelola kebutuhan konsumsi panitia dan peserta.');

-- --------------------------------------------------------

--
-- Table structure for table `inventaris`
--

CREATE TABLE `inventaris` (
  `id_inventaris` int NOT NULL,
  `nama_barang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `satuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kondisi` enum('baik','rusak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobdesk`
--

CREATE TABLE `jobdesk` (
  `id_jobdesk` int NOT NULL,
  `id_divisi` int NOT NULL,
  `id_pembuat` int NOT NULL,
  `id_status` int NOT NULL,
  `judul_jobdesk` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `prioritas` enum('rendah','sedang','tinggi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sedang',
  `deadline` datetime NOT NULL,
  `tanggal_dibuat` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penugasan`
--

CREATE TABLE `penugasan` (
  `id_penugasan` int NOT NULL,
  `id_jobdesk` int NOT NULL,
  `id_user` int NOT NULL,
  `peran_penugasan` enum('koordinator','pelaksana') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pelaksana',
  `tanggal_penugasan` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permintaan_barang`
--

CREATE TABLE `permintaan_barang` (
  `id_permintaan` int NOT NULL,
  `id_divisi` int NOT NULL,
  `id_pembuat` int NOT NULL,
  `id_status_permintaan` int NOT NULL,
  `tanggal_permintaan` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_aktivitas`
--

CREATE TABLE `riwayat_aktivitas` (
  `id_riwayat` int NOT NULL,
  `id_user` int NOT NULL,
  `id_jobdesk` int DEFAULT NULL,
  `id_permintaan` int DEFAULT NULL,
  `aktivitas` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_lama` text COLLATE utf8mb4_unicode_ci,
  `nilai_baru` text COLLATE utf8mb4_unicode_ci,
  `waktu_aktivitas` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `status_jobdesk`
--

CREATE TABLE `status_jobdesk` (
  `id_status` int NOT NULL,
  `nama_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `status_jobdesk`
--

INSERT INTO `status_jobdesk` (`id_status`, `nama_status`) VALUES
(1, 'Belum dimulai'),
(2, 'Sedang dikerjakan'),
(3, 'Tertunda'),
(4, 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `status_permintaan`
--

CREATE TABLE `status_permintaan` (
  `id_status_permintaan` int NOT NULL,
  `nama_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `status_permintaan`
--

INSERT INTO `status_permintaan` (`id_status_permintaan`, `nama_status`) VALUES
(1, 'Menunggu'),
(2, 'Diproses'),
(3, 'Terpenuhi'),
(4, 'Ditolak');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_global` enum('admin','ketua','anggota') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `status_akun` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `email`, `password`, `role_global`, `status_akun`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin123', 'admin', 'aktif'),
(3, 'anggota', 'anggota@gmail.com', 'anggota123', 'anggota', 'aktif'),
(4, 'ketua', 'ketua@gmail.com', 'ketua123', 'ketua', 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota_divisi`
--
ALTER TABLE `anggota_divisi`
  ADD PRIMARY KEY (`id_anggota_divisi`),
  ADD KEY `fk_anggota_divisi_user` (`id_user`),
  ADD KEY `fk_anggota_divisi_divisi` (`id_divisi`);

--
-- Indexes for table `detail_permintaan`
--
ALTER TABLE `detail_permintaan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_permintaan_permintaan` (`id_permintaan`),
  ADD KEY `fk_detail_permintaan_inventaris` (`id_inventaris`);

--
-- Indexes for table `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`id_divisi`);

--
-- Indexes for table `inventaris`
--
ALTER TABLE `inventaris`
  ADD PRIMARY KEY (`id_inventaris`);

--
-- Indexes for table `jobdesk`
--
ALTER TABLE `jobdesk`
  ADD PRIMARY KEY (`id_jobdesk`),
  ADD KEY `fk_jobdesk_divisi` (`id_divisi`),
  ADD KEY `fk_jobdesk_pembuat` (`id_pembuat`),
  ADD KEY `fk_jobdesk_status` (`id_status`);

--
-- Indexes for table `penugasan`
--
ALTER TABLE `penugasan`
  ADD PRIMARY KEY (`id_penugasan`),
  ADD KEY `fk_penugasan_jobdesk` (`id_jobdesk`),
  ADD KEY `fk_penugasan_user` (`id_user`);

--
-- Indexes for table `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  ADD PRIMARY KEY (`id_permintaan`),
  ADD KEY `fk_permintaan_barang_divisi` (`id_divisi`),
  ADD KEY `fk_permintaan_barang_pembuat` (`id_pembuat`),
  ADD KEY `fk_permintaan_barang_status` (`id_status_permintaan`);

--
-- Indexes for table `riwayat_aktivitas`
--
ALTER TABLE `riwayat_aktivitas`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `fk_riwayat_aktivitas_user` (`id_user`),
  ADD KEY `fk_riwayat_aktivitas_jobdesk` (`id_jobdesk`),
  ADD KEY `fk_riwayat_aktivitas_permintaan` (`id_permintaan`);

--
-- Indexes for table `status_jobdesk`
--
ALTER TABLE `status_jobdesk`
  ADD PRIMARY KEY (`id_status`);

--
-- Indexes for table `status_permintaan`
--
ALTER TABLE `status_permintaan`
  ADD PRIMARY KEY (`id_status_permintaan`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota_divisi`
--
ALTER TABLE `anggota_divisi`
  MODIFY `id_anggota_divisi` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_permintaan`
--
ALTER TABLE `detail_permintaan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `divisi`
--
ALTER TABLE `divisi`
  MODIFY `id_divisi` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventaris`
--
ALTER TABLE `inventaris`
  MODIFY `id_inventaris` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobdesk`
--
ALTER TABLE `jobdesk`
  MODIFY `id_jobdesk` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `penugasan`
--
ALTER TABLE `penugasan`
  MODIFY `id_penugasan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  MODIFY `id_permintaan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_aktivitas`
--
ALTER TABLE `riwayat_aktivitas`
  MODIFY `id_riwayat` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `status_jobdesk`
--
ALTER TABLE `status_jobdesk`
  MODIFY `id_status` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `status_permintaan`
--
ALTER TABLE `status_permintaan`
  MODIFY `id_status_permintaan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anggota_divisi`
--
ALTER TABLE `anggota_divisi`
  ADD CONSTRAINT `fk_anggota_divisi_divisi` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id_divisi`),
  ADD CONSTRAINT `fk_anggota_divisi_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);

--
-- Constraints for table `detail_permintaan`
--
ALTER TABLE `detail_permintaan`
  ADD CONSTRAINT `fk_detail_permintaan_inventaris` FOREIGN KEY (`id_inventaris`) REFERENCES `inventaris` (`id_inventaris`),
  ADD CONSTRAINT `fk_detail_permintaan_permintaan` FOREIGN KEY (`id_permintaan`) REFERENCES `permintaan_barang` (`id_permintaan`);

--
-- Constraints for table `jobdesk`
--
ALTER TABLE `jobdesk`
  ADD CONSTRAINT `fk_jobdesk_divisi` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id_divisi`),
  ADD CONSTRAINT `fk_jobdesk_pembuat` FOREIGN KEY (`id_pembuat`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `fk_jobdesk_status` FOREIGN KEY (`id_status`) REFERENCES `status_jobdesk` (`id_status`);

--
-- Constraints for table `penugasan`
--
ALTER TABLE `penugasan`
  ADD CONSTRAINT `fk_penugasan_jobdesk` FOREIGN KEY (`id_jobdesk`) REFERENCES `jobdesk` (`id_jobdesk`),
  ADD CONSTRAINT `fk_penugasan_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);

--
-- Constraints for table `permintaan_barang`
--
ALTER TABLE `permintaan_barang`
  ADD CONSTRAINT `fk_permintaan_barang_divisi` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id_divisi`),
  ADD CONSTRAINT `fk_permintaan_barang_pembuat` FOREIGN KEY (`id_pembuat`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `fk_permintaan_barang_status` FOREIGN KEY (`id_status_permintaan`) REFERENCES `status_permintaan` (`id_status_permintaan`);

--
-- Constraints for table `riwayat_aktivitas`
--
ALTER TABLE `riwayat_aktivitas`
  ADD CONSTRAINT `fk_riwayat_aktivitas_jobdesk` FOREIGN KEY (`id_jobdesk`) REFERENCES `jobdesk` (`id_jobdesk`),
  ADD CONSTRAINT `fk_riwayat_aktivitas_permintaan` FOREIGN KEY (`id_permintaan`) REFERENCES `permintaan_barang` (`id_permintaan`),
  ADD CONSTRAINT `fk_riwayat_aktivitas_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
