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
$userPhone = $_SESSION['auth']; // "0758591558"

// Récupérer l'ID de l'utilisateur à partir du numéro de téléphone
$stmt = $db->prepare("SELECT user_id FROM users WHERE whatsapp_number = ?");
$stmt->execute([$userPhone]);
$user = $stmt->fetch();

if (!$user) {
    echo json_encode(['status' => 'error', 'message' => 'Utilisateur non trouvé']);
    exit();
}

$userId = $user['user_id']; // ID de l'utilisateur

// Vérifier si la requête est de type POST et contient remaining_time
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données JSON envoyées
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['remaining_time'])) {
        $remaining_time = (int)$input['remaining_time'];

        // Mettre à jour le temps restant dans la table user_sessions
        $stmt = $db->prepare("UPDATE user_sessions SET remaining_time = ? WHERE user_id = ? AND remaining_time > 0 ORDER BY session_id DESC LIMIT 1");
        $stmt->execute([$remaining_time, $userId]);

        // Mettre à jour la table rewards pour refléter le temps restant
        $stmt = $db->prepare("UPDATE rewards SET reward_value = ? WHERE user_id = ? AND reward_type = 'FreeMinutes' ORDER BY reward_id DESC LIMIT 1");
        $stmt->execute([$remaining_time / 60, $userId]); // Convertir en minutes

        // Répondre avec un succès
        echo json_encode(['status' => 'success']);
        exit();
    }
}

// En cas de requête invalide
echo json_encode(['status' => 'error', 'message' => 'Requête invalide']);