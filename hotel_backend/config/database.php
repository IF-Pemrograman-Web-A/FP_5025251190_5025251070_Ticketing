<?php
$host = 'localhost';
$dbname = 'db_hotel';
$username = 'root';
$password = 'admin';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "asik berhasil<br>";
} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>