<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Consultation.php";
require_once __DIR__ . "/../models/RendezVous.php";

class ConsultationController extends Controller {

    public function index() {
        $this->checkAuth();
        $consultationModel = new Consultation();

        $this->render("consultations/list", [
            'consultations' => $consultationModel->getAllWithDetails(),
            'title' => "Gestion des Consultations"
        ]);
    }

    /**
     * Formulaire d'ajout : une consultation est toujours rattachée à un rendez-vous existant
     */
    public function create() {
        $this->checkAuth();
        $rdvModel = new RendezVous();

        $error = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Le patient est déduit du rendez-vous sélectionné, jamais saisi directement
            $rdv = $rdvModel->find($_POST['rendez_vous_id'] ?? null);

            if (!$rdv) {
                $error = "Veuillez sélectionner un rendez-vous valide.";
            } else {
                $data = $_POST;
                $data['patient_id'] = $rdv['patient_id'];

                $consultationModel = new Consultation();
                $success = $consultationModel->create($data);

                if ($success) {
                    header("Location: " . BASE_URL . "/consultations");
                    exit;
                } else {
                    $error = "Erreur lors de l'enregistrement de la consultation.";
                }
            }
        }

        $this->render("consultations/create", [
            'appointments' => $rdvModel->getAvailableForConsultation(),
            'error' => $error,
            'title' => "Nouvelle Consultation"
        ]);
    }

    /**
     * Suppression
     */
    public function delete() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $consultationModel = new Consultation();
            $consultationModel->delete($id);
        }
        header("Location: " . BASE_URL . "/consultations");
        exit;
    }
}
?>
