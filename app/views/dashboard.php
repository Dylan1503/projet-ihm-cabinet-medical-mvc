<div class="dashboard-welcome">
    <h1>Bonjour, Dr. <?= explode(" ", $_SESSION['user_name'] ?? 'Jean Martenot')[0]; ?> !</h1>
    <p>Bienvenue dans votre outil de gestion IHM. Voici l'état récapitulatif du cabinet médical aujourd'hui.</p>
</div>

<!-- Grille des Cartes Statistiques KPI -->
<div class="kpi-grid">
    <div class="kpi-card text-blue">
        <div class="kpi-icon"><i class="fa-solid fa-user-injured"></i></div>
        <div class="kpi-info">
            <h3><?= $total_patients ?></h3>
            <p>Patients Enregistrés</p>
        </div>
    </div>
    <div class="kpi-card text-green">
        <div class="kpi-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <div class="kpi-info">
            <h3><?= $today_appointments ?></h3>
            <p>Rendez-vous Aujourd'hui</p>
        </div>
    </div>
    <div class="kpi-card text-gold">
        <div class="kpi-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
        <div class="kpi-info">
            <h3><?= number_format($total_revenue, 2, ',', ' ') ?> €</h3>
            <p>Recettes Perçues (Payées)</p>
        </div>
    </div>
</div>

<div class="dashboard-details">
    <!-- Liste des Prochains Rendez-vous -->
    <div class="details-card">
        <div class="card-header">
            <h2><i class="fa-solid fa-hourglass-half"></i> Prochains Rendez-vous</h2>
            <a href="<?= BASE_URL ?>/rendezvous" class="btn btn-sm btn-outline">Tout voir</a>
        </div>
        <div class="card-body">
            <?php if (empty($appointments)): ?>
                <p class="empty-text">Aucun rendez-vous prévu.</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date / Heure</th>
                            <th>Motif</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($appointments as $rdv): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($rdv['prenom'] . ' ' . $rdv['nom']) ?></strong> (<?= htmlspecialchars($rdv['numero_patient']) ?>)</td>
                                <td><?= date('d/m/Y', strtotime($rdv['date_rdv'])) ?> à <?= substr($rdv['heure_rdv'], 0, 5) ?></td>
                                <td><?= htmlspecialchars($rdv['motif']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $rdv['statut'] === 'Confirmé' ? 'success' : ($rdv['statut'] === 'Annulé' ? 'danger' : 'warning') ?>">
                                        <?= htmlspecialchars($rdv['statut']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>