<?php $pageTitle = 'Dashboard Gestionnaire'; ?>

<div class="row g-4">
    <div class="col-12 col-xl-3">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header fw-semibold">Filtres</div>
            <div class="card-body">
                <form method="get" class="vstack gap-3">
                    <input type="hidden" name="page" value="dashboard">
                    <div>
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            <option value="">Tous</option>
                            <?php
                            $statuts = ['En attente', 'En cours', 'Acceptée', 'Fermée'];
                            foreach ($statuts as $s):
                                ?>
                                <option value="<?= $s ?>" <?= ($statut === $s) ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Date min</label>
                        <input type="date" name="date_min" class="form-control"
                               value="<?= htmlspecialchars($dateMin ?? '') ?>">
                    </div>
                    <div>
                        <label class="form-label">Date max</label>
                        <input type="date" name="date_max" class="form-control"
                               value="<?= htmlspecialchars($dateMax ?? '') ?>">
                    </div>
                    <div>
                        <label class="form-label">Catégorie</label>
                        <select name="categorie_id" class="form-select">
                            <option value="">Toutes</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($categorieId == $c['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="fa fa-filter me-2"></i>Appliquer
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-9">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Toutes les réclamations</span>
                <span class="badge bg-primary"><?= count($reclamations) ?></span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Objet</th>
                        <th>Client</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($reclamations)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Aucune réclamation ne correspond aux filtres.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reclamations as $r): ?>
                            <tr>
                                <td>#<?= $r['id'] ?></td>
                                <td><?= htmlspecialchars($r['objet']) ?></td>
                                <td><?= htmlspecialchars($r['user_nom']) ?></td>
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
                                        Traiter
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


