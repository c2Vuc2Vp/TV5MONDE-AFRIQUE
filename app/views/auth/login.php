<?php

    session_start(); // Démarrer la session

    require __DIR__ . '/../../inc/database.php';
    // Vérifions que les champs requis ne soient pas vides
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['whatsapp_number']) && !empty($_POST['password'])) {

        $whatsappNumber = $_POST['whatsapp_number'];
        $password = $_POST['password'];
        $errors = []; // Tableau pour les erreurs

        // Protection contre les failles XSS
        $whatsappNumber = htmlspecialchars($whatsappNumber, ENT_QUOTES, 'UTF-8');
        $password = htmlspecialchars($password, ENT_QUOTES, 'UTF-8');

        // Connexion à la base de données
        $db = getDatabaseConnection();
        global $db; // Assurez-vous que $db est disponible
        
        // Recherche de l'utilisateur dans la base de données
        $stmt = $db->prepare("SELECT * FROM users WHERE whatsapp_number = ?");
        $stmt->execute([$whatsappNumber]);
        $user = $stmt->fetch();

        // Vérifier si l'utilisateur existe et si le mot de passe est correct
        if ($user && password_verify($password, $user['password'])) {
            // Authentification réussie
            $userId = $user['user_id'];
            $_SESSION["auth"] = $user['whatsapp_number']; // Stocker le numéro WhatsApp en session

            // Gestion du "Se souvenir de moi"
            if (isset($_POST['remember_me'])) {
                $rememberToken = bin2hex(random_bytes(32)); // Générer un token aléatoire
                $stmt = $db->prepare("UPDATE users SET remember_token = :remember_token WHERE user_id = :user_id");
                $stmt->execute([
                    'remember_token' => $rememberToken,
                    'user_id' => $userId
                ]);

                // Définir un cookie pour le token
                setcookie("remember_token", $rememberToken, time() + 60 * 60 * 24 * 7, '/'); // Cookie valide 7 jours
            }

            // Retourne une URL de redirection
            echo json_encode(['redirect' => "app/views/auth/account.php?id=" . $userId]);
            exit;
        } else {
            $errors[] = "Identifiants incorrects. Vérifiez le numéro WhatsApp ou le mot de passe.";
        }
    } else {
        $errors[] = "Remplissez le numéro WhatsApp et le mot de passe.";
    }

    // Si des erreurs sont présentes, les retourner en JSON
    if (!empty($errors)) {
        echo json_encode(['errors' => $errors]);
        exit;
    }