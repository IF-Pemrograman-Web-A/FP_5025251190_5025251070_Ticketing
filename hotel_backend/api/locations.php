<?php
require_once __DIR__ . '/../config/helpers.php';
setCorsAndSession();
require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM lokasi ORDER BY nama_kota ASC");
    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    jsonResponse(200, "success", "Daftar lokasi berhasil diambil", $locations);
} catch (PDOException $e) {
    jsonResponse(500, "error", "Gagal mengambil data: " . $e->getMessage());
}