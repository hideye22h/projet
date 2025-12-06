<?php $pageTitle = 'Gestion des catégories'; ?>

<div class="row g-4">
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border-0">
            <div class="card-header fw-semibold">
                Nouvelle catégorie
            </div>
            <div class="card-body">
                <?php if (!empty($message)): ?>
                    <div class="alert alert-info py-2 small"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>
                <form method="post" class="vstack gap-2">
                    <div>
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">
                        <i class="fa fa-plus me-2"></i>Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0">
            <div class="card-header fw-semibold">
                Liste des catégories
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($categories as $c): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($c['nom']) ?></span>
                        <form method="post" class="mb-0">
                            <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Supprimer cette catégorie ?');">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>


