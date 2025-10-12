<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$serviceId = isset($data['serviceId']) ? intval($data['serviceId']) : 0;
$seats = isset($data['seats']) ? $data['seats'] : [];
$name = isset($data['name']) ? trim($data['name']) : "";
$email = isset($data['email']) ? trim($data['email']) : "";
$options = isset($data['options']) ? $data['options'] : [];
$userId = isset($data['userId']) ? intval($data['userId']) : 0; // ✅ nouvel ajout

if ($serviceId <= 0 || empty($seats) || !$name || !$email || $userId <= 0) {
    echo json_encode(["error" => "Paramètres manquants"]);
    exit;
}

try {
    $serviceStmt = $pdo->prepare("
        SELECT 
            s.id,
            t.train_name,
            t.train_number,
            st1.name AS origin,
            st2.name AS destination,
            s.departure_time,
            s.arrival_time,
            s.price
        FROM services s
        JOIN trains t ON s.train_id = t.id
        JOIN stations st1 ON s.origin_station_id = st1.id
        JOIN stations st2 ON s.destination_station_id = st2.id
        WHERE s.id = :serviceId
    ");
    $serviceStmt->execute([":serviceId" => $serviceId]);
    $service = $serviceStmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        echo json_encode(["error" => "Service introuvable"]);
        exit;
    }

    $basePrice = (float) $service["price"];

    $optionPrices = [
        "quiet" => 3.00,
        "power" => 2.00,
        "luggage" => 5.00,
        "sms" => 1.00,
        "insurance" => 2.90
    ];

    $total = $basePrice * count($seats);
    foreach ($options as $opt => $selected) {
        if ($selected && isset($optionPrices[$opt])) {
            $total += $optionPrices[$opt];
        }
    }

    $pdo->beginTransaction();

    foreach ($seats as $seatId) {
        $check = $pdo->prepare("SELECT id FROM reservations WHERE service_id = :serviceId AND seat_id = :seatId");
        $check->execute([":serviceId" => $serviceId, ":seatId" => $seatId]);
        if ($check->fetch()) {
            $pdo->rollBack();
            echo json_encode(["error" => "Le siège $seatId est déjà réservé"]);
            exit;
        }

        // ✅ Ajout du user_id dans l'INSERT
        $insert = $pdo->prepare("INSERT INTO reservations 
            (service_id, seat_id, passenger_name, passenger_email, options, user_id) 
            VALUES (:serviceId, :seatId, :name, :email, :options, :userId)");
        $insert->execute([
            ":serviceId" => $serviceId,
            ":seatId" => $seatId,
            ":name" => $name,
            ":email" => $email,
            ":options" => json_encode($options),
            ":userId" => $userId
        ]);
    }

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Réservation confirmée",
        "train" => $service["train_name"],
        "train_number" => $service["train_number"],
        "origin" => $service["origin"],
        "destination" => $service["destination"],
        "departure_time" => $service["departure_time"],
        "arrival_time" => $service["arrival_time"],
        "seats" => $seats,
        "options" => $options,
        "total" => number_format($total, 2)
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(["error" => $e->getMessage()]);
}
