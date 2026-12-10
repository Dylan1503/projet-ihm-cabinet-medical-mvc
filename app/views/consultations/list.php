<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Consultations</h1>
        <p>Historique des consultations médicales réalisées.</p>
    </div>
    <a href="<?= BASE_URL ?>/consultations/create" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle"></i> Nouvelle Consultation
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($consultations)): ?>
            <p class="empty-text">Aucune consultation enregistrée pour l'instant.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Motif du RDV</th>
                        <th>Diagnostic</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($consultations as $c): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></strong> (<?= htmlspecialchars($c['numero_patient']) ?>)</td>
                            <td><?= date('d/m/Y', strtotime($c['date_consultation'])) ?></td>
                            <td><?= htmlspecialchars($c['motif']) ?></td>
                            <td><?= htmlspecialchars($c['diagnostic']) ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>/consultations/delete?id=<?= $c['id'] ?>" class="btn-action btn-danger" onclick="return confirm('Confirmez-vous la suppression de cette consultation ?');" title="Supprimer">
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
