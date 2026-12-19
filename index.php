<?php
require_once 'hotel_backend/config/database.php';
readfile (__DIR__ . 'hotel_frontend/dist/index.html');

$stmt = $pdo->query("SELECT nama FROM hotel LIMIT 1");
$hotel = $stmt->fetch();

if ($hotel) {
    echo "Koneksi Berhasil! Nama Hotel di DB: " . $hotel['nama'];
} else {
    echo "Koneksi Berhasil, tapi data hotel kosong.";
}
?>