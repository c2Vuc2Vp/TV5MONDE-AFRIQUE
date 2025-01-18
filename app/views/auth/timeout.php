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

// Récupérer le temps restant de la session active
$stmtSession = $db->prepare("
    SELECT session_id, remaining_time FROM user_sessions 
    WHERE user_id = :user_id AND end_time IS NULL
    ORDER BY start_time DESC 
    LIMIT 1
");
$stmtSession->execute([':user_id' => $userId]);
$sessionInfo = $stmtSession->fetch();

if (!$sessionInfo) {
    echo json_encode(['status' => 'error', 'message' => 'Aucune session active trouvée.']);
    exit;
}

$sessionId = $sessionInfo['session_id'];
$remainingTime = (int)$sessionInfo['remaining_time'];

// Vérifier si le temps restant est épuisé
if ($remainingTime <= 0) {
    try {
        // Commencer une transaction
        $db->beginTransaction();

        // 1. Supprimer la session de la table user_sessions
        $stmtDeleteSession = $db->prepare("
            DELETE FROM user_sessions
            WHERE session_id = :session_id
        ");
        $stmtDeleteSession->execute([':session_id' => $sessionId]);

        // 2. Détruire la session PHP
        session_destroy();

        // Valider la transaction
        $db->commit();

        // Renvoyer une réponse JSON
        echo json_encode(['status' => 'success', 'message' => 'Session expirée et supprimée.']);
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        $db->rollBack();
        echo json_encode(['status' => 'error', 'message' => 'Erreur lors de la suppression de la session : ' . $e->getMessage()]);
    }
} else {
    // Renvoyer une réponse JSON indiquant que le temps n'est pas encore écoulé
    echo json_encode(['status' => 'success', 'message' => 'Temps restant : ' . $remainingTime . ' secondes.']);
}
?>