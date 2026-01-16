<?php
header("Content-Type: application/json; charset=UTF-8");

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

require_once __DIR__ . "/../config/jwt.php";
require_once __DIR__ . "/../vendor/autoload.php";

$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? null;

if (!$authHeader) {
    http_response_code(401);
    echo json_encode([
        "status" => false,
        "message" => "Token tidak ditemukan"
    ]);
    exit;
}

$token = str_replace("Bearer ", "", $authHeader);

try {
    $decoded = JWT::decode($token, new Key(JWT_SECRET, "HS256"));

    if (!isset($decoded->data->role)) {
        throw new Exception("Role tidak ditemukan");
    }

    if (!in_array($decoded->data->role, ["admin", "resepsionis"])) {
        http_response_code(403);
        echo json_encode([
            "status" => false,
            "message" => "Akses ditolak"
        ]);
        exit;
    }

} catch (Exception $e) {
    http_response_code(401);
    echo json_encode([
        "status" => false,
        "message" => "Token tidak valid atau expired"
    ]);
    exit;
}
