<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Nouveau Rendez-vous</h1>
        <p>Planifiez un rendez-vous pour un patient du cabinet.</p>
    </div>
    <a href="<?= BASE_URL ?>/rendezvous" class="btn btn-sm btn-outline">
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
            <p class="empty-text">Aucun patient enregistré. Ajoutez d'abord un patient avant de créer un rendez-vous.</p>
        <?php else: ?>
            <form action="<?= BASE_URL ?>/rendezvous/create" method="POST">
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
                    <label for="date_rdv">Date</label>
                    <input type="date" id="date_rdv" name="date_rdv" class="form-control" required value="<?= htmlspecialchars($_POST['date_rdv'] ?? '') ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="heure_rdv">Heure</label>
                    <input type="time" id="heure_rdv" name="heure_rdv" class="form-control" required value="<?= htmlspecialchars($_POST['heure_rdv'] ?? '') ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="motif">Motif</label>
                    <input type="text" id="motif" name="motif" class="form-control" required value="<?= htmlspecialchars($_POST['motif'] ?? '') ?>">
                </div>

                <div class="form-group mb-4">
                    <label for="statut">Statut</label>
                    <select id="statut" name="statut" class="form-control" required>
                        <option value="En attente">En attente</option>
                        <option value="Confirmé">Confirmé</option>
                        <option value="Annulé">Annulé</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer le Rendez-vous
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
