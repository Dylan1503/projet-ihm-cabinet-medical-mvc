<div class="action-bar mb-3">
    <div class="title-section">
        <h1>Modifier le Patient</h1>
        <p>Mettez à jour les informations du dossier <?= htmlspecialchars($patient['numero_patient'] ?? '') ?>.</p>
    </div>
    <a href="<?= BASE_URL ?>/patients" class="btn btn-sm btn-outline">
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

        <?php if (empty($patient)): ?>
            <p class="empty-text">Patient introuvable.</p>
        <?php else: ?>
            <form action="<?= BASE_URL ?>/patients/edit?id=<?= $patient['id'] ?>" method="POST">
                <div class="form-group mb-3">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control" required value="<?= htmlspecialchars($_POST['nom'] ?? $patient['nom']) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" required value="<?= htmlspecialchars($_POST['prenom'] ?? $patient['prenom']) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="sexe">Sexe</label>
                    <select id="sexe" name="sexe" class="form-control" required>
                        <option value="M" <?= (($_POST['sexe'] ?? $patient['sexe']) === 'M') ? 'selected' : '' ?>>Homme</option>
                        <option value="F" <?= (($_POST['sexe'] ?? $patient['sexe']) === 'F') ? 'selected' : '' ?>>Femme</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="date_naissance">Date de naissance</label>
                    <input type="date" id="date_naissance" name="date_naissance" class="form-control" required value="<?= htmlspecialchars($_POST['date_naissance'] ?? $patient['date_naissance']) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="adresse">Adresse</label>
                    <input type="text" id="adresse" name="adresse" class="form-control" required value="<?= htmlspecialchars($_POST['adresse'] ?? $patient['adresse']) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="telephone">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" class="form-control" required value="<?= htmlspecialchars($_POST['telephone'] ?? $patient['telephone']) ?>">
                </div>

                <div class="form-group mb-4">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? $patient['email']) ?>">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer les Modifications
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
