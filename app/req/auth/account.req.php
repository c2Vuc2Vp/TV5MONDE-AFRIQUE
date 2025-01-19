<?php
	// Démarrer la session
	session_start();

	// Vérifier si l'utilisateur est connecté
	if (!isset($_SESSION['auth']) || empty($_SESSION['auth'])) {
			// Rediriger vers la page d'accueil si l'utilisateur n'est pas connecté
			header('Location: /TV5/index.php');
			exit(); // Arrêter l'exécution du script
	}

	// Récupérer l'ID de l'utilisateur depuis l'URL
	$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

	// Vérifier si l'ID de l'utilisateur est valide
	if ($userId <= 0) {
			// Rediriger vers la page d'accueil si l'ID est invalide
			header('Location: /TV5/index.php');
			exit();
	}

	// Connexion à la base de données
	require __DIR__ . '/../../inc/database.php'; 
	$db = getDatabaseConnection();

	// Obtenir la date et l'heure actuelles en PHP
	$currentDateTime = date('Y-m-d H:i:s');

	// Requête SQL pour mettre à jour last_login
	$stmt = $db->prepare("UPDATE users SET last_login = ? WHERE user_id = ?");
	$stmt->execute([$currentDateTime, $userId]);

	// Récupérer les infos de l'utilisateur
	$stmt = $db->prepare("SELECT * FROM users WHERE user_id = ?");
	$stmt->execute([$userId]);
	$userInfo = $stmt->fetch();
	$userNom = $userInfo['first_name'];
	$userGeo = $userInfo['geographic_area'];
	$userWhat = $userInfo['whatsapp_number'];
	$userLastLogin = $userInfo['last_login'];
	$userRegistrationDate = $userInfo['registration_date'];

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
	$rewardHistory = $reward['reward_history'];

	// Récupérer le temps cumulé des récompenses de l'utilisateur
	$stmt = $db->prepare("SELECT SUM(reward_history) AS total_time FROM rewards WHERE user_id = ? AND reward_type = 'FreeMinutes'");
	$stmt->execute([$userId]);
	$result = $stmt->fetch();

	$total_time = $result['total_time'] ?? 0; // Temps cumulé en minutes

	//Convertir le temps cumulé en secondes
	$total_time_seconds = $total_time * 60;

	// Démarrer une nouvelle session si aucune session active n'existe
	$stmt = $db->prepare("SELECT * FROM user_sessions WHERE user_id = ? AND remaining_time > 0");
	$stmt->execute([$userId]);
	$session = $stmt->fetch();

	if (!$session) {
			// Insérer une nouvelle session avec le temps cumulé
			$stmt = $db->prepare("INSERT INTO user_sessions (user_id, remaining_time) VALUES (?, ?)");
			$stmt->execute([$userId, $total_time_seconds]);
	} else {
			// Utiliser la session existante
			$remaining_time = $session['remaining_time'];
	}

	// Récupérer le temps restant de la session
	$stmt = $db->prepare("SELECT remaining_time FROM user_sessions WHERE user_id = ? AND remaining_time > 0");
	$stmt->execute([$userId]);
	$session = $stmt->fetch();

	$remaining_time = $session['remaining_time'] ?? 0;

	// Vérifier si 5 minutes restent et envoyer une notification
	if ($remaining_time <= 300) { // 300 secondes = 5 minutes
			$stmt = $db->prepare("INSERT INTO notifications (user_id, message) VALUES (?, 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.')");
			$stmt->execute([$userId]);
	}

	// Vérificatioin du niveau actuel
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

	// Convertir $messages en tableau s'il s'agit d'une chaîne
	if (is_string($messages)) {
		$messages = [$messages]; // Convertir en tableau
	}

?>