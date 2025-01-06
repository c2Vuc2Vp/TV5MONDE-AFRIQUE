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
$stmt = $db->prepare("SELECT SUM(reward_value) AS total_time FROM rewards WHERE user_id = ? AND reward_type = 'FreeMinutes'");
$stmt->execute([$userId]);
$result = $stmt->fetch();

$total_time = $result['total_time'] ?? 0; // Temps cumulé en minutes

// Convertir le temps cumulé en secondes
$total_time_seconds = $total_time * 60;

// Démarrer une nouvelle session si aucune session active n'existe
$stmt = $db->prepare("SELECT * FROM user_sessions WHERE user_id = ? AND remaining_time > 0");
$stmt->execute([$userId]);
$session = $stmt->fetch();

if (!$session) {
    // Insérer une nouvelle session avec le temps cumulé
    $stmt = $db->prepare("INSERT INTO user_sessions (user_id, end_time, remaining_time) VALUES (?, NOW() + INTERVAL ? SECOND, ?)");
    $stmt->execute([$userId, $total_time_seconds, $total_time_seconds]);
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

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard portail captif">
		<meta name="author" content="c2Vuc2Vp to THE%">
		<meta name="keywords" content="dashboad, portail captif, TV5">

		<!-- FAVICON -->
		<link rel="shortcut icon" type="image/x-icon" href="assets/images/brand/favico.ico" />

    <title>Dashboard Portail-Captif</title>

    <!-- BOOTSTRAP CSS -->
		<link id="style" href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

    <!-- STYLE CSS -->
    <link href="assets/css/style.css" rel="stylesheet"/>
    <link href="assets/css/skin-modes.css" rel="stylesheet" />

    <!--- FONT-ICONS CSS -->
    <link href="assets/css/icons.css" rel="stylesheet"/>
    <script>
        // JavaScript pour afficher le temps restant en temps réel
        let remainingTime = <?php echo $remaining_time; ?>; // Temps restant en secondes

        function updateTimer() {
            if (remainingTime > 0) {
                const minutes = Math.floor(remainingTime / 60);
                const seconds = remainingTime % 60;
                document.getElementById('timer').innerText = `${minutes} min ${seconds} sec`;
                remainingTime--;

                // Vérifier si 5 minutes restent
                if (remainingTime === 300) {
									Swal.fire({
													icon: 'info',
													title: 'Niveau',
													text: 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.'
											});
                }

                // Synchroniser avec le serveur toutes les 10 secondes
                if (remainingTime % 10 === 0) {
                    synchronizeWithServer(remainingTime);
                }
            } else {
                document.getElementById('timer').innerText = "Temps écoulé";
                clearInterval(timerInterval);

                // Déconnecter l'utilisateur lorsque le temps atteint 0
                fetch('/TV5/app/views/auth/logout.php', {
                    method: 'POST',
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        window.location.href = '/TV5/index.php'; // Rediriger vers la page d'accueil
                    }
                })
                .catch(error => {
                    console.error('Erreur lors de la déconnexion :', error);
                });
            }
        }

        // Fonction pour synchroniser le temps restant avec le serveur
        function synchronizeWithServer(remainingTime) {
            fetch('/TV5/app/views/auth/update-remaining-time.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ remaining_time: remainingTime }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    console.log('Temps restant synchronisé avec le serveur.');
                } else {
                    console.error('Erreur lors de la synchronisation :', data.message);
                }
            })
            .catch(error => {
                console.error('Erreur lors de la synchronisation :', error);
            });
        }

        // Démarrer le décompte
        const timerInterval = setInterval(updateTimer, 1000); // Mettre à jour toutes les secondes
    </script>
</head>
<body class="ltr app sidebar-mini light-mode">

  <!-- GLOBAL-LOADER -->
  <div id="global-loader">
    <img src="assets/images/loader.svg" class="loader-img" alt="Loader">
  </div>
  <!-- /GLOBAL-LOADER -->

  <!-- PAGE -->
  <div class="page">
			<div class="page-main">

				<!-- app-Header -->
				<div class="app-header header sticky">
					<div class="container-fluid main-container">
						<div class="d-flex">
							<a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-bs-toggle="sidebar" href="#"></a>
							<!-- sidebar-toggle-->
							<a class="logo-horizontal " href="account.php?id=<?=$userId?>">
								<img src="../../../assets/img/TV5.png" class="header-brand-img desktop-logo" alt="logo">
								<img src="../../../assets/img/TV5.png" class="header-brand-img light-logo1"
									alt="logo">
							</a>
							<!-- LOGO -->
							<div class="main-header-center ms-3 d-none d-xl-block">
								<span id="timer"></span>
							</div>
							<div class="d-flex order-lg-2 ms-auto header-right-icons">
								<div class="dropdown d-xl-none d-md-block d-none">
									<span id="timer"></span>
									<div class="dropdown-menu header-search dropdown-menu-start">
										<div class="input-group w-100 p-2">
											<span id="timer"></span>
										</div>
									</div>
								</div>
								<!-- SEARCH -->
								<button class="navbar-toggler navresponsive-toggler d-md-none ms-auto" type="button"
									data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent-4"
									aria-controls="navbarSupportedContent-4" aria-expanded="false"
									aria-label="Toggle navigation">
									<span class="navbar-toggler-icon fe fe-more-vertical"></span>
								</button>
								<div class="navbar navbar-collapse responsive-navbar p-0">
									<div class="collapse navbar-collapse" id="navbarSupportedContent-4">
										<div class="d-flex order-lg-2">
											<div class="dropdown d-md-none d-flex">
												<span id="timer"></span>
											</div>
											
											<div class="dropdown d-md-flex profile-1">
												<a href="#" data-bs-toggle="dropdown" class="nav-link pe-2 leading-none d-flex animate">
													<span>
														<img src="assets/images/faces/6.jpg" alt="profile-user"
															class="avatar  profile-user brround cover-image">
													</span>
													<div class="text-center p-1 d-flex d-lg-none-max">
														<h6 class="mb-0" id="profile-heading"><?=$userNom?><i class="user-angle ms-1 fa fa-angle-down "></i></h6>
													</div>
												</a>
												<div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
													<a class="dropdown-item" href="logout.php">
														<svg xmlns="http://www.w3.org/2000/svg" class="w-inner-icn" enable-background="new 0 0 24 24" viewBox="0 0 24 24"><path d="M10.6523438,16.140625c-0.09375,0.09375-0.1464233,0.2208862-0.1464233,0.3534546c0,0.276123,0.2238159,0.5,0.499939,0.500061c0.1326294,0.0001221,0.2598267-0.0525513,0.3534546-0.1464844l4.4941406-4.4941406c0.000061-0.000061,0.0001221-0.000061,0.0001831-0.0001221c0.1951294-0.1952515,0.1950684-0.5117188-0.0001831-0.7068481L11.359314,7.1524048c-0.1937256-0.1871338-0.5009155-0.1871338-0.6947021,0c-0.1986084,0.1918335-0.2041016,0.5083618-0.0122681,0.7069702L14.2930298,11.5H2.5C2.223877,11.5,2,11.723877,2,12s0.223877,0.5,0.5,0.5h11.7930298L10.6523438,16.140625z M16.4199829,3.0454102C11.4741821,0.5905762,5.4748535,2.6099243,3.0200195,7.5556641C2.8970337,7.8029175,2.9978027,8.1030884,3.2450562,8.2260742C3.4923706,8.3490601,3.7925415,8.248291,3.9155273,8.0010376c0.8737793-1.7612305,2.300354-3.1878052,4.0615845-4.0615845C12.428833,1.730835,17.828064,3.5492554,20.0366821,8.0010376c2.2085571,4.4517212,0.3901367,9.8509521-4.0615845,12.0595703c-4.4517212,2.2085571-9.8510132,0.3901367-12.0595703-4.0615845c-0.1229858-0.2473145-0.4231567-0.3480835-0.6704102-0.2250977c-0.2473145,0.1229858-0.3480835,0.4230957-0.2250977,0.6704102c1.6773682,3.4109497,5.1530762,5.5667114,8.9541016,5.5537109c3.7976685,0.0003662,7.2676392-2.1509399,8.9560547-5.5526733C23.3850098,11.4996338,21.3657227,5.5002441,16.4199829,3.0454102z"/></svg>
														Log out
													</a>
												</div>
											</div>
											<!-- Profile -->
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /app-Header -->

				<!--APP-SIDEBAR-->
				<div class="sticky">
					<div class="app-sidebar__overlay" data-bs-toggle="sidebar"></div>
					<div class="app-sidebar">
						<div class="side-header">
							<a class="header-brand1" href="index.html">
								<img src="../../../assets/img/TV5.png" class="header-brand-img desktop-logo" alt="logo">
								<img src="../../../assets/img/TV5.png" class="header-brand-img toggle-logo" alt="logo">
								<img src="../../../assets/img/TV5.png" class="header-brand-img light-logo" alt="logo">
								<img src="../../../assets/img/TV5.png" class="header-brand-img light-logo1" alt="logo">
							</a><!-- LOGO -->
						</div>
						<div class="main-sidemenu">
							<div class="slide-left disabled" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg"
									fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
									<path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z" />
								</svg>
							</div>
							<ul class="side-menu">
								<li>
									<h3>Menu</h3>
								</li>
								<li class="slide">
									<a class="side-menu__item has-link" data-bs-toggle="slide" href="account.php?id=<?=$userId?>">
										<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" enable-background="new 0 0 24 24" viewBox="0 0 24 24"><path d="M19.9794922,7.9521484l-6-5.2666016c-1.1339111-0.9902344-2.8250732-0.9902344-3.9589844,0l-6,5.2666016C3.3717041,8.5219116,2.9998169,9.3435669,3,10.2069702V19c0.0018311,1.6561279,1.3438721,2.9981689,3,3h2.5h7c0.0001831,0,0.0003662,0,0.0006104,0H18c1.6561279-0.0018311,2.9981689-1.3438721,3-3v-8.7930298C21.0001831,9.3435669,20.6282959,8.5219116,19.9794922,7.9521484z M15,21H9v-6c0.0014038-1.1040039,0.8959961-1.9985962,2-2h2c1.1040039,0.0014038,1.9985962,0.8959961,2,2V21z M20,19c-0.0014038,1.1040039-0.8959961,1.9985962-2,2h-2v-6c-0.0018311-1.6561279-1.3438721-2.9981689-3-3h-2c-1.6561279,0.0018311-2.9981689,1.3438721-3,3v6H6c-1.1040039-0.0014038-1.9985962-0.8959961-2-2v-8.7930298C3.9997559,9.6313477,4.2478027,9.0836182,4.6806641,8.7041016l6-5.2666016C11.0455933,3.1174927,11.5146484,2.9414673,12,2.9423828c0.4853516-0.0009155,0.9544067,0.1751099,1.3193359,0.4951172l6,5.2665405C19.7521973,9.0835571,20.0002441,9.6313477,20,10.2069702V19z"/></svg>
										<span class="side-menu__label">Acceuil</span>
									</a>
								</li>
								<li>
									<h3>Niveaux</h3>
								</li>
								<li class="slide">
									<a class="side-menu__item" data-bs-toggle="slide" href="#">
										<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" enable-background="new 0 0 24 24" viewBox="0 0 24 24"><path d="M21.5,21h-19C2.223877,21,2,21.223877,2,21.5S2.223877,22,2.5,22h19c0.276123,0,0.5-0.223877,0.5-0.5S21.776123,21,21.5,21z M4.5,18.0888672h5c0.1326294,0,0.2597656-0.0527344,0.3534546-0.1465454l10-10c0.000061,0,0.0001221-0.000061,0.0001831-0.0001221c0.1951294-0.1952515,0.1950684-0.5117188-0.0001831-0.7068481l-5-5c0-0.000061-0.000061-0.0001221-0.0001221-0.0001221c-0.1951904-0.1951904-0.5117188-0.1951294-0.7068481,0.0001221l-10,10C4.0526733,12.3291016,4,12.4562378,4,12.5888672v5c0,0.0001831,0,0.0003662,0,0.0005493C4.0001831,17.8654175,4.223999,18.0890503,4.5,18.0888672z M14.5,3.2958984l4.2930298,4.2929688l-2.121582,2.121582l-4.2926025-4.293396L14.5,3.2958984z M5,12.7958984l6.671814-6.671814l4.2926025,4.293396l-6.6713867,6.6713867H5V12.7958984z"/></svg>
										<span class="side-menu__label">Niveaux</span><i class="angle fa fa-angle-right"></i>
									</a>
									<ul class="slide-menu">
										<li class="side-menu-label1"><a href="javascript:void(0)">Niveaux</a></li>

										<?php
											// Niveau actuel de l'utilisateur (exemple : 0)
											$userLevel = $currentLevel;

											// Étapes spécifiques pour chaque niveau
											$levelSteps = [
													1 => [
															"Étape 1 : Télécharger et installer l'application <a href='https://play.google.com/store/apps/details?id=com.tv5.afrique&pcampaignid=web_share'>TV5MONDE Afrique</a>.",
															"Étape 2 : Soumettez une capture d'écran en guise de preuve.",
													],
													2 => [
															"Étape 1 : Suiver la chaine whatsapp TV5MONDE Afrique.",
															"Étape 2 : Soumettez une capture d'écran en guise de preuve.",
													],
													3 => [
															"Étape 1 : Consommer le contenus de la chaine whatsapp TV5MONDE Afrique",
															"Étape 2 : Soumettez une capture d'écran en guise de preuve.",
													],
													4 => [
															"Étape 1 : Liker, commenter, partager le contenus de la chaine whatsapp TV5MONDE Afrique",
															"Étape 2 : Soumettez une capture d'écran en guise de preuve.",
													],
											];

											if ($userLevel < 4) {
												// Calculer le niveau suivant
												$nextLevel = $userLevel + 1;
										
												// Afficher uniquement le niveau suivant
												echo '
												<li>
														<a data-bs-toggle="modal" href="#levelModal' . $nextLevel . '">
																Niveau ' . $nextLevel . '
														</a>
												</li>';
											} else {
													// Si l'utilisateur a déjà atteint le niveau maximum
													echo '<li>Indisponible.</li>';
											}
										?>
										
									</ul>
								</li>
							</ul>
							<div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
									width="24" height="24" viewBox="0 0 24 24">
									<path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z" />
								</svg>
							</div>
						</div>
					</div>
				</div>
				<!--/APP-SIDEBAR-->

                <!--app-content open-->
				<div class="app-content main-content mt-0">
					<div class="side-app">
						<!-- CONTAINER -->
						<div class="main-container container-fluid">

							<!-- PAGE-HEADER -->
							<div class="page-header">
								<div>
									<h1 class="page-title">Profile</h1>
								</div>
								<div class="ms-auto pageheader-btn">
									<ol class="breadcrumb">
										<li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
										<li class="breadcrumb-item active" aria-current="page">Profile</li>
									</ol>
								</div>
							</div>
							<!-- PAGE-HEADER END -->

							<!-- ROW-1 OPEN -->
							<div class="row" id="user-profile">
								<div class="col-lg-12">
									<div class="card">
										<div class="card-body">
											<div class="row align-items-center">
												<div class="col-lg-12 col-md-12 col-xl-6">
													<div class="d-flex flex-wrap align-items-center">
														<div class="profile-img-main rounded">
															<img src="assets/images/faces/6.jpg" alt="img" class="m-0 p-1 rounded hrem-6">
														</div>
														<div class="ms-4">
															<h4><?=$userNom?></h4>
															<p class="text-muted mb-2">Membre depuis: <?=$userRegistrationDate?></p>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="border-top">
											<div class="wideget-user-tab">
												<div class="tab-menu-heading">
													<div class="tabs-menu1">
														<ul class="nav">
															<li><a href="#profileMain" class="active show" data-bs-toggle="tab">Profile</a></li>
															<!-- <li><a href="#accountSettings" data-bs-toggle="tab">Paramètres</a></li> -->
														</ul>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="tab-content">
										<div class="tab-pane active show" id="profileMain">
											<div class="card">
												<div class="card-body p-0">
													<div class="p-5">
														<h3 class="card-title">STATUS</h3>
														<p class="text-dark-light"> 

														<!-- Afficher les messages de statu -->
														<?php if (!empty($messages)) : ?>
																<div class="success">
																		<?php foreach ($messages as $message) : ?>
																				<p><?php echo $message; ?></p>
																		<?php endforeach; ?>
																</div>
														<?php endif; ?></p>

													</div>
													<div class="border-top"></div>
													<div class="table-responsive p-5">
														<h3 class="card-title">Info Personnelles</h3>
														<table class="table row table-borderless">
															<tbody class="col-lg-12 col-xl-6 p-0">
																<tr>
																	<td><strong>Nom :</strong> <?=$userNom?></td>
																</tr>
																<tr>
																	<td><strong>Lieux :</strong> <?=$userGeo?></td>
																</tr>
																<tr>
																	<td><strong>Dernière connexion :</strong> <?=$userLastLogin?></td>
																</tr>
															</tbody>
															<tbody class="col-lg-12 col-xl-6 p-0 border-top-0">
																<tr>
																	<td><strong>Niveau :</strong> <?=$currentLevel?></td>
																</tr>
																<tr>
																	<td><strong>temps cumulé :</strong> <?=$userNom?></td>
																</tr>
																<tr>
																	<td><strong>Whatsapp :</strong> <?=$userWhat?> </td>
																</tr>
															</tbody>
														</table>
													</div>
												</div>
											</div>
										</div>
										<!-- <div class="tab-pane" id="accountSettings">
											<div class="card">
												<div class="card-body">
													<form class="form-horizontal" data-select2-id="11">
														<div class="mb-4 main-content-label">Account</div>
														<div class="form-group ">
															<div class="row row-sm">
																<div class="col-md-3">
																	<label for="userName" class="form-label">User Name</label>
																</div>
																<div class="col-md-9">
																	<input type="text" class="form-control" id="userName" placeholder="User Name" value="Elena Gilbert">
																</div>
															</div>
														</div>
														<div class="form-group ">
															<div class="row row-sm">
																<div class="col-md-3">
																	<label for="eMail" class="form-label">Email</label>
																</div>
																<div class="col-md-9">
																	<input type="text" class="form-control" id="eMail" placeholder="Email" value="info@elenagilbert.in">
																</div>
															</div>
														</div>
														<div class="form-group " data-select2-id="108">
															<div class="row" data-select2-id="107">
																<div class="col-md-3">
																	<label for="language" class="form-label">Language</label>
																</div>
																<div class="col-md-9" data-select2-id="106">
																	<select class="form-control select2" id="language" tabindex="-1" aria-hidden="true">
																		<option >Us English</option>
																		<option >Arabic</option>
																		<option >Korean</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="form-group " data-select2-id="10">
															<div class="row" data-select2-id="9">
																<div class="col-md-3">
																	<label for="timeZone" class="form-label">Timezone</label>
																</div>
																<div class="col-md-9" data-select2-id="8">
																	<select class="form-control select2" id="timeZone" data-select2-id="4" tabindex="-1" aria-hidden="true">
																		<option value="Pacific/Midway" data-select2-id="6">(GMT-11:00) Midway Island, Samoa</option>
																		<option value="America/Adak" data-select2-id="16">(GMT-10:00) Hawaii-Aleutian</option>
																		<option value="Etc/GMT+10" data-select2-id="17">(GMT-10:00) Hawaii</option>
																		<option value="Pacific/Marquesas" data-select2-id="18">(GMT-09:30) Marquesas Islands</option>
																		<option value="Pacific/Gambier" data-select2-id="19">(GMT-09:00) Gambier Islands</option>
																		<option value="America/Anchorage" data-select2-id="20">(GMT-09:00) Alaska</option>
																		<option value="America/Ensenada" data-select2-id="21">(GMT-08:00) Tijuana, Baja California</option>
																		<option value="Etc/GMT+8" data-select2-id="22">(GMT-08:00) Pitcairn Islands</option>
																		<option value="America/Los_Angeles" data-select2-id="23">(GMT-08:00) Pacific Time (US &amp; Canada)</option>
																		<option value="America/Denver" data-select2-id="24">(GMT-07:00) Mountain Time (US &amp; Canada)</option>
																		<option value="America/Chihuahua" data-select2-id="25">(GMT-07:00) Chihuahua, La Paz, Mazatlan</option>
																		<option value="America/Dawson_Creek" data-select2-id="26">(GMT-07:00) Arizona</option>
																		<option value="America/Belize" data-select2-id="27">(GMT-06:00) Saskatchewan, Central America</option>
																		<option value="America/Cancun" data-select2-id="28">(GMT-06:00) Guadalajara, Mexico City, Monterrey</option>
																		<option value="Chile/EasterIsland" data-select2-id="29">(GMT-06:00) Easter Island</option>
																		<option value="America/Chicago" data-select2-id="30">(GMT-06:00) Central Time (US &amp; Canada)</option>
																		<option value="America/New_York" data-select2-id="31">(GMT-05:00) Eastern Time (US &amp; Canada)</option>
																		<option value="America/Havana" data-select2-id="32">(GMT-05:00) Cuba</option>
																		<option value="America/Bogota" data-select2-id="33">(GMT-05:00) Bogota, Lima, Quito, Rio Branco</option>
																		<option value="America/Caracas" data-select2-id="34">(GMT-04:30) Caracas</option>
																		<option value="America/Santiago" data-select2-id="35">(GMT-04:00) Santiago</option>
																		<option value="America/La_Paz" data-select2-id="36">(GMT-04:00) La Paz</option>
																		<option value="Atlantic/Stanley" data-select2-id="37">(GMT-04:00) Faukland Islands</option>
																		<option value="America/Campo_Grande" data-select2-id="38">(GMT-04:00) Brazil</option>
																		<option value="America/Goose_Bay" data-select2-id="39">(GMT-04:00) Atlantic Time (Goose Bay)</option>
																		<option value="America/Glace_Bay" data-select2-id="40">(GMT-04:00) Atlantic Time (Canada)</option>
																		<option value="America/St_Johns" data-select2-id="41">(GMT-03:30) Newfoundland</option>
																		<option value="America/Araguaina" data-select2-id="42">(GMT-03:00) UTC-3</option>
																		<option value="America/Montevideo" data-select2-id="43">(GMT-03:00) Montevideo</option>
																		<option value="America/Miquelon" data-select2-id="44">(GMT-03:00) Miquelon, St. Pierre</option>
																		<option value="America/Godthab" data-select2-id="45">(GMT-03:00) Greenland</option>
																		<option value="America/Argentina/Buenos_Aires" data-select2-id="46">(GMT-03:00) Buenos Aires</option>
																		<option value="America/Sao_Paulo" data-select2-id="47">(GMT-03:00) Brasilia</option>
																		<option value="America/Noronha" data-select2-id="48">(GMT-02:00) Mid-Atlantic</option>
																		<option value="Atlantic/Cape_Verde" data-select2-id="49">(GMT-01:00) Cape Verde Is.</option>
																		<option value="Atlantic/Azores" data-select2-id="50">(GMT-01:00) Azores</option>
																		<option value="Europe/Belfast" data-select2-id="51">(GMT) Greenwich Mean Time : Belfast</option>
																		<option value="Europe/Dublin" data-select2-id="52">(GMT) Greenwich Mean Time : Dublin</option>
																		<option value="Europe/Lisbon" data-select2-id="53">(GMT) Greenwich Mean Time : Lisbon</option>
																		<option value="Europe/London" data-select2-id="54">(GMT) Greenwich Mean Time : London</option>
																		<option value="Africa/Abidjan" data-select2-id="55">(GMT) Monrovia, Reykjavik</option>
																		<option value="Europe/Amsterdam" data-select2-id="56">(GMT+01:00) Amsterdam, Berlin, Bern, Rome, Stockholm, Vienna</option>
																		<option value="Europe/Belgrade" data-select2-id="57">(GMT+01:00) Belgrade, Bratislava, Budapest, Ljubljana, Prague</option>
																		<option value="Europe/Brussels" data-select2-id="58">(GMT+01:00) Brussels, Copenhagen, Madrid, Paris</option>
																		<option value="Africa/Algiers" data-select2-id="59">(GMT+01:00) West Central Africa</option>
																		<option value="Africa/Windhoek" data-select2-id="60">(GMT+01:00) Windhoek</option>
																		<option value="Asia/Beirut" data-select2-id="61">(GMT+02:00) Beirut</option>
																		<option value="Africa/Cairo" data-select2-id="62">(GMT+02:00) Cairo</option>
																		<option value="Asia/Gaza" data-select2-id="63">(GMT+02:00) Gaza</option>
																		<option value="Africa/Blantyre" data-select2-id="64">(GMT+02:00) Harare, Pretoria</option>
																		<option value="Asia/Jerusalem" data-select2-id="65">(GMT+02:00) Jerusalem</option>
																		<option value="Europe/Minsk" data-select2-id="66">(GMT+02:00) Minsk</option>
																		<option value="Asia/Damascus" data-select2-id="67">(GMT+02:00) Syria</option>
																		<option value="Europe/Moscow" data-select2-id="68">(GMT+03:00) Moscow, St. Petersburg, Volgograd</option>
																		<option value="Africa/Addis_Ababa" data-select2-id="69">(GMT+03:00) Nairobi</option>
																		<option value="Asia/Tehran" data-select2-id="70">(GMT+03:30) Tehran</option>
																		<option value="Asia/Dubai" data-select2-id="71">(GMT+04:00) Abu Dhabi, Muscat</option>
																		<option value="Asia/Yerevan" data-select2-id="72">(GMT+04:00) Yerevan</option>
																		<option value="Asia/Kabul" data-select2-id="73">(GMT+04:30) Kabul</option>
																		<option value="Asia/Yekaterinburg" data-select2-id="74">(GMT+05:00) Ekaterinburg</option>
																		<option value="Asia/Tashkent" data-select2-id="75">(GMT+05:00) Tashkent</option>
																		<option value="Asia/Kolkata" data-select2-id="76">(GMT+05:30) Chennai, Kolkata, Mumbai, New Delhi</option>
																		<option value="Asia/Katmandu" data-select2-id="77">(GMT+05:45) Kathmandu</option>
																		<option value="Asia/Dhaka" data-select2-id="78">(GMT+06:00) Astana, Dhaka</option>
																		<option value="Asia/Novosibirsk" data-select2-id="79">(GMT+06:00) Novosibirsk</option>
																		<option value="Asia/Rangoon" data-select2-id="80">(GMT+06:30) Yangon (Rangoon)</option>
																		<option value="Asia/Bangkok" data-select2-id="81">(GMT+07:00) Bangkok, Hanoi, Jakarta</option>
																		<option value="Asia/Krasnoyarsk" data-select2-id="82">(GMT+07:00) Krasnoyarsk</option>
																		<option value="Asia/Hong_Kong" data-select2-id="83">(GMT+08:00) Beijing, Chongqing, Hong Kong, Urumqi</option>
																		<option value="Asia/Irkutsk" data-select2-id="84">(GMT+08:00) Irkutsk, Ulaan Bataar</option>
																		<option value="Australia/Perth" data-select2-id="85">(GMT+08:00) Perth</option>
																		<option value="Australia/Eucla" data-select2-id="86">(GMT+08:45) Eucla</option>
																		<option value="Asia/Tokyo" data-select2-id="87">(GMT+09:00) Osaka, Sapporo, Tokyo</option>
																		<option value="Asia/Seoul" data-select2-id="88">(GMT+09:00) Seoul</option>
																		<option value="Asia/Yakutsk" data-select2-id="89">(GMT+09:00) Yakutsk</option>
																		<option value="Australia/Adelaide" data-select2-id="90">(GMT+09:30) Adelaide</option>
																		<option value="Australia/Darwin" data-select2-id="91">(GMT+09:30) Darwin</option>
																		<option value="Australia/Brisbane" data-select2-id="92">(GMT+10:00) Brisbane</option>
																		<option value="Australia/Hobart" data-select2-id="93">(GMT+10:00) Hobart</option>
																		<option value="Asia/Vladivostok" data-select2-id="94">(GMT+10:00) Vladivostok</option>
																		<option value="Australia/Lord_Howe" data-select2-id="95">(GMT+10:30) Lord Howe Island</option>
																		<option value="Etc/GMT-11" data-select2-id="96">(GMT+11:00) Solomon Is., New Caledonia</option>
																		<option value="Asia/Magadan" data-select2-id="97">(GMT+11:00) Magadan</option>
																		<option value="Pacific/Norfolk" data-select2-id="98">(GMT+11:30) Norfolk Island</option>
																		<option value="Asia/Anadyr" data-select2-id="99">(GMT+12:00) Anadyr, Kamchatka</option>
																		<option value="Pacific/Auckland" data-select2-id="100">(GMT+12:00) Auckland, Wellington</option>
																		<option value="Etc/GMT-12" data-select2-id="101">(GMT+12:00) Fiji, Kamchatka, Marshall Is.</option>
																		<option value="Pacific/Chatham" data-select2-id="102">(GMT+12:45) Chatham Islands</option>
																		<option value="Pacific/Tongatapu" data-select2-id="103">(GMT+13:00) Nuku'alofa</option>
																		<option value="Pacific/Kiritimati" data-select2-id="104">(GMT+14:00) Kiritimati</option>
																	</select>
																</div>
															</div>
														</div>
														<div class="form-group ">
															<div class="row row-sm">
																<div class="col-md-3 col">
																	<label class="form-label">Verification</label>
																</div>
																<div class="col-md-9 col d-flex">
																	<div class="custom-checkbox custom-control mx-2">
																		<input type="checkbox" data-checkboxes="mygroup" class="custom-control-input" id="Email">
																		<label for="Email" class="custom-control-label">Email</label>
																	</div>
																	<div class="custom-checkbox custom-control mx-2">
																		<input type="checkbox" data-checkboxes="mygroup" class="custom-control-input" id="Sms">
																		<label for="Sms" class="custom-control-label">Sms</label>
																	</div>
																	<div class="custom-checkbox custom-control mx-2">
																		<input type="checkbox" data-checkboxes="mygroup" class="custom-control-input" id="Phone">
																		<label for="Phone" class="custom-control-label">Phone</label>
																	</div>
																</div>
															</div>
														</div>
														<div class="mb-4 main-content-label">Secuirity Settings</div>
														<div class="form-group ">
															<div class="row row-sm">
																<div class="col-md-3">
																	<label class="form-label">Login Verification</label>
																</div>
																<div class="col-md-9"> <a href="#">Setup Verification</a> </div>
															</div>
														</div>
														<div class="form-group ">
															<div class="row row-sm">
																<div class="col-md-3">
																	<label class="form-label">Password Verification</label>
																</div>
																<div class="col-md-9">
																	<div class="custom-checkbox custom-control mx-2">
																		<input type="checkbox" data-checkboxes="mygroup" class="custom-control-input" id="personal">
																		<label for="personal" class="custom-control-label">Required personal details</label>
																	</div>
																</div>
															</div>
														</div>
														<div>
															<div class="mb-4 main-content-label">Notifications</div>
															<div class="form-group mb-0">
																<div class="row row-sm">
																	<div class="col-md-3">
																		<label class="form-label">Configure Notifications</label>
																	</div>
																	<div class="col-md-9">
																		<label class="d-block">
																			<input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input" checked>
																			<span class="custom-switch-indicator"></span>
																			<span class="text-muted ms-2">Allow all Notifications</span>
																		</label>
																		<label class="d-block">
																			<input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input">
																			<span class="custom-switch-indicator"></span>
																			<span class="text-muted ms-2">Disable all Notifications</span>
																		</label>
																		<label class="d-block">
																			<input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input" checked>
																			<span class="custom-switch-indicator"></span>
																			<span class="text-muted ms-2">Notification Sounds</span>
																		</label>
																	</div>
																</div>
															</div>
														</div>
														<div class="form-group float-end">
															<div class="row row-sm">
																<div class="col-md-12">
																	<a class="btn btn-info my-1" href="#">Change Password</a>
																	<a class="btn btn-outline-danger my-1" href="#">Deactivate Account</a>
																</div>
															</div>
														</div>
													</form>
												</div>
											</div>
										</div> -->
									</div>
								</div><!-- COL-END -->
							</div>
							<!-- ROW-1 CLOSED -->

						</div>
					</div>
				</div>
				<!-- CONTAINER CLOSED -->
				<?php
					for ($level = $userLevel + 1; $level <= 4; $level++) {
						echo '
						<div class="modal fade" id="levelModal' . $level . '" tabindex="-1" aria-labelledby="levelModalLabel' . $level . '" aria-hidden="true">
								<div class="modal-dialog">
										<div class="modal-content">
												<div class="modal-header">
														<h5 class="modal-title" id="levelModalLabel' . $level . '">Niveau ' . $level . '</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
												</div>
												<div class="modal-body">
														<p>Pour accéder au niveau ' . $level . ', vous devez accomplir les étapes suivantes :</p>
														<ul>';
														foreach ($levelSteps[$level] as $step) {
																echo '<li>' . $step . '</li>';
														}
														echo '</ul>
														<form id="uploadForm' . $level . '" enctype="multipart/form-data">
																<input type="hidden" name="level" value="' . $level . '">
																<div class="mb-3">
																		<label for="imageUpload' . $level . '" class="form-label">Téléverser une preuve</label>
																		<input type="file" class="form-control" id="imageUpload' . $level . '" name="image" required>
																</div>
																<input type="hidden" name="level" value="' . $level . '">
																<button type="submit" class="btn btn-primary">Soumettre</button>
														</form>
												</div>
										</div>
								</div>
						</div>';
				}
				?>
			</div>
		</div>

		<!-- BACK-TO-TOP -->
		<a href="#top" id="back-to-top"><i class="fa fa-long-arrow-up"></i></a>

		<!-- JQUERY JS -->
		<script src="assets/js/jquery.min.js"></script>

		<!-- BOOTSTRAP JS -->
		<script src="assets/plugins/bootstrap/js/popper.min.js"></script>
		<script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>

        <!-- SIDE-MENU JS -->
		<script src="assets/plugins/sidemenu/sidemenu.js"></script>

		<!-- Perfect SCROLLBAR JS-->
		<script src="assets/plugins/p-scroll/perfect-scrollbar.js"></script>
		<script src="assets/plugins/p-scroll/pscroll.js"></script>

		<!-- INTERNAL GALLERY JS -->
		<script src="assets/plugins/gallery/picturefill.js"></script>
        <script src="assets/plugins/gallery/lightgallery.js"></script>
        <script src="assets/plugins/gallery/lg-pager.js"></script>
        <script src="assets/plugins/gallery/lg-autoplay.js"></script>
        <script src="assets/plugins/gallery/lg-fullscreen.js"></script>
        <script src="assets/plugins/gallery/lg-zoom.js"></script>
        <script src="assets/plugins/gallery/lg-hash.js"></script>
        <script src="assets/plugins/gallery/lg-share.js"></script>
		<script src="assets/plugins/gallery/lightgallery-1.js"></script>

		<!-- PROFILE JS -->
		<script src="assets/js/profile.js"></script>

		<!-- STICKY JS -->
		<script src="assets/js/sticky.js"></script>

		<!-- COLOR THEME JS -->
		<script src="assets/js/themeColors.js"></script>

		<!-- CUSTOM JS -->
		<script src="assets/js/custom.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<script>
			document.addEventListener('DOMContentLoaded', function () {
					<?php for ($level = $userLevel + 1; $level <= 4; $level++) { ?>
					document.getElementById('uploadForm<?php echo $level; ?>').addEventListener('submit', function (e) {
							e.preventDefault();
							const formData = new FormData(this);

							fetch('upload.php', {
									method: 'POST',
									body: formData
							})
							.then(response => response.json())
							.then(data => {
									if (data.success) {
											Swal.fire({
													icon: 'success',
													title: 'Succès',
													text: 'Votre image a été soumise avec succès !'
											});
									} else {
											Swal.fire({
													icon: 'error',
													title: 'Erreur',
													text: 'Une erreur s\'est produite lors de la soumission de l\'image.'
											});
									}
							})
							.catch(error => {
									Swal.fire({
											icon: 'error',
											title: 'Erreur',
											text: 'Une erreur s\'est produite lors de la soumission de l\'image.'
									});
							});
					});
					<?php } ?>
			});
		</script>

	</body>
</html>
 
  