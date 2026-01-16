<?php
require_once "../config/database.php";
require_once "../middleware/auth_resepsionis.php";

header("Content-Type: application/json");

$stmt = $pdo->query("SELECT * FROM tamu ORDER BY id_tamu DESC");
$data = [];

while ($row = $stmt->fetch()) {
    $data[] = [
        "idTamu" => (int)$row["id_tamu"],
        "namaTamu" => $row["nama_tamu"],
        "nomorIdentitas" => $row["nomor_identitas"],
        "noHp" => $row["no_hp"],
        "alamat" => $row["alamat"]
    ];
}

echo json_encode([
    "status" => true,
    "data" => $data
]);
