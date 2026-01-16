<?php
header("Content-Type: application/json");

require_once "../config/database.php";
require_once "../middleware/auth_admin.php";

try {
    $query = "
        SELECT
            COUNT(ci.id_checkin) AS total_checkin,
            COUNT(tc.id_checkout) AS total_checkout,
            SUM(ci.total_pembayaran) AS total_pendapatan,
            ROUND(
                (COUNT(ci.id_checkin) / (SELECT COUNT(*) FROM kamar)) * 100,
                2
            ) AS okupansi_persen
        FROM transaksi_checkin ci
        LEFT JOIN transaksi_checkout tc 
            ON ci.id_checkin = tc.id_checkin
        WHERE DATE(ci.tanggal_checkin) = CURDATE()
    ";

    $stmt = $pdo->query($query);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => true,
        "data" => [[
            "total_pendapatan" => (int) ($data['total_pendapatan'] ?? 0),
            "total_checkin" => (int) $data['total_checkin'],
            "total_checkout" => (int) $data['total_checkout'],
            "okupansi_persen" => (float) ($data['okupansi_persen'] ?? 0)
        ]]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
