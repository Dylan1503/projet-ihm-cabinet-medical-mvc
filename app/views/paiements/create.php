<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Nouveau Paiement</h1>
        <p>Enregistrez un règlement pour un patient du cabinet.</p>
    </div>
    <a href="<?= BASE_URL ?>/paiements" class="btn btn-sm btn-outline">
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

        <?php if (empty($patients)): ?>
            <p class="empty-text">Aucun patient enregistré. Ajoutez d'abord un patient avant d'enregistrer un paiement.</p>
        <?php else: ?>
            <form action="<?= BASE_URL ?>/paiements/create" method="POST">
                <div class="form-group mb-3">
                    <label for="patient_id">Patient</label>
                    <select id="patient_id" name="patient_id" class="form-control" required>
                        <?php foreach ($patients as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= (($_POST['patient_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?> (<?= htmlspecialchars($p['numero_patient']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="consultation_id">Consultation associée (optionnel)</label>
                    <select id="consultation_id" name="consultation_id" class="form-control">
                        <option value="">— Aucune —</option>
                        <?php foreach ($consultations as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= (($_POST['consultation_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?> — <?= date('d/m/Y', strtotime($c['date_consultation'])) ?> — <?= htmlspecialchars($c['diagnostic']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="montant">Montant (€)</label>
                    <input type="number" step="0.01" min="0" id="montant" name="montant" class="form-control" required value="<?= htmlspecialchars($_POST['montant'] ?? '') ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="date_paiement">Date du paiement</label>
                    <input type="date" id="date_paiement" name="date_paiement" class="form-control" required value="<?= htmlspecialchars($_POST['date_paiement'] ?? date('Y-m-d')) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="mode_paiement">Mode de paiement</label>
                    <select id="mode_paiement" name="mode_paiement" class="form-control" required>
                        <option value="Espèces">Espèces</option>
                        <option value="Carte Bancaire">Carte Bancaire</option>
                        <option value="Chèque">Chèque</option>
                        <option value="Virement">Virement</option>
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="statut">Statut</label>
                    <select id="statut" name="statut" class="form-control" required>
                        <option value="En attente">En attente</option>
                        <option value="Payé">Payé</option>
                        <option value="Impayé">Impayé</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer le Paiement
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
