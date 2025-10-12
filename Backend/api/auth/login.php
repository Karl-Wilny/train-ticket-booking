<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

// Connexion à la BDD
include_once "../../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = isset($data['email']) ? trim($data['email']) : "";
$password = isset($data['password']) ? trim($data['password']) : "";

if (!$email || !$password) {
    echo json_encode(["success" => false, "error" => "Email et mot de passe requis"]);
    exit;
}

try {
    // Vérifier si l'utilisateur existe
    $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([":email" => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(["success" => false, "error" => "Utilisateur introuvable"]);
        exit;
    }

    // Vérifier le mot de passe
    if (!password_verify($password, $user["password"])) {
        echo json_encode(["success" => false, "error" => "Mot de passe incorrect"]);
        exit;
    }

    // ✅ Connexion réussie → on retourne user avec id, username et email
    echo json_encode([
        "success" => true,
        "message" => "Connexion réussie 🚀",
        "user" => [
            "id" => $user["id"],
            "username" => $user["username"],
            "email" => $user["email"]
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
