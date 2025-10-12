<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once "../../config/db.php";

if (!isset($_GET['service_id'])) {
    echo json_encode(["message" => "Paramètre 'service_id' manquant"]);
    exit;
}

$service_id = intval($_GET['service_id']);

// Récupérer tous les sièges avec leur statut (libre ou réservé)
$query = "
    SELECT 
        s.id AS seat_id,
        s.seat_number,
        s.is_window,
        CASE 
            WHEN r.id IS NOT NULL THEN 'reserved'
            ELSE 'available'
        END AS status
    FROM seats s
    LEFT JOIN reservations r 
        ON s.id = r.seat_id AND r.service_id = :service_id
    ORDER BY s.id ASC
";

$stmt = $conn->prepare($query);
$stmt->execute([':service_id' => $service_id]);

$seats = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($seats);
?>
