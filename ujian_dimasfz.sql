-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 08:23 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujian_dimasfz`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori_kelompok`
--

CREATE TABLE `kategori_kelompok` (
  `no` int(100) NOT NULL,
  `kode` varchar(100) NOT NULL,
  `kompetensi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kategori_kelompok`
--

INSERT INTO `kategori_kelompok` (`no`, `kode`, `kompetensi`) VALUES
(1, 'k01', 'SIJA'),
(2, 'k02', 'TKJ'),
(3, 'k03', 'RPL'),
(4, 'k04', 'DKV');

-- --------------------------------------------------------

--
-- Table structure for table `login_user`
--

CREATE TABLE `login_user` (
  `no` int(255) NOT NULL,
  `user` varchar(255) NOT NULL,
  `password` int(255) NOT NULL,
  `status` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login_user`
--

INSERT INTO `login_user` (`no`, `user`, `password`, `status`) VALUES
(1, 'admin', 1234, 0),
(2, 'guest', 1234, 1);

-- --------------------------------------------------------

--
-- Table structure for table `nama_kelas`
--

CREATE TABLE `nama_kelas` (
  `no` int(255) NOT NULL,
  `kode` varchar(255) NOT NULL,
  `kompeten` varchar(255) NOT NULL,
  `nis` int(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tahunangkatan` int(255) NOT NULL,
  `filefoto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `nama_kelas`
--

INSERT INTO `nama_kelas` (`no`, `kode`, `kompeten`, `nis`, `nama`, `tahunangkatan`, `filefoto`) VALUES
(1, 'k01', 'SIJA', 1001001, 'Albert', 2025, 'gb.jpg'),
(2, 'k01', 'SIJA', 1001002, 'Raka', 2024, 'gb1.jpg'),
(3, 'k02', 'TKJ', 1002001, 'Dani', 2024, 'gb2.jpg'),
(4, 'k03', 'RPL', 1002001, 'Suhendi', 2024, 'gb3.jpg'),
(6, '', '', 0, '', 0, ''),
(7, '', 'TFLM', 1001005, 'pikrul', 2024, '6b0e476b45407_Screenshot 2026-10-16 183836.png'),
(13, '', '', 1001005, 'Dimas FZ', 2024, '6b0e6d771a713_Screenshot 2026-11-19 131717.png'),
(14, '', '', 1001005, 'Dimas FZ', 2024, '6b0e70cfeb63a_Screenshot 2026-11-19 131717.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori_kelompok`
--
ALTER TABLE `kategori_kelompok`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `login_user`
--
ALTER TABLE `login_user`
  ADD PRIMARY KEY (`no`);

--
-- Indexes for table `nama_kelas`
--
ALTER TABLE `nama_kelas`
  ADD PRIMARY KEY (`no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori_kelompok`
--
ALTER TABLE `kategori_kelompok`
  MODIFY `no` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `login_user`
--
ALTER TABLE `login_user`
  MODIFY `no` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `nama_kelas`
--
ALTER TABLE `nama_kelas`
  MODIFY `no` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
