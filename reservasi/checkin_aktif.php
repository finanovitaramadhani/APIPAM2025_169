<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_resepsionis.php";

try {
    $query = "
        SELECT
            r.id_reservasi,
            r.id_tamu,
            t.nama_tamu,
            r.id_kamar,
            k.nomor_kamar,
            tc.total_pembayaran AS total_biaya,
            tc.id_checkin
        FROM transaksi_checkin tc
        JOIN reservasi r ON tc.id_reservasi = r.id_reservasi
        JOIN tamu t ON r.id_tamu = t.id_tamu
        JOIN kamar k ON r.id_kamar = k.id_kamar
        WHERE r.status_reservasi = 'Check-in'
        ORDER BY tc.tanggal_checkin DESC
    ";

    $stmt = $pdo->query($query);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => true,
        "data" => $data
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
