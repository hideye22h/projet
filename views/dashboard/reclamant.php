<?php $pageTitle = 'Dashboard Réclamant'; ?>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm border-0 gradient-card">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="fa fa-plus-circle me-2"></i>Nouvelle réclamation</h5>
                <p class="card-text text-muted small">
                    Signalez un problème ou une réclamation concernant l’hôpital / l’hôtel pour animaux.
                </p>
                <a href="<?= BASE_URL ?>index.php?page=reclamation_nouvelle" class="btn btn-light btn-sm">
                    Créer une réclamation
                </a>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Mes réclamations</span>
                <span class="badge bg-primary"><?= count($reclamations) ?></span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Objet</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($reclamations)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Aucune réclamation pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reclamations as $r): ?>
                            <tr>
                                <td>#<?= $r['id'] ?></td>
                                <td><?= htmlspecialchars($r['objet']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($r['categorie_nom']) ?></span></td>
                                <td>
                                    <?php
                                    $badge = match ($r['statut']) {
                                        'En attente' => 'warning',
                                        'En cours' => 'info',
                                        'Acceptée' => 'success',
                                        'Fermée' => 'secondary',
                                        default => 'light',
                                    };
                                    ?>
                                    <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($r['statut']) ?></span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($r['date_soumission'])) ?></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>index.php?page=reclamation_detail&id=<?= $r['id'] ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        Détails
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
</div>


