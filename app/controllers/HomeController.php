<?php
class HomeController {
    public function index() {
        // Charge la vue de la page d'accueil
        require __DIR__ . '/../views/home.php';
    }
}
