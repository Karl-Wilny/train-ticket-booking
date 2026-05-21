<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

try {
    $stmt = $pdo->query("SELECT id, name FROM stations ORDER BY name ASC");
    $stations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($stations);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
