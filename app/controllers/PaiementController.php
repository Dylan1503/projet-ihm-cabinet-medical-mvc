<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Paiement.php";
require_once __DIR__ . "/../models/Patient.php";
require_once __DIR__ . "/../models/Consultation.php";

class PaiementController extends Controller {

    public function index() {
        $this->checkAuth();
        $paiementModel = new Paiement();

        $this->render("paiements/list", [
            'paiements' => $paiementModel->getAllWithPatient(),
            'title' => "Factures &amp; Paiements"
        ]);
    }

    /**
     * Formulaire d'ajout
     */
    public function create() {
        $this->checkAuth();
        $patientModel = new Patient();
        $consultationModel = new Consultation();

        $error = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $paiementModel = new Paiement();
            $success = $paiementModel->create($_POST);

            if ($success) {
                header("Location: " . BASE_URL . "/paiements");
                exit;
            } else {
                $error = "Erreur lors de l'enregistrement du paiement.";
            }
        }

        $this->render("paiements/create", [
            'patients' => $patientModel->all(),
            'consultations' => $consultationModel->getAllWithDetails(),
            'error' => $error,
            'title' => "Nouveau Paiement"
        ]);
    }

    /**
     * Marque un paiement comme payé
     */
    public function markPaid() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $paiementModel = new Paiement();
            $paiementModel->updateStatus($id, 'Payé');
        }
        header("Location: " . BASE_URL . "/paiements");
        exit;
    }

    /**
     * Suppression
     */
    public function delete() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $paiementModel = new Paiement();
            $paiementModel->delete($id);
        }
        header("Location: " . BASE_URL . "/paiements");
        exit;
    }
}
?>
