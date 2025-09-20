-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2022 at 07:13 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dailyfit`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `idcustomer` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `telp` varchar(16) NOT NULL,
  `alamat` text DEFAULT NULL,
  `kota` varchar(30) NOT NULL,
  `kodepos` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`idcustomer`, `nama`, `telp`, `alamat`, `kota`, `kodepos`) VALUES
(7, 'Harman Cardon', '0821186755', 'Duren Sawit', 'Medan', '29774');

-- --------------------------------------------------------

--
-- Table structure for table `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(11) NOT NULL,
  `nama_user` varchar(20) NOT NULL,
  `tanggal_pembelian` date NOT NULL,
  `total_pembelian` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `nama_user`, `tanggal_pembelian`, `total_pembelian`) VALUES
(1, 'harman', '2022-11-16', 12500000),
(2, 'harman', '2022-11-17', 650000);

-- --------------------------------------------------------

--
-- Table structure for table `pembelian_produk`
--

CREATE TABLE `pembelian_produk` (
  `id_pembelian_produk` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pembelian_produk`
--

INSERT INTO `pembelian_produk` (`id_pembelian_produk`, `id_pembelian`, `id_produk`) VALUES
(1, 1, 2),
(2, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga_produk` int(11) NOT NULL,
  `berat_produk` int(11) NOT NULL,
  `foto_produk` varchar(100) NOT NULL,
  `deskripsi_produk` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `harga_produk`, `berat_produk`, `foto_produk`, `deskripsi_produk`) VALUES
(1, 'Svarga Adjustable Barbell 6 in 1 - Dumbbell - Kettlebell - Barbel 20kg - 10KG', 690000, 20, 'dumbell.jpg', 'SVRG. Adjustable Barbell 6 in 1 terbuat dari material berkualitas dengan pegangan karet Non-slip. Desain praktis, permukaan halus dan keterangan label berat yang jelas. Dengan produk ini Anda bisa mendapatkan 6 alat latihan beban berbeda sekaligus:\r\n\r\n- 1 Set Dumbbells\r\n- Dumbbells + Kettlebell\r\n- Kettlebell\r\n- Lightweight Barbell\r\n- Heavyweight Barbell\r\n- Push Up Stand\r\n\r\nPackage set 20kg:\r\n4 x 3kg weight plates\r\n4 x 1,5kg weight plates\r\n2 x 430mm Dumbbell Bar\r\n1 x 400mm Barbell Bar\r\n2 x Kettlebell Handles\r\n1 x Kettlebell Base\r\n4 x First Nut\r\n4 x Second Nut\r\n\r\nKelebihan dari SVRG. Adjustable Barbell 6 in 1:\r\n\r\nRingkas dan Portabel\r\nAnda hanya perlu membeli 1 produk untuk mendapatkan 6 alat yang berbeda dalam melatih seluruh tubuh, hemat ruangan, dan mudah disimpan.\r\n\r\nNon-slip Ergonomic Foam\r\nSVRG. Adjustable Barbell 6 in 1 dilengkapi foam handle yang ergonomis serta non-slip. Anda tidak perlu khawatir licin saat berkeringat akibat latihan beban.\r\n\r\nSecure Collar Nuts\r\nProduk ini dilengkapi dengan pengunci barbell yang kuat dan aman. Meskipun Anda lepas dan pasang berulang kali, pengunci barbell akan tetap kencang dan kuat dalam mengamankan beban yang dipasangkan.\r\n\r\nSpesifikasi:\r\n- Material:\r\nWeight Plates: HDPE outside, mortar inside\r\nBarbell Bar: Inner Q235 steel pipe, outer PP\r\nBarbell Rod: Inner Q235 steel pipe, outer NBR foam\r\nKettlebell handle / base: PP\r\n\r\n- Ukuran Box Produk:\r\n10kg - 40x26x17cm\r\n20kg - 54x28x18cm\r\n30&40kg - 26x50x30cm'),
(2, 'Alat Fitness Home Gym 3 Sisi Multifungsi Boston Vosgo - 3 Sisi Squad', 12500000, 75, '', 'Home gym 3 sisi merupakan multi station gym karena mempunyai 3 sisi ruang berbeda yang memungkinkan kita dapat melakukan latihan beban baik sendiri maupun secara bersamaan (3 orang bersamaan). Dilengkapi dengan sit up bench (berfungsi membentuk otot perut), Dipping (berfungsi membakar lemak tubuh) dan sand sack/samsak. Dengan alat ini, Anda bisa berlatih lebih maksimal namun menghemat biaya yang perlu dikeluarkan dan dapat dilakukan kapanpun baik sendiri maupun bersama dengan keluarga\r\n\r\nSPESIFIKASI :\r\n- 3 Station Multi Gym\r\n- Dimensi Produk : 218 x 270 x 210 cm\r\n- Berat total Weight Stack 70.5 kg\r\n- Sisi 1 = Seated Lat Rows, Lat Pull Down, Leg Extension, Chest Press, Butterfly, Preacher, Tricep, Abdominal\r\n- Sisi 2 = Bench Press, Decline/Incline Bench Press, Dips, Chin Up, Pull up, Knee Raises\r\n- Sisi 3 = Sand Sack\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `username` varchar(12) NOT NULL,
  `password` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`username`, `password`) VALUES
('harman', 'cardon1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`idcustomer`);

--
-- Indexes for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indexes for table `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  ADD PRIMARY KEY (`id_pembelian_produk`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `idcustomer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  MODIFY `id_pembelian_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
