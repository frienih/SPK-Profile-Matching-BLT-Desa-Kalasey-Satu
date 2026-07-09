-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 03, 2025 at 08:34 PM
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
-- Database: `db_pm2`
--

-- --------------------------------------------------------

--
-- Table structure for table `pm_alternatif`
--

CREATE TABLE `pm_alternatif` (
  `id_alternatif` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pm_aspek`
--

CREATE TABLE `pm_aspek` (
  `id_aspek` int(11) NOT NULL,
  `aspek` varchar(100) NOT NULL,
  `presentase` float NOT NULL,
  `bobot_core` float NOT NULL,
  `bobot_secondary` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pm_aspek`
--

INSERT INTO `pm_aspek` (`id_aspek`, `aspek`, `presentase`, `bobot_core`, `bobot_secondary`) VALUES
(1, 'Ekonomi & Sosial', 45, 60, 40),
(2, 'Kesehatan', 35, 60, 40),
(3, 'Keluarga & Tempat Tinggal', 20, 60, 40);

-- --------------------------------------------------------

--
-- Table structure for table `pm_bobot`
--

CREATE TABLE `pm_bobot` (
  `selisih` int(11) NOT NULL,
  `bobot` float NOT NULL,
  `keterangan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pm_bobot`
--

INSERT INTO `pm_bobot` (`selisih`, `bobot`, `keterangan`) VALUES
(-5, 0, 'Kurang Lima Tingkat'),
(-4, 1, 'Kurang Empat Tingkat'),
(-3, 2, 'Kurang Tiga Tingkat'),
(-2, 3, 'Kuarang Dua Tingkat'),
(-1, 4, 'Kurang Satu Tingkat'),
(0, 5, 'Tidak Ada Selisih '),
(1, 4.5, 'Lebih Satu Tingkat'),
(2, 3.5, 'Lebih Dua Tingkat'),
(3, 2.5, 'Lebih Tiga Tingkat'),
(4, 1.5, 'Lebih Empat Tingkat'),
(5, 0.5, 'Lebih Lima Tingkat');

-- --------------------------------------------------------

--
-- Table structure for table `pm_faktor`
--

CREATE TABLE `pm_faktor` (
  `id_faktor` int(11) NOT NULL,
  `id_aspek` int(100) NOT NULL,
  `faktor` varchar(200) NOT NULL,
  `target` int(11) NOT NULL,
  `type` set('core','secondary') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pm_faktor`
--

INSERT INTO `pm_faktor` (`id_faktor`, `id_aspek`, `faktor`, `target`, `type`) VALUES
(1, 1, 'ES1-Penghasilan', 5, 'core'),
(2, 1, 'ES2-Pekerjaan', 3, 'core'),
(3, 1, 'ES3-Status Penerima Bantuan Lain', 2, 'core'),
(4, 1, 'K1-Memiliki Sakit Kronis', 2, 'core'),
(5, 1, 'K2-Jumlah yang Sakit Kronis', 3, 'core'),
(6, 1, 'K3-Anggota Keluarga Lansia', 3, 'core'),
(7, 3, 'KT1- Jumlah Tanggungan', 5, 'core'),
(8, 3, 'KT1-Kepala Rumah Tangga', 2, 'core'),
(9, 4, 'S1-Jumlah Anggota Keluarga Difabel', 3, ''),
(10, 5, 'T1-Kondisi Rumah', 5, ''),
(98, 1, 'ES4-Anggota Keluarga yang Difabel', 4, 'core'),
(99, 3, 'KT3- Kondisi Rumah', 5, 'core');

-- --------------------------------------------------------

--
-- Table structure for table `pm_faktor_nilai`
--

CREATE TABLE `pm_faktor_nilai` (
  `id_faktor_nilai` int(11) NOT NULL,
  `id_faktor` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pm_ranking`
--

CREATE TABLE `pm_ranking` (
  `id_alternatif` int(11) NOT NULL,
  `nilai_akhir` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pm_sample`
--

CREATE TABLE `pm_sample` (
  `id_sample` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL,
  `id_aspek` int(11) NOT NULL,
  `id_faktor` int(11) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pm_users`
--

CREATE TABLE `pm_users` (
  `id` int(11) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pm_users`
--

INSERT INTO `pm_users` (`id`, `nama_admin`, `username`, `password`, `created_at`) VALUES
(1, 'tesalonika\r\n', 'zz', 'zeta', 2147483647),
(2, 'admin', 'admin', 'admin1', 2147483647),
(3, 'chalva', 'chalva', 'baru', 2147483647),
(7, 'give', 'give', 'give', 2147483647);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pm_alternatif`
--
ALTER TABLE `pm_alternatif`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- Indexes for table `pm_aspek`
--
ALTER TABLE `pm_aspek`
  ADD PRIMARY KEY (`id_aspek`);

--
-- Indexes for table `pm_bobot`
--
ALTER TABLE `pm_bobot`
  ADD PRIMARY KEY (`selisih`);

--
-- Indexes for table `pm_faktor`
--
ALTER TABLE `pm_faktor`
  ADD PRIMARY KEY (`id_faktor`),
  ADD KEY `id_aspek` (`id_aspek`);

--
-- Indexes for table `pm_faktor_nilai`
--
ALTER TABLE `pm_faktor_nilai`
  ADD PRIMARY KEY (`id_faktor_nilai`),
  ADD KEY `FKpm_faktor439336` (`id_faktor`);

--
-- Indexes for table `pm_sample`
--
ALTER TABLE `pm_sample`
  ADD PRIMARY KEY (`id_sample`);

--
-- Indexes for table `pm_users`
--
ALTER TABLE `pm_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pm_alternatif`
--
ALTER TABLE `pm_alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `pm_aspek`
--
ALTER TABLE `pm_aspek`
  MODIFY `id_aspek` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pm_faktor`
--
ALTER TABLE `pm_faktor`
  MODIFY `id_faktor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `pm_faktor_nilai`
--
ALTER TABLE `pm_faktor_nilai`
  MODIFY `id_faktor_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pm_sample`
--
ALTER TABLE `pm_sample`
  MODIFY `id_sample` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=265;

--
-- AUTO_INCREMENT for table `pm_users`
--
ALTER TABLE `pm_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pm_faktor_nilai`
--
ALTER TABLE `pm_faktor_nilai`
  ADD CONSTRAINT `FKpm_faktor439336` FOREIGN KEY (`id_faktor`) REFERENCES `pm_faktor` (`id_faktor`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
