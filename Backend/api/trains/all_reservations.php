<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once "../../config/db.php";

try {
    $stmt = $pdo->query("
        SELECT r.id, r.passenger_name, r.passenger_email, r.options, r.total_price, r.status,
               s.departure_time, s.arrival_time,
               t.train_name, t.train_number,
               st1.name AS origin, st2.name AS destination,
               seats.seat_number
        FROM reservations r
        JOIN services s ON r.service_id = s.id
        JOIN trains t ON s.train_id = t.id
        JOIN stations st1 ON s.origin_station_id = st1.id
        JOIN stations st2 ON s.destination_station_id = st2.id
        JOIN seats ON r.seat_id = seats.id
        ORDER BY s.departure_time DESC
    ");
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($reservations);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
