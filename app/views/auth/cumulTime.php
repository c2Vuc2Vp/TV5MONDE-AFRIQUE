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

// Récupérer le temps cumulé des récompenses de l'utilisateur
$stmt = $db->prepare("SELECT SUM(reward_history) AS total_time FROM rewards WHERE user_id = ? AND reward_type = 'FreeMinutes'");
$stmt->execute([$userId]);
$result = $stmt->fetch();

$total_time = $result['total_time'] ?? 0; // Temps cumulé en minutes

// Convertir le temps cumulé en format h:m si >= 60 minutes
if ($total_time >= 60) {
    $hours = floor($total_time / 60); // Nombre d'heures
    $minutes = $total_time % 60; // Nombre de minutes restantes
    $formatted_time = sprintf("%02dh:%02dm", $hours, $minutes); // Format hh:mm
} else {
    $formatted_time = sprintf("%02d minutes", $total_time); // Moins d'une heure
}

// Renvoyer une réponse JSON avec le temps cumulé formaté
echo json_encode(['status' => 'success', 'total_time' => $formatted_time]);
?>