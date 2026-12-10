<?php
/**
 * Contrôleur Parent Abstrait
 * Gère le chargement des vues et la protection des sessions
 */

abstract class Controller {
    
    /**
     * Vérifie si l'utilisateur est authentifié. Sinon redirect.
     */
    protected function checkAuth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }
    }

    /**
     * Méthode pour afficher une vue avec des données
     */
    protected function render($viewName, $data = []) {
        // Extrait le tableau de variables pour les utiliser directement dans la vue
        extract($data);
        
        // Démarre la temporisation de sortie pour capturer le HTML de la vue
        ob_start();
        $viewPath = __DIR__ . "/../views/" . $viewName . ".php";
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "Erreur : Vue " . $viewName . " introuvable.";
        }
        $content = ob_get_clean();

        // Intègre la vue à l'intérieur du layout global du cabinet médical
        require __DIR__ . "/../views/layout.php";
    }
}
?>