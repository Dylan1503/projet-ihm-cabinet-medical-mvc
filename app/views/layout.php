<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Cabinet Medical - GestLab' ?></title>
    <!-- CSS principal compilé depuis SASS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
    <!-- Uniquement pour l'ergonomie, FontAwesome et Google Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-container">
        <!-- Barre de Navigation Latérale -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-square-plus text-primary icon-logo"></i>
                <h2>Médical<span>Cabinet</span></h2>
            </div>
            
            <div class="user-profile">
                <div class="avatar"><?= strtoupper($_SESSION['user_name'][0] ?? 'A') ?></div>
                <div class="info">
                    <h4><?= $_SESSION['user_name'] ?? 'Administrateur' ?></h4>
                    <span class="badge"><?= $_SESSION['user_role'] ?? 'Médecin' ?></span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="<?= BASE_URL ?>/" class="<?= in_array($_SERVER['REQUEST_URI'], [BASE_URL . '/', BASE_URL]) ? 'active' : '' ?>">
                            <i class="fa-solid fa-chart-line"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/patients" class="<?= str_contains($_SERVER["REQUEST_URI"], "/patients") ? "active" : "" ?>">
                            <i class="fa-solid fa-user-injured"></i> Patients
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/rendezvous" class="<?= str_contains($_SERVER["REQUEST_URI"], "/rendezvous") ? "active" : "" ?>">
                            <i class="fa-solid fa-calendar-alt"></i> Rendez-vous
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/consultations" class="<?= str_contains($_SERVER["REQUEST_URI"], "/consultations") ? "active" : "" ?>">
                            <i class="fa-solid fa-stethoscope"></i> Consultations
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>/paiements" class="<?= str_contains($_SERVER["REQUEST_URI"], "/paiements") ? "active" : "" ?>">
                            <i class="fa-solid fa-wallet"></i> Factures &amp; Paiements
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <a href="<?= BASE_URL ?>/logout" class="btn btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Se Déconnecter
                </a>
            </div>
        </aside>

        <!-- Contenu Principal -->
        <main class="main-content">
            <header class="main-header">
                <div class="header-search">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" placeholder="Rechercher patient, ordonnance...">
                </div>
                <div class="header-actions">
                    <span class="date"><i class="fa-solid fa-clock"></i> <?= date('d M Y') ?></span>
                </div>
            </header>

            <section class="content-wrapper">
                <!-- Message de succès ou d'erreur s'ils existent en SESSION -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <i class="fa-solid fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <?= $content ?? 'Aucun contenu fourni' ?>
            </section>
        </main>
    </div>
</body>
</html>