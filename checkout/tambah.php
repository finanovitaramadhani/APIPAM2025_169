<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_resepsionis.php";

$data = json_decode(file_get_contents("php://input"), true);

// Ambil data sesuai Android
$idCheckin = $data["id_checkin"] ?? null;
$idKamar   = $data["id_kamar"] ?? null;
$catatan   = $data["catatan"] ?? null;

// Validasi
if (!$idCheckin || !$idKamar) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Data check-out tidak lengkap"
    ]);
    exit;
}

try {
    // INSERT ke transaksi_checkout
    $stmt = $pdo->prepare("
        INSERT INTO transaksi_checkout 
        (id_checkin, id_kamar, tanggal_checkout, catatan)
        VALUES (:id_checkin, :id_kamar, NOW(), :catatan)
    ");
    $stmt->execute([
        ":id_checkin" => $idCheckin,
        ":id_kamar"   => $idKamar,
        ":catatan"    => $catatan
    ]);

    // Update status kamar jadi Kosong
    $stmt = $pdo->prepare("
        UPDATE kamar
        SET status = 'Kosong'
        WHERE id_kamar = :id_kamar
    ");
    $stmt->execute([
        ":id_kamar" => $idKamar
    ]);

    echo json_encode([
        "status" => true,
        "message" => "Check-out berhasil"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
