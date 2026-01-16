<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_resepsionis.php";

// Ambil body JSON
$data = json_decode(file_get_contents("php://input"), true);

$idTamu          = $data["idTamu"] ?? null;
$idKamar         = $data["idKamar"] ?? null;
$tanggalCheckin  = $data["tanggalCheckin"] ?? null;
$tanggalCheckout = $data["tanggalCheckout"] ?? null;

// Validasi
if (!$idTamu || !$idKamar || !$tanggalCheckin || !$tanggalCheckout) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Data reservasi tidak lengkap"
    ]);
    exit;
}

try {
    $sql = "
        INSERT INTO reservasi 
        (id_tamu, id_kamar, tanggal_checkin, tanggal_checkout, status_reservasi)
        VALUES (:id_tamu, :id_kamar, :tanggal_checkin, :tanggal_checkout, 'Pending')
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_tamu'          => $idTamu,
        ':id_kamar'         => $idKamar,
        ':tanggal_checkin'  => $tanggalCheckin,
        ':tanggal_checkout' => $tanggalCheckout
    ]);

    echo json_encode([
        "status" => true,
        "message" => "Reservasi berhasil ditambahkan"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
