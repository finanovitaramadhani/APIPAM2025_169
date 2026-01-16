<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_resepsionis.php";

$data = json_decode(file_get_contents("php://input"), true);
$idReservasi = $data["idReservasi"] ?? null;

if (!$idReservasi) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "ID reservasi tidak valid"
    ]);
    exit;
}

try {
    // Cek status reservasi
    $stmt = $pdo->prepare("
        SELECT status_reservasi
        FROM reservasi
        WHERE id_reservasi = ?
    ");
    $stmt->execute([$idReservasi]);
    $reservasi = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reservasi) {
        throw new Exception("Reservasi tidak ditemukan");
    }

    if ($reservasi["status_reservasi"] !== "Pending") {
        throw new Exception("Reservasi tidak dapat dibatalkan");
    }

    // Update status jadi Dibatalkan
    $stmt = $pdo->prepare("
        UPDATE reservasi
        SET status_reservasi = 'Dibatalkan'
        WHERE id_reservasi = ?
    ");
    $stmt->execute([$idReservasi]);

    echo json_encode([
        "status" => true,
        "message" => "Reservasi berhasil dibatalkan"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
