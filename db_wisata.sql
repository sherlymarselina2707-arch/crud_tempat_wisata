-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 07:44 AM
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
-- Database: `db_wisata`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------

--
-- Table structure for table `tempat_wisata`
--

CREATE TABLE `tempat_wisata` (
  `id_wisata` int(11) NOT NULL,
  `nama_wisata` varchar(100) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `harga` int(11) NOT NULL DEFAULT 0,
  `foto` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tempat_wisata`
--

INSERT INTO `tempat_wisata` (`id_wisata`, `nama_wisata`, `lokasi`, `harga`, `foto`) VALUES
(1, 'Taman Safari Prigen', 'Prigen, Kab. Pasuruan', 135000, 'wisata_1_6b125fe335c99.jpeg'),
(2, 'Kebun Raya Purwodadi', 'Purwodadi, Kab. Pasuruan', 15000, 'wisata_2_6b125ff038532.jpeg'),
(3, 'Air Terjun Kakek Bodo', 'Prigen, Kab. Pasuruan', 25000, 'wisata_3_6b1260603a056.jpeg'),
(4, 'Pintu Langit Prigen', 'Prigen, Kab. Pasuruan', 15000, 'wisata_4_6b126051de491.jpeg'),
(5, 'Cimory Dairyland Prigen', 'Prigen, Kab. Pasuruan', 25000, 'wisata_5_6b126044e8dfd.jpeg'),
(6, 'Jatim Park 2', 'Kota Batu, Jawa Timur', 125000, 'wisata_6_6b12603a1cb6d.jpeg'),
(7, 'Museum Angkut', 'Kota Batu, Jawa Timur', 100000, 'wisata_7_6b126028c9b07.jpeg'),
(8, 'Pantai Balekambang', 'Bantur, Kab. Malang', 20000, 'wisata_8_6b12601c159b8.jpeg'),
(9, 'Kampung Warna-Warni Jodipan', 'Blimbing, Kota Malang', 5000, 'wisata_9_6b12600f7b91b.jpeg'),
(10, 'Coban Rondo', 'Pujon, Kab. Malang', 40000, 'wisata_10_6b1260016e9d2.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  ADD PRIMARY KEY (`id_wisata`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tempat_wisata`
--
ALTER TABLE `tempat_wisata`
  MODIFY `id_wisata` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
