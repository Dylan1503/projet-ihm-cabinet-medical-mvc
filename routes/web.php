<?php
/**
 * Système de Routage MVC Simple pour le Projet d'IHM
 * Analyse l'URI d'entrée et répartit vers les contrôleurs
 */

class Routeur {
    public static function dispatcher($uri) {
        // Enlève le '/' final s'il existe pour normaliser l'URL
        $uri = rtrim($uri, '/');
        
        // Nettoie les paramètres de requête s'il y en a (ex: ?id=1)
        $route = parse_url($uri, PHP_URL_PATH);
        if ($route === '') {
            $route = '/';
        }

        // Routing switch
        switch ($route) {
            case '':
            case '/':
                require_once __DIR__ . "/../app/controllers/DashboardController.php";
                $controller = new DashboardController();
                $controller->index();
                break;

            case '/login':
                require_once __DIR__ . "/../app/controllers/AuthController.php";
                $controller = new AuthController();
                $controller->showLogin();
                break;

            case '/logout':
                require_once __DIR__ . "/../app/controllers/AuthController.php";
                $controller = new AuthController();
                $controller->logout();
                break;

            case '/patients':
                require_once __DIR__ . "/../app/controllers/PatientController.php";
                $controller = new PatientController();
                $controller->index();
                break;

            case '/patients/create':
                require_once __DIR__ . "/../app/controllers/PatientController.php";
                $controller = new PatientController();
                $controller->create();
                break;

            case '/patients/edit':
                require_once __DIR__ . "/../app/controllers/PatientController.php";
                $controller = new PatientController();
                $controller->edit();
                break;

            case '/patients/delete':
                require_once __DIR__ . "/../app/controllers/PatientController.php";
                $controller = new PatientController();
                $controller->delete();
                break;

            case '/rendezvous':
                require_once __DIR__ . "/../app/controllers/RendezVousController.php";
                $controller = new RendezVousController();
                $controller->index();
                break;

            case '/rendezvous/create':
                require_once __DIR__ . "/../app/controllers/RendezVousController.php";
                $controller = new RendezVousController();
                $controller->create();
                break;

            case '/rendezvous/edit':
                require_once __DIR__ . "/../app/controllers/RendezVousController.php";
                $controller = new RendezVousController();
                $controller->edit();
                break;

            case '/rendezvous/delete':
                require_once __DIR__ . "/../app/controllers/RendezVousController.php";
                $controller = new RendezVousController();
                $controller->delete();
                break;

            case '/consultations':
                require_once __DIR__ . "/../app/controllers/ConsultationController.php";
                $controller = new ConsultationController();
                $controller->index();
                break;

            case '/consultations/create':
                require_once __DIR__ . "/../app/controllers/ConsultationController.php";
                $controller = new ConsultationController();
                $controller->create();
                break;

            case '/consultations/delete':
                require_once __DIR__ . "/../app/controllers/ConsultationController.php";
                $controller = new ConsultationController();
                $controller->delete();
                break;

            case '/paiements':
                require_once __DIR__ . "/../app/controllers/PaiementController.php";
                $controller = new PaiementController();
                $controller->index();
                break;

            case '/paiements/create':
                require_once __DIR__ . "/../app/controllers/PaiementController.php";
                $controller = new PaiementController();
                $controller->create();
                break;

            case '/paiements/marquer-paye':
                require_once __DIR__ . "/../app/controllers/PaiementController.php";
                $controller = new PaiementController();
                $controller->markPaid();
                break;

            case '/paiements/delete':
                require_once __DIR__ . "/../app/controllers/PaiementController.php";
                $controller = new PaiementController();
                $controller->delete();
                break;

            default:
                // Redirige par défaut ou renvoie une erreur 404
                http_response_code(404);
                echo "<h1>Page Introuvable (Codage MVC Cabinet Médical)</h1><p>Chemin: " . htmlspecialchars($route) . "</p>";
                break;
        }
    }
}
?>