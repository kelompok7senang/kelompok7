-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 12, 2026 at 07:06 AM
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
-- Database: `didifi`
--

-- --------------------------------------------------------

--
-- Table structure for table `aspirasi`
--

CREATE TABLE `aspirasi` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `barang` varchar(100) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `foto` varchar(155) NOT NULL,
  `status` enum('diajukan','diproses','selesai') NOT NULL,
  `feedback` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aspirasi`
--

INSERT INTO `aspirasi` (`id`, `id_user`, `tanggal`, `kategori`, `barang`, `judul`, `isi`, `foto`, `status`, `feedback`) VALUES
(8, 1, '2026-02-05 14:25:43', 'laboratorium', 'kursi', 'rusak', 'tolong benarkan', '1770276343_WIN_20260204_17_19_27_Pro.jpg', 'selesai', 'Masalah sudah di selesaikan.'),
(10, 1, '2026-02-05 14:27:25', 'toilet', 'keran air', 'mampet', 'tolong benar kan', '1770276445_WIN_20260204_17_19_27_Pro.jpg', 'diajukan', 'Baik, akan kami proses.'),
(14, 1, '2026-02-05 15:07:13', 'Sarana Kelas', 'kursi', 'rusak', 'cobainn', '1770278833_WIN_20260205_15_06_01_Pro.jpg', 'diajukan', 'Baik, akan kami proses.'),
(15, 1, '2026-02-05 16:11:35', 'perpustakaan', 'kursi', 'tidak berfungsi', 'rusak', '1770282695_WIN_20260205_15_44_45_Pro.jpg', 'diajukan', 'Baik, akan kami proses.'),
(16, 1, '2026-02-05 16:36:30', 'perpustakaan', 'meja', 'mampet', 'dssssss', '1770284190_WIN_20260205_15_44_45_Pro.jpg', '', '-'),
(17, 1, '2026-02-06 16:51:22', 'Sarana Kelas', 'kursi', 'rusak', 'f', '1770371482_WIN_20260205_15_44_45_Pro.jpg', 'diproses', 'Baik, akan kami proses.'),
(18, 1, '2026-02-06 16:55:25', 'laboratorium', 'kursi', 'rusak', 'aaaaaaa', '1770371725_WIN_20260205_15_44_25_Pro.jpg', 'diproses', 'Baik, akan kami proses.');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'siswa', 'siswa', '202cb962ac59075b964b07152d234b70', 'siswa'),
(2, 'admin', 'admin', '202cb962ac59075b964b07152d234b70', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aspirasi`
--
ALTER TABLE `aspirasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
