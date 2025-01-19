<?php
session_start(); // Démarre la session pour accéder aux données de l'utilisateur connecté

// Connexion à la base de données
require __DIR__ . '/../../inc/database.php';
$db = getDatabaseConnection();

// Récupérer l'ID de l'utilisateur depuis la session
$userWhat = $_SESSION['auth'];

// Récupérer les infos de l'utilisateur
$stmt = $db->prepare("SELECT * FROM users WHERE whatsapp_number = ?");
$stmt->execute([$userWhat]);
$userInfo = $stmt->fetch();

if (!$userInfo) {
    echo json_encode(['status' => 'error', 'message' => 'Utilisateur non trouvé.']);
    exit;
}

$userId = $userInfo['user_id'];

// Récupérer le niveau actuel de l'utilisateur
$stmt = $db->prepare("SELECT level_number FROM levels WHERE user_id = ? ORDER BY achieved_date DESC LIMIT 1");
$stmt->execute([$userId]);
$level = $stmt->fetch();

$currentLevel = $level ? $level['level_number'] : 0; // Niveau actuel (0 par défaut)

// Renvoyer une réponse JSON avec le niveau actuel
echo json_encode(['status' => 'success', 'currentLevel' => $currentLevel]);
?>