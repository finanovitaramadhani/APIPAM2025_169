<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../middleware/auth_admin.php";

$data = json_decode(file_get_contents("php://input"), true);

if (
    empty($data['id_user']) ||
    empty($data['username']) ||
    empty($data['nama'])
) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

try {
    $query = "
        UPDATE user
        SET username = :username,
            nama_lengkap = :nama
    ";

    // JIKA PASSWORD DIISI
    if (!empty($data['password'])) {
        $query .= ", password = :password";
    }

    $query .= " WHERE id_user = :id_user";

    $stmt = $pdo->prepare($query);

    $stmt->bindParam(':username', $data['username']);
    $stmt->bindParam(':nama', $data['nama']);
    $stmt->bindParam(':id_user', $data['id_user']);

    // HASH PASSWORD BARU
    if (!empty($data['password'])) {
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt->bindParam(':password', $hashedPassword);
    }

    $stmt->execute();

    echo json_encode([
        "status" => true,
        "message" => "User berhasil diperbarui"
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
