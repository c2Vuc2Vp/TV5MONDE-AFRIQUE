<?php
class AuthController {
    public function login() {
        echo'login';
        // Charge la vue de connexion
        require __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        // Charge la vue d'inscription
        require __DIR__ . '/../views/auth/register.php';
    }

    public function handleLogin() {
        session_start(); // Démarrer la session
        // Vérifions que les champs requis ne soient pas vides
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['num']) && !empty($_POST['password'])) {

            $user = $_POST['num'];
            $pass = $_POST['password'];
            $errors = []; // Tableau pour les erreurs

            // Protection contre les failles XSS
            $num = htmlspecialchars($user, ENT_QUOTES, 'UTF-8');
            $pass = htmlspecialchars($pass, ENT_QUOTES, 'UTF-8');

            // Connexion à la base de données
            global $pdo; // Assure-toi que $pdo est disponible

            // Recherche de l'utilisateur dans la base de données
            $sel = $pdo->prepare("SELECT * FROM clients WHERE num = :num");
            $sel->execute(['num' => $num]);
            $posted = $sel->fetch();

            $data = $posted['password'] ?? null;

            if ($data && password_verify($pass, $data)) {
                // Authentification réussie
                $clientsId = $posted['client_id'];
                $_SESSION["auth"] = $user;

                $rememberToken = bin2hex(random_bytes(32));
                $pdo->prepare("UPDATE clients SET remember_token = ? WHERE num = ?")
                    ->execute([$rememberToken, $num]);

                setcookie("tv5pc", $rememberToken, time() + 60 * 60 * 24 * 7, '/');

                // Retourne une URL de redirection
                echo json_encode(['redirect' => "users/pages/home/index.php?id_cli=" . $clientsId]);
                exit;
            } else {
                $errors[] = "Identifiants incorrects. Vérifiez le numéro ou le mot de passe.";
            }
        } else {
            $errors[] = "Remplissez le numéro et le mot de passe.";
        }

        // Si des erreurs sont présentes, les retourner en JSON
        if (!empty($errors)) {
            echo json_encode(['errors' => $errors]);
            exit;
        }
    }
}
