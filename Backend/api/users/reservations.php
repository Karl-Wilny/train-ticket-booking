<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

$userId = isset($_GET['userId']) ? intval($_GET['userId']) : 0;

if ($userId <= 0) {
    echo json_encode(["error" => "Utilisateur invalide"]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT r.id, r.seat_id, r.options, 
               s.departure_time, s.arrival_time, s.price,
               t.train_name,
               st1.name AS origin, st2.name AS destination
        FROM reservations r
        JOIN services s ON r.service_id = s.id
        JOIN trains t ON s.train_id = t.id
        JOIN stations st1 ON s.origin_station_id = st1.id
        JOIN stations st2 ON s.destination_station_id = st2.id
        WHERE r.passenger_email = (SELECT email FROM users WHERE id = :userId)
    ");
    $stmt->execute([":userId" => $userId]);

    $reservations = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $reservations[] = [
            "train" => $row["train_name"],
            "origin" => $row["origin"],
            "destination" => $row["destination"],
            "departure" => $row["departure_time"],
            "arrival" => $row["arrival_time"],
            "seat" => $row["seat_id"],
            "options" => json_decode($row["options"], true),
            "price" => $row["price"]
        ];
    }

    echo json_encode(["success" => true, "reservations" => $reservations]);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
