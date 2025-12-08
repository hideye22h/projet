<?php $pageTitle = 'Réclamations'; ?>

<style>
/* ---------------------------
   STYLE CUTE VÉTÉRINAIRE 🐾💙
----------------------------*/


/* Couleurs */
:root {
    --blue-pastel: #A7C7E7;
    --blue-soft: #8BB8E8;
    --mint-soft: #C9F2E7;
    --text-dark: #2d4654;
    --card-bg: #ffffff;
    --border-soft: rgba(0,0,0,0.07);
}

/* Cartes filtres */
.filters-box {
    background: var(--card-bg);
    padding: 20px;
    border-radius: 16px;
    border: 1px solid var(--border-soft);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: 0.2s;
}

.filters-box:hover {
    transform: translateY(-3px);
}

/* Titres filtres */
.filters-box label {
    font-weight: 600;
    color: var(--text-dark);
}

/* Inputs */
.form-select, .form-control {
    border-radius: 12px;
    border: 1px solid var(--border-soft);
}

.form-select:focus, .form-control:focus {
    border-color: var(--blue-soft);
    box-shadow: 0 0 0 0.15rem rgba(135,180,230,0.35);
}

/* Bouton appliquer */
.btn-cute {
    background: var(--blue-soft);
    color: white;
    font-weight: 600;
    padding: 10px 16px;
    border-radius: 12px;
    border: none;
}

.btn-cute:hover {
    background: var(--blue-pastel);
    color: #123;
}

/* Carte tableau */
.card-cute {
    border-radius: 16px;
    border: 1px solid var(--border-soft);
    box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    overflow: hidden;
}

/* Header tableau */
.card-cute .card-header {
    background: var(--blue-pastel);
    color: #123;
    font-weight: 600;
    font-size: 1.05rem;
    padding: 14px 20px;
}

/* Tableau */
.table-cute thead {
    background: #f1f7ff;
}

.table-cute thead th {
    color: var(--text-dark);
    font-weight: 600;
}

.table-cute tbody tr {
    border-bottom: 1px solid var(--border-soft);
}

.table-cute tbody tr:hover {
    background: #eef6ff;
    transition: 0.2s;
}

/* Badges cute */
.badge-cute {
    padding: 0.45rem 0.7rem;
    border-radius: 10px;
    font-size: 0.8rem;
    font-weight: 600;
}

/* Couleurs des statuts */
.badge-attente  { background: #FFE8A8; color:#6a4c00; }
.badge-encours  { background: #A7C7E7; color:#123; }
.badge-acceptee { background: #C9F2E7; color:#115; }
.badge-fermee   { background: #D6D6D6; color:#333; }

/* Catégories */
.badge-cat {
    background: var(--mint-soft);
    color: #125;
    border-radius: 10px;
}

/* Bouton traiter */
.btn-outline-primary {
    border-radius: 10px;
    font-weight: 600;
}
</style>
<div style="background: linear-gradient(90deg, #6dd5fa, #2980b9); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom:30px;">
    <div style="display:flex; align-items:center; gap:15px;">
        <h1 style="margin:0;">🐾 Gestion des Réclamations – Vétérinaire</h1>
    </div>
</div>
<?php if (!isset($_GET['is_seen'])): ?>
<div class="filters-box mb-4">
    <form method="get" class="row g-3">
        <input type="hidden" name="page" value="reclamations">

        <div class="col-md-3">
            <label class="form-label">🐾 Statut</label>
            <select name="statut" class="form-select">
                <option value="">Tous</option>
                <?php
                $statuts = ['En attente', 'En cours', 'Acceptée', 'Fermée'];
                foreach ($statuts as $s): ?>
                    <option value="<?= $s ?>" <?= ($statut === $s) ? 'selected' : '' ?>>
                        <?= $s ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">🐶 Catégorie</label>
            <select name="categorie_id" class="form-select">
                <option value="">Toutes</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($categorieId == $c['id']) ? 'selected' : '' ?> >
                        <?= htmlspecialchars($c['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">📅 Date min</label>
            <input type="date" name="date_min" class="form-control"
                   value="<?= htmlspecialchars($dateMin ?? '') ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">📅 Date max</label>
            <input type="date" name="date_max" class="form-control"
                   value="<?= htmlspecialchars($dateMax ?? '') ?>">
        </div>

        <div class="col-12">
            <button class="btn-cute w-100" type="submit">
                <i class="fa fa-filter me-2"></i> Appliquer les filtres
            </button>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- 🐾 TABLEAU DES RÉCLAMATIONS -->
<div class="card-cute mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>🐾 Toutes les réclamations</span>
        <span class="badge bg-primary"><?= count($reclamations) ?></span>
    </div>

    <div class="table-responsive">
        <table class="table table-cute table-hover align-middle mb-0">
            <thead>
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

                        <td>
                            <span class="badge badge-cute badge-cat">
                                <?= htmlspecialchars($r['categorie_nom']) ?>
                            </span>
                        </td>

                        <td>
                            <?php
                            $class = match ($r['statut']) {
                                'En attente' => 'badge-attente',
                                'En cours' => 'badge-encours',
                                'Acceptée' => 'badge-acceptee',
                                'Fermée' => 'badge-fermee',
                                default => 'badge-secondary',
                            };
                            ?>
                            <span class="badge badge-cute <?= $class ?>">
                                <?= htmlspecialchars($r['statut']) ?>
                            </span>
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
