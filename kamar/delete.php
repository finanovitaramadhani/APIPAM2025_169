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

try {
    $stmt = $pdo->prepare("DELETE FROM kamar WHERE id_kamar = ?");
    $stmt->execute([$id]);

    http_response_code(200);
    echo json_encode([
        "status" => true,
        "message" => "Kamar berhasil dihapus"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Gagal menghapus kamar"
    ]);
}

ob_end_flush();
