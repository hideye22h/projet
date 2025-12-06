<?php
// $content : contenu de la vue
// $user : utilisateur courant
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>ReclamApp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>../css/style.css">
</head>
<body class="bg-body-tertiary">
<div class="d-flex">
    <?php if ($user): ?>
        <nav class="sidebar d-flex flex-column p-3 border-end">
            <div class="d-flex align-items-center mb-4">
                <div class="logo rounded-circle d-flex align-items-center justify-content-center me-2">
                    <span class="text-primary fw-bold">!</span>
                </div>
                <span class="fw-bold">ReclamApp</span>
            </div>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>index.php?page=dashboard" class="nav-link">
                        <i class="fa fa-chart-line me-2"></i> Dashboard
                    </a>
                </li>
                <?php if ($user['role'] === 'reclamant'): ?>
                    <li><a href="<?= BASE_URL ?>index.php?page=reclamation_nouvelle" class="nav-link">
                            <i class="fa fa-plus-circle me-2"></i> Nouvelle réclamation
                        </a></li>
                <?php endif; ?>
                <?php if ($user['role'] === 'gestionnaire' || $user['role'] === 'admin'): ?>
                    <li><a href="<?= BASE_URL ?>index.php?page=dashboard" class="nav-link">
                            <i class="fa fa-inbox me-2"></i> Réclamations
                        </a></li>
                <?php endif; ?>
                <?php if ($user['role'] === 'admin'): ?>
                    <li><a href="<?= BASE_URL ?>index.php?page=admin_users" class="nav-link">
                            <i class="fa fa-users me-2"></i> Utilisateurs
                        </a></li>
                    <li><a href="<?= BASE_URL ?>index.php?page=admin_categories" class="nav-link">
                            <i class="fa fa-tags me-2"></i> Catégories
                        </a></li>
                <?php endif; ?>
                <li><a href="<?= BASE_URL ?>index.php?page=profil" class="nav-link">
                        <i class="fa fa-user-circle me-2"></i> Profil
                    </a></li>
            </ul>
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small fw-semibold"><?= htmlspecialchars($user['nom']) ?></div>
                    <div class="small text-muted"><?= htmlspecialchars($user['role']) ?></div>
                </div>
                <button id="themeToggle" class="btn btn-sm btn-outline-secondary" type="button">
                    <i class="fa fa-moon"></i>
                </button>
                <a href="<?= BASE_URL ?>index.php?page=logout" class="btn btn-sm btn-outline-danger">
                    <i class="fa fa-power-off"></i>
                </a>
            </div>
        </nav>
    <?php endif; ?>

    <main class="flex-grow-1">
        <?php if ($user): ?>
            <header class="border-bottom bg-body p-3 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h5 mb-0"><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard' ?></h1>
                    <div class="small text-muted">Gestion des réclamations</div>
                </div>
            </header>
        <?php endif; ?>

        <div class="container-fluid py-4">
            <?= $content ?>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>../js/app.js"></script>
</body>
</html>


