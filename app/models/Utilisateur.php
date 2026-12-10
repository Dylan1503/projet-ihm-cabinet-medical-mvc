<?php
require_once __DIR__ . "/Model.php";

class Utilisateur extends Model {

    public function __construct() {
        parent::__construct();
        $this->table = "utilisateur";
    }

    /**
     * Analyse l'authentification
     */
    public function login($login, $password) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateur WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
?>