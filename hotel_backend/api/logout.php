<?php
require_once __DIR__ . '/../config/helpers.php';
setCorsAndSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, "error", "Method tidak diizinkan.");
}

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

session_destroy();

jsonResponse(200, "success", "Logout berhasil.");