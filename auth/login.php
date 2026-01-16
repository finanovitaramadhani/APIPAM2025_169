<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/jwt.php";
require_once __DIR__ . "/../vendor/autoload.php";

use Firebase\JWT\JWT;

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['username'], $data['password'])) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Username dan password wajib diisi"
    ]);
    exit;
}

$username = $data['username'];
$password = $data['password'];

/* ================= QUERY USER ================= */
$stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

/* ================= VALIDASI ================= */
if (!$user || !password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode([
        "status" => false,
        "message" => "Username atau password salah"
    ]);
    exit;
}

/* ================= JWT ================= */
$payload = [
    "iss" => "nalara_stay",
    "iat" => time(),
    "exp" => time() + (60 * 60 * 4),
    "data" => [
        "id_user" => $user['id_user'],
        "role" => $user['role'],
        "nama" => $user['nama_lengkap']
    ]
];

$token = JWT::encode($payload, JWT_SECRET, 'HS256');

/* ================= RESPONSE ================= */
echo json_encode([
    "status" => true,
    "message" => "Login berhasil",
    "token" => $token,
    "role" => $user['role'],
    "nama" => $user['nama_lengkap']
]);
