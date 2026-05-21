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

// ✅ Données reçues
$data = json_decode(file_get_contents("php://input"), true);

$reservationId = isset($data['reservationId']) ? intval($data['reservationId']) : 0;
$userId        = isset($data['userId']) ? intval($data['userId']) : 0;

if ($reservationId <= 0 || $userId <= 0) {
    echo json_encode(["success" => false, "error" => "Paramètres manquants"]);
    exit;
}

try {
    // Vérifier si la réservation appartient bien à l’utilisateur
    $check = $pdo->prepare("SELECT id FROM reservations WHERE id = :id AND user_id = :userId AND status = 'active'");
    $check->execute([":id" => $reservationId, ":userId" => $userId]);
    $res = $check->fetch();

    if (!$res) {
        echo json_encode(["success" => false, "error" => "Réservation introuvable ou déjà annulée"]);
        exit;
    }

    // Mise à jour du statut
    $update = $pdo->prepare("UPDATE reservations SET status = 'canceled' WHERE id = :id");
    $update->execute([":id" => $reservationId]);

    echo json_encode(["success" => true, "message" => "Réservation annulée avec succès"]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
