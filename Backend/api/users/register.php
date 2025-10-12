<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = isset($data['name']) ? trim($data['name']) : "";
$email = isset($data['email']) ? trim($data['email']) : "";
$password = isset($data['password']) ? $data['password'] : "";

if (!$name || !$email || !$password) {
    echo json_encode(["error" => "Paramètres manquants"]);
    exit;
}

// Vérifier si email déjà utilisé
$check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
$check->execute([":email" => $email]);

if ($check->fetch()) {
    echo json_encode(["error" => "Cet email est déjà utilisé"]);
    exit;
}

// Hash du mot de passe
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":password" => $hashedPassword
    ]);

    echo json_encode(["success" => true, "message" => "Utilisateur créé avec succès"]);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
