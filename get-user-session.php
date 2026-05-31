<?php
header('Content-Type: application/json');
require_once 'config.php';

if (isUserLoggedIn()) {
    echo json_encode([
        'logged_in' => true,
        'user' => getCurrentUser()
    ]);
} else {
    echo json_encode([
        'logged_in' => false,
        'user' => null
    ]);
}

$conn->close();
?>
