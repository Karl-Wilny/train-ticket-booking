<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

// 🔥 Ajoute ces lignes pour CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// ⚠️ Répondre correctement aux requêtes OPTIONS (préflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Connexion BDD
include_once "../../config/db.php";

// Récupération des données envoyées par le front
$data = json_decode(file_get_contents("php://input"), true);

$username = isset($data['username']) ? trim($data['username']) : "";
$email = isset($data['email']) ? trim($data['email']) : "";
$password = isset($data['password']) ? trim($data['password']) : "";
$confirmPassword = isset($data['confirmPassword']) ? trim($data['confirmPassword']) : "";

// Vérifications
if (!$username || !$email || !$password || !$confirmPassword) {
    echo json_encode(["success" => false, "error" => "Tous les champs sont requis"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "error" => "Email invalide"]);
    exit;
}

if ($password !== $confirmPassword) {
    echo json_encode(["success" => false, "error" => "Les mots de passe ne correspondent pas"]);
    exit;
}

try {
    // Vérifier si l'email existe déjà
    $check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $check->execute([":email" => $email]);
    if ($check->fetch()) {
        echo json_encode(["success" => false, "error" => "Cet email est déjà utilisé"]);
        exit;
    }

    // Hacher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insérer l'utilisateur
    $insert = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    $insert->execute([
        ":username" => $username,
        ":email" => $email,
        ":password" => $hashedPassword
    ]);

    // ✅ Récupérer l’ID nouvellement inséré
    $userId = $pdo->lastInsertId();

    echo json_encode([
        "success" => true,
        "message" => "Compte créé avec succès 🚀",
        "user" => [
            "id" => $userId,
            "username" => $username,
            "email" => $email
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
