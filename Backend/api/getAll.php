<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

try {
    $query = $pdo->query("
        SELECT s.id, s.departure_time, s.arrival_time, s.price,
               o.name AS origin_name, d.name AS destination_name
        FROM services s
        JOIN stations o ON s.origin_station_id = o.id
        JOIN stations d ON s.destination_station_id = d.id
    ");
    $services = $query->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($services);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Erreur : " . $e->getMessage()]);
}
