<?php
require_once __DIR__ . '/../config/helpers.php';
setCorsAndSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, "error", "Method tidak diizinkan.");
}

require_once __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$nama       = trim($input['nama'] ?? '');
$email      = trim($input['email'] ?? '');
$nomor_telp = trim($input['nomor_telp'] ?? '');
$sandi      = $input['sandi'] ?? '';

if ($nama === '' || $email === '' || $sandi === '') {
    jsonResponse(400, "error", "Nama, Email, dan Sandi wajib diisi!");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(400, "error", "Format email tidak valid!");
}

if (strlen($sandi) < 6) {
    jsonResponse(400, "error", "Sandi minimal 6 karakter.");
}

try {
    $password_hash = password_hash($sandi, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (nama, email, nomor_telp, sandi, hak) VALUES (?, ?, ?, ?, 'user')");
    $stmt->execute([$nama, $email, $nomor_telp, $password_hash]);

    jsonResponse(201, "success", "Registrasi berhasil! Silakan login.");
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        jsonResponse(409, "error", "Email ini sudah terdaftar. Silakan gunakan email lain.");
    }
    jsonResponse(500, "error", "Terjadi kesalahan pada server: " . $e->getMessage());
}