<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Portail Captif - TV5MONDE Afrique</title>
    <meta name="description"
        content="Connectez-vous au portail captif de TV5MONDE Afrique pour accéder à une expérience Internet enrichie.">
    <meta name="keywords" content="portail captif, TV5MONDE, Wi-Fi gratuit, application mobile, WhatsApp">

    <!-- Favicons -->
    <link href="app/views/auth/assets/images/brand/favico.ico" type="image/png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">
            <a href="#" class="logo d-flex align-items-center me-auto">
                <img src="assets/img/TV5.png" alt="Logo TV5MONDE">
                <h1 class="sitename">TV5MONDE AFRIQUE</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Accueil</a></li>
                    <li><a href="#features">Fonctionnalités</a></li>
                    <li><a href="#benefits">Avantages</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <a href="javascript:void(0)" target="_blank" class="btn-getstarted" data-bs-target="#connexion"
                data-bs-toggle="modal">Commencer</a>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="hero-bg">
                <img src="assets/img/hero-bg-light.webp" alt="Background Hero">
            </div>
            <div class="container text-center">
                <div class="d-flex flex-column justify-content-center align-items-center">
                    <h1 data-aos="fade-up">Bienvenue sur le Portail Captif de <span>TV5MONDE Afrique</span></h1>
                    <p data-aos="fade-up" data-aos-delay="100">Connectez-vous pour accéder à une expérience Internet
                        enrichie.</p>
                    <img src="assets/img/hero-services-img.webp" class="img-fluid hero-img" alt="Illustration"
                        data-aos="zoom-out" data-aos-delay="300">
                </div>
            </div>
        </section><!-- /Hero Section -->

        <!-- Features Section -->
        <section id="features" class="features section">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2>Fonctionnalités</h2>
                    <p>Découvrez ce que notre portail captif vous offre</p>
                </div>
                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="feature-item">
                            <i class="bi bi-wifi"></i>
                            <h3>Connexion Wi-Fi gratuite</h3>
                            <p>Profitez d'une connexion Internet gratuite et sécurisée.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="feature-item">
                            <i class="bi bi-phone"></i>
                            <h3>Application mobile</h3>
                            <p>Téléchargez l'application TV5MONDE Afrique pour plus de fonctionnalités.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="feature-item">
                            <i class="bi bi-chat"></i>
                            <h3>Chaîne WhatsApp</h3>
                            <p>Suivez notre chaîne WhatsApp pour des contenus exclusifs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Features Section -->

        <!-- Benefits Section -->
        <section id="benefits" class="benefits section">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2>Avantages</h2>
                    <p>Pourquoi choisir notre portail captif ?</p>
                </div>
                <div class="row gy-4">
                    <div class="col-lg-6" data-aos="fade-right">
                        <img src="assets/img/benefits.jpg" class="img-fluid" alt="Avantages">
                    </div>
                    <div class="col-lg-6" data-aos="fade-left">
                        <h3>Une expérience utilisateur optimale</h3>
                        <ul>
                            <li><i class="bi bi-check-circle"></i> Accès à des contenus exclusifs.</li>
                            <li><i class="bi bi-check-circle"></i> Notifications en temps réel.</li>
                            <li><i class="bi bi-check-circle"></i> Interface simple et intuitive.</li>
                        </ul>
                        <p>Notre portail captif est conçu pour vous offrir une expérience fluide et enrichissante.</p>
                    </div>
                </div>
            </div>
        </section><!-- /Benefits Section -->

        <!-- MODAL -->

        <!-- FORM MODAL CONNEXION OPEN -->
        <!-- Modal de Connexion -->
        <div class="modal fade" id="connexion" tabindex="-1" aria-labelledby="connexionLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg">
                    <!-- En-tête de la Modal -->
                    <div class="modal-header bg-primary text-white border-0">
                        <h5 class="modal-title text-center w-100 text-white" id="connexionLabel">Connexion</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <!-- Corps de la Modal -->
                    <div class="modal-body bg-light">
                        <!-- Zone d'affichage des erreurs -->
                        <div class="row mb-3 text-danger text-center" id="erreurLogin" style="font-size: 0.9rem;">
                            <!-- Les erreurs seront affichées ici -->
                        </div>

                        <!-- Formulaire de Connexion -->
                        <form id="loginValue" class="needs-validation" novalidate method="post" action=""
                            autocomplete="off">
                            <!-- Champ Numéro de Téléphone -->
                            <div class="mb-3">
                                <label for="phoneMaskLogin" class="form-label fw-semibold">Numéro Whatsapp</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white"><i
                                            class="bi bi-chat"></i></span>
                                    <input type="text" class="form-control" id="phoneMaskLogin"
                                        placeholder=" Numero de téléphone" name=" whatsapp_number" required>
                                </div>
                            </div>

                            <!-- Champ Mot de Passe -->
                            <div class="mb-3">
                                <label for="passwordElement" class="form-label fw-semibold">Mot de Passe</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white"><i
                                            class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="passwordElement"
                                        placeholder="Mot de passe" name="password" required>
                                </div>
                            </div>

                            <!-- Champ Caché pour l'Action -->
                            <input type="hidden" name="login" value="login">
                        </form>
                    </div>

                    <!-- Pied de la Modal -->
                    <div class="modal-footer bg-light border-0">
                        <button type="submit" id="submitLogin" class="btn btn-success w-100 mb-2" form="loginValue">
                            <i class="bi bi-box-arrow-in-right"></i> SE CONNECTER
                        </button>

                        <!-- Texte informatif -->
                        <p class="text-center" style="font-size: 0.9rem; color: #6c757d;">
                            Pas de compte ? <a href="#" data-bs-toggle="modal" data-bs-target="#enregistrement"
                                class="text-primary text-decoration-none">Inscrivez-vous</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- FROM MODAL CLOSED -->

        <!-- FORM MODAL REGISTER OPEN -->
        <div class="modal fade" id="enregistrement" tabindex="-1" aria-labelledby="inscriptionLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title" id="inscriptionLabel">Inscription</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row" id="erreurRegister">
                            <!-- les erreurs seront ici -->
                        </div>
                        <div class="card-body">
                            <form id="registerValue" novalidate="" class="needs-validation">
                                <!-- Champ Nom -->
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="nom" name="nom"
                                        placeholder="Entrez votre nom" required>
                                </div>

                                <!-- Champ Numéro WhatsApp -->
                                <div class="mb-3">
                                    <label for="whatsapp" class="form-label">Numéro WhatsApp</label>
                                    <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                                        placeholder="Ex: 0123456789" required>
                                </div>

                                <!-- Liste déroulante Zone géographique -->
                                <div class="mb-3">
                                    <label for="zone" class="form-label">Zone géographique</label>
                                    <select class="form-select" id="zone" name="zone" required>
                                        <option value="" disabled selected>Sélectionnez une zone</option>
                                        <option value="Arrêt de bus 81/82">Arrêt de bus 81/82</option>
                                        <option value="Centre commercial">Centre commercial</option>
                                        <option value="Quartier résidentiel">Quartier résidentiel</option>
                                        <option value="Zone industrielle">Zone industrielle</option>
                                        <option value="Autre">Autre</option>
                                    </select>
                                </div>

                                <!-- Liste déroulante Statut -->
                                <div class="mb-3">
                                    <label for="statut" class="form-label">Statut</label>
                                    <select class="form-select" id="statut" name="statut" required>
                                        <option value="" disabled selected>Sélectionnez votre statut</option>
                                        <option value="Particulier">Particulier</option>
                                        <option value="Professionnel">Professionnel</option>
                                        <option value="Étudiant">Étudiant</option>
                                        <option value="Autre">Autre</option>
                                    </select>
                                </div>

                                <!-- Champ Mot de passe -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Mot de passe</label>
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Entrez votre mot de passe" required>
                                </div>

                                <!-- Champ Confirmation du mot de passe -->
                                <div class="mb-3">
                                    <label for="password_confirm" class="form-label">Confirmez le mot de passe</label>
                                    <input type="password" class="form-control" id="password_confirm"
                                        name="password_confirm" placeholder="Confirmez votre mot de passe" required>
                                </div>
                                <input type="text" value="register" name="register" style="display: none;">

                            </form>
                        </div>
                    </div>



                    <div class="modal-footer bg-light border-0">
                        <button id="submitRegister" class="btn btn-success w-100 mb-2" type="submit" name="register">
                            <i class="bi bi-person-plus"></i> S'INSCRIRE
                        </button>

                        <!-- Texte informatif centré -->
                        <p class="text-center my-2 w-100" style="font-size: 0.9rem; color: #6c757d;">
                            Déjà un compte ? <a href="#" data-bs-toggle="modal" data-bs-target="#connexion"
                                class="text-primary text-decoration-none">Connectez-vous</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>
        <!-- FROM MODAL CLOSED -->

        <!-- MODAL END -->

    </main>

    <footer id="footer" class="footer position-relative light-background">
        <div class="container">
            <div class="copyright text-center">
                &copy; Copyright <strong><span>TV5MONDE</span></strong>. Tous droits réservés.
            </div>
        </div>
    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- JQUERY JS -->
    <script src="assets/js/jquery.min.js"></script>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- SCRIPT TEXT -->
    <script>
    $(document).ready(function() {

        // function de connexion & enrégistrement

        function CE() {

            $('#submitLogin').click(function(e) {
                e.preventDefault(); //pour éviter le rechargement de la page par défaut

                // Récupérer les données des inputs dans la balise
                var formData = $('#loginValue').serializeArray();

                // Faire une requête Ajax
                $.ajax({
                    type: 'POST',
                    url: 'app/views/auth/login.php',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.redirect) {
                            // Redirection si connexion réussie
                            window.location.href = response.redirect;
                        } else if (response.errors) {
                            // Afficher les erreurs si présentes
                            var errorHtml = '<div class="alert alert-danger">';
                            response.errors.forEach(function(error) {
                                errorHtml += '<p>' + error + '</p>';
                            });
                            errorHtml += '</div>';
                            $('#erreurLogin').html(errorHtml);
                        }
                    },
                    error: function() {
                        $('#erreurLogin').html(
                            '<div class="alert alert-danger">Une erreur est survenue. Veuillez réessayer.</div>'
                        );
                    }
                });

            });

            $('#submitRegister').click(function(e) {
                e.preventDefault(); //pour éviter le rechargement de la page par défaut

                // Récupérer les données des inputs dans la balise
                var formData = $('#registerValue').serializeArray();

                // Faire une requête Ajax
                $.ajax({
                    type: 'POST',
                    url: 'app/views/auth/register.php',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        if (response.redirect) {
                            // Redirection si l'inscription est réussie
                            window.location.href = response.redirect;
                        } else if (response.errors) {
                            // Créer une chaîne de caractères pour afficher toutes les erreurs
                            let errorMessages = response.errors.join(
                                '\n'); // Concaténer les erreurs avec un saut de ligne

                            // Afficher une notification SweetAlert avec les erreurs
                            Swal.fire({
                                icon: 'error', // Icône d'erreur
                                title: 'Erreur', // Titre de la notification
                                text: errorMessages, // Contenu des erreurs
                                confirmButtonText: 'OK' // Texte du bouton de confirmation
                            });
                        } else if (response.msgs) {
                            // Afficher les messages de succès avec SweetAlert
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                html: response.msgs.join(
                                    '<br>'
                                ), // Concaténer les messages avec un saut de ligne
                                confirmButtonText: 'OK',
                                willClose: () => {
                                    // Fermer SweetAlert et ouvrir le modal "connexion"
                                    $('#connexion').modal(
                                        'show'
                                    ); // Assurez-vous d'utiliser la bonne méthode pour votre framework (Bootstrap, etc.)
                                }
                            });

                            $('#registerValue').trigger('reset');
                        }
                    },
                    error: function() {
                        $('#erreurRegister').html(
                            '<div class="alert alert-danger">Une erreur est survenue. Veuillez réessayer.</div>'
                        );
                    }
                });


            });

        };

        CE();

    });
    </script>
</body>

</html>