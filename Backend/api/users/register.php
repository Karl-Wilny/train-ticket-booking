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

// ✅ Lecture du JSON envoyé
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$username = isset($data['username']) ? trim($data['username']) : "";
$email    = isset($data['email']) ? trim($data['email']) : "";
$password = isset($data['password']) ? $data['password'] : "";

// ✅ Vérification des champs requis
if (!$username || !$email || !$password) {
    echo json_encode(["success" => false, "error" => "Tous les champs sont requis"]);
    exit;
}

try {
    // Vérifier si email déjà utilisé
    $check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $check->execute([":email" => $email]);

    if ($check->fetch()) {
        echo json_encode(["success" => false, "error" => "Cet email est déjà utilisé"]);
        exit;
    }

    // Hash du mot de passe
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insertion
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    $stmt->execute([
        ":username" => $username,
        ":email"    => $email,
        ":password" => $hashedPassword
    ]);

    $userId = $pdo->lastInsertId();

    echo json_encode([
        "success" => true,
        "message" => "Utilisateur créé avec succès",
        "user" => [
            "id"       => $userId,
            "username" => $username,
            "email"    => $email
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Erreur serveur : " . $e->getMessage()]);
}
