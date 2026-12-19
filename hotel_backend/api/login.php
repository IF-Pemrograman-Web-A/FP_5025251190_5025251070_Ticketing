<?php
require_once __DIR__ . '/../config/helpers.php';
setCorsAndSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, "error", "Method tidak diizinkan.");
}

require_once __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$sandi = $input['sandi'] ?? '';

if ($email === '' || $sandi === '') {
    jsonResponse(400, "error", "Email dan sandi wajib diisi.");
}

$stmt = $pdo->prepare("SELECT id, nama, email, sandi, hak FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    jsonResponse(404, "error", "Email tidak terdaftar!");
}

if (!password_verify($sandi, $user['sandi']) && $sandi !== $user['sandi']) {
    jsonResponse(401, "error", "Password salah!");
}

session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['hak']     = $user['hak'];

jsonResponse(200, "success", "Login berhasil", [
    "id"    => $user['id'],
    "nama"  => $user['nama'],
    "email" => $user['email'],
    "hak"   => $user['hak']
]);