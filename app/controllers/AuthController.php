<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Utilisateur.php";

class AuthController extends Controller {
    
    /**
     * Page de Connexion
     */
    public function showLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/");
            exit;
        }

        $error = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!empty($login) && !empty($password)) {
                $userModel = new Utilisateur();
                $user = $userModel->login($login, $password);

                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['prenom'] . " " . $user['nom'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    header("Location: " . BASE_URL . "/");
                    exit;
                } else {
                    $error = "Identifiants ou mot de passe incorrects.";
                }
            } else {
                $error = "Veuillez remplir tous les champs.";
            }
        }

        // Rend le template du login sans le layout principal
        extract(['error' => $error]);
        require __DIR__ . "/../views/login.php";
    }

    /**
     * Déconnexion sécurisée
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header("Location: " . BASE_URL . "/login");
        exit;
    }
}
?>