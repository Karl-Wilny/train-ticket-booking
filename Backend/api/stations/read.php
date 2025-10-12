<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once "../../config/db.php";

$query = "SELECT * FROM stations ORDER BY name";
$stmt = $conn->prepare($query);
$stmt->execute();

$stations = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($stations);
?>
