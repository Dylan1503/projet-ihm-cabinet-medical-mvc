<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Modifier le Rendez-vous</h1>
        <p>Mettez à jour les informations de ce rendez-vous.</p>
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

        <?php if (empty($rdv)): ?>
            <p class="empty-text">Rendez-vous introuvable.</p>
        <?php else: ?>
            <form action="<?= BASE_URL ?>/rendezvous/edit?id=<?= $rdv['id'] ?>" method="POST">
                <div class="form-group mb-3">
                    <label for="patient_id">Patient</label>
                    <select id="patient_id" name="patient_id" class="form-control" disabled>
                        <?php foreach ($patients as $p): ?>
                            <?php if ($p['id'] == $rdv['patient_id']): ?>
                                <option value="<?= $p['id'] ?>" selected>
                                    <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?> (<?= htmlspecialchars($p['numero_patient']) ?>)
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <small>Le patient d'un rendez-vous ne peut pas être modifié.</small>
                </div>

                <div class="form-group mb-3">
                    <label for="date_rdv">Date</label>
                    <input type="date" id="date_rdv" name="date_rdv" class="form-control" required value="<?= htmlspecialchars($_POST['date_rdv'] ?? $rdv['date_rdv']) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="heure_rdv">Heure</label>
                    <input type="time" id="heure_rdv" name="heure_rdv" class="form-control" required value="<?= htmlspecialchars($_POST['heure_rdv'] ?? substr($rdv['heure_rdv'], 0, 5)) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="motif">Motif</label>
                    <input type="text" id="motif" name="motif" class="form-control" required value="<?= htmlspecialchars($_POST['motif'] ?? $rdv['motif']) ?>">
                </div>

                <div class="form-group mb-4">
                    <label for="statut">Statut</label>
                    <?php $currentStatut = $_POST['statut'] ?? $rdv['statut']; ?>
                    <select id="statut" name="statut" class="form-control" required>
                        <option value="En attente" <?= $currentStatut === 'En attente' ? 'selected' : '' ?>>En attente</option>
                        <option value="Confirmé" <?= $currentStatut === 'Confirmé' ? 'selected' : '' ?>>Confirmé</option>
                        <option value="Annulé" <?= $currentStatut === 'Annulé' ? 'selected' : '' ?>>Annulé</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer les Modifications
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
