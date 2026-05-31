<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'comind_db');

// Démarrer la session
session_start();

// Créer la connexion à la base de données
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Vérifier la connexion
    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Erreur de connexion à la base de données']));
    }
    
    // Définir le charset UTF-8
    $conn->set_charset("utf8");
} catch (Exception $e) {
    die(json_encode(['success' => false, 'message' => 'Erreur de connexion: ' . $e->getMessage()]));
}

// Fonction pour vérifier si l'utilisateur est connecté
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Fonction pour obtenir les infos de l'utilisateur connecté
function getCurrentUser() {
    if (isUserLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['user_email'],
            'nom' => $_SESSION['user_nom'],
            'prenom' => $_SESSION['user_prenom'],
            'role' => $_SESSION['user_role']
        ];
    }
    return null;
}

// Fonction pour vérifier le rôle de l'utilisateur
function hasRole($role) {
    return isUserLoggedIn() && $_SESSION['user_role'] === $role;
}

// Fonction pour hacher le mot de passe
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Fonction pour vérifier le mot de passe
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>
    