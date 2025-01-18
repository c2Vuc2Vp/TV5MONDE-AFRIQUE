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
$userNom = $userInfo['first_name'];
$userGeo = $userInfo['geographic_area'];
$userWhat = $userInfo['whatsapp_number'];
$userLastLogin = $userInfo['last_login'];
$userRegistrationDate = $userInfo['registration_date'];

// Minutes de récompense par niveau
$rewardMinutesByLevel = [
    1 => 30, // Niveau 1 : 30 minutes
    2 => 30, // Niveau 2 : 30 minutes
    3 => 15, // Niveau 3 : 15 minutes
    4 => 10, // Niveau 4 : 10 minutes
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer le niveau
    $level = isset($_POST['level']) ? (int)$_POST['level'] : null;

    if ($level === null) {
        echo json_encode(['success' => false, 'message' => 'Niveau non spécifié.']);
        exit;
    }

    // Vérifier si l'utilisateur est déjà au niveau demandé
    $stmtCheckLevel = $db->prepare("
        SELECT level_number FROM levels WHERE user_id = :user_id AND level_number = :level_number
    ");
    $stmtCheckLevel->execute([
        ':user_id' => $userId,
        ':level_number' => $level,
    ]);
    $existingLevel = $stmtCheckLevel->fetch();

    if ($existingLevel) {
        // L'utilisateur est déjà au niveau demandé
        echo json_encode(['success' => false, 'message' => 'Vous avez déjà atteint ce niveau. Actualisez la page SVP!']);
        exit;
    }

    // Vérifier si un fichier a été téléversé
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../assets/users/' . $userWhat . '/';

        // Créer le répertoire s'il n'existe pas
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                echo json_encode(['success' => false, 'message' => 'Impossible de créer le répertoire de l\'utilisateur.']);
                exit;
            }
        }

        $uploadFile = $uploadDir . basename($_FILES['image']['name']);

        // Déplacer le fichier téléversé
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            try {
                // Commencer une transaction
                $db->beginTransaction();

                // 1. Enregistrer la capture d'écran dans la table `screenshots`
                $stmtScreenshots = $db->prepare("
                    INSERT INTO screenshots (user_id, screenshot_path, status)
                    VALUES (:user_id, :screenshot_path, 'Pending')
                ");
                $stmtScreenshots->execute([
                    ':user_id' => $userId,
                    ':screenshot_path' => $uploadFile,
                ]);

                // 2. Mettre à jour la table `levels`
                $stmtLevels = $db->prepare("
                    INSERT INTO levels (user_id, level_number, achieved_date)
                    VALUES (:user_id, :level_number, NOW())
                ");
                $stmtLevels->execute([
                    ':user_id' => $userId,
                    ':level_number' => $level,
                ]);

                // 3. Mettre à jour la table `rewards`
                // Récupérer les minutes de récompense en fonction du niveau
                $rewardMinutes = $rewardMinutesByLevel[$level] ?? 0;
                $rewardSeconds = $rewardMinutes * 60; // Convertir en secondes

                // Mettre à jour `reward_value` et insérer dans `reward_history`
                $stmtRewards = $db->prepare("
                    INSERT INTO rewards (user_id, reward_type, reward_value, reward_history, level)
                    VALUES (:user_id, 'FreeMinutes', :reward_value, :reward_history, :level)
                    ON DUPLICATE KEY UPDATE
                    reward_value = reward_value + :reward_value,
                    reward_history = :reward_history
                ");
                $stmtRewards->execute([
                    ':user_id' => $userId,
                    ':reward_value' => $rewardMinutes,
                    ':reward_history' => $rewardMinutes,
                    ':level' => $level,
                ]);

                // 4. Mettre à jour la table `user_sessions`
                // Récupérer le `remaining_time` actuel
                $stmtSession = $db->prepare("
                    SELECT remaining_time FROM user_sessions WHERE user_id = :user_id
                ");
                $stmtSession->execute([':user_id' => $userId]);
                $sessionInfo = $stmtSession->fetch();

                if ($sessionInfo) {
                    $remainingTime = (int)$sessionInfo['remaining_time'];
                    $newRemainingTime = $remainingTime + $rewardSeconds;

                    // Mettre à jour le `remaining_time`
                    $stmtUpdateSession = $db->prepare("
                        UPDATE user_sessions
                        SET remaining_time = :remaining_time
                        WHERE user_id = :user_id
                    ");
                    $stmtUpdateSession->execute([
                        ':remaining_time' => $newRemainingTime,
                        ':user_id' => $userId,
                    ]);
                } else {
                    // Si aucune session n'existe, en créer une nouvelle
                    $stmtInsertSession = $db->prepare("
                        INSERT INTO user_sessions (user_id, remaining_time)
                        VALUES (:user_id, :remaining_time)
                    ");
                    $stmtInsertSession->execute([
                        ':user_id' => $userId,
                        ':remaining_time' => $rewardSeconds,
                    ]);
                }

                // Valider la transaction
                $db->commit();

                echo json_encode(['success' => true, 'message' => 'Image soumise avec succès pour le niveau ' . $level . '.']);
            } catch (Exception $e) {
                // Annuler la transaction en cas d'erreur
                $db->rollBack();
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour de la base de données : ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors du téléversement du fichier.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucun fichier téléversé ou erreur lors du téléversement.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
}
?>