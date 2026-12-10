<?php
/**
 * Fichier de Configuration de la Base de Données
 * Utilisation du Design Pattern Singleton pour s'assurer d'une seule connexion PDO
 */

class Database {
    private static $host = "localhost";
    private static $db_name = "gestion_patients";
    private static $username = "root";
    private static $password = ""; // Par défaut vide sur XAMPP / WAMP
    private static $conn = null;

    /**
     * Méthode pour récupérer la connexion PDO unique
     */
    public static function getConnection() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$db_name . ";charset=utf8",
                    self::$username,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
                    ]
                );
            } catch (PDOException $exception) {
                die("Erreur de connexion : " . $exception->getMessage());
            }
        }
        return self::$conn;
    }
}
?>