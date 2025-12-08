<?php $pageTitle = 'Nouvelle réclamation'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header fw-semibold">
                Soumettre une réclamation
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" class="vstack gap-3">
                    <div>
                        <label class="form-label">Objet</label>
                        <input type="text" name="objet" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Catégorie</label>
                        <select name="categorie_id" class="form-select" required>
                            <option value="">Choisir...</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="5" class="form-control" required
                                  placeholder="Décrivez votre réclamation de manière précise..."></textarea>
                    </div>
                    <div>
                        <label class="form-label">Pièces jointes (images/PDF)</label>
                        <input type="file" name="pieces[]" class="form-control" multiple
                               accept=".jpg,.jpeg,.png,.gif,.pdf">
                        <div class="form-text">
                            Vous pouvez ajouter des photos, captures d’écran ou documents PDF.
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?= BASE_URL ?>index.php?page=dashboard" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-paper-plane me-2"></i>Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


