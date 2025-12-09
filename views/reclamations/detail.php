<?php $pageTitle = 'Détail réclamation #' . $reclamation['id']; ?>

<div class="row g-4 h-100">
    <!-- Colonne principale (Gauche) -->
    <div class="col-12 col-xl-8 d-flex flex-column gap-4">

        <!-- Timeline Status -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="timeline-container mb-0">
                    <?php
                    $steps = ['En attente', 'En cours', 'Acceptée', 'Fermée'];
                    $currentStatus = $reclamation['statut'];

                    $progress = 0;
                    $activeIndex = 0;
                    foreach ($steps as $index => $step) {
                        if ($step === $currentStatus) {
                            $activeIndex = $index;
                            $progress = ($index / (count($steps) - 1)) * 100;
                            break;
                        }
                    }
                    ?>
                    <div class="timeline-progress">
                        <div class="timeline-progress-bar" style="width: <?= $progress ?>%;"></div>
                    </div>
                    <div class="timeline-steps">
                        <?php foreach ($steps as $index => $step):
                            $isActive = $index <= $activeIndex;
                            $isCompleted = $index < $activeIndex;
                        ?>
                            <div class="text-center" style="width: 80px;">
                                <div class="timeline-step mx-auto mb-2 <?= $isActive ? 'active' : '' ?> <?= $isCompleted ? 'completed' : '' ?>">
                                    <?php if ($isCompleted): ?>
                                        <i class="fa fa-check"></i>
                                    <?php elseif ($index === count($steps) - 1): ?>
                                        <i class="fa fa-paw"></i>
                                    <?php else: ?>
                                        <?= $index + 1 ?>
                                    <?php endif; ?>
                                </div>
                                <div class="small fw-semibold" style="color: var(--reclam-blue);"><?= $step ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations Clés (Horizontal) -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted small mb-3">INFORMATIONS CLÉS</h6>
                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <div class="text-muted small mb-1">Référence</div>
                        <div class="fw-bold font-monospace">#<?= $reclamation['id'] ?></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-muted small mb-1">Demandeur</div>
                        <div class="fw-bold text-truncate"><?= htmlspecialchars($reclamation['user_nom']) ?></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-muted small mb-1">Catégorie</div>
                        <div class="fw-semibold text-primary"><?= htmlspecialchars($reclamation['categorie_nom']) ?></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-muted small mb-1">Statut actuel</div>
                        <?php
                        $statusClass = match ($reclamation['statut']) {
                            'En attente' => 'status-warning',
                            'En cours' => 'status-info',
                            'Acceptée' => 'status-success',
                            'Fermée' => 'status-secondary',
                            default => 'status-secondary',
                        };
                        ?>
                        <span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($reclamation['statut']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte réclamation (Description & Pièces jointes) -->
        <div class="card hover-card border-0 shadow-sm flex-grow-1">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h2 class="h4 fw-bold mb-1"><?= htmlspecialchars($reclamation['objet']) ?></h2>
                        <div class="text-muted small">
                            <i class="fa-regular fa-calendar me-1"></i>
                            <?= date('d M Y à H:i', strtotime($reclamation['date_soumission'])) ?>
                        </div>
                    </div>
                </div>

                <div class="bg-light rounded-4 p-4 mb-4">
                    <h6 class="fw-bold text-muted small mb-2">DESCRIPTION</h6>
                    <p class="mb-0" style="line-height: 1.7; white-space: pre-wrap;"><?= htmlspecialchars($reclamation['description']) ?></p>
                </div>

                <?php if (!empty($pieces)): ?>
                    <h6 class="fw-bold text-muted small mb-3">PIÈCES JOINTES</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($pieces as $p):
                            $fileUrl = BASE_URL . '../uploads/' . $p['fichier'];
                            $ext = strtolower(pathinfo($p['fichier'], PATHINFO_EXTENSION));
                            $icon = ($ext === 'pdf') ? 'fa-file-pdf text-danger' : 'fa-file-image text-primary';
                        ?>
                            <a href="<?= $fileUrl ?>" target="_blank" class="d-inline-flex align-items-center bg-white border rounded-pill px-3 py-2 text-decoration-none text-dark shadow-sm hover-card">
                                <i class="fa-regular <?= $icon ?> me-2"></i>
                                <span class="small fw-medium"><?= htmlspecialchars($p['fichier']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Colonne de droite (Discussion / Chat) -->
    <div class="col-12 col-xl-4 d-flex flex-column">
        <div class="card hover-card border-0 shadow-sm h-100 d-flex flex-column">
            <div class="card-header bg-white border-bottom pt-4 px-4 pb-3">
                <h5 class="fw-bold mb-0"><i class="fa-regular fa-comments me-2 text-primary"></i>Discussion</h5>
            </div>

            <div class="card-body p-0 d-flex flex-column" style="height: 600px; max-height: 80vh;">
                <!-- Zone de messages scrollable -->
                <div class="flex-grow-1 p-4 overflow-auto" id="chatContainer" style="background: #f8f9fa;">
                    <div class="comment-thread">
                        <?php if (empty($commentaires)): ?>
                            <div class="text-center py-5 text-muted">
                                <div class="mb-3 opacity-50">
                                    <i class="fa-regular fa-comment-dots fa-3x"></i>
                                </div>
                                <p>Aucun message pour le moment.<br>Commencez la discussion ci-dessous.</p>
                            </div>
                            <?php else:
                            foreach ($commentaires as $c):
                                $isAdmin = ($c['role'] === 'admin' || $c['role'] === 'gestionnaire');
                                $bubbleClass = $isAdmin ? 'admin' : 'user';
                                $alignClass = $isAdmin ? 'justify-content-end' : 'justify-content-start';
                            ?>
                                <div class="d-flex <?= $alignClass ?> mb-3">
                                    <div class="message-bubble <?= $bubbleClass ?> shadow-sm" style="max-width: 85%;">
                                        <div class="d-flex justify-content-between align-items-center mb-1 gap-3">
                                            <strong class="small"><?= htmlspecialchars($c['user_nom']) ?></strong>
                                            <span class="small opacity-75" style="font-size: 0.75rem;">
                                                <?= date('d/m H:i', strtotime($c['date'])) ?>
                                            </span>
                                        </div>
                                        <div class="message-content">
                                            <?= nl2br(htmlspecialchars($c['message'])) ?>
                                        </div>
                                    </div>
                                </div>
                        <?php endforeach;
                        endif; ?>
                    </div>
                </div>

                <!-- Zone de saisie fixe en bas -->
                <div class="p-3 bg-white border-top">
                    <form method="post" class="position-relative">
                        <div class="d-flex flex-column gap-2">
                            <?php if (in_array($user['role'], ['gestionnaire', 'admin'], true)): ?>
                                <select name="statut" class="form-select custom-input form-select-sm mb-2">
                                    <?php foreach (['En attente', 'En cours', 'Acceptée', 'Fermée'] as $s): ?>
                                        <option value="<?= $s ?>" <?= ($reclamation['statut'] === $s) ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>

                            <div class="d-flex gap-2">
                                <textarea name="message" rows="1" class="form-control custom-input bg-light"
                                    placeholder="Écrivez votre message..." style="resize: none; overflow: hidden; min-height: 45px; padding-top: 10px;"></textarea>

                                <button type="submit" class="btn btn-primary-custom rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; padding: 0;">
                                    <i class="fa-solid fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-resize textarea
    const tx = document.querySelector('textarea[name="message"]');
    if (tx) {
        tx.addEventListener("input", function() {
            this.style.height = "auto";
            this.style.height = (this.scrollHeight) + "px";
        });
    }

    // Scroll to bottom of chat
    const chatContainer = document.getElementById('chatContainer');
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }
</script>