<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

$from = isset($_GET['from']) ? trim($_GET['from']) : null;
$to   = isset($_GET['to'])   ? trim($_GET['to'])   : null;
$date = isset($_GET['date']) ? trim($_GET['date']) : null;

if (!$from || !$to || !$date) {
    echo json_encode(["error" => "Paramètres manquants (from, to, date)"]);
    exit;
}

try {
    $query = "
        SELECT s.id as service_id,
               s.departure_time,
               s.arrival_time,
               s.price,
               t.train_name,
               t.train_number,
               t.operator,
               so.name as origin_name,
               sd.name as destination_name
        FROM services s
        JOIN trains t ON s.train_id = t.id
        JOIN stations so ON s.origin_station_id = so.id
        JOIN stations sd ON s.destination_station_id = sd.id
        WHERE LOWER(so.name) = LOWER(:from)
          AND LOWER(sd.name) = LOWER(:to)
          AND DATE(s.departure_time) = :date
        ORDER BY s.departure_time ASC
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute([
        ":from" => $from,
        ":to"   => $to,
        ":date" => $date
    ]);

    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($services ?: []);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
