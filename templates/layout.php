<?php
// $content : contenu de la vue
// $user : utilisateur courant

// --- LOGIQUE ETAT ACTIF MENU ---
// Détermine quel item du menu doit être allumé (active) en fonction de la page courante.
// Permet de gérer les sous-pages (ex: detail) qui doivent garder le parent allumé.
// On récupère la page depuis la variable locale $page (si passée par le contrôleur) OU depuis $_GET
$currentPage = $page ?? $_GET['page'] ?? '';
$activeMenu = $currentPage;

if (in_array($currentPage, ['discussions', 'reclamation_detail'])) {
    $activeMenu = 'discussions';
}
// Exemple pour d'autres groupes si besoin :
// if (in_array($page, ['mon_profil', 'edit_profil'])) {
//     $activeMenu = 'profil';
// }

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
                            <a href="<?= BASE_URL ?>index.php?page=dashboard" class="nav-link <?= ($activeMenu === 'dashboard') ? 'active' : '' ?>">
                                <i class="fa-solid fa-chart-pie"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <?php if ($user['role'] === 'reclamant'): ?>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=reclamation_nouvelle" class="nav-link <?= ($activeMenu === 'reclamation_nouvelle') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-plus-circle"></i>
                                    <span>Nouvelle Réclamation</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=historique" class="nav-link <?= ($activeMenu === 'historique') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    <span>Historique</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($user['role'] === 'gestionnaire' || $user['role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=reclamations" class="nav-link <?= ($activeMenu === 'reclamations') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-inbox"></i>
                                    <span>Réclamations</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($user['role'] === 'gestionnaire'): ?>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=discussions" class="nav-link <?= ($activeMenu === 'discussions') ? 'active' : '' ?>">
                                    <i class="fa-regular fa-comments"></i>
                                    <span>Discussions</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($user['role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=admin_users" class="nav-link <?= ($activeMenu === 'admin_users') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-users"></i>
                                    <span>Utilisateurs</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= BASE_URL ?>index.php?page=admin_categories" class="nav-link <?= ($activeMenu === 'admin_categories') ? 'active' : '' ?>">
                                    <i class="fa-solid fa-tags"></i>
                                    <span>Catégories</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>index.php?page=profil" class="nav-link <?= ($activeMenu === 'profil') ? 'active' : '' ?>">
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
                        <?php 
                        // Fetch notifications for the dropdown
                        $notifModelLayout = new Notification();
                        $unreadCount = $notifModelLayout->countUnread($user['id']);
                        // Helper to get latest 5 for dropdown (slicing the existing getAll result)
                        // In a real app, we might want a specific LIMIT query, but this works given current Model
                        $allNotifs = $notifModelLayout->getAllForUser($user['id']);
                        $latestNotifs = array_slice($allNotifs, 0, 5); 
                        ?>
                        
                        <!-- Notification Dropdown Wrapper -->
                        <div class="position-relative d-inline-block" id="notif-wrapper">
                            
                            <!-- Bell Icon (Toggle) -->
                            <a href="javascript:void(0)" class="header-icon-btn position-relative text-dark" id="notif-toggle" style="text-decoration:none;">
                                <i class="fa-regular fa-bell"></i>
                                <?php if ($unreadCount > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; padding: 0.25em 0.4em;">
                                        <?= $unreadCount ?>
                                        <span class="visually-hidden">notifications non lues</span>
                                    </span>
                                <?php endif; ?>
                            </a>

                            <!-- Dropdown Menu -->
                            <div id="notification-dropdown" class="dropdown-menu-custom" style="display: none;">
                                <div class="dropdown-header">
                                    <h6 class="m-0 fw-bold">Notifications</h6>
                                </div>
                                <div class="dropdown-body">
                                    <?php if (empty($latestNotifs)): ?>
                                        <div class="text-center p-3 text-muted">
                                            <small>Aucune notification</small>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($latestNotifs as $n): ?>
                                            <?php 
                                            // Determine Link based on Role
                                            $link = 'index.php?page=reclamation_detail&id=' . $n['reference_id'];
                                            if ($user['role'] === 'admin') {
                                                $link = 'index.php?page=reclamations'; // Redirect Admin to List
                                            }
                                            ?>
                                            <a href="<?= BASE_URL . $link ?>" class="notification-item <?= !$n['lu'] ? 'unread' : '' ?>">
                                                <div class="icon-circle">
                                                    <?php if ($n['type'] === 'nouveau_message'): ?>
                                                        <i class="fa-regular fa-comment-dots text-primary"></i>
                                                    <?php elseif ($n['type'] === 'nouvelle_reclamation'): ?>
                                                        <i class="fa-solid fa-plus text-success"></i>
                                                    <?php else: ?>
                                                        <i class="fa-regular fa-bell text-secondary"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-content">
                                                    <p class="mb-0 text-truncate" style="max-width: 200px; font-weight: <?= !$n['lu'] ? '600' : '400' ?>;">
                                                        <?= htmlspecialchars($n['message']) ?>
                                                    </p>
                                                    <small class="text-muted"><?= date('d/m H:i', strtotime($n['date_creation'])) ?></small>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="dropdown-footer text-center">
                                    <a href="<?= BASE_URL ?>index.php?page=notifications" class="text-decoration-none small fw-bold text-primary">
                                        Voir toutes les notifications
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Styles for Dropdown -->
                        <style>
                            .dropdown-menu-custom {
                                position: absolute;
                                top: 135%; /* Just below the icon */
                                right: -10px; /* Align right */
                                width: 320px;
                                background: white;
                                border-radius: 12px;
                                box-shadow: 0 10px 30px rgba(0,0,0,0.15);
                                border: 1px solid rgba(0,0,0,0.05);
                                z-index: 1000;
                                overflow: hidden;
                                animation: fadeIn 0.2s ease-out;
                            }
                            
                            .dropdown-header {
                                padding: 15px;
                                border-bottom: 1px solid #eee;
                                background: #f8f9fa;
                            }
                            
                            .dropdown-body {
                                max-height: 350px;
                                overflow-y: auto;
                            }
                            
                            .notification-item {
                                display: flex;
                                align-items: center;
                                padding: 12px 15px;
                                border-bottom: 1px solid #f1f1f1;
                                text-decoration: none;
                                color: #333;
                                transition: background 0.2s;
                                gap: 12px;
                            }
                            
                            .notification-item:hover {
                                background: #f8f9fa;
                            }
                            
                            .notification-item.unread {
                                background: #eef7ff; /* Light blue for unread */
                            }
                            
                            .icon-circle {
                                width: 36px;
                                height: 36px;
                                border-radius: 50%;
                                background: #fff;
                                border: 1px solid #eee;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 0.9rem;
                                flex-shrink: 0;
                            }
                            
                            .dropdown-footer {
                                padding: 12px;
                                background: #fff;
                                border-top: 1px solid #eee;
                            }
                            
                            @keyframes fadeIn {
                                from { opacity: 0; transform: translateY(-10px); }
                                to { opacity: 1; transform: translateY(0); }
                            }

                            /* Scrollbar custom */
                            .dropdown-body::-webkit-scrollbar {
                                width: 6px;
                            }
                            .dropdown-body::-webkit-scrollbar-track {
                                background: #f1f1f1;
                            }
                            .dropdown-body::-webkit-scrollbar-thumb {
                                background: #ccc;
                                border-radius: 3px;
                            }
                        </style>

                        <!-- Script for Dropdown Toggle -->
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const toggleBtn = document.getElementById('notif-toggle');
                                const dropdown = document.getElementById('notification-dropdown');
                                const wrapper = document.getElementById('notif-wrapper');

                                toggleBtn.addEventListener('click', function(e) {
                                    e.stopPropagation(); // Prevent bubble to document
                                    if (dropdown.style.display === 'none' || dropdown.style.display === '') {
                                        dropdown.style.display = 'block';
                                        
                                        // Déclencher le marquage comme lu
                                        const badge = toggleBtn.querySelector('.badge');
                                        if (badge) {
                                            fetch('<?= BASE_URL ?>index.php?page=notifications_mark_read')
                                                .then(response => response.json())
                                                .then(data => {
                                                    if (data.success) {
                                                        badge.remove(); // Supprime le badge visuellement
                                                    }
                                                })
                                                .catch(err => console.error('Erreur notifications:', err));
                                        }

                                    } else {
                                        dropdown.style.display = 'none';
                                    }
                                });

                                // Close when clicking outside
                                document.addEventListener('click', function(e) {
                                    if (!wrapper.contains(e.target)) {
                                        dropdown.style.display = 'none';
                                    }
                                });
                            });
                        </script>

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