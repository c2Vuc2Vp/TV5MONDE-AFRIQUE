<?php
// index.php à la racine du projet

// Inclure l'autoload de Composer
require __DIR__ . '/vendor/autoload.php';

// Inclure le fichier de connexion à la base de données
require __DIR__ . '/app/inc/database.php';

// Vérifier la connexion à la base de données
try {
    // Tester la connexion à la base de données
    $db = getDatabaseConnection();
    $db->query('SELECT 1'); // Test simple pour vérifier la connexion
    error_log("Connexion à la base de données réussie.");
} catch (PDOException $e) {
    // En cas d'erreur, afficher un message et arrêter l'exécution
    error_log("Erreur de connexion à la base de données : " . $e->getMessage());
    die("Erreur de connexion à la base de données. Veuillez vérifier la configuration.");
}

// Inclure le HomeController et appeler sa méthode pour afficher la vue
require __DIR__ . '/app/controllers/HomeController.php';

// Instancier le contrôleur et appeler la méthode index
$homeController = new HomeController();
$homeController->index();