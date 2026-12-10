<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Nouvelle Consultation</h1>
        <p>Enregistrez les constatations médicales d'un rendez-vous.</p>
    </div>
    <a href="<?= BASE_URL ?>/consultations" class="btn btn-sm btn-outline">
        <i class="fa-solid fa-arrow-left"></i> Retour à la liste
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($appointments)): ?>
            <p class="empty-text">Aucun rendez-vous en attente de consultation. Planifiez d'abord un rendez-vous.</p>
        <?php else: ?>
            <form action="<?= BASE_URL ?>/consultations/create" method="POST">
                <div class="form-group mb-3">
                    <label for="rendez_vous_id">Rendez-vous</label>
                    <select id="rendez_vous_id" name="rendez_vous_id" class="form-control" required>
                        <?php foreach ($appointments as $rdv): ?>
                            <option value="<?= $rdv['id'] ?>" <?= (($_POST['rendez_vous_id'] ?? '') == $rdv['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($rdv['prenom'] . ' ' . $rdv['nom']) ?> (<?= htmlspecialchars($rdv['numero_patient']) ?>) —
                                <?= date('d/m/Y', strtotime($rdv['date_rdv'])) ?> à <?= substr($rdv['heure_rdv'], 0, 5) ?> —
                                <?= htmlspecialchars($rdv['motif']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="date_consultation">Date de la consultation</label>
                    <input type="date" id="date_consultation" name="date_consultation" class="form-control" required value="<?= htmlspecialchars($_POST['date_consultation'] ?? date('Y-m-d')) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="symptomes">Symptômes</label>
                    <input type="text" id="symptomes" name="symptomes" class="form-control" required value="<?= htmlspecialchars($_POST['symptomes'] ?? '') ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="diagnostic">Diagnostic</label>
                    <input type="text" id="diagnostic" name="diagnostic" class="form-control" required value="<?= htmlspecialchars($_POST['diagnostic'] ?? '') ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="prescription">Prescription</label>
                    <input type="text" id="prescription" name="prescription" class="form-control" required value="<?= htmlspecialchars($_POST['prescription'] ?? '') ?>">
                </div>

                <div class="form-group mb-4">
                    <label for="notes">Notes (optionnel)</label>
                    <input type="text" id="notes" name="notes" class="form-control" value="<?= htmlspecialchars($_POST['notes'] ?? '') ?>">
                </div>

                <hr class="mb-4">

                <div class="form-group mb-3">
                    <label for="montant_paiement">Montant à facturer (optionnel)</label>
                    <input type="number" step="0.01" min="0" id="montant_paiement" name="montant_paiement" class="form-control" value="<?= htmlspecialchars($_POST['montant_paiement'] ?? '') ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="mode_paiement">Mode de paiement</label>
                    <select id="mode_paiement" name="mode_paiement" class="form-control">
                        <option value="Espèces">Espèces</option>
                        <option value="Carte Bancaire">Carte Bancaire</option>
                        <option value="Chèque">Chèque</option>
                        <option value="Virement">Virement</option>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="statut_paiement">Statut du paiement</label>
                    <select id="statut_paiement" name="statut_paiement" class="form-control">
                        <option value="En attente">En attente</option>
                        <option value="Payé">Payé</option>
                        <option value="Impayé">Impayé</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer la Consultation
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
