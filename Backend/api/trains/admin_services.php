<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

// 🔥 CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once "../../config/db.php";

try {
    $query = "
        SELECT s.id, s.departure_time, s.arrival_time, s.price,
               t.train_name, t.train_number,
               o.name AS origin, d.name AS destination
        FROM services s
        JOIN trains t ON s.train_id = t.id
        JOIN stations o ON s.origin_station_id = o.id
        JOIN stations d ON s.destination_station_id = d.id
        ORDER BY s.departure_time ASC
    ";
    $stmt = $pdo->query($query);
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($services);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
