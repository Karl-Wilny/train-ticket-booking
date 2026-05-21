<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

try {
    $sql = "
        SELECT s.id, s.departure_time, s.arrival_time, s.price,
               o.name AS origin_name, d.name AS destination_name,
               t.name AS train_name
        FROM services s
        JOIN stations o ON s.origin_id = o.id
        JOIN stations d ON s.destination_id = d.id
        JOIN trains t ON s.train_id = t.id
        ORDER BY s.departure_time DESC
    ";
    $stmt = $pdo->query($sql);
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($services);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Erreur serveur : " . $e->getMessage()
    ]);
}
