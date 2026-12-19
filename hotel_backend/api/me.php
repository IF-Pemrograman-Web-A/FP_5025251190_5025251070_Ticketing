<?php
require_once __DIR__ . '/../config/helpers.php';
setCorsAndSession();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(405, "error", "Method tidak diizinkan.");
}

if (!isset($_SESSION['user_id'])) {
    jsonResponse(401, "error", "Belum login.");
}

require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->prepare("SELECT id, nama, email, nomor_telp, hak FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    jsonResponse(401, "error", "User tidak ditemukan.");
}

jsonResponse(200, "success", "Data user aktif.", $user);