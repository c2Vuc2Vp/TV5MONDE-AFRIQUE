<?php
session_start();

// Détruire la session
session_destroy();

// Rediriger vers la page d'accueil si l'utilisateur n'est pas connecté
header('Location: /TV5/index.php');
