<?php
/**
 * Modèle Parent Abstrait
 * Fournit la connexion et des fonctions d'aide génériques
 */

abstract class Model {
    protected $db;
    protected $table;

    public function __construct() {
        // Appelle la classe de configuration Singleton Database
        $this->db = Database::getConnection();
    }

    /**
     * Sélectionne tous les enregistrements
     */
    public function all() {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Sélectionne un enregistrement par son ID
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Supprime un enregistrement par son ID
     */
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>