<?php

	require __DIR__ . '/../../req/auth/account.req.php';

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
														Déconnexion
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
								<li>
									<h3>Menu</h3>
								</li>
								<li class="slide">
									<a class="side-menu__item has-link" data-bs-toggle="slide" href="account.php?id=<?=$userId?>">
										<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" enable-background="new 0 0 24 24" viewBox="0 0 24 24"><path d="M19.9794922,7.9521484l-6-5.2666016c-1.1339111-0.9902344-2.8250732-0.9902344-3.9589844,0l-6,5.2666016C3.3717041,8.5219116,2.9998169,9.3435669,3,10.2069702V19c0.0018311,1.6561279,1.3438721,2.9981689,3,3h2.5h7c0.0001831,0,0.0003662,0,0.0006104,0H18c1.6561279-0.0018311,2.9981689-1.3438721,3-3v-8.7930298C21.0001831,9.3435669,20.6282959,8.5219116,19.9794922,7.9521484z M15,21H9v-6c0.0014038-1.1040039,0.8959961-1.9985962,2-2h2c1.1040039,0.0014038,1.9985962,0.8959961,2,2V21z M20,19c-0.0014038,1.1040039-0.8959961,1.9985962-2,2h-2v-6c-0.0018311-1.6561279-1.3438721-2.9981689-3-3h-2c-1.6561279,0.0018311-2.9981689,1.3438721-3,3v6H6c-1.1040039-0.0014038-1.9985962-0.8959961-2-2v-8.7930298C3.9997559,9.6313477,4.2478027,9.0836182,4.6806641,8.7041016l6-5.2666016C11.0455933,3.1174927,11.5146484,2.9414673,12,2.9423828c0.4853516-0.0009155,0.9544067,0.1751099,1.3193359,0.4951172l6,5.2665405C19.7521973,9.0835571,20.0002441,9.6313477,20,10.2069702V19z"/></svg>
										<span class="side-menu__label">Acceuil</span>
									</a>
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
														<p id="status" class="text-dark-light"> 

														</p>

														<div class="modal-body" id="nextForm"></div>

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
																	<td><strong>Niveau :</strong> <span id="currentLevel"></td>
																</tr>
																<tr>
																	<td><strong>temps cumulé :</strong> <span id="cumulTime"></span></td>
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
				fetch('get-remaining-time.php') // Endpoint pour récupérer le temps restant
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

			// Fonction pour synchroniser le temps restant avec le serveur
			function synchronizeWithServer(remainingTime) {
					fetch('update-remaining-time.php', {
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

			// Formulaire de soumission pour le prochain niveau
			document.addEventListener('DOMContentLoaded', function () {
					<?php for ($level = $currentLevel + 1; $level <= 4; $level++) { ?>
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
										// Appeler cumulTime pour mettre à jour l'affichage le temps cumulé
										cumulTime();
										// Appeler currentLevel pour mettre à jour l'affichage du niveau
										currentLevel();
										// Appeler nextForm pour mettre à jour le formulaire du prochain level
										nextForm();
										// Appeler currentStatus pour mettre à jour le status de l'utilsateur
										currentStatus();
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

			function submitForm(level) {
					const form = document.getElementById(`uploadForm${level}`);
					const formData = new FormData(form);

					fetch('upload.php', {
							method: 'POST',
							body: formData
					})
					.then(response => response.json())
					.then(data => {
							if (data.success) {
									// Appeler fetchRemainingTime avant d'afficher la notification
									fetchRemainingTime();
									// Appeler cumulTime pour mettre à jour l'affichage le temps cumulé
									cumulTime();
									// Appeler currentLevel pour mettre à jour l'affichage du niveau
									currentLevel();
									// Appeler nextForm pour mettre à jour le formulaire du prochain level
									nextForm();
									// Appeler currentStatus pour mettre à jour le status de l'utilsateur
									currentStatus();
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
									text: 'Une erreur s\'est produite lors de la soumission.'
							});
					});
			}
			// JavaScript pour afficher le temps restant en temps réel
			let remainingTime = <?= $remaining_time; ?>; // Temps restant en secondes
			let level = <?= $level; ?>; // Niveau actuel

			function updateTimer() {
					if (remainingTime > 0) {
							const minutes = Math.floor(remainingTime / 60);
							const seconds = remainingTime % 60;
							document.getElementById('timer').innerText = `${minutes} min ${seconds} sec`;
							remainingTime--;

							if (level < 1) {

								// Vérifier si 5 minutes restent
								if (remainingTime === 300) {
									Swal.fire({
											icon: 'info',
											title: 'Niveau',
											text: 'Il vous reste 5 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.'
									});

								}
								// vérifier si 2 minutes restent
								else if (remainigTime === 120) {
									Swal.fire({
											icon: 'info',
											title: 'Niveau',
											text: 'Il vous reste 2 minutes ! Téléchargez l’application TV5MONDE Afrique pour profiter de 30 minutes supplémentaires.'
									});
								}
								
							}

							// Synchroniser avec le serveur toutes les 10 secondes
							if (remainingTime % 10 === 0) {
									synchronizeWithServer(remainingTime);
							}
					} else {
							document.getElementById('timer').innerText = "Temps écoulé";
							clearInterval(timerInterval);

							// Déconnecter l'utilisateur lorsque le temps atteint 0
							fetch('timeout.php', {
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

			// Fonction pour récupérer et afficher le temps cumulé
			function cumulTime() {
					fetch('cumulTime.php')
							.then(response => response.json())
							.then(data => {
									if (data.status === 'success') {
											// Mettre à jour le contenu de <span id="cumulTime"></span>
											document.getElementById('cumulTime').textContent = data.total_time;
									} else {
											console.error('Erreur :', data.message);
									}
							})
							.catch(error => {
									console.error('Erreur lors de la requête :', error);
							});
			}

			// Appeler la fonction pour mettre à jour le temps cumulé
			cumulTime();

			// Fonction pour récupérer et afficher le niveau actuel
			function currentLevel() {
				fetch('currentLevel.php') // Remplacez par le chemin correct
				.then(response => response.json())
				.then(data => {
						if (data.status === 'success') {
								// Mettre à jour le contenu de <span id="currentLevel"></span>
								document.getElementById('currentLevel').textContent = data.currentLevel;
						} else {
								console.error('Erreur :', data.message);
						}
				})
				.catch(error => {
						console.error('Erreur lors de la requête :', error);
				});
			}

			// Appeler la fonction pour mettre à jour le niveau actuel et afficher le pop-up
			currentLevel();

			// Fonction pour récupérer et afficher les étapes du niveau suivant
			function nextForm() {
					fetch('nextForm.php') // Remplacez par le chemin correct
							.then(response => response.json())
							.then(data => {
									if (data.status === 'success') {
											// Mettre à jour le contenu de la div
											const levelStepsDiv = document.getElementById('nextForm');
											if (data.nextLevel <= 4) {
													// Afficher les étapes du niveau suivant
													levelStepsDiv.innerHTML = `
															<p>Pour accéder au niveau ${data.nextLevel}, vous devez accomplir les étapes suivantes :</p>
															<ul>
																	${data.steps.map(step => `<li>${step}</li>`).join('')}
															</ul>
															<form id="uploadForm${data.nextLevel}" enctype="multipart/form-data">
																	<input type="hidden" name="level" value="${data.nextLevel}">
																	<div class="mb-3">
																			<label for="imageUpload${data.nextLevel}" class="form-label">Téléverser une preuve</label>
																			<input type="file" class="form-control" id="imageUpload${data.nextLevel}" name="image" required>
																	</div>
																	<button type="button" class="btn btn-primary" onclick="submitForm(${data.nextLevel})">Soumettre</button>
															</form>
													`;
											} else {
													// Afficher un message si l'utilisateur a atteint le dernier niveau
													levelStepsDiv.innerHTML = '<p>Vous avez atteint le dernier niveau.</p>';
											}

									} else {
											console.error('Erreur :', data.message);
									}
							})
							.catch(error => {
									console.error('Erreur lors de la requête :', error);
							});
			}

			// Appeler la fonction pour mettre à jour les étapes du niveau suivant et afficher le pop-up
			nextForm();

			// Fonction pour récupérer et afficher les messages de statut
			function currentStatus() {
					fetch('currentStatus.php') // Remplacez par le chemin correct
					.then(response => response.json())
					.then(data => {
							if (data.status === 'success') {
									// Mettre à jour le contenu de <p id="status"></p>
									const statusElement = document.getElementById('status');
									if (data.messages.length > 0) {
											// Afficher les messages de statut
											statusElement.innerHTML = `
													<div class="success">
															${data.messages.map(message => `<p>${message}</p>`).join('')}
													</div>
											`;
									} else {
											// Aucun message à afficher
											statusElement.innerHTML = '<p>Aucun message de statut.</p>';
									}
							} else {
									console.error('Erreur :', data.message);
							}
					})
					.catch(error => {
							console.error('Erreur lors de la requête :', error);
					});
			}

			// Appeler la fonction pour mettre à jour les messages de statut
			currentStatus();

			// Fonction pour donner un bonus de 40min chaque 1h
			function fetchBonus() {
				fetch('bonus.php') // Remplacez par le chemin correct vers bonus.php
				.then(response => {
						if (!response.ok) {
								throw new Error('Erreur réseau');
						}
						return response.json(); // Convertir la réponse en JSON
				})
				.then(data => {
						if (data.success) {
								// Appeler cumulTime pour mettre à jour l'affichage du temps cumulé
								cumulTime();
								// Afficher un pop-up de succès avec SweetAlert
								Swal.fire({
										icon: 'success', // Icône de succès
										title: 'Succès !',
										text: data.message, // Message renvoyé par bonus.php
										confirmButtonText: 'OK'
								});
						} else {
								// Afficher un pop-up d'erreur avec SweetAlert
								Swal.fire({
										icon: 'error', // Icône d'erreur
										title: 'Erreur',
										text: data.message, // Message renvoyé par bonus.php
										confirmButtonText: 'OK'
								});
						}
				})
				.catch(error => {
						// Afficher un pop-up d'erreur en cas de problème réseau
						Swal.fire({
								icon: 'error', // Icône d'erreur
								title: 'Erreur réseau',
								text: 'Une erreur s\'est produite lors de la requête. Veuillez réessayer.',
								confirmButtonText: 'OK'
						});
				});
			}

			// Appeler fetchBonus toutes les 1h00m01s secondes
			setInterval(fetchBonus, 3601000); // 10000 ms = 10 secondes

		</script>

	</body>
</html>
 
  