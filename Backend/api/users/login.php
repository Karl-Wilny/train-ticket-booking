<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once "../../config/db.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$email    = isset($data['email']) ? trim($data['email']) : "";
$password = isset($data['password']) ? $data['password'] : "";

if (!$email || !$password) {
    echo json_encode(["success" => false, "error" => "Tous les champs sont requis"]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE email = :email");
    $stmt->execute([":email" => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(["success" => false, "error" => "Email ou mot de passe incorrect"]);
        exit;
    }

    unset($user["password"]);

    echo json_encode([
        "success" => true,
        "message" => "Connexion réussie",
        "user"    => $user
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Erreur serveur : " . $e->getMessage()]);
}
