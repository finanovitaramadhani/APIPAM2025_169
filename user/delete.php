<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_admin.php";

if (!isset($_GET['id_user'])) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "ID user tidak ditemukan"
    ]);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM user WHERE id_user = ?");
$success = $stmt->execute([$_GET['id_user']]);

echo json_encode([
    "status" => $success,
    "message" => $success
        ? "User berhasil dihapus"
        : "Gagal menghapus user"
]);
