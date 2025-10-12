<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

$serviceId = isset($_GET['serviceId']) ? intval($_GET['serviceId']) : 0;

if ($serviceId <= 0) {
    echo json_encode(["error" => "Service ID manquant"]);
    exit;
}

try {
    // Infos service + train + gares
    $query = $pdo->prepare("
        SELECT s.id AS service_id,
               s.departure_time,
               s.arrival_time,
               s.price,
               t.train_name,
               t.train_number,
               o.name AS origin,
               d.name AS destination
        FROM services s
        INNER JOIN trains t ON s.train_id = t.id
        INNER JOIN stations o ON s.origin_station_id = o.id
        INNER JOIN stations d ON s.destination_station_id = d.id
        WHERE s.id = :serviceId
    ");
    $query->execute([":serviceId" => $serviceId]);
    $train = $query->fetch(PDO::FETCH_ASSOC);

    if (!$train) {
        echo json_encode(["error" => "Aucun service trouvé"]);
        exit;
    }

    // Sièges + statut réservé
    $seatsQuery = $pdo->prepare("
        SELECT seats.id, seats.seat_number,
               CASE 
                   WHEN r.id IS NOT NULL THEN 1 
                   ELSE 0 
               END AS booked
        FROM seats
        INNER JOIN wagons w ON seats.wagon_id = w.id
        INNER JOIN trains t ON w.train_id = t.id
        INNER JOIN services s ON s.train_id = t.id
        LEFT JOIN reservations r 
            ON r.seat_id = seats.id AND r.service_id = s.id
        WHERE s.id = :serviceId
    ");
    $seatsQuery->execute([":serviceId" => $serviceId]);
    $seats = $seatsQuery->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "train" => $train,
        "seats" => $seats
    ]);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
