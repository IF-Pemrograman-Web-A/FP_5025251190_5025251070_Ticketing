<?php
require_once __DIR__ . '/../config/helpers.php';
setCorsAndSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, "error", "Method tidak diizinkan.");
}
requireAdmin();

if (empty($_FILES['foto']) && empty($_FILES['file'])) {
    jsonResponse(400, "error", "File foto wajib diunggah.");
}

$file = $_FILES['foto'] ?? $_FILES['file'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    jsonResponse(400, "error", "Gagal upload file.");
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'webp'];
if (!in_array($ext, $allowed)) {
    jsonResponse(400, "error", "Format harus jpg, jpeg, png, atau webp.");
}
if ($file['size'] > 2 * 1024 * 1024) {
    jsonResponse(400, "error", "Ukuran maksimal 2MB.");
}

$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

$namaFile = uniqid('img_', true) . '.' . $ext;
$tujuan = $uploadDir . $namaFile;

if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
    jsonResponse(500, "error", "Gagal menyimpan file.");
}

jsonResponse(200, "success", "Upload berhasil", [
    "foto" => "uploads/" . $namaFile
]);