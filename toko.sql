-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 01:53 PM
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
-- Database: `toko`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` varchar(5) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `harga`, `stok`) VALUES
('B01', 'Gantungan Kunci', 35000, 10),
('B02', 'Bolpoin', 60000, 50),
('B03', 'Penghapus', 25000, 70),
('B04', 'Pensil', 42000, 10),
('B05', 'Tipe-X', 70000, 50),
('B06', 'Stabilo', 25000, 30),
('B07', 'Gantungan Kunci', 120000, 12),
('B08', 'Pin', 20000, 5);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `nip` varchar(5) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `alamat` varchar(30) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`nip`, `nama`, `alamat`, `username`, `password`) VALUES
('P01', 'Nami', 'Jl. Alabasta No. 10', 'alanami', 'nananami'),
('P02', 'Ryo', 'Jl. Fukuoka No. 25', 'ryo', 'ryo123'),
('P03', 'Yui', 'Jl. Fukuoka No. 8', 'yui', 'yuiyuiyui'),
('P04', 'Rara', 'Jl. Sono', 'rarararara', 'rara123456789');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int NOT NULL,
  `id_barang` varchar(10) NOT NULL,
  `harga` int NOT NULL,
  `qty` int NOT NULL,
  `harga_total` int NOT NULL,
  `nip` varchar(10) NOT NULL,
  `nama` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_barang`, `harga`, `qty`, `harga_total`, `nip`, `nama`) VALUES
(1, 'B01', 60000, 2, 120000, 'P01', 'Nami'),
(2, 'B05', 70000, 1, 70000, 'P02', 'Ryo'),
(3, 'B03', 25000, 4, 100000, 'P01', 'Nami'),
(4, 'B02', 60000, 3, 180000, 'P01', 'Nami'),
(5, 'B01', 35000, 2, 70000, 'P03', 'Yui'),
(6, 'B01', 35000, 6, 210000, 'P01', 'Nami'),
(7, 'B05', 70000, 5, 350000, 'P01', 'Nami'),
(8, 'B06', 40000, 3, 120000, 'P04', 'Rara'),
(9, 'B07', 120000, 12, 1440000, 'P02', 'Ryo');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
