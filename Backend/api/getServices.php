<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

try {
    $query = $pdo->query("
        SELECT 
            s.id, s.departure_time, s.arrival_time, s.price,
            t.train_name, t.train_number,
            st1.name AS origin_name, st2.name AS destination_name
        FROM services s
        JOIN trains t ON s.train_id = t.id
        JOIN stations st1 ON s.origin_station_id = st1.id
        JOIN stations st2 ON s.destination_station_id = st2.id
        ORDER BY s.departure_time DESC
    ");

    $services = $query->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "count"   => count($services),
        "data"    => $services
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error"   => "Erreur serveur : " . $e->getMessage()
    ]);
}
