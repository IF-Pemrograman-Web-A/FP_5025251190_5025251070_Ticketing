CREATE DATABASE IF NOT EXISTS db_hotel;
USE db_hotel;

-- Tabel Utama 

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    nomor_telp VARCHAR(100) NOT NULL,
    sandi VARCHAR(100) NOT NULL,
    hak ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE lokasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kota VARCHAR(100) NOT NULL
);

CREATE TABLE hotel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lokasi_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jumlah_kamar INT(2) NOT NULL,
    bintang TINYINT(1) NOT NULL,
    deskripsi TEXT NOT NULL,
    foto VARCHAR(255),
    FOREIGN KEY (lokasi_id) REFERENCES lokasi(id) ON DELETE CASCADE
);

CREATE TABLE kamar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    tipe_kamar VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    kuota INT NOT NULL DEFAULT 10,
    status_kamar VARCHAR(100) NOT NULL DEFAULT 'Tersedia',
    foto VARCHAR(255),
    deskripsi TEXT,
    FOREIGN KEY (hotel_id) REFERENCES hotel(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    booking_code VARCHAR(50) NOT NULL UNIQUE,
    cek_in DATE NOT NULL,
    cek_out DATE NOT NULL,
    harga_total DECIMAL(10,2) NOT NULL,
    status_pembayaran ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE booking_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    kamar_id INT NOT NULL,
    jumlah_kamar INT NOT NULL,
    durasi INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (kamar_id) REFERENCES kamar(id) ON DELETE CASCADE
);

-- DATA AWAL

INSERT INTO users (nama, email, nomor_telp, sandi, hak) VALUES
('KelompokKeren', 'KelompokKeren@hotel.com', '0812345678', '$2y$10$tE3CrashUpbYVf4OBiXQr.PYlADGhokm7sXOj.4.EIo9WR35cca26', 'admin'), -- pw: KelompokKeren123
('TestUser1', 'testuser1@test.com', '0811111111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'); -- pw: password

INSERT INTO lokasi (nama_kota) VALUES
('Jakarta'), ('Surabaya'), ('Yogyakarta');

INSERT INTO hotel (lokasi_id, nama, jumlah_kamar, bintang, deskripsi, foto) VALUES
(1, 'Hotel Aston Priority Simatupang & Conference Center', 100, 4, 'Hotel bisnis bintang 4 di kawasan TB Simatupang, Jakarta Selatan, dengan fasilitas konferensi dan kamar modern.', ''),
(1, 'éL Hotel Jakarta', 100, 4, 'Hotel bintang 4 di Kelapa Gading, Jakarta Utara, dengan kolam renang outdoor, spa, dan akses mudah ke pusat perbelanjaan.', ''),
(1, 'DoubleTree by Hilton Jakarta Kemayoran', 100, 5, 'Hotel bintang 5 di Sunter Agung, Kemayoran, Jakarta, dengan kamar modern, kolam renang outdoor, dan pusat kebugaran.', ''),
(2, 'Grand Swiss-Belhotel Darmo Surabaya', 100, 5, 'Hotel bintang 5 di kawasan Darmo, Tegalsari, Surabaya, dengan kamar luas, restoran, dan fasilitas pertemuan.', ''),
(2, 'Hotel Ciputra World Surabaya managed by Swiss-Belhotel International', 100, 5, 'Hotel bintang 5 di Mayjen Sungkono, Surabaya, terhubung dengan pusat perbelanjaan dan memiliki kolam renang di lantai 22.', ''),
(2, 'The Alana Surabaya', 100, 4, 'Hotel kontemporer bintang 4 di Ketintang, Surabaya, dengan kolam renang indoor, spa, dan restoran.', ''),
(3, 'Swiss-Belboutique Yogyakarta', 100, 4, 'Hotel bintang 4 di Jl. Jend. Sudirman, Yogyakarta, dengan kamar luas, lounge, dan kolam renang di atap.', ''),
(3, 'Royal Malioboro by Aston', 100, 4, 'Hotel bintang 4 dekat Malioboro dan Stasiun Tugu, Yogyakarta, dilengkapi restoran, bar terbuka, spa, dan gym.', ''),
(3, 'Grand Mercure Yogyakarta Adi Sucipto', 100, 5, 'Hotel bintang 5 di Jl. Laksda Adisucipto, Yogyakarta, dengan kamar nyaman, kolam renang, dan restoran.', '');

INSERT INTO kamar (hotel_id, tipe_kamar, harga, kuota, status_kamar, foto, deskripsi) VALUES
(1, 'Superior Room', 1157282.00, 10, 'Tersedia', 'aston_simatupang_superior.jpg', 'Kamar modern seluas 28 m² dengan pilihan tempat tidur king atau twin, meja kerja, dan Wi-Fi berkecepatan tinggi.'),
(1, 'Deluxe Room', 1350000.00, 8, 'Tersedia', 'aston_simatupang_deluxe.jpg', 'Kamar lebih luas dengan pemandangan kota Jakarta Selatan, fasilitas pembuat kopi/teh, dan kamar mandi dengan shower hujan.'),
(1, 'Junior Suite', 1850000.00, 4, 'Terisi', 'aston_simatupang_suite.jpg', 'Suite elegan dengan ruang duduk terpisah, akses lounge, dan fasilitas lengkap untuk perjalanan bisnis.'),

(2, 'Superior Room', 561376.00, 10, 'Tersedia', 'el_jakarta_superior.jpg', 'Kamar nyaman bergaya modern di Kelapa Gading dengan AC, TV kabel, dan akses Wi-Fi gratis.'),
(2, 'Deluxe Room', 680000.00, 8, 'Tersedia', 'el_jakarta_deluxe.jpg', 'Kamar luas dengan area santai, minibar, dan pemandangan area sekitar Kelapa Gading.'),
(2, 'Executive Suite', 1050000.00, 4, 'Tersedia', 'el_jakarta_suite.jpg', 'Kamar suite dengan ruang tamu terpisah, bathtub, dan fasilitas sarapan untuk dua orang.'),

(3, 'Guest Room King', 1321365.00, 10, 'Tersedia', 'doubletree_kemayoran_king.jpg', 'Kamar mewah dengan tempat tidur Sweet Dreams by DoubleTree, meja kerja ergonomis, dan jendela besar.'),
(3, 'Deluxe Room', 1550000.00, 8, 'Terisi', 'doubletree_kemayoran_deluxe.jpg', 'Kamar elegan dengan pemandangan kota, mesin espresso, dan kamar mandi marmer modern.'),
(3, 'One Bedroom Suite', 2350000.00, 4, 'Tersedia', 'doubletree_kemayoran_suite.jpg', 'Suite luas dengan ruang tamu terpisah, akses executive lounge, dan fasilitas premium.'),

(4, 'Deluxe Room', 696001.00, 10, 'Tersedia', 'grand_sb_darmo_deluxe.jpg', 'Kamar kontemporer bintang 5 di kawasan Darmo dengan tempat tidur nyaman, meja kerja, dan Wi-Fi gratis.'),
(4, 'Grand Deluxe Room', 850000.00, 8, 'Tersedia', 'grand_sb_darmo_granddeluxe.jpg', 'Kamar lebih luas dengan area duduk tambahan dan pemandangan pusat kota Surabaya.'),
(4, 'Executive Suite', 1450000.00, 4, 'Terisi', 'grand_sb_darmo_suite.jpg', 'Suite mewah dengan ruang tamu pribadi, kamar mandi dengan bathtub, dan layanan kamar 24 jam.'),

(5, 'Deluxe Room', 987768.00, 10, 'Tersedia', 'ciputra_world_sby_deluxe.jpg', 'Kamar modern yang terhubung langsung dengan mal Ciputra World, dilengkapi brankas dan TV layar datar.'),
(5, 'Executive Room', 1200000.00, 8, 'Tersedia', 'ciputra_world_sby_exec.jpg', 'Kamar di lantai atas dengan panorama Surabaya Barat dan fasilitas pembuat kopi.'),
(5, 'Suite Room', 1950000.00, 4, 'Tersedia', 'ciputra_world_sby_suite.jpg', 'Suite luas dengan ruang keluarga terpisah, bathtub, dan akses penuh ke kolam renang lantai 22.'),

(6, 'Superior Room', 547294.00, 10, 'Tersedia', 'alana_sby_superior.jpg', 'Kamar kontemporer terang di area Ketintang dengan tempat tidur empuk dan akses Wi-Fi cepat.'),
(6, 'Deluxe Room', 660000.00, 8, 'Terisi', 'alana_sby_deluxe.jpg', 'Kamar dengan area kerja yang nyaman, fasilitas pembuat kopi/teh, dan kamar mandi modern.'),
(6, 'Junior Suite', 980000.00, 4, 'Tersedia', 'alana_sby_suite.jpg', 'Suite luas dengan sofa santai, minibar, dan sarapan prasmanan untuk dua orang.'),

(7, 'Deluxe Room', 853632.00, 10, 'Tersedia', 'sb_boutique_jogja_deluxe.jpg', 'Kamar kontemporer di Jl. Jend. Sudirman dengan balkon kecil, meja kerja, dan Wi-Fi gratis.'),
(7, 'Grand Deluxe Room', 1020000.00, 8, 'Tersedia', 'sb_boutique_jogja_grand.jpg', 'Kamar luas dengan sentuhan desain klasik-modern Yogyakarta dan area duduk nyaman.'),
(7, 'Executive Suite', 1650000.00, 4, 'Tersedia', 'sb_boutique_jogja_suite.jpg', 'Suite mewah dengan ruang tamu terpisah dan akses mudah ke kolam renang atap.'),

(8, 'Superior Room', 791935.00, 10, 'Tersedia', 'royal_malioboro_superior.jpg', 'Kamar elegan selangkah dari kawasan Malioboro dan Stasiun Tugu dengan fasilitas modern lengkap.'),
(8, 'Deluxe Room', 940000.00, 8, 'Terisi', 'royal_malioboro_deluxe.jpg', 'Kamar lebih lega dengan pemandangan kota Yogyakarta, minibar, dan kamar mandi shower hujan.'),
(8, 'Royal Suite', 1580000.00, 4, 'Tersedia', 'royal_malioboro_suite.jpg', 'Suite eksklusif dengan ruang tamu terpisah, bathtub, dan fasilitas premium.'),

(9, 'Superior Room', 793515.00, 10, 'Tersedia', 'grand_mercure_jogja_superior.jpg', 'Kamar bintang 5 bernuansa budaya Jawa modern dengan tempat tidur king/twin dan Wi-Fi gratis.'),
(9, 'Deluxe Room', 960000.00, 8, 'Tersedia', 'grand_mercure_jogja_deluxe.jpg', 'Kamar luas dengan balkon, fasilitas pembuat kopi/teh, dan pemandangan kota atau Gunung Merapi.'),
(9, 'Executive Suite', 1750000.00, 4, 'Tersedia', 'grand_mercure_jogja_suite.jpg', 'Suite luas dengan ruang duduk terpisah, bathtub, dan akses ke Executive Lounge.');