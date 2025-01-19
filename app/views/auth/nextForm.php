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

// Étapes spécifiques pour chaque niveau
$levelSteps = [
    1 => [
        "Étape 1 : Télécharger et installer l'application TV5MONDE Afrique <a href='https://play.google.com/store/apps/details?id=com.tv5.afrique&pcampaignid=web_share' target='_blank'>Android </a> et <a href='https://apps.apple.com/ci/app/tv5monde-afrique/id946054618' target='_blank'>Iphone</a>.",
        "Étape 2 : Soumettez une capture d'écran en guise de preuve.",
    ],
    2 => [
        "Étape 1 : Suivre la chaîne WhatsApp <a href='https://whatsapp.com/channel/0029VaDYFjRLSmbcFRLbLw3Q' target='_blank'>TV5MONDE Afrique.</a>",
        "Étape 2 : Soumettez une capture d'écran en guise de preuve.",
    ],
    3 => [
        "Étape 1 : Consommer le contenu de la chaîne WhatsApp <a href='https://whatsapp.com/channel/0029VaDYFjRLSmbcFRLbLw3Q' target='_blank'>TV5MONDE Afrique.</a>.",
        "Étape 2 : Soumettez une capture d'écran en guise de preuve.",
    ],
    4 => [
        "Étape 1 : Liker, commenter, partager le contenu de la chaîne WhatsApp <a href='https://whatsapp.com/channel/0029VaDYFjRLSmbcFRLbLw3Q' target='_blank'>TV5MONDE Afrique.</a>.",
        "Étape 2 : Soumettez une capture d'écran en guise de preuve.",
    ],
];

// Calculer le niveau suivant
$nextLevel = $currentLevel + 1;

// Vérifier si le niveau suivant existe
if (isset($levelSteps[$nextLevel])) {
    $steps = $levelSteps[$nextLevel]; // Étapes du niveau suivant
} else {
    $steps = []; // Aucune étape si l'utilisateur a atteint le dernier niveau
}

// Renvoyer une réponse JSON avec les étapes du niveau suivant
echo json_encode(['status' => 'success', 'nextLevel' => $nextLevel, 'steps' => $steps]);
?>