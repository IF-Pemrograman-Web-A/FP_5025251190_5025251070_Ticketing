-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 17, 2026 at 12:24 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `booking_code` varchar(50) NOT NULL,
  `cek_in` date NOT NULL,
  `cek_out` date NOT NULL,
  `harga_total` decimal(10,2) NOT NULL,
  `status_pembayaran` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `booking_code`, `cek_in`, `cek_out`, `harga_total`, `status_pembayaran`, `created_at`) VALUES
(1, 4, 'HTL-20261216-AFE04D', '2026-12-16', '2026-12-17', 561376.00, 'cancelled', '2026-12-16 15:26:32'),
(2, 4, 'HTL-20261216-2E7ED5', '2027-04-27', '2027-04-28', 3959675.00, 'cancelled', '2026-12-16 15:27:21'),
(3, 4, 'HTL-20261216-99E05D', '2026-12-16', '2026-12-18', 17779824.00, 'confirmed', '2026-12-16 15:30:08'),
(4, 4, 'HTL-20261216-C171F4', '2026-12-23', '2026-12-24', 200000.00, 'cancelled', '2026-12-16 15:33:11'),
(5, 4, 'HTL-20261216-B11F2F', '2026-12-16', '2026-12-17', 1157282.00, 'cancelled', '2026-12-16 16:21:29'),
(6, 4, 'HTL-20261216-66487D', '2026-12-16', '2026-12-17', 987768.00, 'confirmed', '2026-12-16 16:23:01'),
(7, 4, 'HTL-20261217-B98B78', '2026-12-17', '2026-12-18', 200000.00, 'confirmed', '2026-12-17 06:01:58'),
(8, 4, 'HTL-20261217-2A16FF', '2026-12-17', '2026-12-18', 1157282.00, 'confirmed', '2026-12-17 06:34:54');

-- --------------------------------------------------------

--
-- Table structure for table `booking_items`
--

CREATE TABLE `booking_items` (
  `id` int NOT NULL,
  `booking_id` int NOT NULL,
  `kamar_id` int NOT NULL,
  `jumlah_kamar` int NOT NULL,
  `durasi` int NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `booking_items`
--

INSERT INTO `booking_items` (`id`, `booking_id`, `kamar_id`, `jumlah_kamar`, `durasi`, `subtotal`) VALUES
(1, 1, 31, 1, 1, 561376.00),
(2, 2, 49, 5, 1, 3959675.00),
(3, 3, 40, 9, 2, 17779824.00),
(4, 4, 55, 1, 1, 200000.00),
(5, 5, 28, 1, 1, 1157282.00),
(6, 6, 40, 1, 1, 987768.00),
(7, 7, 55, 1, 1, 200000.00),
(8, 8, 28, 1, 1, 1157282.00);

-- --------------------------------------------------------

--
-- Table structure for table `hotel`
--

CREATE TABLE `hotel` (
  `id` int NOT NULL,
  `lokasi_id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jumlah_kamar` int NOT NULL,
  `bintang` tinyint(1) NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hotel`
--

INSERT INTO `hotel` (`id`, `lokasi_id`, `nama`, `jumlah_kamar`, `bintang`, `deskripsi`, `foto`) VALUES
(1, 1, 'Hotel Aston Priority Simatupang & Conference Center', 100, 4, 'Hotel bisnis bintang 4 di kawasan TB Simatupang, Jakarta Selatan, dengan fasilitas konferensi dan kamar modern.', 'uploads/img_6b2381526058a7.11371165.jpeg'),
(2, 1, 'éL Hotel Jakarta', 100, 4, 'Hotel bintang 4 di Kelapa Gading, Jakarta Utara, dengan kolam renang outdoor, spa, dan akses mudah ke pusat perbelanjaan.', 'uploads/img_6b23b891499633.49385808.png'),
(3, 1, 'DoubleTree by Hilton Jakarta Kemayoran', 100, 5, 'Hotel bintang 5 di Sunter Agung, Kemayoran, Jakarta, dengan kamar modern, kolam renang outdoor, dan pusat kebugaran.', 'uploads/img_6b23b21e1e0ad6.03047595.jpg'),
(4, 2, 'Grand Swiss-Belhotel Darmo Surabaya', 100, 5, 'Hotel bintang 5 di kawasan Darmo, Tegalsari, Surabaya, dengan kamar luas, restoran, dan fasilitas pertemuan.', 'uploads/img_6b23b22c174805.05281460.jpg'),
(5, 2, 'Hotel Ciputra World Surabaya managed by Swiss-Belhotel International', 100, 5, 'Hotel bintang 5 di Mayjen Sungkono, Surabaya, terhubung dengan pusat perbelanjaan dan memiliki kolam renang di lantai 22.', 'uploads/img_6b23b2375a8133.81118478.jpg'),
(6, 2, 'The Alana Surabaya', 100, 4, 'Hotel kontemporer bintang 4 di Ketintang, Surabaya, dengan kolam renang indoor, spa, dan restoran.', 'uploads/img_6b23b2416858f1.83060122.jpg'),
(7, 3, 'Swiss-Belboutique Yogyakarta', 100, 4, 'Hotel bintang 4 di Jl. Jend. Sudirman, Yogyakarta, dengan kamar luas, lounge, dan kolam renang di atap.', 'uploads/img_6b23b249e8ba46.42701931.jpg'),
(8, 3, 'Royal Malioboro by Aston', 100, 4, 'Hotel bintang 4 dekat Malioboro dan Stasiun Tugu, Yogyakarta, dilengkapi restoran, bar terbuka, spa, dan gym.', 'uploads/img_6b23b2513e2d09.63091716.jpg'),
(9, 3, 'Grand Mercure Yogyakarta Adi Sucipto', 100, 5, 'Hotel bintang 5 di Jl. Laksda Adisucipto, Yogyakarta, dengan kamar nyaman, kolam renang, dan restoran.', 'uploads/img_6b23b25a909701.24823647.webp'),
(10, 1, 'Hotel Baru Test', 20, 4, 'Ini hotel buat testing admin.', 'test.jpg'),
(12, 1, 'tes', 100, 1, 'b', '');

-- --------------------------------------------------------

--
-- Table structure for table `kamar`
--

CREATE TABLE `kamar` (
  `id` int NOT NULL,
  `hotel_id` int NOT NULL,
  `tipe_kamar` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `status_kamar` varchar(100) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `kuota` int NOT NULL DEFAULT '10'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kamar`
--

INSERT INTO `kamar` (`id`, `hotel_id`, `tipe_kamar`, `harga`, `status_kamar`, `foto`, `deskripsi`, `kuota`) VALUES
(28, 1, 'Superior Room', 1157282.00, 'Tersedia', 'uploads/img_6b23c4ddccfec3.48411051.jpg', 'Kamar modern seluas 28 m² dengan pilihan tempat tidur king atau twin, meja kerja, dan Wi-Fi berkecepatan tinggi.', 10),
(29, 1, 'Deluxe Room', 1350000.00, 'Tersedia', 'uploads/img_6b23c5fa893373.63097041.jpg', 'Kamar lebih luas dengan pemandangan kota Jakarta Selatan, fasilitas pembuat kopi/teh, dan kamar mandi dengan shower hujan.', 8),
(30, 1, 'Junior Suite', 1850000.00, 'Terisi', 'uploads/img_6b23c604689f50.73519552.jpg', 'Suite elegan dengan ruang duduk terpisah, akses lounge, dan fasilitas lengkap untuk perjalanan bisnis.', 4),
(31, 2, 'Superior Room', 561376.00, 'Tersedia', 'uploads/img_6b23c6125c6820.88681138.jpg', 'Kamar nyaman bergaya modern di Kelapa Gading dengan AC, TV kabel, dan akses Wi-Fi gratis.', 10),
(32, 2, 'Deluxe Room', 680000.00, 'Tersedia', 'uploads/img_6b23c64851d250.44347999.jpg', 'Kamar luas dengan area santai, minibar, dan pemandangan area sekitar Kelapa Gading.', 8),
(33, 2, 'Executive Suite', 1050000.00, 'Tersedia', 'uploads/img_6b23c6281b71b2.47974241.jpg', 'Kamar suite dengan ruang tamu terpisah, bathtub, dan fasilitas sarapan untuk dua orang.', 4),
(34, 3, 'Guest Room King', 1321365.00, 'Tersedia', 'uploads/img_6b23c7147caf49.86305646.jpg', 'Kamar mewah dengan tempat tidur Sweet Dreams by DoubleTree, meja kerja ergonomis, dan jendela besar.', 10),
(35, 3, 'Deluxe Room', 1550000.00, 'Terisi', 'uploads/img_6b23c71bd4baf6.41242913.jpg', 'Kamar elegan dengan pemandangan kota, mesin espresso, dan kamar mandi marmer modern.', 8),
(36, 3, 'One Bedroom Suite', 2350000.00, 'Tersedia', 'uploads/img_6b23c722aaa634.89907784.jpg', 'Suite luas dengan ruang tamu terpisah, akses executive lounge, dan fasilitas premium.', 4),
(37, 4, 'Deluxe Room', 696001.00, 'Tersedia', 'uploads/img_6b23c84e573da8.49378218.jpg', 'Kamar kontemporer bintang 5 di kawasan Darmo dengan tempat tidur nyaman, meja kerja, dan Wi-Fi gratis.', 10),
(38, 4, 'Grand Deluxe Room', 850000.00, 'Tersedia', 'uploads/img_6b23c8c284c3d4.18696818.jpg', 'Kamar lebih luas dengan area duduk tambahan dan pemandangan pusat kota Surabaya.', 8),
(39, 4, 'Executive Suite', 1450000.00, 'Terisi', 'uploads/img_6b23c88466d6c3.88544520.jpg', 'Suite mewah dengan ruang tamu pribadi, kamar mandi dengan bathtub, dan layanan kamar 24 jam.', 4),
(40, 5, 'Deluxe Room', 987768.00, 'Tersedia', 'uploads/img_6b23c89a35b154.98882304.jpg', 'Kamar modern yang terhubung langsung dengan mal Ciputra World, dilengkapi brankas dan TV layar datar.', 10),
(41, 5, 'Executive Room', 1200000.00, 'Tersedia', 'uploads/img_6b23c9153368e8.61151596.jpg', 'Kamar di lantai atas dengan panorama Surabaya Barat dan fasilitas pembuat kopi.', 8),
(42, 5, 'Suite Room', 1950000.00, 'Tersedia', 'uploads/img_6b23c91ac377d6.49135515.jpg', 'Suite luas dengan ruang keluarga terpisah, bathtub, dan akses penuh ke kolam renang lantai 22.', 4),
(43, 6, 'Superior Room', 547294.00, 'Tersedia', 'uploads/img_6b23c969164e02.98144342.jpg', 'Kamar kontemporer terang di area Ketintang dengan tempat tidur empuk dan akses Wi-Fi cepat.', 10),
(44, 6, 'Deluxe Room', 660000.00, 'Terisi', 'uploads/img_6b23c977189620.02542869.jpg', 'Kamar dengan area kerja yang nyaman, fasilitas pembuat kopi/teh, dan kamar mandi modern.', 8),
(45, 6, 'Junior Suite', 980000.00, 'Tersedia', 'uploads/img_6b23c97f63cc69.66313593.jpg', 'Suite luas dengan sofa santai, minibar, dan sarapan prasmanan untuk dua orang.', 4),
(46, 7, 'Deluxe Room', 853632.00, 'Tersedia', 'uploads/img_6b23c992df6464.19062293.jpg', 'Kamar kontemporer di Jl. Jend. Sudirman dengan balkon kecil, meja kerja, dan Wi-Fi gratis.', 10),
(47, 7, 'Grand Deluxe Room', 1020000.00, 'Tersedia', 'uploads/img_6b23c99e669d50.77529409.jpg', 'Kamar luas dengan sentuhan desain klasik-modern Yogyakarta dan area duduk nyaman.', 8),
(48, 7, 'Executive Suite', 1650000.00, 'Tersedia', 'uploads/img_6b23c9a5650e90.08679687.jpg', 'Suite mewah dengan ruang tamu terpisah dan akses mudah ke kolam renang atap.', 4),
(49, 8, 'Superior Room', 791935.00, 'Tersedia', 'uploads/img_6b23c9b419f820.35930349.jpg', 'Kamar elegan selangkah dari kawasan Malioboro dan Stasiun Tugu dengan fasilitas modern lengkap.', 10),
(50, 8, 'Deluxe Room', 940000.00, 'Terisi', 'uploads/img_6b23c9bad58fb2.60029567.jpg', 'Kamar lebih lega dengan pemandangan kota Yogyakarta, minibar, dan kamar mandi shower hujan.', 8),
(51, 8, 'Royal Suite', 1580000.00, 'Tersedia', 'uploads/img_6b23c9c0bbad00.01856312.jpg', 'Suite eksklusif dengan ruang tamu terpisah, bathtub, dan fasilitas premium.', 4),
(52, 9, 'Superior Room', 793515.00, 'Tersedia', 'uploads/img_6b23c9cd223224.75828305.jpg', 'Kamar bintang 5 bernuansa budaya Jawa modern dengan tempat tidur king/twin dan Wi-Fi gratis.', 10),
(53, 9, 'Deluxe Room', 960000.00, 'Tersedia', 'uploads/img_6b23c9d9ea34c1.00150666.jpg', 'Kamar luas dengan balkon, fasilitas pembuat kopi/teh, dan pemandangan kota atau Gunung Merapi.', 8),
(54, 9, 'Executive Suite', 1750000.00, 'Tersedia', 'uploads/img_6b23c9e5989fc7.33924386.jpg', 'Suite luas dengan ruang duduk terpisah, bathtub, dan akses ke Executive Lounge.', 4),
(55, 10, 'Reguler', 200000.00, 'Tersedia', 'uploads/img_6b22aef9586ea0.05062842.png', 'AC', 3);

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id` int NOT NULL,
  `nama_kota` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id`, `nama_kota`) VALUES
(1, 'Jakarta'),
(2, 'Surabaya'),
(3, 'Yogyakarta');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nomor_telp` varchar(100) NOT NULL,
  `sandi` varchar(100) NOT NULL,
  `hak` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `nomor_telp`, `sandi`, `hak`, `created_at`) VALUES
(1, 'KelompokKeren', 'KelompokKeren@hotel.com', '0812345678', '$2y$10$tE3CrashUpbYVf4OBiXQr.PYlADGhokm7sXOj.4.EIo9WR35cca26', 'admin', '2026-12-07 15:15:51'),
(2, 'TestUser1', 'testuser1@test.com', '0811111111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2026-12-07 15:15:51'),
(4, 'tes1', 'tes1@gmail.com', '081818181', '$2y$10$xa3nO0I.MQbqMcYG8ln3r.rrUOAoTf8hofMhHU6ybmAc1Dfxhjxfy', 'user', '2026-12-16 15:26:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `booking_items`
--
ALTER TABLE `booking_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `kamar_id` (`kamar_id`);

--
-- Indexes for table `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lokasi_id` (`lokasi_id`);

--
-- Indexes for table `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `booking_items`
--
ALTER TABLE `booking_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `hotel`
--
ALTER TABLE `hotel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_items`
--
ALTER TABLE `booking_items`
  ADD CONSTRAINT `booking_items_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_items_ibfk_2` FOREIGN KEY (`kamar_id`) REFERENCES `kamar` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hotel`
--
ALTER TABLE `hotel`
  ADD CONSTRAINT `hotel_ibfk_1` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kamar`
--
ALTER TABLE `kamar`
  ADD CONSTRAINT `kamar_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotel` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
