<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_resepsionis.php";

$data = json_decode(file_get_contents("php://input"), true);

$idReservasi = $data["id_reservasi"] ?? null;
$metode = $data["metode_pembayaran"] ?? null;

if (!$idReservasi || !in_array($metode, ["Cash", "Transfer"])) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Data check-in tidak lengkap / metode tidak valid"
    ]);
    exit;
}

try {
    /* ================= AMBIL DATA RESERVASI ================= */
    $stmt = $pdo->prepare("
        SELECT 
            r.id_reservasi,
            r.id_tamu,
            r.id_kamar,
            r.tanggal_checkin,
            r.tanggal_checkout,
            k.harga
        FROM reservasi r
        JOIN kamar k ON r.id_kamar = k.id_kamar
        WHERE r.id_reservasi = ?
    ");
    $stmt->execute([$idReservasi]);
    $reservasi = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reservasi) {
        throw new Exception("Reservasi tidak ditemukan");
    }

    /* ================= HITUNG LAMA INAP ================= */
    $checkin  = new DateTime($reservasi['tanggal_checkin']);
    $checkout = new DateTime($reservasi['tanggal_checkout']);
    $lamaInap = $checkin->diff($checkout)->days;

    if ($lamaInap <= 0) {
        throw new Exception("Tanggal check-out tidak valid");
    }

    /* ================= HITUNG TOTAL ================= */
    $totalPembayaran = $lamaInap * $reservasi['harga'];

    /* ================= SIMPAN CHECK-IN ================= */
    $stmt = $pdo->prepare("
        INSERT INTO transaksi_checkin
        (id_reservasi, id_tamu, id_kamar, total_pembayaran, metode_pembayaran, tanggal_checkin)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $idReservasi,
        $reservasi['id_tamu'],
        $reservasi['id_kamar'],
        $totalPembayaran,
        $metode
    ]);

    /* ================= UPDATE STATUS ================= */
    $pdo->prepare("
        UPDATE reservasi SET status_reservasi='Check-in'
        WHERE id_reservasi=?
    ")->execute([$idReservasi]);

    $pdo->prepare("
        UPDATE kamar SET status='Terisi'
        WHERE id_kamar=?
    ")->execute([$reservasi['id_kamar']]);

    echo json_encode([
        "status" => true,
        "total_pembayaran" => $totalPembayaran,
        "lama_inap" => $lamaInap
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
