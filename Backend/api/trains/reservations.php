<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

// On récupère soit userId, soit email (compatibilité)
$userId = isset($_GET['userId']) ? intval($_GET['userId']) : 0;
$email = isset($_GET['email']) ? trim($_GET['email']) : "";

if ($userId <= 0 && !$email) {
    echo json_encode([]);
    exit;
}

try {
    $query = "
        SELECT r.id, r.passenger_name, r.passenger_email, r.options,
               s.departure_time, s.arrival_time, s.price,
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
    } elseif ($email) {
        $query .= " AND r.passenger_email = :email";
        $params[":email"] = $email;
    }

    $query .= " ORDER BY s.departure_time DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcul du prix total avec options
    foreach ($reservations as &$res) {
        $basePrice = (float)$res["price"];
        $options = json_decode($res["options"], true) ?? [];

        $optionPrices = [
            "quiet" => 3.00,
            "power" => 2.00,
            "luggage" => 5.00,
            "sms" => 1.00,
            "insurance" => 2.90
        ];

        $total = $basePrice;
        foreach ($options as $opt => $selected) {
            if ($selected && isset($optionPrices[$opt])) {
                $total += $optionPrices[$opt];
            }
        }
        $res["total_price"] = number_format($total, 2);
    }

    echo json_encode($reservations);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
