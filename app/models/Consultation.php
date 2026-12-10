<?php
require_once __DIR__ . "/Model.php";

class Consultation extends Model {

    public function __construct() {
        parent::__construct();
        $this->table = "consultation";
    }

    /**
     * Récupère toutes les consultations avec les infos patient et rdv
     */
    public function getAllWithDetails() {
        $sql = "SELECT c.*, p.nom, p.prenom, p.numero_patient, r.motif 
                FROM consultation c 
                JOIN patient p ON c.patient_id = p.id 
                JOIN rendez_vous r ON c.rendez_vous_id = r.id 
                ORDER BY c.date_consultation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Recherche de consultation par ID avec détails patients complets
     */
    public function findWithDetails($id) {
        $sql = "SELECT c.*, p.nom, p.prenom, p.numero_patient, p.date_naissance, p.sexe, r.motif 
                FROM consultation c
                JOIN patient p ON c.patient_id = p.id
                JOIN rendez_vous r ON c.rendez_vous_id = r.id
                WHERE c.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Vérifie si un rendez-vous a déjà une consultation enregistrée
     */
    public function existsForRendezVous($rendezVousId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM consultation WHERE rendez_vous_id = ?");
        $stmt->execute([$rendezVousId]);
        return $stmt->fetch()['total'] > 0;
    }

    /**
     * Crée une consultation (Insère aussi le paiement relié automatiquement)
     */
    public function create($data) {
        try {
            if ($this->existsForRendezVous($data['rendez_vous_id'])) {
                return false;
            }

            $this->db->beginTransaction();

            $sql = "INSERT INTO consultation (rendez_vous_id, patient_id, date_consultation, symptomes, diagnostic, prescription, notes)
                    VALUES (:rendez_vous_id, :patient_id, :date_consultation, :symptomes, :diagnostic, :prescription, :notes)";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':rendez_vous_id' => $data['rendez_vous_id'],
                ':patient_id' => $data['patient_id'],
                ':date_consultation' => $data['date_consultation'],
                ':symptomes' => $data['symptomes'],
                ':diagnostic' => $data['diagnostic'],
                ':prescription' => $data['prescription'],
                ':notes' => $data['notes'] ?? ''
            ]);

            $consultation_id = $this->db->lastInsertId();

            // Mettre à jour le statut du rendez-vous à "Confirmé" (ou traité)
            $stmtRdv = $this->db->prepare("UPDATE rendez_vous SET statut = 'Confirmé' WHERE id = ?");
            $stmtRdv->execute([$data['rendez_vous_id']]);

            // Créer un paiement d'attente / par défaut de 25€ (ou montant défini)
            if (isset($data['montant_paiement']) && $data['montant_paiement'] > 0) {
                $sqlPaiement = "INSERT INTO paiement (patient_id, consultation_id, montant, date_paiement, mode_paiement, statut)
                                VALUES (:patient_id, :consultation_id, :montant, :date_paiement, :mode_paiement, :statut)";
                $stmtPaiement = $this->db->prepare($sqlPaiement);
                $stmtPaiement->execute([
                    ':patient_id' => $data['patient_id'],
                    ':consultation_id' => $consultation_id,
                    ':montant' => $data['montant_paiement'],
                    ':date_paiement' => $data['date_consultation'],
                    ':mode_paiement' => $data['mode_paiement'] ?? 'Espèces',
                    ':statut' => $data['statut_paiement'] ?? 'En attente'
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
?>