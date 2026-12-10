<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/RendezVous.php";
require_once __DIR__ . "/../models/Patient.php";

class RendezVousController extends Controller {

    public function index() {
        $this->checkAuth();
        $rdvModel = new RendezVous();

        $this->render("rendezvous/list", [
            'appointments' => $rdvModel->getAllWithPatient(),
            'title' => "Gestion des Rendez-vous"
        ]);
    }

    /**
     * Formulaire d'ajout
     */
    public function create() {
        $this->checkAuth();
        $patientModel = new Patient();

        $error = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rdvModel = new RendezVous();
            $success = $rdvModel->create($_POST);

            if ($success) {
                header("Location: " . BASE_URL . "/rendezvous");
                exit;
            } else {
                $error = "Erreur lors de la création du rendez-vous.";
            }
        }

        $this->render("rendezvous/create", [
            'patients' => $patientModel->all(),
            'error' => $error,
            'title' => "Nouveau Rendez-vous"
        ]);
    }

    /**
     * Modification d'un rendez-vous
     */
    public function edit() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . BASE_URL . "/rendezvous");
            exit;
        }

        $rdvModel = new RendezVous();
        $patientModel = new Patient();
        $rdv = $rdvModel->find($id);

        $error = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = $rdvModel->update($id, $_POST);
            if ($success) {
                header("Location: " . BASE_URL . "/rendezvous");
                exit;
            } else {
                $error = "Erreur lors de la mise à jour du rendez-vous.";
            }
        }

        $this->render("rendezvous/edit", [
            'rdv' => $rdv,
            'patients' => $patientModel->all(),
            'error' => $error,
            'title' => "Modifier le Rendez-vous"
        ]);
    }

    /**
     * Suppression
     */
    public function delete() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $rdvModel = new RendezVous();
            $rdvModel->delete($id);
        }
        header("Location: " . BASE_URL . "/rendezvous");
        exit;
    }
}
?>
