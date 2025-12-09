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
    <link rel="stylesheet" href="<?= BASE_URL ?>../css/dashboard.css">
</head>

<body class="<?= isset($page) && $page === 'login' ? 'login-page-body' : '' ?>">
    <?php if (isset($page) && $page === 'login'): ?>
        <?= $content ?>
    <?php else: ?>
        <div class="d-flex">
            <?php if ($user): ?>
                <!-- Mobile Toggle Button (Visible only on small screens) -->
                <button class="btn btn-primary d-lg-none position-fixed top-0 start-0 m-3 z-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- Sidebar -->
                <nav class="sidebar d-flex flex-column" id="sidebarMenu">
                    <div class="sidebar-logo">
                        <img src="<?= BASE_URL ?>images/logo.png" alt="Logo">
                        <span>ReclamApp</span>
                    </div>

                    <ul class="nav flex-column mb-auto">
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>index.php?page=dashboard" class="nav-link <?= ($page === 'dashboard') ? 'active' : '' ?>">
                                <i class="fa-solid fa-chart-pie"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <?php if ($user['role'] === 'reclamant'): ?>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=reclamation_nouvelle" class="nav-link <?= ($page === 'reclamation_nouvelle') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-plus-circle"></i>
                                    <span>Nouvelle Réclamation</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($user['role'] === 'gestionnaire' || $user['role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=reclamations" class="nav-link <?= ($page === 'reclamations') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-inbox"></i>
                                    <span>Réclamations</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($user['role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=admin_users" class="nav-link <?= ($page === 'admin_users') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-users"></i>
                                    <span>Utilisateurs</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=admin_categories" class="nav-link <?= ($page === 'admin_categories') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-tags"></i>
                                    <span>Catégories</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>index.php?page=profil" class="nav-link <?= ($page === 'profil') ? 'active' : '' ?>">
                                <i class="fa-solid fa-user"></i>
                                <span>Mon Profil</span>
                            </a>
                        </li>
                    </ul>

                    <div class="mt-auto">
                        <a href="<?= BASE_URL ?>index.php?page=logout" class="nav-link text-danger">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            <span>Déconnexion</span>
                        </a>
                    </div>
                </nav>
            <?php endif; ?>

            <main class="main-content flex-grow-1">
                <?php if ($user): ?>
                    <!-- Header -->
                    <header class="dashboard-header">
                        <button class="header-icon-btn position-relative" id="notifBtn">
                            <i class="fa-regular fa-bell"></i>
                            <span class="notification-dot" id="notifDot"></span>
                        </button>

                        <a href="<?= BASE_URL ?>index.php?page=profil" class="user-profile">
                            <div class="user-avatar">
                                <?= strtoupper(substr($user['nom'], 0, 1)) ?>
                            </div>
                            <div class="user-info d-none d-sm-flex">
                                <span class="user-name"><?= htmlspecialchars($user['nom']) ?></span>
                                <span class="user-role"><?= ucfirst($user['role']) ?></span>
                            </div>
                            <i class="fa-solid fa-chevron-down small text-muted ms-2"></i>
                        </a>
                    </header>
                <?php endif; ?>

                <?= $content ?>
            </main>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="<?= BASE_URL ?>../js/app.js"></script>
    <script src="<?= BASE_URL ?>../js/dashboard.js"></script>
</body>

</html>