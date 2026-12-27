-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 28, 2026 at 12:51 AM
-- Server version: 10.11.20-MariaDB-cll-lve
-- PHP Version: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ctbhdntc_babehservice_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_servis`
--

CREATE TABLE `detail_servis` (
  `id_detail` int(11) NOT NULL,
  `id_servis` int(11) NOT NULL,
  `id_sparepart` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_servis`
--

INSERT INTO `detail_servis` (`id_detail`, `id_servis`, `id_sparepart`, `jumlah`, `harga_satuan`) VALUES
(22, 39, 8, 1, 900000.00),
(23, 42, 8, 1, 900000.00);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama_pelanggan`, `no_hp`, `email`, `alamat`, `created_at`) VALUES
(31, 'Prodi', '089676786553', NULL, NULL, '2026-12-27 10:04:30'),
(32, 'Bubuy Anjani', '089678675541', NULL, 'Galuh mas blok b No.234', '2026-12-27 10:19:35'),
(33, 'bubed', '089678675523', NULL, 'Peruri blk A No.3', '2026-12-27 10:21:34'),
(34, 'bubed', '08967867512', NULL, 'Gading Elok 1 No. 128', '2026-12-27 10:22:41'),
(35, 'bading', '089678671213', NULL, 'Gading Elok No. 19', '2026-12-27 10:24:14'),
(36, 'Aisyah', '089678675441', NULL, 'Gading Elok 2 No. 01', '2026-12-27 10:24:59'),
(37, 'Almaa', '086756631243', NULL, 'Pasar Johar ', '2026-12-27 10:26:13'),
(38, 'fahri', '089604687258', NULL, 'kalapa', '2026-12-27 12:59:43'),
(39, 'fahri', '089604687258', 'fachrinurmahmudin@gmail.com', 'Jl. Sukaluyu Desa Kalikalapa', '2026-12-27 16:30:48'),
(40, 'fahri', '081292387398', 'ajisaputrarangga1@gmail.com', 'Cinangoh barat 2, rt 03, RW 07', '2026-12-27 16:34:51'),
(41, 'EER', '081292387398', 'ajisaputrarangga1@gmail.com', 'Cinangoh barat 2, rt 03, RW 07', '2026-12-27 16:35:13'),
(42, 'EER', '081292387398', 'ajisaputrarangga1@gmail.com', 'Cinangoh barat 2, rt 03, RW 07', '2026-12-27 16:35:13'),
(43, 'EER', '081292387398', 'ajisaputrarangga1@gmail.com', 'Cinangoh barat 2, rt 03, RW 07', '2026-12-27 16:35:13'),
(44, 'EER', '081292387398', 'ajisaputrarangga1@gmail.com', 'Cinangoh barat 2, rt 03, RW 07', '2026-12-27 16:35:13'),
(45, 'EER', '081292387398', 'ajisaputrarangga1@gmail.com', 'Cinangoh barat 2, rt 03, RW 07', '2026-12-27 16:35:13'),
(46, 'EER', '081292387398', 'ajisaputrarangga1@gmail.com', 'Cinangoh barat 2, rt 03, RW 07', '2026-12-27 16:35:13'),
(47, 'uoij', '009900908768', NULL, 'galuh', '2026-12-27 16:48:28'),
(48, 'mukin', '97349839845', NULL, 'karaba', '2026-12-27 16:52:04'),
(49, 'arabwaluh', '085267893476', '', 'rawamerta', '2026-12-27 17:19:47');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_servis` int(11) NOT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metode` enum('Tunai','Transfer','QRIS') NOT NULL DEFAULT 'Tunai',
  `tanggal_bayar` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_servis`, `jumlah_bayar`, `metode`, `tanggal_bayar`) VALUES
(4, 38, 150000.00, 'Tunai', '2026-12-27 17:43:21'),
(5, 42, 1000000.00, 'Tunai', '2026-12-27 23:52:40');

-- --------------------------------------------------------

--
-- Table structure for table `servis`
--

CREATE TABLE `servis` (
  `id_servis` int(11) NOT NULL,
  `nomor_servis` varchar(30) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_teknisi` int(11) DEFAULT NULL,
  `jenis_perangkat` varchar(50) NOT NULL,
  `merek` varchar(100) NOT NULL,
  `keluhan` text NOT NULL,
  `diagnosa` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL,
  `status` enum('Menunggu','Diproses','Selesai','Diambil','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  `biaya_jasa` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tanggal_masuk` datetime DEFAULT current_timestamp(),
  `tanggal_selesai` datetime DEFAULT NULL,
  `tingkat_urgensi` enum('Ringan','Sedang','Berat') DEFAULT 'Ringan',
  `jenis_layanan` enum('Reguler','Express') DEFAULT 'Reguler',
  `status_sparepart` enum('Ready','Inden') DEFAULT 'Ready'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `servis`
--

INSERT INTO `servis` (`id_servis`, `nomor_servis`, `id_pelanggan`, `id_teknisi`, `jenis_perangkat`, `merek`, `keluhan`, `diagnosa`, `tindakan`, `status`, `biaya_jasa`, `tanggal_masuk`, `tanggal_selesai`, `tingkat_urgensi`, `jenis_layanan`, `status_sparepart`) VALUES
(32, 'SRV-202612-001', 31, 14, 'Laptop', 'Axioo Hype 7', 'lcd rusak', NULL, 'segera', 'Menunggu', 150000.00, '2026-12-27 17:04:30', NULL, 'Ringan', 'Reguler', 'Ready'),
(33, 'SRV-202612-002', 32, 15, 'Laptop', 'Asus ROG', 'software - wifi suka ilang- ilangan', NULL, 'segera', 'Menunggu', 150000.00, '2026-12-27 17:19:35', NULL, 'Ringan', 'Reguler', 'Ready'),
(34, 'SRV-202612-003', 33, 14, 'Laptop', 'Asus ROG', 'LCD green screen', NULL, 'segera', 'Menunggu', 150000.00, '2026-12-27 17:21:34', NULL, 'Ringan', 'Reguler', 'Ready'),
(35, 'SRV-202612-004', 34, 14, 'Laptop', 'Advan ', 'LCD ancur', NULL, 'segera', 'Menunggu', 150000.00, '2026-12-27 17:22:41', NULL, 'Ringan', 'Reguler', 'Ready'),
(36, 'SRV-202612-005', 35, 14, 'Laptop', 'Asus Notebook', 'LCD - layar hitam dalam keadaan keyboard menyala', NULL, 'segera', 'Menunggu', 150000.00, '2026-12-27 17:24:14', NULL, 'Ringan', 'Reguler', 'Ready'),
(37, 'SRV-202612-006', 36, 14, 'Laptop', 'Asus Notebook', 'LCD retak', NULL, 'segera', 'Selesai', 150000.00, '2026-12-27 17:24:59', '2026-12-27 16:55:10', 'Ringan', 'Reguler', 'Ready'),
(38, 'SRV-202612-007', 37, 16, 'Laptop', 'Lenovo Yoga', 'LCD retak pada bagian ujung kanan atas', NULL, 'segera', 'Diambil', 150000.00, '2026-12-27 17:26:13', '2026-12-27 12:55:13', 'Ringan', 'Reguler', 'Ready'),
(39, 'SRV-202612-008', 38, 16, 'Laptop', 'advan', 'lcd pecah', NULL, '', 'Menunggu', 100000.00, '2026-12-27 19:59:43', NULL, 'Ringan', 'Reguler', 'Ready'),
(40, 'SRV-202612-009', 47, 17, 'Laptop', 'asus', 'lcd retak', NULL, '', 'Menunggu', 150000.00, '2026-12-27 23:48:28', NULL, 'Ringan', 'Reguler', 'Ready'),
(41, 'SRV-202612-010', 36, 15, 'Laptop', 'ASUS', 'lcd rusak', NULL, '', 'Menunggu', 150000.00, '2026-12-27 23:48:57', NULL, 'Ringan', 'Reguler', 'Ready'),
(42, 'SRV-202612-011', 48, NULL, 'Laptop', 'Asus notbook', 'lcd retak', NULL, 'segera', 'Menunggu', 100000.00, '2026-12-27 23:52:04', NULL, 'Ringan', 'Reguler', 'Ready');

-- --------------------------------------------------------

--
-- Table structure for table `sparepart`
--

CREATE TABLE `sparepart` (
  `id_sparepart` int(11) NOT NULL,
  `nama_sparepart` varchar(120) NOT NULL,
  `kategori` varchar(60) DEFAULT 'Umum',
  `stok` int(11) NOT NULL DEFAULT 0,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sparepart`
--

INSERT INTO `sparepart` (`id_sparepart`, `nama_sparepart`, `kategori`, `stok`, `harga`) VALUES
(1, 'SSD NVMe M.2 512GB Kingston', 'Storage (SSD/HDD)', 4, 650000.00),
(2, 'RAM SODIMM DDR4 8GB 3200MHz Crucial', 'Memory (RAM)', 6, 380000.00),
(6, 'Keyboard Backlight Lenovo ThinkPad T480', 'Keyboard & Touchpad', 3, 450000.00),
(7, 'Artic MX-4 Thermal Paste', 'Cooling & Thermal', 19, 50000.00),
(8, 'Layar LED 14.0\" Slim 30 Pin FHD IPS', 'Layar LCD / LED', 6, 900000.00),
(9, 'Intel Core i5-13400F', 'Processor', 4, 3272440.00),
(14, 'Baterai iPad [Tipe] - Hippo PowerCell', 'Baterai & Charger', 2, 350000.00);

-- --------------------------------------------------------

--
-- Table structure for table `teknisi`
--

CREATE TABLE `teknisi` (
  `id_teknisi` int(11) NOT NULL,
  `nama_teknisi` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `keahlian` varchar(100) NOT NULL,
  `status` enum('aktif','cuti','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teknisi`
--

INSERT INTO `teknisi` (`id_teknisi`, `nama_teknisi`, `no_hp`, `email`, `keahlian`, `status`) VALUES
(14, 'Budi Santoso', '089613211232', 'budi.babehservis@gmail.com', 'LCD & Fisik', 'aktif'),
(15, 'Muhammad Rafi', '085783456634', 'rafi.babehservis@gmail.com', 'Software & OS', 'aktif'),
(16, 'Bambang Sugiono', '08987647763', 'bambang.babehservis@gmail.com', 'Daya & Baterai', 'aktif'),
(17, 'Naufal Ramadhan', '085567544321', 'naufalfakhria17@gmail.com', 'Mesin & Motherboard', 'aktif'),
(20, 'Gunawan Wijaya', '089676875442', 'gunawan.babehservis@gmail.com', 'Hardware & Periferal', 'cuti'),
(23, 'rafi anugerah', '085745803593', 'anugerah12@gmail.com', 'Software & OS', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teknisi') NOT NULL DEFAULT 'admin',
  `id_teknisi` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `otp_kode` varchar(6) DEFAULT NULL,
  `otp_expired` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `email`, `username`, `password`, `role`, `id_teknisi`, `created_at`, `otp_kode`, `otp_expired`) VALUES
(1, 'Administrator Workshop', 'admin.babehservis@gmail.com', 'admin', '$2y$10$7vi/U0wZVbnfroCmObwKcus5Idm0q8X7tuc3IKypXD95AZ5nXzJfq', 'admin', NULL, '2026-12-03 07:32:53', NULL, NULL),
(8, 'Budi Santoso', 'budi.babehservis@gmail.com', 'budi', '$2y$10$Ui8ggsMECYQilru5LE4PsOTll6TFBQArQ0u/52xaw0YeLG6VXFDKS', 'teknisi', 14, '2026-12-27 04:32:30', NULL, NULL),
(9, 'Muhammad Rafi', 'rafi.babehservis@gmail.com', 'rafi', '$2y$10$hyBaO7/M0sMery3hm7TpHOD5noPAJZs9XkpXqmaBoScFJYQo9eswq', 'teknisi', 15, '2026-12-27 06:12:35', NULL, NULL),
(10, 'Bambang Sugiono', 'bambang.babehservis@gmail.com', 'bambang', '$2y$10$9mOyQyWUNiPb4lsX7KNZQOTnu/tu.LqAvjAPuFFeJ2maOQY/v.0GS', 'teknisi', 16, '2026-12-27 06:14:05', NULL, NULL),
(11, 'Naufal Ramadhan', 'naufalfakhria17@gmail.com', 'naufal', '$2y$10$A3pyyrzSGuc8e4yad1ohAOnHJx4iDeNiyzENW/YFk.sC8hUrVOX.2', 'teknisi', 17, '2026-12-27 06:15:35', NULL, NULL),
(14, 'Gunawan Wijaya', 'gunawan.babehservis@gmail.com', 'gunawan', '$2y$10$Av.TbOViqQuZU8ZincB5mecq3mn1PV3vdMZvU3v9eM1FfG1Zi6CIy', 'teknisi', 20, '2026-12-27 06:29:30', NULL, NULL),
(17, 'rafi anugerah', 'anugerah12@gmail.com', 'anug', '$2y$10$A.wWYiTXfPe66p6H5.CcIOO9gn9YIEC0YP1eMUcaRmrJFzeo2a2Wy', 'teknisi', 23, '2026-12-27 17:25:51', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_servis`
--
ALTER TABLE `detail_servis`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_servis` (`id_servis`),
  ADD KEY `fk_detail_sparepart` (`id_sparepart`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pembayaran_servis` (`id_servis`);

--
-- Indexes for table `servis`
--
ALTER TABLE `servis`
  ADD PRIMARY KEY (`id_servis`),
  ADD UNIQUE KEY `nomor_servis` (`nomor_servis`),
  ADD KEY `fk_servis_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_servis_teknisi` (`id_teknisi`);

--
-- Indexes for table `sparepart`
--
ALTER TABLE `sparepart`
  ADD PRIMARY KEY (`id_sparepart`);

--
-- Indexes for table `teknisi`
--
ALTER TABLE `teknisi`
  ADD PRIMARY KEY (`id_teknisi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_users_teknisi` (`id_teknisi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_servis`
--
ALTER TABLE `detail_servis`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `servis`
--
ALTER TABLE `servis`
  MODIFY `id_servis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `sparepart`
--
ALTER TABLE `sparepart`
  MODIFY `id_sparepart` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `teknisi`
--
ALTER TABLE `teknisi`
  MODIFY `id_teknisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_servis`
--
ALTER TABLE `detail_servis`
  ADD CONSTRAINT `fk_detail_servis` FOREIGN KEY (`id_servis`) REFERENCES `servis` (`id_servis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_sparepart` FOREIGN KEY (`id_sparepart`) REFERENCES `sparepart` (`id_sparepart`) ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_servis` FOREIGN KEY (`id_servis`) REFERENCES `servis` (`id_servis`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `servis`
--
ALTER TABLE `servis`
  ADD CONSTRAINT `fk_servis_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_servis_teknisi` FOREIGN KEY (`id_teknisi`) REFERENCES `teknisi` (`id_teknisi`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_teknisi` FOREIGN KEY (`id_teknisi`) REFERENCES `teknisi` (`id_teknisi`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
