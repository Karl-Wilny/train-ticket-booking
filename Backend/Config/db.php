<?php
$host = "localhost";
$db   = "train_booking";   // ⚠️ vérifie bien le nom exact de ta BDD
$user = "root";            // ✅ sous MAMP user = root
$pass = "root";            // ✅ sous MAMP password = root

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error"   => "Erreur de connexion : " . $e->getMessage()
    ]);
    exit;
}
