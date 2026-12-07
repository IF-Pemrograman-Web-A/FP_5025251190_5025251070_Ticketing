<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        try {
            // ngecek apakah ada parameter ?lokasi_id=1 buat filter
            $lokasi_id = $_GET['lokasi_id'] ?? null;

            $sql = "SELECT h.*, l.nama_kota 
                    FROM hotel h 
                    JOIN lokasi l ON h.lokasi_id = l.id";
            
            // kalo ada filter lokasi_id, tambahkan WHERE
            if ($lokasi_id) {
                $sql .= " WHERE h.lokasi_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$lokasi_id]);
            } else {
                $sql .= " ORDER BY h.id ASC";
                $stmt = $pdo->query($sql);
            }

            $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                "status" => "success",
                "data" => $hotels
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal mengambil data hotel: " . $e->getMessage()]);
        }
        break;

    case 'POST':
        if (!isset($_SESSION['hak']) || $_SESSION['hak'] !== 'admin') {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Akses ditolak. Hanya admin yang dapat menambah hotel."]);
            exit;
        }

        $lokasi_id = $input['lokasi_id'] ?? null;
        $nama = trim($input['nama'] ?? '');
        $jumlah_kamar = $input['jumlah_kamar'] ?? 0;
        $bintang = $input['bintang'] ?? 1;
        $deskripsi = trim($input['deskripsi'] ?? '');
        $foto = $input['foto'] ?? ''; 

        if (!$lokasi_id || $nama === '' || $deskripsi === '') {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Lokasi ID, Nama, dan Deskripsi wajib diisi."]);
            exit;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO hotel (lokasi_id, nama, jumlah_kamar, bintang, deskripsi, foto) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$lokasi_id, $nama, $jumlah_kamar, $bintang, $deskripsi, $foto]);
            
            http_response_code(201);
            echo json_encode([
                "status" => "success",
                "message" => "Hotel berhasil ditambahkan",
                "data" => ["id" => $pdo->lastInsertId()]
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal menambah hotel: " . $e->getMessage()]);
        }
        break;

    case 'PUT':
        if (!isset($_SESSION['hak']) || $_SESSION['hak'] !== 'admin') {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Akses ditolak. Hanya admin yang dapat mengubah hotel."]);
            exit;
        }

        $id = $input['id'] ?? null;
        $lokasi_id = $input['lokasi_id'] ?? null;
        $nama = trim($input['nama'] ?? '');
        $jumlah_kamar = $input['jumlah_kamar'] ?? 0;
        $bintang = $input['bintang'] ?? 1;
        $deskripsi = trim($input['deskripsi'] ?? '');
        $foto = $input['foto'] ?? '';

        if (!$id || !$lokasi_id || $nama === '' || $deskripsi === '') {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID, Lokasi ID, Nama, dan Deskripsi wajib diisi."]);
            exit;
        }

        try {
            $stmt = $pdo->prepare("UPDATE hotel SET lokasi_id = ?, nama = ?, jumlah_kamar = ?, bintang = ?, deskripsi = ?, foto = ? WHERE id = ?");
            $stmt->execute([$lokasi_id, $nama, $jumlah_kamar, $bintang, $deskripsi, $foto, $id]);
            
            echo json_encode(["status" => "success", "message" => "Hotel berhasil diubah"]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal mengubah hotel: " . $e->getMessage()]);
        }
        break;

    case 'DELETE':
        if (!isset($_SESSION['hak']) || $_SESSION['hak'] !== 'admin') {
            http_response_code(403);
            echo json_encode(["status" => "error", "message" => "Akses ditolak. Hanya admin yang dapat menghapus hotel."]);
            exit;
        }

        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "ID hotel wajib disertakan."]);
            exit;
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM hotel WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(["status" => "success", "message" => "Hotel berhasil dihapus"]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal menghapus hotel: " . $e->getMessage()]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Method tidak diizinkan."]);
        break;
}