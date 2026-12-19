<?php
require_once 'hotel_backend/config/database.php';

$stmt = $pdo->query("SELECT nama FROM hotel LIMIT 1");
$hotel = $stmt->fetch();

if ($hotel) {
    echo "Koneksi Berhasil! Nama Hotel di DB: " . $hotel['nama'];
} else {
    echo "Koneksi Berhasil, tapi data hotel kosong.";
}
?>