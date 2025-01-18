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
    echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé.']);
    exit;
}

$userId = $userInfo['user_id'];

// Récupérer le niveau actuel de l'utilisateur
$stmtCurrentLevel = $db->prepare("
    SELECT level_number FROM levels WHERE user_id = :user_id ORDER BY achieved_date DESC LIMIT 1
");
$stmtCurrentLevel->execute([':user_id' => $userId]);
$currentLevel = $stmtCurrentLevel->fetchColumn();

if (!$currentLevel) {
    echo json_encode(['success' => false, 'message' => 'Aucun niveau trouvé pour cet utilisateur.']);
    exit;
}

// Récupérer la session active de l'utilisateur
$stmtSession = $db->prepare("
    SELECT session_id, start_time, remaining_time FROM user_sessions 
    WHERE user_id = :user_id AND end_time IS NULL
    ORDER BY start_time DESC 
    LIMIT 1
");
$stmtSession->execute([':user_id' => $userId]);
$sessionInfo = $stmtSession->fetch();

if (!$sessionInfo) {
    echo json_encode(['success' => false, 'message' => 'Aucune session active trouvée.']);
    exit;
}

$sessionId = $sessionInfo['session_id'];
$startTime = $sessionInfo['start_time'];
$remainingTime = (int)$sessionInfo['remaining_time'];

// Calculer le temps écoulé depuis le début de la session
$currentTime = time(); // Timestamp actuel
$startTimestamp = strtotime($startTime); // Convertir start_time en timestamp
$elapsedTime = $currentTime - $startTimestamp; // Temps écoulé en secondes

// Calculer le nombre d'heures complètes écoulées
$hoursElapsed = floor($elapsedTime / 3600); // 1 heure = 3600 secondes

// Si au moins 1 heure est écoulée
if ($hoursElapsed >= 1) {
    try {
        // Commencer une transaction
        $db->beginTransaction();

        // Calculer la récompense en secondes (40 minutes = 2400 secondes par heure)
        $rewardSeconds = $hoursElapsed * 2400;

        // 1. Mettre à jour le temps restant dans user_sessions
        $newRemainingTime = $remainingTime + $rewardSeconds;
        $stmtUpdateSession = $db->prepare("
            UPDATE user_sessions
            SET remaining_time = :remaining_time, end_time = NOW()
            WHERE session_id = :session_id
        ");
        $stmtUpdateSession->execute([
            ':remaining_time' => $newRemainingTime,
            ':session_id' => $sessionId,
        ]);

        // 2. Mettre à jour reward_history et reward_value dans rewards
        $stmtUpdateRewards = $db->prepare("
            UPDATE rewards
            SET reward_history = reward_history + :reward_value,
                reward_value = reward_value + :reward_value
            WHERE user_id = :user_id AND level = :level
        ");
        $stmtUpdateRewards->execute([
            ':reward_value' => $rewardSeconds / 60, // Convertir en minutes pour reward_value
            ':user_id' => $userId,
            ':level' => $currentLevel,
        ]);

        // 3. Enregistrer la récompense dans la table rewards (si l'enregistrement n'existe pas)
        $stmtInsertRewards = $db->prepare("
            INSERT INTO rewards (user_id, reward_type, reward_value, reward_history, level, reward_date)
            SELECT :user_id, 'Bonus', :reward_value, :reward_value, :level, NOW()
            WHERE NOT EXISTS (
                SELECT 1 FROM rewards WHERE user_id = :user_id AND level = :level
            )
        ");
        $stmtInsertRewards->execute([
            ':user_id' => $userId,
            ':reward_value' => $rewardSeconds / 60, // Convertir en minutes pour reward_value
            ':level' => $currentLevel,
        ]);

        // Valider la transaction
        $db->commit();

        echo json_encode(['success' => true, 'message' => 'Récompense attribuée avec succès : ' . ($rewardSeconds / 60) . ' minutes ajoutées.']);
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour de la base de données : ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Moins d\'une heure écoulée. Aucune récompense attribuée.']);
}
?>