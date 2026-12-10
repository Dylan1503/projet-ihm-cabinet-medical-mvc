<?php
require_once __DIR__ . "/Model.php";

class Paiement extends Model {

    public function __construct() {
        parent::__construct();
        $this->table = "paiement";
    }

    /**
     * Lit tous les paiements enregistrés
     */
    public function getAllWithPatient() {
        $sql = "SELECT pa.*, pat.nom, pat.prenom, pat.numero_patient 
                FROM paiement pa 
                JOIN patient pat ON pa.patient_id = pat.id 
                ORDER BY pa.date_paiement DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Enregistre un paiement
     */
    public function create($data) {
        $sql = "INSERT INTO paiement (patient_id, consultation_id, montant, date_paiement, mode_paiement, statut)
                VALUES (:patient_id, :consultation_id, :montant, :date_paiement, :mode_paiement, :statut)";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':patient_id' => $data['patient_id'],
                ':consultation_id' => $data['consultation_id'] ?: null,
                ':montant' => $data['montant'],
                ':date_paiement' => $data['date_paiement'],
                ':mode_paiement' => $data['mode_paiement'],
                ':statut' => $data['statut']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Met à jour le statut d'un paiement (ex : En attente -> Payé)
     */
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE paiement SET statut = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    /**
     * Somme totale des recettes (paiements validés)
     */
    public function getTotalRevenue() {
        $stmt = $this->db->query("SELECT SUM(montant) as revenue FROM paiement WHERE statut = 'Payé'");
        $res = $stmt->fetch();
        return $res['revenue'] ?? 0;
    }
}
?>