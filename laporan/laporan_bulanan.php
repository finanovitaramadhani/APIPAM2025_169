<?php
header("Content-Type: application/json");

require_once "../config/database.php";
require_once "../middleware/auth_admin.php";

try {
    $query = "
        SELECT
            DATE_FORMAT(tc.tanggal_checkout, '%Y-%m') AS bulan,
            COUNT(tc.id_checkout) AS total_checkout,
            COUNT(ci.id_checkin) AS total_checkin,
            SUM(ci.total_pembayaran) AS total_pendapatan,
            ROUND(
                (COUNT(ci.id_checkin) / (SELECT COUNT(*) FROM kamar)) * 100,
                2
            ) AS okupansi_persen
        FROM transaksi_checkin ci
        JOIN transaksi_checkout tc ON ci.id_checkin = tc.id_checkin
        GROUP BY DATE_FORMAT(tc.tanggal_checkout, '%Y-%m')
        ORDER BY bulan DESC
    ";

    $stmt = $pdo->query($query);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => true,
        "data" => $data
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
