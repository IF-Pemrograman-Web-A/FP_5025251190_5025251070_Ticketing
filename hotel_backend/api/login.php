<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan."]);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sesuaikan path ini dengan letak file database.php kamu
require_once __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$sandi = $input['sandi'] ?? '';

if ($email === '' || $sandi === '') {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Email dan sandi wajib diisi."]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, nama, email, sandi, hak FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Email tidak terdaftar!"]);
    exit;
}

if (!password_verify($sandi, $user['sandi'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Password salah!"]);
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['hak'] = $user['hak'];

echo json_encode([
    "status" => "success",
    "message" => "Login berhasil",
    "data" => [
        "id" => $user['id'],
        "nama" => $user['nama'],
        "email" => $user['email'],
        "hak" => $user['hak']
    ]
]);