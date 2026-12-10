<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Rendez-vous</h1>
        <p>Planifiez et suivez les rendez-vous du cabinet médical.</p>
    </div>
    <a href="<?= BASE_URL ?>/rendezvous/create" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle"></i> Nouveau Rendez-vous
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($appointments)): ?>
            <p class="empty-text">Aucun rendez-vous planifié pour l'instant.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Motif</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $rdv): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($rdv['prenom'] . ' ' . $rdv['nom']) ?></strong> (<?= htmlspecialchars($rdv['numero_patient']) ?>)</td>
                            <td><?= date('d/m/Y', strtotime($rdv['date_rdv'])) ?></td>
                            <td><?= substr($rdv['heure_rdv'], 0, 5) ?></td>
                            <td><?= htmlspecialchars($rdv['motif']) ?></td>
                            <td>
                                <span class="badge badge-<?= $rdv['statut'] === 'Confirmé' ? 'success' : ($rdv['statut'] === 'Annulé' ? 'danger' : 'warning') ?>">
                                    <?= htmlspecialchars($rdv['statut']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>/rendezvous/edit?id=<?= $rdv['id'] ?>" class="btn-action btn-edit" title="Modifier">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/rendezvous/delete?id=<?= $rdv['id'] ?>" class="btn-action btn-danger" onclick="return confirm('Attention : la suppression de ce rendez-vous supprimera aussi sa consultation éventuellement associée. Continuer ?');" title="Supprimer">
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
