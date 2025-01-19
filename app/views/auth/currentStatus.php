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
$userNom = $userInfo['first_name']; // Récupérer le nom de l'utilisateur

// Récupérer le niveau actuel de l'utilisateur
$stmt = $db->prepare("SELECT level_number FROM levels WHERE user_id = ? ORDER BY achieved_date DESC LIMIT 1");
$stmt->execute([$userId]);
$level = $stmt->fetch();

$currentLevel = $level ? $level['level_number'] : 0; // Niveau actuel (0 par défaut)

// Récupérer la récompense associée au niveau actuel
$stmt = $db->prepare("SELECT * FROM rewards WHERE user_id = ? AND reward_type = 'FreeMinutes' ORDER BY reward_id DESC LIMIT 1");
$stmt->execute([$userId]);
$reward = $stmt->fetch();

$rewardValue = $reward ? $reward['reward_value'] : 15; // Récompense par défaut (15 minutes pour le niveau 0)
$rewardHistory = $reward ? $reward['reward_history'] : 15; // Historique des récompenses

// Générer le message de statut en fonction du niveau actuel
if ($currentLevel == 0) {
    $messages = "Salut $userNom, vous avez reçu $rewardHistory minutes pour la création de votre compte, ce qui vous met au niveau 0.";
} elseif ($currentLevel == 1) {
    $messages = "Salut $userNom, vous avez reçu $rewardHistory minutes supplémentaires pour avoir atteint le niveau 1.";
} elseif ($currentLevel == 2) {
    $messages = "Salut $userNom, vous avez reçu $rewardHistory minutes supplémentaires pour avoir atteint le niveau 2.";
} elseif ($currentLevel == 3) {
    $messages = "Salut $userNom, vous avez reçu $rewardHistory minutes supplémentaires pour avoir atteint le niveau 3.";
} elseif ($currentLevel == 4) {
    $messages = "Salut $userNom, vous avez reçu $rewardHistory minutes supplémentaires pour avoir atteint le niveau 4.";
} else {
    $messages = "Salut $userNom, vous êtes au niveau $currentLevel avec $rewardValue minutes de connexion.";
}

// Renvoyer une réponse JSON avec le message de statut
echo json_encode(['status' => 'success', 'messages' => [$messages]]);
?>