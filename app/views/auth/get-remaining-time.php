<?php
session_start();
require __DIR__ . '/../../inc/database.php';
$db = getDatabaseConnection();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['auth']) || empty($_SESSION['auth'])) {
    echo json_encode(['status' => 'error', 'message' => 'Utilisateur non connecté']);
    exit();
}

// Récupérer le numéro de l'utilisateur depuis la session
$userPhone = $_SESSION['auth']; 

// Récupérer l'ID de l'utilisateur à partir du numéro de téléphone
$stmt = $db->prepare("SELECT user_id FROM users WHERE whatsapp_number = ?");
$stmt->execute([$userPhone]);
$user = $stmt->fetch();

if (!$user) {
    echo json_encode(['status' => 'error', 'message' => 'Utilisateur non trouvé']);
    exit();
}

$userId = $user['user_id']; // Récupérer l'ID de l'utilisateur connecté

// Récupérer le temps restant depuis la base de données
$stmt = $db->prepare("SELECT remaining_time FROM user_sessions WHERE user_id = ?");
$stmt->execute([$userId]);
$sessionInfo = $stmt->fetch();

if ($sessionInfo) {
    echo json_encode(['status' => 'success', 'remaining_time' => (int)$sessionInfo['remaining_time']]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Session non trouvée.']);
}
?>