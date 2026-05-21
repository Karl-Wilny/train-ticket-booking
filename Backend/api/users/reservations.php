<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

include_once "../../config/db.php";

$userId = isset($_GET['userId']) ? intval($_GET['userId']) : 0;
$email  = isset($_GET['email']) ? trim($_GET['email']) : "";

try {
    $q = "
      SELECT r.id, r.passenger_name, r.passenger_email, r.options,
             r.status, r.total_price,
             r.reservation_group_id, r.leg,
             rg.reference AS group_reference,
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
      LEFT JOIN reservation_groups rg ON r.reservation_group_id = rg.id
      WHERE 1=1
    ";
    $params = [];
    if ($userId > 0) { $q .= " AND r.user_id = :uid"; $params[':uid'] = $userId; }
    elseif (!empty($email)) { $q .= " AND r.passenger_email = :email"; $params[':email'] = $email; }

    $q .= " ORDER BY s.departure_time DESC";

    $stmt = $pdo->prepare($q);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    echo json_encode(["error"=>$e->getMessage()]);
}
