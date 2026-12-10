<?php
/**
 * point d'entrée unique de l'application (Front Controller)
 * MVC - Autoload de classes, connexion DB, démarrage session, routage url.
 */

define('ROOT_DIR', dirname(__DIR__));

// Chemin de base de l'application (supporte un déploiement en sous-dossier, ex: /projet-ihm-cabinet-medical-mvc/public)
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// 1. Démarrage de la session utilisateur
session_start();

// 2. Chargement de la Base de Données
require_once ROOT_DIR . "/config/database.php";

// 3. Système d'Autoload basique pour charger automatiquement nos fichiers Models/Controllers
spl_autoload_register(function ($class) {
    if (file_exists(ROOT_DIR . '/app/models/' . $class . '.php')) {
        require_once ROOT_DIR . '/app/models/' . $class . '.php';
    } else if (file_exists(ROOT_DIR . '/app/controllers/' . $class . '.php')) {
        require_once ROOT_DIR . '/app/controllers/' . $class . '.php';
    }
});

// 4. Dispatching de l'URL par le routeur
require_once ROOT_DIR . "/routes/web.php";

// Calcule le chemin relatif au dossier /public pour supporter un déploiement en sous-dossier
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);
if (BASE_URL !== '' && strpos($path, BASE_URL) === 0) {
    $path = substr($path, strlen(BASE_URL));
}
if ($path === '') {
    $path = '/';
}
Routeur::dispatcher($path);
?>