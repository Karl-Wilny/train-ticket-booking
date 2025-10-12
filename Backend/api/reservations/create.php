<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once "../../config/db.php";

$data = json_decode(file_get_contents("php://input"));

if (
    empty($data->service_id) ||
    empty($data->seat_id) ||
    empty($data->passenger_name) ||
    empty($data->passenger_email)
) {
    echo json_encode(["message" => "Champs manquants"]);
    exit;
}

// Vérifier si le siège est déjà réservé pour ce service
$checkQuery = "SELECT COUNT(*) FROM reservations WHERE service_id = :service_id AND seat_id = :seat_id";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->execute([
    ':service_id' => $data->service_id,
    ':seat_id' => $data->seat_id
]);
$isReserved = $checkStmt->fetchColumn();

if ($isReserved > 0) {
    echo json_encode(["message" => "Ce siège est déjà réservé pour ce train."]);
    exit;
}

// Insérer la réservation
$query = "INSERT INTO reservations (service_id, seat_id, passenger_name, passenger_email)
          VALUES (:service_id, :seat_id, :name, :email)";
$stmt = $conn->prepare($query);

if ($stmt->execute([
    ':service_id' => $data->service_id,
    ':seat_id' => $data->seat_id,
    ':name' => $data->passenger_name,
    ':email' => $data->passenger_email
])) {
    echo json_encode(["message" => "Réservation réussie !"]);
} else {
    echo json_encode(["message" => "Erreur lors de la réservation."]);
}
?>
