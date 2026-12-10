<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Patientèle (Cabinet Médical)</h1>
        <p>Gérez, créez et modifiez les fiches des patients du cabinet.</p>
    </div>
    <a href="<?= BASE_URL ?>/patients/create" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle"></i> Ajouter un Patient
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($patients)): ?>
            <p class="empty-text">Aucun patient inscrit pour l'instant.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Nom Complet</th>
                        <th>Sexe</th>
                        <th>Date de Naissance</th>
                        <th>Téléphone</th>
                        <th>E-mail</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $p): ?>
                        <tr>
                            <td><span class="patient-id-badge"><?= htmlspecialchars($p['numero_patient']) ?></span></td>
                            <td><strong><?= htmlspecialchars(strtoupper($p['nom']) . ' ' . $p['prenom']) ?></strong></td>
                            <td><?= $p['sexe'] === 'M' ? 'Homme' : 'Femme' ?></td>
                            <td><?= date('d/m/Y', strtotime($p['date_naissance'])) ?></td>
                            <td><?= htmlspecialchars($p['telephone']) ?></td>
                            <td><?= htmlspecialchars($p['email']) ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>/patients/edit?id=<?= $p['id'] ?>" class="btn-action btn-edit" title="Modifier la fiche">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/patients/delete?id=<?= $p['id'] ?>" class="btn-action btn-danger" onclick="return confirm('Attention : cette action supprimera définitivement ce patient ainsi que tous ses rendez-vous, consultations et paiements associés. Cette opération est irréversible. Continuer ?');" title="Supprimer définitivement">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>