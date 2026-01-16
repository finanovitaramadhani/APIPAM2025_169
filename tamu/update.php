<?php
require_once "../config/database.php";
require_once "../middleware/auth_resepsionis.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["idTamu"] ?? null;
$nama = $data["namaTamu"] ?? null;
$identitas = $data["nomorIdentitas"] ?? null;
$noHp = $data["noHp"] ?? null;
$alamat = $data["alamat"] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(["status"=>false,"message"=>"ID tidak valid"]);
    exit;
}

$stmt = $pdo->prepare("
    UPDATE tamu SET
        nama_tamu = ?,
        nomor_identitas = ?,
        no_hp = ?,
        alamat = ?
    WHERE id_tamu = ?
");
$stmt->execute([$nama, $identitas, $noHp, $alamat, $id]);

echo json_encode([
    "status" => true,
    "message" => "Data tamu diperbarui"
]);
