<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer les données du formulaire
$prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
$role = isset($_POST['role']) ? trim($_POST['role']) : 'apprenant';

// Validations
if (empty($prenom) || empty($nom) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires']);
    exit;
}

if ($password !== $confirmPassword) {
    echo json_encode(['success' => false, 'message' => 'Les mots de passe ne correspondent pas']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Adresse email invalide']);
    exit;
}

if ($role !== 'apprenant' && $role !== 'formateur') {
    echo json_encode(['success' => false, 'message' => 'Rôle invalide']);
    exit;
}

// Vérifier si l'email existe déjà
$checkEmail = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$checkEmail->bind_param("s", $email);
$checkEmail->execute();
$result = $checkEmail->get_result();

if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé']);
    exit;
}

// Hacher le mot de passe
$hashedPassword = hashPassword($password);

// Insérer le nouvel utilisateur
$insertUser = $conn->prepare("INSERT INTO utilisateurs (prenom, nom, email, password, role, date_creation) VALUES (?, ?, ?, ?, ?, NOW())");
$insertUser->bind_param("sssss", $prenom, $nom, $email, $hashedPassword, $role);

if ($insertUser->execute()) {
    echo json_encode([
        'success' => true, 
        'message' => 'Inscription réussie! Vous pouvez maintenant vous connecter.',
        'redirect' => 'auth.html?tab=connexion'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'inscription: ' . $conn->error]);
}

$insertUser->close();
$checkEmail->close();
$conn->close();
?>
