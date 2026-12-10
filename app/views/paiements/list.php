<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Factures &amp; Paiements</h1>
        <p>Suivez les règlements des patients du cabinet.</p>
    </div>
    <a href="<?= BASE_URL ?>/paiements/create" class="btn btn-primary">
        <i class="fa-solid fa-plus-circle"></i> Nouveau Paiement
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($paiements)): ?>
            <p class="empty-text">Aucun paiement enregistré pour l'instant.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Mode</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paiements as $pa): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($pa['prenom'] . ' ' . $pa['nom']) ?></strong> (<?= htmlspecialchars($pa['numero_patient']) ?>)</td>
                            <td><?= date('d/m/Y', strtotime($pa['date_paiement'])) ?></td>
                            <td><?= number_format($pa['montant'], 2, ',', ' ') ?> €</td>
                            <td><?= htmlspecialchars($pa['mode_paiement']) ?></td>
                            <td>
                                <span class="badge badge-<?= $pa['statut'] === 'Payé' ? 'success' : ($pa['statut'] === 'Impayé' ? 'danger' : 'warning') ?>">
                                    <?= htmlspecialchars($pa['statut']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <?php if ($pa['statut'] !== 'Payé'): ?>
                                        <a href="<?= BASE_URL ?>/paiements/marquer-paye?id=<?= $pa['id'] ?>" class="btn-action" title="Marquer comme payé">
                                            <i class="fa-solid fa-check"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= BASE_URL ?>/paiements/delete?id=<?= $pa['id'] ?>" class="btn-action btn-danger" onclick="return confirm('Confirmez-vous la suppression de ce paiement ?');" title="Supprimer">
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
