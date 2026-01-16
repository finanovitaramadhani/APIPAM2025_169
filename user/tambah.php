<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_admin.php";

$data = json_decode(file_get_contents("php://input"), true);

if (
    empty($data['username']) ||
    empty($data['password']) ||
    empty($data['nama'])
) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

/* cek username duplikat */
$cek = $pdo->prepare("SELECT id_user FROM user WHERE username = ?");
$cek->execute([$data['username']]);

if ($cek->rowCount() > 0) {
    http_response_code(409);
    echo json_encode([
        "status" => false,
        "message" => "Username sudah digunakan"
    ]);
    exit;
}

$passwordHash = password_hash($data['password'], PASSWORD_BCRYPT);

$query = "
    INSERT INTO user (username, password, role, nama_lengkap)
    VALUES (:username, :password, 'resepsionis', :nama)
";

$stmt = $pdo->prepare($query);
$stmt->execute([
    ':username' => $data['username'],
    ':password' => $passwordHash,
    ':nama'     => $data['nama']
]);

echo json_encode([
    "status" => true,
    "message" => "User berhasil ditambahkan"
]);
