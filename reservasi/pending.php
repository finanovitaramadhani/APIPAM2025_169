<?php
header("Content-Type: application/json; charset=UTF-8");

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
            DATEDIFF(r.tanggal_checkout, r.tanggal_checkin) * k.harga AS total_biaya,
            NULL AS id_checkin
        FROM reservasi r
        JOIN tamu t ON r.id_tamu = t.id_tamu
        JOIN kamar k ON r.id_kamar = k.id_kamar
        WHERE r.status_reservasi = 'Pending'
        ORDER BY r.tanggal_checkin ASC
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
