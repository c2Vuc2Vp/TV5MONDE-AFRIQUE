<?php
require __DIR__ . '/../inc/database.php';

class UserModel {
    private $db;

    public function __construct() {
        $this->db = getDatabaseConnection();
    }

    // Exemple de méthode pour récupérer tous les utilisateurs
    public function getAllUsers() {
        $stmt = $this->db->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}