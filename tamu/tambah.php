<?php
require_once "../config/database.php";
require_once "../middleware/auth_resepsionis.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$nama = $data["namaTamu"] ?? null;
$identitas = $data["nomorIdentitas"] ?? null;
$noHp = $data["noHp"] ?? null;
$alamat = $data["alamat"] ?? null;

if (!$nama || !$identitas || !$noHp) {
    http_response_code(400);
    echo json_encode(["status"=>false,"message"=>"Data wajib diisi"]);
    exit;
}

// Cek duplikasi identitas
$cek = $pdo->prepare(
    "SELECT id_tamu FROM tamu WHERE nomor_identitas = ?"
);
$cek->execute([$identitas]);

if ($cek->rowCount() > 0) {
    http_response_code(409);
    echo json_encode([
        "status"=>false,
        "message"=>"Nomor identitas sudah terdaftar"
    ]);
    exit;
}

// Insert data
$stmt = $pdo->prepare("
    INSERT INTO tamu (nama_tamu, nomor_identitas, no_hp, alamat)
    VALUES (?, ?, ?, ?)
");
$stmt->execute([$nama, $identitas, $noHp, $alamat]);

echo json_encode([
    "status" => true,
    "message" => "Tamu berhasil ditambahkan"
]);
