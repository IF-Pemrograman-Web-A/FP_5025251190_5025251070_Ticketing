<?php
require_once __DIR__ . '/../config/helpers.php';
setCorsAndSession();
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

function hitungTerpakai($pdo, $kamar_id, $cek_in, $cek_out) {
    $sql = "SELECT COALESCE(SUM(bi.jumlah_kamar), 0) AS terpakai
            FROM booking_items bi
            JOIN bookings b ON b.id = bi.booking_id
            WHERE bi.kamar_id = ?
              AND b.status_pembayaran IN ('pending','confirmed')
              AND b.cek_in < ?
              AND b.cek_out > ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$kamar_id, $cek_out, $cek_in]);
    return (int)$stmt->fetchColumn();
}

switch ($method) {
    case 'GET':
        $hotel_id = $_GET['hotel_id'] ?? null;
        $cek_in   = $_GET['cek_in'] ?? null;
        $cek_out  = $_GET['cek_out'] ?? null;

        if ($cek_in && $cek_out) {
            $d1 = DateTime::createFromFormat('Y-m-d', $cek_in);
            $d2 = DateTime::createFromFormat('Y-m-d', $cek_out);
            if (!$d1 || !$d2 || $d1->format('Y-m-d') !== $cek_in || $d2->format('Y-m-d') !== $cek_out || $cek_out <= $cek_in) {
                jsonResponse(400, "error", "Format tanggal tidak valid atau cek_out harus setelah cek_in.");
            }
        }

        try {
            $sql = "SELECT k.*, h.nama AS nama_hotel, l.nama_kota
                    FROM kamar k
                    JOIN hotel h ON k.hotel_id = h.id
                    JOIN lokasi l ON h.lokasi_id = l.id";
            if ($hotel_id) {
                $sql .= " WHERE k.hotel_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$hotel_id]);
            } else {
                $stmt = $pdo->query($sql);
            }
            $kamars = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($cek_in && $cek_out) {
                $durasi = (new DateTime($cek_in))->diff(new DateTime($cek_out))->days;
                foreach ($kamars as &$k) {
                    $terpakai = hitungTerpakai($pdo, $k['id'], $cek_in, $cek_out);
                    $k['kuota'] = (int)$k['kuota'];
                    $k['terpakai'] = $terpakai;
                    $k['sisa_kuota'] = max(0, $k['kuota'] - $terpakai);
                    $k['durasi'] = $durasi;
                    $k['estimasi_harga'] = $durasi * (float)$k['harga'];
                    $k['tersedia'] = $k['sisa_kuota'] > 0;
                }
                unset($k);
            }

            jsonResponse(200, "success", "Data kamar berhasil diambil.", $kamars);
        } catch (PDOException $e) {
            jsonResponse(500, "error", "Gagal mengambil kamar: " . $e->getMessage());
        }
        break;

    case 'POST':
        requireAdmin();
        $hotel_id     = $input['hotel_id'] ?? null;
        $tipe_kamar   = trim($input['tipe_kamar'] ?? '');
        $harga        = $input['harga'] ?? null;
        $kuota        = $input['kuota'] ?? 10;
        $status_kamar = $input['status_kamar'] ?? 'Tersedia';
        $foto         = trim($input['foto'] ?? '');
        $deskripsi    = trim($input['deskripsi'] ?? '');

        if (!$hotel_id || $tipe_kamar === '' || $harga === null || $harga < 0 || $kuota < 0) {
            jsonResponse(400, "error", "Hotel ID, tipe kamar, harga, dan kuota valid wajib diisi.");
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO kamar (hotel_id, tipe_kamar, harga, kuota, status_kamar, foto, deskripsi)
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$hotel_id, $tipe_kamar, $harga, $kuota, $status_kamar, $foto, $deskripsi]);
            jsonResponse(201, "success", "Kamar berhasil ditambahkan", ["id" => $pdo->lastInsertId()]);
        } catch (PDOException $e) {
            jsonResponse(500, "error", "Gagal menambah kamar: " . $e->getMessage());
        }
        break;

    case 'PUT':
        requireAdmin();
        $id           = $input['id'] ?? null;
        $hotel_id     = $input['hotel_id'] ?? null;
        $tipe_kamar   = trim($input['tipe_kamar'] ?? '');
        $harga        = $input['harga'] ?? null;
        $kuota        = $input['kuota'] ?? null;
        $status_kamar = $input['status_kamar'] ?? 'Tersedia';
        $foto         = trim($input['foto'] ?? '');
        $deskripsi    = trim($input['deskripsi'] ?? '');

        if (!$id || !$hotel_id || $tipe_kamar === '' || $harga === null || $kuota === null) {
            jsonResponse(400, "error", "Data kamar tidak lengkap.");
        }

        try {
            $stmt = $pdo->prepare("UPDATE kamar SET hotel_id=?, tipe_kamar=?, harga=?, kuota=?, status_kamar=?, foto=?, deskripsi=? WHERE id=?");
            $stmt->execute([$hotel_id, $tipe_kamar, $harga, $kuota, $status_kamar, $foto, $deskripsi, $id]);
            jsonResponse(200, "success", "Kamar berhasil diubah");
        } catch (PDOException $e) {
            jsonResponse(500, "error", "Gagal mengubah kamar: " . $e->getMessage());
        }
        break;

    case 'DELETE':
        requireAdmin();
        $id = $_GET['id'] ?? null;
        if (!$id) jsonResponse(400, "error", "ID kamar wajib disertakan.");
        try {
            $stmt = $pdo->prepare("DELETE FROM kamar WHERE id = ?");
            $stmt->execute([$id]);
            jsonResponse(200, "success", "Kamar berhasil dihapus");
        } catch (PDOException $e) {
            jsonResponse(500, "error", "Gagal menghapus kamar: " . $e->getMessage());
        }
        break;

    default:
        jsonResponse(405, "error", "Method tidak diizinkan.");
}