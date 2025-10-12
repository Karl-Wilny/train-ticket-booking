<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include_once "../../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = isset($data['email']) ? trim($data['email']) : "";
$password = isset($data['password']) ? $data['password'] : "";

if (!$email || !$password) {
    echo json_encode(["error" => "Paramètres manquants"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = :email");
$stmt->execute([":email" => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password'])) {
    echo json_encode(["error" => "Email ou mot de passe incorrect"]);
    exit;
}

// On renvoie les infos de l’utilisateur (sans mot de passe)
unset($user["password"]);

echo json_encode([
    "success" => true,
    "user" => $user
]);
