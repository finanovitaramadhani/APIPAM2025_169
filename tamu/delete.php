<?php
require_once "../config/database.php";
require_once "../middleware/auth_resepsionis.php";

header("Content-Type: application/json");

$id = $_GET["id"] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(["status"=>false,"message"=>"ID tidak valid"]);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM tamu WHERE id_tamu = ?");
$stmt->execute([$id]);

echo json_encode([
    "status" => true,
    "message" => "Tamu berhasil dihapus"
]);
