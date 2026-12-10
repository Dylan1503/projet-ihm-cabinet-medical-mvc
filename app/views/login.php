<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification - Cabinet Médical</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-wrapper">
        <div class="login-box animate-fade-in">
            <div class="login-header">
                <i class="fa-solid fa-square-plus text-primary icon-logo"></i>
                <h2>Médical<span>Cabinet</span></h2>
                <p>Authentification Administrateur</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group mb-3">
                    <label for="login"><i class="fa-solid fa-user"></i> Identifiant</label>
                    <input type="text" id="login" name="login" class="form-control" required placeholder="Ex : admin">
                </div>
                
                <div class="form-group mb-4">
                    <label for="password"><i class="fa-solid fa-lock"></i> Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Ex : admin">
                </div>

                <button type="submit" class="btn btn-primary btn-block w-full">
                    <i class="fa-solid fa-right-to-bracket"></i> Ouvrir la Session
                </button>
            </form>

            <div class="login-footer">
                <p>© 2026 Cabinet Médical MVC - Projet d'Interface Homme-Machine</p>
            </div>
        </div>
    </div>
</body>
</html>