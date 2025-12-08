<?php $pageTitle = 'Dashboard Admin'; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-circle bg-primary-subtle text-primary me-3">
                    <i class="fa fa-list"></i>
                </div>
                <div>
                    <div class="small text-muted text-uppercase">Total réclamations</div>
                    <div class="h4 mb-0"><?= $stats['total'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-circle bg-info-subtle text-info me-3">
                    <i class="fa fa-spinner"></i>
                </div>
                <div>
                    <div class="small text-muted text-uppercase">En cours</div>
                    <div class="h4 mb-0"><?= $stats['en_cours'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 stat-card">
            <div class="card-body d-flex align-items-center">
                <div class="icon-circle bg-success-subtle text-success me-3">
                    <i class="fa fa-check-circle"></i>
                </div>
                <div>
                    <div class="small text-muted text-uppercase">Fermées</div>
                    <div class="h4 mb-0"><?= $stats['fermees'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-12 col-xl-6">
        <div class="card shadow-sm border-0">
            <div class="card-header fw-semibold">
                Répartition par catégorie
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($stats['par_categorie'] as $c): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($c['nom']) ?></span>
                        <span class="badge bg-primary rounded-pill"><?= $c['total'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="col-12 col-xl-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header fw-semibold">
                Raccourcis d’administration
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= BASE_URL ?>index.php?page=admin_users" class="btn btn-outline-primary">
                        <i class="fa fa-users me-2"></i>Gérer les utilisateurs
                    </a>
                    <a href="<?= BASE_URL ?>index.php?page=admin_categories" class="btn btn-outline-secondary">
                        <i class="fa fa-tags me-2"></i>Gérer les catégories
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


