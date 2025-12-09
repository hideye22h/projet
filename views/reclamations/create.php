<?php $pageTitle = 'Nouvelle réclamation'; ?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">

        <div class="text-center mb-4 d-flex justify-content-center align-items-center gap-3">
            <div class="bg-white p-2 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="fa-solid fa-pen-to-square text-primary fs-4"></i>
            </div>
            <h1 class="h3 fw-bold text-dark mb-0">Soumettre une réclamation</h1>
        </div>
        <p class="text-center text-muted mb-4">Nous sommes là pour vous aider. Dites-nous tout.</p>

        <div class="card hover-card border-0">
            <div class="card-body p-4 p-md-5">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" class="vstack gap-4">

                    <!-- Objet -->
                    <div>
                        <label class="form-label small text-muted fw-bold ms-3 mb-1">OBJET DE LA DEMANDE</label>
                        <input type="text" name="objet" class="form-control custom-input" required placeholder="Ex: Problème de facturation...">
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <label class="form-label small text-muted fw-bold ms-3 mb-1">CATÉGORIE</label>
                        <select name="categorie_id" class="form-select custom-input" required>
                            <option value="">Sélectionnez une catégorie...</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Priorité (Simulée pour le design) -->
                    <div>
                        <label class="form-label small text-muted fw-bold ms-3 mb-2 d-block">NIVEAU D'URGENCE</label>
                        <div class="priority-selector d-flex gap-2 flex-wrap">
                            <input type="radio" name="priorite" id="p_low" value="low" checked>
                            <label for="p_low">🟢 Normale</label>

                            <input type="radio" name="priorite" id="p_medium" value="medium">
                            <label for="p_medium">🟡 Moyenne</label>

                            <input type="radio" name="priorite" id="p_high" value="high">
                            <label for="p_high">🔴 Haute</label>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="form-label small text-muted fw-bold ms-3 mb-1">DESCRIPTION DÉTAILLÉE</label>
                        <textarea name="description" rows="6" class="form-control custom-input custom-textarea" required
                            placeholder="Décrivez votre problème avec le plus de détails possible..."></textarea>
                    </div>

                    <!-- Upload Drag & Drop -->
                    <div>
                        <label class="form-label small text-muted fw-bold ms-3 mb-1">PIÈCES JOINTES</label>
                        <div class="upload-zone" id="dropZone">
                            <input type="file" name="pieces[]" id="fileInput" class="d-none" multiple accept=".jpg,.jpeg,.png,.gif,.pdf">
                            <div class="upload-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <h6 class="fw-bold mb-1">Glissez vos fichiers ici</h6>
                            <p class="text-muted small mb-3">ou cliquez pour parcourir</p>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="document.getElementById('fileInput').click()">
                                Choisir des fichiers
                            </button>
                            <div id="fileList" class="mt-3 text-start small text-muted"></div>
                        </div>
                    </div>

                    <hr class="my-2 opacity-10">

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= BASE_URL ?>index.php?page=dashboard" class="text-decoration-none text-muted fw-medium px-3">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fa-solid fa-paper-plane me-2"></i>Envoyer la réclamation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Script simple pour l'aperçu des fichiers
    document.getElementById('fileInput').addEventListener('change', function(e) {
        const list = document.getElementById('fileList');
        list.innerHTML = '';
        for (let i = 0; i < this.files.length; i++) {
            list.innerHTML += '<div><i class="fa-solid fa-file me-2"></i>' + this.files[i].name + '</div>';
        }
    });
</script>