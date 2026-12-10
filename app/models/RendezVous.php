<?php
require_once __DIR__ . "/Model.php";

class RendezVous extends Model {

    public function __construct() {
        parent::__construct();
        $this->table = "rendez_vous";
    }

    /**
     * Récupère tous les rendez-vous avec les infos du patient associé (Sélection par jointure)
     */
    public function getAllWithPatient() {
        $sql = "SELECT r.*, p.nom, p.prenom, p.numero_patient 
                FROM rendez_vous r 
                JOIN patient p ON r.patient_id = p.id 
                ORDER BY r.date_rdv DESC, r.heure_rdv ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Crée un nouveau rendez-vous
     */
    public function create($data) {
        $sql = "INSERT INTO rendez_vous (patient_id, date_rdv, heure_rdv, motif, statut)
                VALUES (:patient_id, :date_rdv, :heure_rdv, :motif, :statut)";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':patient_id' => $data['patient_id'],
                ':date_rdv' => $data['date_rdv'],
                ':heure_rdv' => $data['heure_rdv'],
                ':motif' => $data['motif'],
                ':statut' => $data['statut'] ?? 'En attente'
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Met à jour un rendez-vous
     */
    public function update($id, $data) {
        $sql = "UPDATE rendez_vous SET
                date_rdv = :date_rdv,
                heure_rdv = :heure_rdv,
                motif = :motif,
                statut = :statut
                WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':date_rdv' => $data['date_rdv'],
                ':heure_rdv' => $data['heure_rdv'],
                ':motif' => $data['motif'],
                ':statut' => $data['statut']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Compte les rendez-vous pour aujourd'hui
     */
    public function countToday() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM rendez_vous WHERE date_rdv = CURRENT_DATE()");
        return $stmt->fetch()['count'];
    }

    /**
     * Récupère les rendez-vous n'ayant pas encore de consultation associée
     */
    public function getAvailableForConsultation() {
        $sql = "SELECT r.*, p.nom, p.prenom, p.numero_patient
                FROM rendez_vous r
                JOIN patient p ON r.patient_id = p.id
                WHERE r.id NOT IN (SELECT rendez_vous_id FROM consultation)
                ORDER BY r.date_rdv DESC, r.heure_rdv ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>