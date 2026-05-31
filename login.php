<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer les données du formulaire
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Validations
if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email et mot de passe requis']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Adresse email invalide']);
    exit;
}

// Rechercher l'utilisateur
$checkUser = $conn->prepare("SELECT id, prenom, nom, email, password, role FROM utilisateurs WHERE email = ?");
$checkUser->bind_param("s", $email);
$checkUser->execute();
$result = $checkUser->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect']);
    exit;
}

$user = $result->fetch_assoc();

// Vérifier le mot de passe
if (!verifyPassword($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect']);
    exit;
}

// Créer la session
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_nom'] = $user['nom'];
$_SESSION['user_prenom'] = $user['prenom'];
$_SESSION['user_role'] = $user['role'];

// Déterminer la page de redirection selon le rôle
$redirect = ($user['role'] === 'formateur') ? 'dashboard.html' : 'index.html';

echo json_encode([
    'success' => true,
    'message' => 'Connexion réussie!',
    'user' => [
        'id' => $user['id'],
        'prenom' => $user['prenom'],
        'nom' => $user['nom'],
        'email' => $user['email'],
        'role' => $user['role']
    ],
    'redirect' => $redirect
]);

$checkUser->close();
$conn->close();
?>
