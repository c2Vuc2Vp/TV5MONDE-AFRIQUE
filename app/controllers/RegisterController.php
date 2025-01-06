<?php
class RegisterController {
    public function register() {
        // Charge la vue d'inscription
        require __DIR__ . '/../views/auth/register.php';
    }

    public function handleRegister() {
        // Gère la soumission du formulaire d'inscription
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirm_password'];

            // Ici, tu peux ajouter la logique pour valider et enregistrer l'utilisateur
            // Par exemple, vérifier que les mots de passe correspondent et insérer dans la base de données

            // Redirige vers la page de connexion après inscription réussie
            header('Location: /TV5/public/login');
            exit;
        }
    }
}