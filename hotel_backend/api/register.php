<?php
// Header untuk REST API dan CORS
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight request (browser nanya izin sebelum kirim data)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Koneksi ke database
require_once '../config/database.php'; 

// decode JSON dari React
$input = json_decode(file_get_contents('php://input'), true);

$nama       = trim($input['nama'] ?? '');
$email      = trim($input['email'] ?? '');
$nomor_telp = trim($input['nomor_telp'] ?? '');
$sandi      = $input['sandi'] ?? '';

// validasi kalo ada yang kosong
if (empty($nama) || empty($email) || empty($sandi)) {
    http_response_code(400); // Bad Request
    echo json_encode(["status" => "error", "message" => "Nama, Email, dan Sandi wajib diisi!"]);
    exit;
}

// validasi format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400); // Bad request
    echo json_encode(["status" => "error", "message" => "Format email tidak valid!"]);
    exit;
}

// proses simpan ke db
try {
    $password_hash = password_hash($sandi, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (nama, email, nomor_telp, sandi, hak) VALUES (?, ?, ?, ?, 'user')");

    $stmt->execute([$nama, $email, $nomor_telp, $password_hash]);

    http_response_code(201); // created
    echo json_encode([
        "status" => "success",
        "message" => "Registrasi berhasil! Silakan login."
    ]);

} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        http_response_code(409); // conflict
        echo json_encode([
            "status" => "error", 
            "message" => "Email ini sudah terdaftar. Silakan gunakan email lain."
        ]);
    } else {
        http_response_code(500); // internal server error
        echo json_encode([
            "status" => "error", 
            "message" => "Terjadi kesalahan pada server: " . $e->getMessage()
        ]);
    }
}
?>