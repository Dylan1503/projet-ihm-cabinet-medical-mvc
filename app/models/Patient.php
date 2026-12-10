<?php
require_once __DIR__ . "/Model.php";

class Patient extends Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = "patient";
    }

    /**
     * Génère un matricule unique de type PAT-YYYY-XXXX
     */
    public function generatePatientNumber() {
        $year = date('Y');
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM patient WHERE numero_patient LIKE ?");
        $stmt->execute(["PAT-" . $year . "-%"]);
        $result = $stmt->fetch();
        $next_num = str_pad($result['total'] + 1, 4, '0', STR_PAD_LEFT);
        return "PAT-" . $year . "-" . $next_num;
    }

    /**
     * Crée un nouveau patient
     */
    public function create($data) {
        $sql = "INSERT INTO patient (numero_patient, nom, prenom, sexe, date_naissance, adresse, telephone, email)
                VALUES (:numero_patient, :nom, :prenom, :sexe, :date_naissance, :adresse, :telephone, :email)";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':numero_patient' => $this->generatePatientNumber(),
                ':nom' => $data['nom'],
                ':prenom' => $data['prenom'],
                ':sexe' => $data['sexe'],
                ':date_naissance' => $data['date_naissance'],
                ':adresse' => $data['adresse'],
                ':telephone' => $data['telephone'],
                ':email' => $data['email']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Met à jour les informations d'un patient
     */
    public function update($id, $data) {
        $sql = "UPDATE patient SET
                nom = :nom,
                prenom = :prenom,
                sexe = :sexe,
                date_naissance = :date_naissance,
                adresse = :adresse,
                telephone = :telephone,
                email = :email
                WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':nom' => $data['nom'],
                ':prenom' => $data['prenom'],
                ':sexe' => $data['sexe'],
                ':date_naissance' => $data['date_naissance'],
                ':adresse' => $data['adresse'],
                ':telephone' => $data['telephone'],
                ':email' => $data['email']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Compte le nombre total de patients
     */
    public function countTotal() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM patient");
        return $stmt->fetch()['count'];
    }
}
?>