<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_admin.php";

$query = "
    SELECT id_user, username, nama_lengkap, role
    FROM user
    WHERE role = 'resepsionis'
    ORDER BY id_user DESC
";

$stmt = $pdo->prepare($query);
$stmt->execute();

echo json_encode([
    "status" => true,
    "data" => $stmt->fetchAll()
]);
