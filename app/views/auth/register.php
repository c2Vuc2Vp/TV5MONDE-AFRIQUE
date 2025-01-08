<?php
// Démarrer la session
session_start();

// Importer les fichiers nécessaires
require __DIR__ . '/../../inc/database.php'; // Connexion à la base de données

// Initialiser les tableaux pour les erreurs et les messages
$errors = [];
$msgs = [];

// Vérifier que les champs du formulaire ne sont pas vides
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['whatsapp']) && !empty($_POST['password'])) {

    // Extraire les données du formulaire
    $whatsapp = $_POST['whatsapp'];
    $nom = $_POST['nom'];
    $zone = $_POST['zone'];
    $statut = $_POST['statut'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Protection contre les failles XSS
    $whatsapp = htmlspecialchars($whatsapp, ENT_QUOTES, 'UTF-8');
    $nom = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
    $zone = htmlspecialchars($zone, ENT_QUOTES, 'UTF-8');
    $statut = htmlspecialchars($statut, ENT_QUOTES, 'UTF-8');
    $password = htmlspecialchars($password, ENT_QUOTES, 'UTF-8');
    $password_confirm = htmlspecialchars($password_confirm, ENT_QUOTES, 'UTF-8');

    // Validation des champs
    if (empty($whatsapp) || !preg_match("/^[0-9-*]+$/", $whatsapp)) {
        $errors[] = "Votre numéro WhatsApp n'est pas valide (ex: 00-00-00-00-00).";
    }

    if (mb_strlen(preg_replace('/[^0-9]/', '', $whatsapp)) != 10) {
        $errors[] = "Veuillez donner un numéro à 10 chiffres.";
    }

    if (empty($nom) || !preg_match("/^[a-zA-ZéèêëÉÈÊËïîÎÏàâäÀÂÄôöÔÖûùüÛÙÜ\s]+$/", $nom)) {
        $errors[] = "Votre nom n'est pas valide (ex: Albert/KONAN/ÄLÎ).";
    }

    if (empty($zone)) {
        $errors[] = "Veuillez sélectionner une zone géographique.";
    }

    if (empty($statut)) {
        $errors[] = "Veuillez sélectionner votre statut.";
    }

    if (mb_strlen($password) < 8) {
        $errors[] = "Veuillez entrer un mot de passe de plus de 8 caractères.";
    } elseif ($password !== $password_confirm) {
        $errors[] = "Vos mots de passe ne concordent pas.";
    }

    // Vérifier si le numéro WhatsApp est déjà utilisé
    $db = getDatabaseConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE whatsapp_number = ?");
    $stmt->execute([$whatsapp]);
    $user = $stmt->fetch();

    if ($user) {
        $errors[] = "Ce numéro WhatsApp est déjà utilisé.";
    }

    // Si aucune erreur, procéder à l'inscription
    if (empty($errors)) {
        // Hacher le mot de passe
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Insérer les données dans la base de données
        $stmt = $db->prepare("INSERT INTO users SET whatsapp_number = ?, first_name = ?, geographic_area = ?, status = ?, password = ?");
        $stmt->execute([$whatsapp, $nom, $zone, $statut, $passwordHash]);

        // Récupérer l'ID de l'utilisateur inséré
        $user_id = $db->lastInsertId();

        // Attribuer le Niveau 0 à l'utilisateur
        $stmt = $db->prepare("INSERT INTO levels (user_id, level_number) VALUES (?, 0)");
        $stmt->execute([$user_id]);

        // Attribuer la récompense de 15 minutes de connexion gratuite
        $stmt = $db->prepare("INSERT INTO rewards (user_id, reward_type, reward_value, reward_history) VALUES (?, 'FreeMinutes', 15, 15)");
        $stmt->execute([$user_id]);

        // Créer le dossier du membre
        $dossier = __DIR__ . "/../../assets/users/" . $whatsapp . "/";
        if (!file_exists($dossier)) {
            mkdir($dossier, 0775, true); // Créer le dossier avec les permissions appropriées
        }

        // Message de succès
        $msgs[] = "Compte créé avec succès, vous avez 15min de connexion";
    }
} else {
    $errors[] = "Veuillez remplir tous les champs!";
}

// Retourner une réponse JSON
header('Content-Type: application/json');
if (!empty($errors)) {
    echo json_encode(['errors' => $errors]);
} elseif (!empty($msgs)) {
    echo json_encode(['msgs' => $msgs]);
} else {
    echo json_encode(['errors' => ['Une erreur inattendue est survenue.']]);
}