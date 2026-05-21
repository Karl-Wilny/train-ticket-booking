<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

// 🔥 CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once "../../config/db.php";

// ✅ Récupération des données envoyées par le front
$data = json_decode(file_get_contents("php://input"), true);

$train_id  = isset($data['train_id']) ? intval($data['train_id']) : 0;
$origin_id = isset($data['origin_station_id']) ? intval($data['origin_station_id']) : 0;
$dest_id   = isset($data['destination_station_id']) ? intval($data['destination_station_id']) : 0;
$departure = isset($data['departure_time']) ? trim($data['departure_time']) : "";
$arrival   = isset($data['arrival_time']) ? trim($data['arrival_time']) : "";
$price     = isset($data['price']) ? floatval($data['price']) : 0;

if ($train_id <= 0 || $origin_id <= 0 || $dest_id <= 0 || !$departure || !$arrival || $price <= 0) {
    echo json_encode(["error" => "Paramètres manquants"]);
    exit;
}

try {
    $insert = $pdo->prepare("
        INSERT INTO services (train_id, origin_station_id, destination_station_id, departure_time, arrival_time, price)
        VALUES (:train_id, :origin_id, :dest_id, :departure, :arrival, :price)
    ");
    $insert->execute([
        ":train_id" => $train_id,
        ":origin_id" => $origin_id,
        ":dest_id" => $dest_id,
        ":departure" => $departure,
        ":arrival" => $arrival,
        ":price" => $price
    ]);

    $id = $pdo->lastInsertId();

    // ✅ Retourner le service nouvellement ajouté avec infos complètes
    $stmt = $pdo->prepare("
        SELECT s.id, s.departure_time, s.arrival_time, s.price,
               t.train_name, t.train_number,
               o.name AS origin, d.name AS destination
        FROM services s
        JOIN trains t ON s.train_id = t.id
        JOIN stations o ON s.origin_station_id = o.id
        JOIN stations d ON s.destination_station_id = d.id
        WHERE s.id = :id
    ");
    $stmt->execute([":id" => $id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode(["success" => true, "service" => $service]);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
