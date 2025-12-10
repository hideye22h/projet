<?php $pageTitle = 'Dashboard Admin'; ?>

<div class="row mb-5">
    <div class="col-12">
        <h1 class="h3 fw-bold text-dark mb-1">Bienvenue, Admin 👋</h1>
        <p class="text-muted">Dashboard Administration, voici une vue d'ensemble.</p>
    </div>
</div>

<!-- 1. Top Section: 3 Stats Cards (Claims) -->
<div class="row g-4 mb-4">
    <!-- Total Réclamations -->
    <div class="col-12 col-md-4">
        <div class="stat-card h-100">
            <div>
                <div class="stat-icon bg-icon-blue">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <div class="stat-value"><?= $stats['total'] ?? 0 ?></div>
                <div class="stat-label">Total Réclamations</div>
            </div>
        </div>
    </div>
    
    <!-- En cours -->
    <div class="col-12 col-md-4">
        <div class="stat-card h-100">
            <div>
                <div class="stat-icon bg-icon-orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-value"><?= $stats['active_grouped'] ?? ($stats['en_cours'] ?? 0) ?></div>
                <div class="stat-label">En cours / Attente</div>
            </div>
        </div>
    </div>

    <!-- Fermées -->
    <div class="col-12 col-md-4">
        <div class="stat-card h-100">
            <div>
                <div class="stat-icon bg-icon-green">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div class="stat-value"><?= $stats['fermees'] ?? 0 ?></div>
                <div class="stat-label">Réclamations Fermées</div>
            </div>
        </div>
    </div>
</div>

<!-- 2. Middle Section: Asymmetric Layout 1/3 vs 2/3 -->
<div class="row g-4 mb-5">
    <!-- Left Column (Stacked Stats) -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-4">
        <!-- Total Users -->
        <div class="stat-card flex-grow-1">
            <div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-value"><?= $userStats['total'] ?? 0 ?></div>
                <div class="stat-label">Total Utilisateurs</div>
            </div>
        </div>
        <!-- Total Categories -->
        <div class="stat-card flex-grow-1">
            <div>
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div class="stat-value"><?= $totalCategories ?? 0 ?></div>
                <div class="stat-label">Total Catégories</div>
            </div>
        </div>
    </div>

    <!-- Right Column (Quick Actions Blue Banner) -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100 position-relative" style="background-color: var(--reclam-blue);">
            <!-- Watermark Decoration -->
            <div class="position-absolute bottom-0 end-0 opacity-10 pe-none" style="transform: translate(20%, 30%);">
                <i class="fa-solid fa-paw text-white" style="font-size: 20rem;"></i>
            </div>
            
            <div class="card-body p-4 d-flex flex-column justify-content-center h-100 position-relative z-1">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
                    <div class="d-flex align-items-center gap-4 text-white">
                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-bolt fs-3"></i>
                        </div>
                        <div>
                            <h4 class="mb-1 fw-bold">Gestion Rapide</h4>
                            <p class="mb-0 opacity-75">Accès direct aux modules de création</p>
                        </div>
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-3 w-100 w-md-auto">
                        <a href="<?= BASE_URL ?>index.php?page=admin_users" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-pill shadow-sm">
                            <i class="fa-solid fa-plus me-2"></i>Nouvel Utilisateur
                        </a>
                        <a href="<?= BASE_URL ?>index.php?page=admin_categories" class="btn btn-outline-light fw-bold px-4 py-2 rounded-pill">
                            <i class="fa-solid fa-plus me-2"></i>Nouvelle Catégorie
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Bottom Section: Statistics Grid 2x2 -->
<h2 class="h4 fw-bold text-dark mb-4 border-start border-4 border-primary ps-3">Statistiques Globales</h2>

<div class="row g-4">
    <!-- Chart 1: Répartition Utilisateurs (Doughnut) -->
    <div class="col-12 col-md-6">
        <div class="stat-card h-100 p-4">
            <h4 class="h6 fw-bold mb-4 text-center text-muted text-uppercase">Répartition des utilisateurs</h4>
            <div style="position: relative; height: 250px;">
                <canvas id="rolesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Inscriptions Hebdo (Bar) -->
    <div class="col-12 col-md-6">
        <div class="stat-card h-100 p-4">
            <h4 class="h6 fw-bold mb-4 text-center text-muted text-uppercase">Inscriptions (7 jours)</h4>
            <div style="position: relative; height: 250px;">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 3: Réclamations par Statut (Pie) -->
    <div class="col-12 col-md-6">
        <div class="stat-card h-100 p-4">
            <h4 class="h6 fw-bold mb-4 text-center text-muted text-uppercase">État des réclamations</h4>
            <div style="position: relative; height: 250px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 4: Réclamations par Catégorie (Bar) -->
    <div class="col-12 col-md-6">
        <div class="stat-card h-100 p-4">
            <h4 class="h6 fw-bold mb-4 text-center text-muted text-uppercase">Réclamations par Catégorie</h4>
            <div style="position: relative; height: 250px;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Charts Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
Chart.defaults.color = "#6b7280";

// 1. Roles Chart
new Chart(document.getElementById('rolesChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(['Admin', 'Gestionnaire', 'Reclamant']) ?>,
        datasets: [{
            data: [
                <?= $userStats['roles']['admin'] ?? 0 ?>,
                <?= $userStats['roles']['gestionnaire'] ?? 0 ?>,
                <?= $userStats['roles']['reclamant'] ?? 0 ?>
            ],
            backgroundColor: ['#345CFF', '#FFB84C', '#22c55e'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 15 } } },
        cutout: '60%'
    }
});

// 2. Weekly Chart
<?php
    $dates = [];
    $counts = [];
    for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $dates[] = date('d/m', strtotime($d));
        $counts[] = $userStats['weekly'][$d] ?? 0;
    }
?>
new Chart(document.getElementById('weeklyChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($dates) ?>,
        datasets: [{
            label: 'Nouveaux',
            data: <?= json_encode($counts) ?>,
            backgroundColor: '#345CFF',
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
    }
});

// 3. Status Chart
new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_column($statusDist, 'statut')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($statusDist, 'total')) ?>,
            backgroundColor: ['#FFB84C', '#345CFF', '#22c55e', '#ef4444', '#9ca3af'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 15 } } }
    }
});

// 4. Category Chart
new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($stats['par_categorie'], 'nom')) ?>,
        datasets: [{
            label: 'Total',
            data: <?= json_encode(array_column($stats['par_categorie'], 'total')) ?>,
            backgroundColor: '#22c55e',
            borderRadius: 4
        }]
    },
    options: {
        indexAxis: 'y', // Horizontal bar for categories reads better
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } }
    }
});
</script>
