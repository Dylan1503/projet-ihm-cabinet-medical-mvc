<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Patient.php";

class PatientController extends Controller {

    public function index() {
        $this->checkAuth();
        $patientModel = new Patient();
        $patients = $patientModel->all();

        $this->render("patients/list", [
            'patients' => $patients,
            'title' => "Gestion des Patients"
        ]);
    }

    /**
     * Formulaire d'ajout
     */
    public function create() {
        $this->checkAuth();
        
        $error = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $patientModel = new Patient();
            $success = $patientModel->create($_POST);
            
            if ($success) {
                header("Location: " . BASE_URL . "/patients");
                exit;
            } else {
                $error = "Erreur lors de la création du dossier patient.";
            }
        }

        $this->render("patients/create", [
            'error' => $error,
            'title' => "Ajout Nouveau Patient"
        ]);
    }

    /**
     * Modification de fiche patient
     */
    public function edit() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: " . BASE_URL . "/patients");
            exit;
        }

        $patientModel = new Patient();
        $patient = $patientModel->find($id);

        $error = "";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = $patientModel->update($id, $_POST);
            if ($success) {
                header("Location: " . BASE_URL . "/patients");
                exit;
            } else {
                $error = "Erreur lors de la mise à jour.";
            }
        }

        $this->render("patients/edit", [
            'patient' => $patient,
            'error' => $error,
            'title' => "Modifier Patient"
        ]);
    }

    /**
     * Suppression
     */
    public function delete() {
        $this->checkAuth();
        $id = $_GET['id'] ?? null;
        if ($id) {
            $patientModel = new Patient();
            $patientModel->delete($id);
        }
        header("Location: " . BASE_URL . "/patients");
        exit;
    }
}
?>