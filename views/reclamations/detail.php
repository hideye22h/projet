<?php $pageTitle = 'Détail réclamation #' . $reclamation['id']; ?>

<div class="row g-4">
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold"><?= htmlspecialchars($reclamation['objet']) ?></div>
                    <div class="small text-muted">
                        Envoyée par <?= htmlspecialchars($reclamation['user_nom']) ?>
                        (<?= htmlspecialchars($reclamation['user_email']) ?>)
                        le <?= date('d/m/Y H:i', strtotime($reclamation['date_soumission'])) ?>
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($reclamation['categorie_nom']) ?></span>
                    <?php
                    $badge = match ($reclamation['statut']) {
                        'En attente' => 'warning',
                        'En cours' => 'info',
                        'Acceptée' => 'success',
                        'Fermée' => 'secondary',
                        default => 'light',
                    };
                    ?>
                    <div><span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($reclamation['statut']) ?></span></div>
                </div>
            </div>
            <div class="card-body">
                <h6 class="text-muted">Description</h6>
                <p><?= nl2br(htmlspecialchars($reclamation['description'])) ?></p>

                <h6 class="text-muted mt-4">Pièces jointes</h6>
                <?php if (empty($pieces)): ?>
                    <p class="text-muted small mb-0">Aucune pièce jointe.</p>
                <?php else: ?>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($pieces as $p): ?>
                            <?php
                            $fileUrl = BASE_URL . '../uploads/' . $p['fichier'];
                            $ext = strtolower(pathinfo($p['fichier'], PATHINFO_EXTENSION));
                            ?>
                            <a href="<?= $fileUrl ?>" target="_blank"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="fa fa-file-<?= ($ext === 'pdf') ? 'pdf' : 'image' ?> me-1"></i>
                                <?= htmlspecialchars($p['fichier']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header fw-semibold">
                Discussion
            </div>
            <div class="card-body">
                <div class="comment-thread mb-3">
                    <?php if (empty($commentaires)): ?>
                        <p class="text-muted small mb-0">
                            Aucun message pour le moment. Soyez le premier à répondre.
                        </p>
                    <?php else: ?>
                        <?php foreach ($commentaires as $c): ?>
                            <div class="comment-item mb-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong><?= htmlspecialchars($c['user_nom']) ?></strong>
                                        <span class="badge bg-light text-dark ms-2">
                                            <?= htmlspecialchars($c['role']) ?>
                                        </span>
                                    </div>
                                    <div class="small text-muted">
                                        <?= date('d/m/Y H:i', strtotime($c['date'])) ?>
                                    </div>
                                </div>
                                <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($c['message'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <form method="post" class="vstack gap-2">
                    <label class="form-label">Nouveau message</label>
                    <textarea name="message" rows="3" class="form-control"
                              placeholder="Répondez ou demandez des précisions..."></textarea>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <?php if (in_array($user['role'], ['gestionnaire', 'admin'], true)): ?>
                            <div class="d-flex align-items-center gap-2">
                                <label class="form-label mb-0 me-2 small text-muted">Changer le statut</label>
                                <select name="statut" class="form-select form-select-sm w-auto">
                                    <?php
                                    $statuts = ['En attente', 'En cours', 'Acceptée', 'Fermée'];
                                    foreach ($statuts as $s): ?>
                                        <option value="<?= $s ?>" <?= ($reclamation['statut'] === $s) ? 'selected' : '' ?>>
                                            <?= $s ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-paper-plane me-2"></i>Envoyer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border-0">
            <div class="card-header fw-semibold">
                Informations réclamation
            </div>
            <div class="card-body small">
                <dl class="row mb-0">
                    <dt class="col-5">ID</dt>
                    <dd class="col-7">#<?= $reclamation['id'] ?></dd>

                    <dt class="col-5">Client</dt>
                    <dd class="col-7"><?= htmlspecialchars($reclamation['user_nom']) ?></dd>

                    <dt class="col-5">Email</dt>
                    <dd class="col-7"><?= htmlspecialchars($reclamation['user_email']) ?></dd>

                    <dt class="col-5">Catégorie</dt>
                    <dd class="col-7"><?= htmlspecialchars($reclamation['categorie_nom']) ?></dd>

                    <dt class="col-5">Statut</dt>
                    <dd class="col-7"><?= htmlspecialchars($reclamation['statut']) ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>


