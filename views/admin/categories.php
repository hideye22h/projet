<?php $pageTitle = 'Gestion des catégories'; ?>

<!-- 1. Bannière de Titre (Standardisée) -->
<div style="background: var(--reclam-blue); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom: 2rem;">
    <div style="display:flex; align-items:center; gap:15px;">
        <h1 style="margin:0;">🐾 Gestion des Catégories</h1>
    </div>
</div>

<!-- 2. Formulaire d'Ajout (Barre Flottante) -->
<div class="d-flex justify-content-center mb-5" style="margin-top: -1rem;">
    <form method="post" class="shadow-lg rounded-pill p-2 bg-white d-flex align-items-center gap-2" style="width: 100%; max-width: 600px;">
        <input type="text" name="nom" class="form-control border-0 rounded-pill px-4" 
               placeholder="Ajouter une nouvelle catégorie..." required style="box-shadow: none; font-size: 1.1rem;">
        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold flex-shrink-0 shadow-sm" style="background-color: var(--reclam-blue); border: none;">
            <i class="fa-solid fa-plus"></i> <span class="d-none d-sm-inline ms-1">Ajouter</span>
        </button>
    </form>
</div>

<?php if (!empty($message)): ?>
    <div class="d-flex justify-content-center mb-4">
        <div class="alert alert-info py-2 px-4 rounded-pill shadow-sm border-0 d-inline-flex align-items-center">
            <i class="fa-solid fa-check-circle me-2"></i> <?= htmlspecialchars($message) ?>
        </div>
    </div>
<?php endif; ?>

<!-- 2. Grille des Catégories -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="h5 fw-bold text-dark mb-0 ps-2 border-start border-4 border-primary">Liste des catégories (<?= count($categories) ?>)</h2>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
    <?php 
    $colors = [
        ['bg' => 'bg-primary-subtle', 'text' => 'text-primary'],
        ['bg' => 'bg-success-subtle', 'text' => 'text-success'],
        ['bg' => 'bg-warning-subtle', 'text' => 'text-warning'],
        ['bg' => 'bg-info-subtle', 'text' => 'text-info'],
        ['bg' => 'bg-danger-subtle', 'text' => 'text-danger'],
        ['bg' => 'bg-secondary-subtle', 'text' => 'text-secondary']
    ];
    $i = 0;
    foreach ($categories as $c): 
        $theme = $colors[$i % count($colors)];
        $i++;
    ?>
        <div class="col">
            <div class="card category-card h-100 border-0 shadow-sm rounded-4 text-center position-relative overflow-hidden group">
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center gap-3">
                    
                    <!-- Icône (Couleur Dynamique) -->
                    <div class="icon-box <?= $theme['bg'] ?> <?= $theme['text'] ?> rounded-circle d-flex align-items-center justify-content-center mb-2" 
                         style="width: 60px; height: 60px; transition: all 0.3s ease;">
                        <i class="fa-solid fa-tag fs-4"></i>
                    </div>
                    
                    <!-- Nom -->
                    <h3 class="h6 fw-bold text-dark mb-0 text-truncate w-100" title="<?= htmlspecialchars($c['nom']) ?>">
                        <?= htmlspecialchars($c['nom']) ?>
                    </h3>

                    <!-- Actions (Delete) -->
                    <form method="post" class="position-absolute top-0 end-0 m-3 opacity-0 action-btn" style="transition: opacity 0.3s;">
                        <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-white text-danger border shadow-sm rounded-circle d-flex align-items-center justify-content-center" 
                                style="width: 32px; height: 32px;"
                                onclick="return confirm('Supprimer la catégorie « <?= htmlspecialchars($c['nom']) ?> » ?');">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
                
                <!-- ID discret en bas -->
                <div class="card-footer bg-transparent border-0 pt-0 pb-3 text-muted x-small opacity-50">
                    #<?= $c['id'] ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<style>
    .category-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: default;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }

    .category-card:hover .icon-box {
        background-color: var(--reclam-blue) !important;
        color: white !important;
        transform: scale(1.1);
    }

    .category-card:hover .action-btn {
        opacity: 1 !important;
    }

    /* Input focus style for the header */
    .form-control:focus {
        box-shadow: none;
        border-color: transparent;
        outline: 2px solid rgba(255,255,255,0.5);
    }
</style>
