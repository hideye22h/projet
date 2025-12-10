<?php
// Assurez-vous que $reclamations, $statusData, $categoryData, $catStats, $user sont passés depuis le controller
$pageTitle = 'Dashboard Gestionnaire';
?>

<div class="row mb-5">
    <div class="col-12">
        <h1 class="h3 fw-bold text-dark mb-1">Bienvenue, <?= htmlspecialchars($user['nom']) ?> 👋</h1>
        <p class="text-muted">Dashboard Gestionnaire, voici vos statistiques.</p>
    </div>
</div>

<!-- Widgets Stats -->
<div class="row g-4 mb-5">
    <!-- Total Réclamations -->
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-icon bg-icon-blue">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <div class="stat-value"><?= $catStats['total'] ?? 0 ?></div>
                <div class="stat-label">Total Réclamations</div>
            </div>
        </div>
    </div>
    
    <!-- En cours -->
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-icon bg-icon-orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <!-- On combine 'active_grouped' qui est (En cours + En attente) ou juste 'en_cours' selon ce qui est dispo -->
                <div class="stat-value"><?= $catStats['active_grouped'] ?? ($catStats['en_cours'] ?? 0) ?></div>
                <div class="stat-label">En cours / En attente</div>
            </div>
        </div>
    </div>

    <!-- Fermées -->
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-icon bg-icon-green">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div class="stat-value"><?= $catStats['fermees'] ?? 0 ?></div>
                <div class="stat-label">Réclamations Fermées</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4">
    <!-- Graphique Répartition par Statut (Pie) -->
    <div class="col-12 col-lg-6">
        <div class="stat-card h-100 p-4">
            <h4 class="h5 fw-bold mb-4 text-center">Répartition par statut</h4>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Graphique Répartition par Catégorie (Bar) -->
    <div class="col-12 col-lg-6">
        <div class="stat-card h-100 p-4">
            <h4 class="h5 fw-bold mb-4 text-center">Répartition par catégorie</h4>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// --- Config commune pour le style moderne ---
Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
Chart.defaults.color = "#6b7280";
Chart.defaults.scale.grid.color = "rgba(0,0,0,0.05)";

// --- Graphique Statut (Pie) ---
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut', // Plus moderne que Pie
    data: {
        labels: <?= json_encode(array_column($statusData, 'statut')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($statusData, 'total')) ?>,
            backgroundColor: [
                '#FFB84C', // Orange (Attente)
                '#345CFF', // Blue (En cours)
                '#22c55e', // Green (Acceptée/Fermée)
                '#ef4444', // Red (Refusée)
                '#9ca3af'  // Grey
            ],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { usePointStyle: true, padding: 20 }
            }
        },
        cutout: '60%'
    }
});

// --- Graphique Catégorie (Bar) ---
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($categoryData, 'categorie')) ?>,
        datasets: [{
            label: 'Nombre de réclamations',
            data: <?= json_encode(array_column($categoryData, 'total')) ?>,
            backgroundColor: '#345CFF',
            borderRadius: 6,
            barThickness: 30
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { borderDash: [2, 2] }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});
</script>
