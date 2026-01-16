<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_resepsionis.php";

try {
    $sql = "
        SELECT
            r.id_reservasi AS idReservasi,
            r.tanggal_checkin AS tanggalCheckin,
            r.tanggal_checkout AS tanggalCheckout,
            r.status_reservasi AS statusReservasi,
            t.id_tamu AS idTamu,
            t.nama_tamu AS namaTamu,
            k.id_kamar AS idKamar,
            k.nomor_kamar AS nomorKamar
        FROM reservasi r
        JOIN tamu t ON r.id_tamu = t.id_tamu
        JOIN kamar k ON r.id_kamar = k.id_kamar
        ORDER BY r.id_reservasi DESC
    ";

    $stmt = $pdo->query($sql);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => true,
        "data" => $data
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
