<?php
$host = "127.0.0.1";
$db   = "train_booking";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8", $user, $pass);
    echo "✅ Connexion réussie à MySQL !";
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
