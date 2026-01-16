<?php
ob_start();
header("Content-Type: application/json; charset=UTF-8");

require_once "../middleware/auth_resepsionis.php";
require_once "../config/database.php";

try {
    $stmt = $pdo->query("
        SELECT 
            id_kamar AS idKamar,
            nomor_kamar AS nomorKamar,
            tipe_kamar AS tipeKamar,
            harga,
            status
        FROM kamar
    ");

    http_response_code(200);
    echo json_encode([
        "status" => true,
        "data" => $stmt->fetchAll()
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Gagal mengambil data kamar"
    ]);
}

ob_end_flush();
