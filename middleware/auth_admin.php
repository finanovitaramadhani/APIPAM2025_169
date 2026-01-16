<?php
ob_start();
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
    ob_end_flush();
    exit;
}

$token = str_replace("Bearer ", "", $authHeader);

try {
    $decoded = JWT::decode($token, new Key(JWT_SECRET, "HS256"));

    if (
        !isset($decoded->data->role) ||
        $decoded->data->role !== "admin"
    ) {
        http_response_code(403);
        echo json_encode([
            "status" => false,
            "message" => "Akses ditolak"
        ]);
        ob_end_flush();
        exit;
    }

} catch (Exception $e) {
    http_response_code(401);
    echo json_encode([
        "status" => false,
        "message" => "Token tidak valid atau expired"
    ]);
    ob_end_flush();
    exit;
}

ob_end_flush();
