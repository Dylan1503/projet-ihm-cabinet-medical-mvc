<?php
require_once __DIR__ . "/Controller.php";
require_once __DIR__ . "/../models/Patient.php";
require_once __DIR__ . "/../models/RendezVous.php";
require_once __DIR__ . "/../models/Paiement.php";

class DashboardController extends Controller {

    public function index() {
        $this->checkAuth();

        $patientModel = new Patient();
        $rdvModel = new RendezVous();
        $paiementModel = new Paiement();

        // Récupération des données statistiques
        $data = [
            'total_patients' => $patientModel->countTotal(),
            'today_appointments' => $rdvModel->countToday(),
            'total_revenue' => $paiementModel->getTotalRevenue(),
            'appointments' => array_slice($rdvModel->getAllWithPatient(), 0, 5), // Top 5 prochains rendez-vous
            'title' => "Cabinet Médical - Tableau de bord"
        ];

        $this->render("dashboard", $data);
    }
}
?>