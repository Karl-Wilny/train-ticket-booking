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

$data = json_decode(file_get_contents("php://input"), true);
$serviceId = isset($data['serviceId']) ? intval($data['serviceId']) : 0;

if ($serviceId <= 0) {
    echo json_encode(["error" => "ID trajet manquant"]);
    exit;
}

try {
    $delete = $pdo->prepare("DELETE FROM services WHERE id = :id");
    $delete->execute([":id" => $serviceId]);

    echo json_encode(["success" => true]);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
