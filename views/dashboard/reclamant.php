<?php
$pageTitle = 'Dashboard Réclamant';
?>

<div class="row mb-5">
    <div class="col-12">
        <h1 class="h3 fw-bold text-dark mb-1">Bonjour, <?= htmlspecialchars($user['nom']) ?> 👋</h1>
        <p class="text-muted">Voici un aperçu de vos réclamations récentes.</p>
    </div>
</div>

<!-- Widgets Stats -->
<div class="row g-4 mb-5">
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-icon bg-icon-blue">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <div class="stat-value"><?= $stats['total'] ?></div>
                <div class="stat-label">Total Réclamations</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-icon bg-icon-orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-value"><?= $stats['en_cours'] ?></div>
                <div class="stat-label">En cours de traitement</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-icon bg-icon-green">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div class="stat-value"><?= $stats['fermee'] ?></div>
                <div class="stat-label">Réclamations fermées</div>
            </div>
        </div>
    </div>
</div>

<!-- Action Rapide & Historique -->
<div class="row g-4">
    <!-- Action Rapide -->
    <div class="col-12 col-xl-4 order-xl-2">
        <div class="action-card h-100 d-flex flex-column justify-content-center text-center">
            <div class="bg-white p-3 rounded-circle shadow-sm d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="fa-solid fa-pen-to-square text-primary fs-2"></i>
            </div>
            <h3 class="mb-2">Une nouvelle demande ?</h3>
            <p class="mb-4">Signalez un problème ou une réclamation concernant l’hôpital ou l’hôtel pour animaux.</p>
            <div>
                <a href="<?= BASE_URL ?>index.php?page=reclamation_nouvelle" class="btn-action">
                    <i class="fa-solid fa-plus"></i>
                    Créer une réclamation
                </a>
            </div>

            <!-- Décoration de fond -->
            <i class="fa-solid fa-paw position-absolute" style="font-size: 10rem; opacity: 0.1; bottom: -2rem; right: -2rem; transform: rotate(-15deg);"></i>
        </div>
    </div>

    <!-- Historique Récent -->
    <div class="col-12 col-xl-8 order-xl-1">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="h5 fw-bold mb-0">Réclamations récentes</h4>
        </div>

        <div class="table-container">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Objet</th>
                        <th>Catégorie</th>
                        <th>Urgence</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reclamations)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-regular fa-folder-open fa-2x mb-3 d-block"></i>
                                Aucune réclamation pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        // Afficher seulement les 5 dernières
                        $recent = array_slice($reclamations, 0, 5);
                        foreach ($recent as $r):
                            $badgeClass = match ($r['statut']) {
                                'En attente' => 'status-warning',
                                'En cours' => 'status-info',
                                'Acceptée' => 'status-success',
                                'Fermée', 'Refusée' => 'status-secondary',
                                default => 'status-secondary',
                            };
                        ?>
                            <tr>
                                <td class="fw-semibold text-muted">#<?= $r['id'] ?></td>
                                <td class="fw-medium text-dark"><?= htmlspecialchars($r['objet']) ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($r['categorie_nom']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $prio = $r['priorite'] ?? 'low';
                                    $prioColor = match ($prio) {
                                        'high' => 'text-danger',
                                        'medium' => 'text-warning',
                                        'low' => 'text-success',
                                        default => 'text-secondary'
                                    };
                                    $prioTitle = match ($prio) {
                                        'high' => 'Urgente',
                                        'medium' => 'Moyenne',
                                        'low' => 'Normale',
                                        default => 'Normale'
                                    };
                                    ?>
                                    <i class="fa-solid fa-circle <?= $prioColor ?>" title="<?= $prioTitle ?>" data-bs-toggle="tooltip"></i>
                                </td>
                                <td>
                                    <span class="status-badge <?= $badgeClass ?>">
                                        <?= htmlspecialchars($r['statut']) ?>
                                    </span>
                                </td>
                                <td class="text-muted small">
                                    <?= date('d M Y', strtotime($r['date_soumission'])) ?>
                                </td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>index.php?page=reclamation_detail&id=<?= $r['id'] ?>"
                                        class="btn btn-sm btn-light rounded-circle"
                                        title="Voir détails">
                                        <i class="fa-solid fa-chevron-right text-muted"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>