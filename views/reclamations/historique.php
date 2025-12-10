<?php $pageTitle = 'Historique des Réclamations'; ?>

<!-- En-tête Frame Bleu -->
<div style="background: var(--reclam-blue); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom:30px;">
    <div style="display:flex; align-items:center; gap:15px;">
        <h1 style="margin:0;">🐾 Historique des Réclamations</h1>
    </div>
</div>

<!-- 🐾 TABLEAU DES RÉCLAMATIONS VIA GLOBAL CSS -->
<div class="table-container">
    <table class="modern-table">
        <thead>
        <tr>
            <th>Référence</th>
            <th>Date</th>
            <th>Objet</th>
            <th class="text-center">Urgence</th>
            <th>Catégorie</th>
            <th>Statut</th>
            <th class="text-end">Action</th>
        </tr>
        </thead>

        <tbody>
        <?php if (empty($reclamations)): ?>
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    <div class="d-flex flex-column align-items-center">
                        <i class="fa-regular fa-folder-open fa-3x mb-3 opacity-50"></i>
                        <span>Aucune réclamation trouvée dans l'historique.</span>
                        <a href="<?= BASE_URL ?>index.php?page=reclamation_nouvelle" class="btn btn-primary mt-3 rounded-pill px-4">Créer une réclamation</a>
                    </div>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($reclamations as $r): ?>
                <tr>
                    <!-- Référence -->
                    <td class="fw-bold text-dark">#<?= $r['id'] ?></td>

                    <!-- Date -->
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-semibold text-dark"><?= date('d M Y', strtotime($r['date_soumission'])) ?></span>
                            <span class="small text-muted"><?= date('H:i', strtotime($r['date_soumission'])) ?></span>
                        </div>
                    </td>

                    <!-- Objet (Plus pertinent que le client pour le client lui-même) -->
                    <td class="fw-medium text-dark">
                         <?= htmlspecialchars($r['objet'] ?? '') ?>
                    </td>

                    <!-- Urgence (Boules colorées) -->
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

                    <!-- Catégorie -->
                    <td>
                        <span class="badge bg-light text-dark border">
                            <?= htmlspecialchars($r['categorie_nom']) ?>
                        </span>
                    </td>

                    <!-- Statut (Badges Modernes) -->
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

                    <!-- Action -->
                    <td class="text-end">
                        <a href="<?= BASE_URL ?>index.php?page=reclamation_detail&id=<?= $r['id'] ?>"
                           class="btn btn-sm btn-light rounded-circle shadow-sm"
                           title="Voir les détails"
                           data-bs-toggle="tooltip">
                            <i class="fa-solid fa-chevron-right text-muted"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    // Initialize Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
