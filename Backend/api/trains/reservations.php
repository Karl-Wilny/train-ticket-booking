<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

// 🔥 CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once "../../config/db.php";

// ✅ Récupération userId ou email
$userId = isset($_GET['userId']) ? intval($_GET['userId']) : 0;
$email  = isset($_GET['email']) ? trim($_GET['email']) : "";

try {
    $query = "
        SELECT r.id, r.passenger_name, r.passenger_email, r.options,
               r.status, r.total_price, -- ✅ on renvoie le statut et le prix déjà stocké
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
        WHERE 1=1
    ";

    $params = [];

    if ($userId > 0) {
        $query .= " AND r.user_id = :userId";
        $params[":userId"] = $userId;
    } elseif (!empty($email)) {
        $query .= " AND r.passenger_email = :email";
        $params[":email"] = $email;
    }

    $query .= " ORDER BY s.departure_time DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($reservations);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
