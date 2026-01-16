<?php
ob_start();
header("Content-Type: application/json; charset=UTF-8");

require_once "../middleware/auth_admin.php";
require_once "../config/database.php";

$input = json_decode(file_get_contents("php://input"), true);

if (
    !isset($input['nomorKamar']) ||
    !isset($input['tipeKamar']) ||
    !isset($input['harga'])
) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Data tidak lengkap"
    ]);
    ob_end_flush();
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO kamar (nomor_kamar, tipe_kamar, harga, status)
        VALUES (?, ?, ?, 'Kosong')
    ");

    $stmt->execute([
        $input['nomorKamar'],
        $input['tipeKamar'],
        $input['harga']
    ]);

    http_response_code(201);
    echo json_encode([
        "status" => true,
        "message" => "Kamar berhasil ditambahkan"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Gagal menambah kamar"
    ]);
}

ob_end_flush();
