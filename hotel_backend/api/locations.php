<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/database.php'; 

try {
    // uery buat ngambil semua data dari tabel lokasi
    $query = "SELECT * FROM lokasi ORDER BY nama_kota ASC";

    $stmt = $pdo->query($query);
    
    // fetch all
    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200); 
    echo json_encode([
        "status" => "success",
        "message" => "Daftar lokasi berhasil diambil",
        "data" => $locations
    ]);

} catch (PDOException $e) {
    http_response_code(500); 
    echo json_encode([
        "status" => "error",
        "message" => "Gagal mengambil data: " . $e->getMessage()
    ]);
}
?>