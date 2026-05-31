<?php
// Script pour créer la base de données et les tables
header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$pass = '';

// Se connecter à MySQL (sans sélectionner de base de données)
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Erreur de connexion: ' . $conn->connect_error]));
}

// Créer la base de données
$sql = "CREATE DATABASE IF NOT EXISTS comind_db";
if (!$conn->query($sql)) {
    die(json_encode(['success' => false, 'message' => 'Erreur lors de la création de la base de données: ' . $conn->error]));
}

// Sélectionner la base de données
$conn->select_db('comind_db');

// Créer la table des utilisateurs
$sql = "CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('apprenant', 'formateur') NOT NULL DEFAULT 'apprenant',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    actif BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$conn->query($sql)) {
    die(json_encode(['success' => false, 'message' => 'Erreur lors de la création de la table: ' . $conn->error]));
}

$conn->close();

echo json_encode([
    'success' => true,
    'message' => 'Base de données et tables créées avec succès!'
]);
?>
