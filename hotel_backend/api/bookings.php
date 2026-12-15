<?php
require_once __DIR__ . '/../config/helpers.php';
setCorsAndSession();
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

function getBookingDetail($pdo, $where, $params) {
    $stmt = $pdo->prepare("SELECT b.*, u.nama AS nama_user, u.email, u.nomor_telp
                           FROM bookings b
                           JOIN users u ON u.id = b.user_id
                           WHERE $where LIMIT 1");
    $stmt->execute($params);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$booking) return null;

    $stmtI = $pdo->prepare("SELECT bi.*, k.tipe_kamar, k.harga, k.foto AS foto_kamar,
                                   h.nama AS nama_hotel, l.nama_kota
                            FROM booking_items bi
                            JOIN kamar k ON k.id = bi.kamar_id
                            JOIN hotel h ON h.id = k.hotel_id
                            JOIN lokasi l ON l.id = h.lokasi_id
                            WHERE bi.booking_id = ?");
    $stmtI->execute([$booking['id']]);
    $booking['items'] = $stmtI->fetchAll(PDO::FETCH_ASSOC);
    return $booking;
}

switch ($method) {
    case 'GET':
        if (!empty($_GET['booking_code'])) {
            $detail = getBookingDetail($pdo, "b.booking_code = ?", [$_GET['booking_code']]);
            if (!$detail) jsonResponse(404, "error", "Kode booking tidak ditemukan.");
            jsonResponse(200, "success", "Detail e-ticket ditemukan.", $detail);
        }

        requireLogin();
        $isAdmin = ($_SESSION['hak'] ?? '') === 'admin';

        try {
            $sql = "SELECT b.*, u.nama AS nama_user, u.email
                    FROM bookings b
                    JOIN users u ON u.id = b.user_id
                    WHERE 1=1";
            $params = [];

            if (!$isAdmin || empty($_GET['all'])) {
                $sql .= " AND b.user_id = ?";
                $params[] = $_SESSION['user_id'];
            }
            if (!empty($_GET['status'])) {
                $sql .= " AND b.status_pembayaran = ?";
                $params[] = $_GET['status'];
            }
            $sql .= " ORDER BY b.created_at DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($bookings as &$b) {
                $stmtI = $pdo->prepare("SELECT bi.*, k.tipe_kamar, h.nama AS nama_hotel, l.nama_kota
                                        FROM booking_items bi
                                        JOIN kamar k ON k.id = bi.kamar_id
                                        JOIN hotel h ON h.id = k.hotel_id
                                        JOIN lokasi l ON l.id = h.lokasi_id
                                        WHERE bi.booking_id = ?");
                $stmtI->execute([$b['id']]);
                $b['items'] = $stmtI->fetchAll(PDO::FETCH_ASSOC);
            }
            unset($b);

            jsonResponse(200, "success", "Daftar booking berhasil diambil.", $bookings);
        } catch (PDOException $e) {
            jsonResponse(500, "error", "Gagal mengambil booking: " . $e->getMessage());
        }
        break;

    case 'POST':
        requireLogin();

        $cek_in  = $input['cek_in'] ?? '';
        $cek_out = $input['cek_out'] ?? '';

        $items = $input['items'] ?? null;
        if (!$items && isset($input['kamar_id'])) {
            $items = [[
                "kamar_id" => $input['kamar_id'],
                "jumlah_kamar" => $input['jumlah_kamar'] ?? 1
            ]];
        }

        if (empty($items) || !is_array($items)) {
            jsonResponse(400, "error", "Minimal pilih 1 kamar untuk booking.");
        }

        $d1 = DateTime::createFromFormat('Y-m-d', $cek_in);
        $d2 = DateTime::createFromFormat('Y-m-d', $cek_out);
        if (!$d1 || !$d2 || $d1->format('Y-m-d') !== $cek_in || $d2->format('Y-m-d') !== $cek_out || $cek_out <= $cek_in) {
            jsonResponse(400, "error", "Tanggal cek_in dan cek_out tidak valid.");
        }
        $durasi = $d1->diff($d2)->days;
        if ($durasi < 1) jsonResponse(400, "error", "Durasi menginap minimal 1 malam.");

        try {
            $pdo->beginTransaction();
            $totalSemua = 0;
            $processedItems = [];

            foreach ($items as $it) {
                $kamar_id = (int)($it['kamar_id'] ?? 0);
                $jumlah   = (int)($it['jumlah_kamar'] ?? 0);
                if ($kamar_id <= 0 || $jumlah <= 0) {
                    throw new Exception("Data kamar/jumlah tidak valid.");
                }

                $stmtK = $pdo->prepare("SELECT k.*, h.nama AS nama_hotel
                                        FROM kamar k
                                        JOIN hotel h ON h.id = k.hotel_id
                                        WHERE k.id = ? FOR UPDATE");
                $stmtK->execute([$kamar_id]);
                $kamar = $stmtK->fetch(PDO::FETCH_ASSOC);
                if (!$kamar) throw new Exception("Kamar ID $kamar_id tidak ditemukan.");

                $stmtT = $pdo->prepare("SELECT COALESCE(SUM(bi.jumlah_kamar), 0)
                                        FROM booking_items bi
                                        JOIN bookings b ON b.id = bi.booking_id
                                        WHERE bi.kamar_id = ?
                                          AND b.status_pembayaran IN ('pending','confirmed')
                                          AND b.cek_in < ?
                                          AND b.cek_out > ?");
                $stmtT->execute([$kamar_id, $cek_out, $cek_in]);
                $terpakai = (int)$stmtT->fetchColumn();
                $kuota = (int)$kamar['kuota'];

                if ($kuota - $terpakai < $jumlah) {
                    throw new Exception("Kuota kamar '{$kamar['tipe_kamar']}' di {$kamar['nama_hotel']} tidak cukup. Sisa: " . max(0, $kuota - $terpakai));
                }

                $subtotal = $durasi * (float)$kamar['harga'] * $jumlah;
                $totalSemua += $subtotal;

                $processedItems[] = [
                    "kamar_id" => $kamar_id,
                    "jumlah_kamar" => $jumlah,
                    "durasi" => $durasi,
                    "subtotal" => $subtotal
                ];
            }

            do {
                $kode = "HTL-" . date('Ymd') . "-" . strtoupper(bin2hex(random_bytes(3)));
                $cek = $pdo->prepare("SELECT id FROM bookings WHERE booking_code = ?");
                $cek->execute([$kode]);
            } while ($cek->fetch());

            $stmtB = $pdo->prepare("INSERT INTO bookings (user_id, booking_code, cek_in, cek_out, harga_total, status_pembayaran)
                                    VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmtB->execute([$_SESSION['user_id'], $kode, $cek_in, $cek_out, $totalSemua]);
            $booking_id = $pdo->lastInsertId();

            $stmtI = $pdo->prepare("INSERT INTO booking_items (booking_id, kamar_id, jumlah_kamar, durasi, subtotal)
                                    VALUES (?, ?, ?, ?, ?)");
            foreach ($processedItems as $pi) {
                $stmtI->execute([$booking_id, $pi['kamar_id'], $pi['jumlah_kamar'], $pi['durasi'], $pi['subtotal']]);
            }

            $pdo->commit();
            $detail = getBookingDetail($pdo, "b.id = ?", [$booking_id]);
            jsonResponse(201, "success", "Booking berhasil dibuat. Simpan kode booking Anda.", $detail);

        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $code = str_contains($e->getMessage(), "Kuota") ? 409 : 400;
            jsonResponse($code, "error", $e->getMessage());
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            jsonResponse(500, "error", "Gagal membuat booking: " . $e->getMessage());
        }
        break;

    case 'PUT':
        requireLogin();
        $booking_id   = $input['id'] ?? null;
        $booking_code = $input['booking_code'] ?? null;
        $action       = $input['action'] ?? '';
        $newStatus    = $input['status_pembayaran'] ?? null;

        if (!$booking_id && !$booking_code) {
            jsonResponse(400, "error", "ID atau booking_code wajib disertakan.");
        }

        try {
            $sql = "SELECT * FROM bookings WHERE " . ($booking_id ? "id = ?" : "booking_code = ?") . " LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$booking_id ?: $booking_code]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$booking) jsonResponse(404, "error", "Booking tidak ditemukan.");

            $isAdmin = ($_SESSION['hak'] ?? '') === 'admin';
            $isOwner = ((int)$booking['user_id'] === (int)$_SESSION['user_id']);

            if (!$isAdmin && !$isOwner) {
                jsonResponse(403, "error", "Akses ditolak.");
            }

            if ($action === 'cancel') {
                if ($booking['status_pembayaran'] === 'cancelled') {
                    jsonResponse(400, "error", "Booking sudah dibatalkan.");
                }
                $stmtU = $pdo->prepare("UPDATE bookings SET status_pembayaran = 'cancelled' WHERE id = ?");
                $stmtU->execute([$booking['id']]);
                jsonResponse(200, "success", "Booking berhasil dibatalkan.", ["booking_code" => $booking['booking_code']]);
            }

            if ($newStatus) {
                if (!in_array($newStatus, ['pending', 'confirmed', 'cancelled'])) {
                    jsonResponse(400, "error", "Status tidak valid.");
                }
                if (!$isAdmin && $newStatus !== 'cancelled') {
                    jsonResponse(403, "error", "Hanya admin yang dapat mengubah status selain pembatalan.");
                }
                $stmtU = $pdo->prepare("UPDATE bookings SET status_pembayaran = ? WHERE id = ?");
                $stmtU->execute([$newStatus, $booking['id']]);
                jsonResponse(200, "success", "Status booking diperbarui menjadi $newStatus.");
            }

            jsonResponse(400, "error", "Aksi tidak dikenali. Gunakan action=cancel atau status_pembayaran.");
        } catch (PDOException $e) {
            jsonResponse(500, "error", "Gagal update booking: " . $e->getMessage());
        }
        break;

    default:
        jsonResponse(405, "error", "Method tidak diizinkan.");
}