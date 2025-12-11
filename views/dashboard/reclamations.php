<?php $pageTitle = 'Gestion des Réclamations'; ?>

<!-- En-tête -->
<div style="background: var(--reclam-blue); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom: 2rem;">
    <div style="display:flex; align-items:center; gap:15px;">
        <h1 style="margin:0;">🐾 Gestion des Réclamations</h1>
    </div>
</div>

<!-- Filtres (Encapsulés) -->
<div class="mb-5 bg-white p-4 rounded-4 shadow-sm">
    <form method="get" class="row g-3 align-items-end">
        <input type="hidden" name="page" value="reclamations">
        
        <!-- Statut -->
        <div class="col-md-2">
            <label class="form-label small text-muted fw-bold text-uppercase mb-1">Statut</label>
            <select name="statut" class="form-select bg-light border-0 shadow-none text-dark rounded-3">
                <option value="">Tous</option>
                <?php
                $statuts = ['En attente', 'En cours', 'Acceptée', 'Fermée'];
                foreach ($statuts as $s): ?>
                    <option value="<?= $s ?>" <?= ($statut === $s) ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Catégorie -->
        <div class="col-md-3">
            <label class="form-label small text-muted fw-bold text-uppercase mb-1">Catégorie</label>
            <select name="categorie_id" class="form-select bg-light border-0 shadow-none text-dark rounded-3">
                <option value="">Toutes</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($categorieId == $c['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Urgence (Nouveau filtre) -->
        <div class="col-md-2">
            <label class="form-label small text-muted fw-bold text-uppercase mb-1">Urgence</label>
            <select name="priorite" class="form-select bg-light border-0 shadow-none text-dark rounded-3">
                <option value="">Toutes</option>
                <option value="low" <?= ($priorite === 'low') ? 'selected' : '' ?>>Normale</option>
                <option value="medium" <?= ($priorite === 'medium') ? 'selected' : '' ?>>Moyenne</option>
                <option value="high" <?= ($priorite === 'high') ? 'selected' : '' ?>>Urgente</option>
            </select>
        </div>

        <!-- Dates -->
        <div class="col-md-2">
            <label class="form-label small text-muted fw-bold text-uppercase mb-1">Date Min</label>
            <input type="date" name="date_min" class="form-control bg-light border-0 shadow-none text-dark rounded-3" value="<?= htmlspecialchars($dateMin ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted fw-bold text-uppercase mb-1">Date Max</label>
            <input type="date" name="date_max" class="form-control bg-light border-0 shadow-none text-dark rounded-3" value="<?= htmlspecialchars($dateMax ?? '') ?>">
        </div>

        <!-- Bouton Appliquer -->
        <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-100 rounded-3 shadow-none fw-bold" style="background-color: var(--reclam-blue); border:none; height: 38px;">
                <i class="fa fa-filter"></i>
            </button>
        </div>
    </form>
</div>

<!-- Liste des réclamations (Row Cards) -->
<div class="table-container">
    <table class="modern-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Objet</th>
                <th>Catégorie</th>
                <th class="text-center">Urgence</th>
                <th>Statut</th>
                <th>Date</th>
                <th></th> <!-- Action -->
            </tr>
        </thead>
        <tbody>
            <?php if (empty($reclamations)): ?>
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="fa-regular fa-folder-open fa-2x mb-3 d-block opacity-50"></i>
                        Aucune réclamation trouvée.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($reclamations as $r): ?>
                    <tr>
                        <!-- ID -->
                        <td class="fw-bold text-muted">#<?= $r['id'] ?></td>

                        <!-- Client -->
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    <?= strtoupper(substr($r['user_nom'], 0, 1)) ?>
                                </div>
                                <span class="fw-medium text-dark"><?= htmlspecialchars($r['user_nom']) ?></span>
                            </div>
                        </td>

                        <!-- Objet -->
                        <td class="fw-medium text-dark text-truncate" style="max-width: 200px;">
                            <?= htmlspecialchars($r['objet']) ?>
                        </td>

                        <!-- Catégorie -->
                        <td>
                            <span class="badge bg-light text-dark border fw-normal">
                                <?= htmlspecialchars($r['categorie_nom']) ?>
                            </span>
                        </td>

                        <!-- Urgence -->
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

                        <!-- Statut -->
                        <td>
                            <?php
                            $badgeClass = match ($r['statut']) {
                                'En attente' => 'status-warning',
                                'En cours' => 'status-info',
                                'Acceptée' => 'status-success',
                                'Fermée', 'Refusée' => 'status-secondary',
                                default => 'status-secondary',
                            };
                            ?>
                            <span class="status-badge <?= $badgeClass ?>">
                                <?= htmlspecialchars($r['statut']) ?>
                            </span>
                        </td>

                        <!-- Date -->
                        <td class="text-muted small">
                            <?= date('d M Y', strtotime($r['date_soumission'])) ?>
                        </td>

                        <td class="text-end">
                            <?php 
                            // Check user role via global or session if not passed directly
                            $currentUserRole = $_SESSION['user']['role'] ?? ''; 
                            ?>
                            
                            <?php if ($currentUserRole === 'gestionnaire'): ?>
                                <!-- Agent: Link to Details (Discussion) -->
                                <a href="<?= BASE_URL ?>index.php?page=reclamation_detail&id=<?= $r['id'] ?>" 
                                   class="btn btn-sm btn-light text-primary rounded-circle shadow-sm"
                                   title="Voir la discussion"
                                   style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            <?php else: ?>
                                <!-- Admin: Print Report -->
                                <a href="<?= BASE_URL ?>../public/imprimer_rapport.php?id=<?= $r['id'] ?>" target="_blank"
                                   class="btn btn-sm btn-primary rounded-circle shadow-sm text-white"
                                   title="Imprimer le rapport"
                                   style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; background-color: var(--reclam-blue); border:none;">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    // Tooltips bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
