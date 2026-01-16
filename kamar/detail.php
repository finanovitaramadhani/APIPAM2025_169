<?php
ob_start();
header("Content-Type: application/json; charset=UTF-8");

require_once "../middleware/auth_admin.php";
require_once "../config/database.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "ID tidak valid"
    ]);
    ob_end_flush();
    exit;
}

$stmt = $pdo->prepare("
    SELECT 
        id_kamar AS idKamar,
        nomor_kamar AS nomorKamar,
        tipe_kamar AS tipeKamar,
        harga,
        status
    FROM kamar
    WHERE id_kamar = ?
");

$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    http_response_code(404);
    echo json_encode([
        "status" => false,
        "message" => "Kamar tidak ditemukan"
    ]);
    ob_end_flush();
    exit;
}

http_response_code(200);
echo json_encode([
    "status" => true,
    "data" => $data
]);

ob_end_flush();
