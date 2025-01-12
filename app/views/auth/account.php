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
							<span id="timer"></span>
							<!-- sidebar-toggle-->
							<a class="logo-horizontal " href="account.php?id=<?=$userId?>">
								<img src="../../../assets/img/TV5.png" class="header-brand-img desktop-logo" alt="logo">
								<img src="../../../assets/img/TV5.png" class="header-brand-img light-logo1"	alt="logo">
							</a>
							<!-- LOGO -->
							<div class="d-flex order-lg-2 ms-auto header-right-icons">
								<!-- SEARCH -->
								<button class="navbar-toggler navresponsive-toggler d-md-none ms-auto" type="button"
									data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent-4"
									aria-controls="navbarSupportedContent-4" aria-expanded="false"
									aria-label="Toggle navigation">
									<span class="navbar-toggler-icon fe fe-more-vertical"></span>
								</button>
								
								<div class="navbar navbar-collapse responsive-navbar p-0">
									<div class="collapse navbar-collapse" id="navbarSupportedContent-4">			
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
							<a class="header-brand1" href="#">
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
							<span id="timer"></span>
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
																	<td><strong>temps cumulé :</strong> <?=$total_time?>Min</td>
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

			function fetchRemainingTime() {
				fetch('/TV5/app/views/auth/get-remaining-time.php') // Endpoint pour récupérer le temps restant
				.then(response => response.json())
				.then(data => {
						if (data.status === 'success') {
								remainingTime = data.remaining_time; // Mettre à jour la variable locale
								updateTimer(); // Mettre à jour l'affichage
						} else {
								console.error('Erreur lors de la récupération du temps restant :', data.message);
						}
				})
				.catch(error => {
						console.error('Erreur lors de la récupération du temps restant :', error);
				});
			}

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
								console.log(data);
									if (data.success) {
										// Appeler fetchRemainingTime avant d'afficher la notification
										fetchRemainingTime();
										Swal.fire({
												icon: 'success',
												title: 'Succès',
												text: 'Votre image a été soumise avec succès !'
										});
									} else {
											Swal.fire({
													icon: 'error',
													title: 'Erreur',
													text: data.message
											});
									}
							})
							.catch(error => {
								console.error('Erreur lors de la soumission :', error);
									Swal.fire({
											icon: 'error',
											title: 'Erreur',
											text: data
									});
							});
					});
					<?php } ?>
			});
		</script>

	</body>
</html>
 
  