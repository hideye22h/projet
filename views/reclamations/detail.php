<?php $pageTitle = 'Détail réclamation #' . $reclamation['id']; ?>

<!-- 
    CORRECTION LAYOUT (Viewport Fix)
    Goal: Full screen height, no global scroll, independent scrolling columns.
-->
<style>
    /* Force main content to take full height and hide global scroll */
    .main-content {
        height: 100vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        padding-bottom: 0 !important; /* Remove bottom padding likely set in layout */
    }

    /* Wrap page content to handle flex growth */
    .detail-page-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden; /* Hide overflow here too */
        min-height: 0; /* Critical for flex scrolling */
    }

    /* Header adjustments */
    .detail-header {
        flex-shrink: 0; /* Don't shrink */
        margin-bottom: 20px;
    }

    /* Columns container */
    .detail-columns {
        flex: 1;
        display: flex;
        gap: 1.5rem;
        overflow: hidden; /* Prevent container scroll */
        min-height: 0;
    }

    /* Left Column (Details) */
    .col-details {
        flex: 2; /* Takes 2/3 space roughly */
        display: flex;
        flex-direction: column;
        overflow-y: auto; /* Independent Scroll */
        padding-right: 5px; /* Space for scrollbar */
        padding-bottom: 20px;
    }

    /* Right Column (Chat) */
    .col-chat {
        flex: 1; /* Takes 1/3 space roughly */
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden; /* Container has no scroll */
    }

    /* Chat Card */
    .chat-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 20px;
        overflow: hidden;
        border: 0;
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
    }

    .chat-header {
        flex-shrink: 0;
    }

    .chat-body-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        position: relative;
    }

    .chat-messages-area {
        flex: 1;
        overflow-y: auto;
        padding: 1.5rem;
        background: #f8f9fa;
    }

    .chat-input-area {
        flex-shrink: 0;
        background: white;
        border-top: 1px solid #dee2e6;
        z-index: 10;
    }

    /* Scrollbar styling for cuteness */
    ::-webkit-scrollbar {
        width: 6px;
    }
    ::-webkit-scrollbar-track {
        background: rgba(0,0,0,0.05);
    }
    ::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.1);
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: rgba(0,0,0,0.2);
    }
    
    /* Timeline adjustments */
    .status-card-custom .timeline-progress {
        top: 45px !important;
        transform: none !important;
        background: rgba(255, 255, 255, 0.3);
        height: 3px;
    }
    .status-card-custom .timeline-step.active {
        background: white !important;
        border: 2px solid white !important;
        color: var(--reclam-blue) !important;
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.3) !important;
        font-weight: 800;
        width: 50px; height: 50px; font-size: 1.2rem;
        margin-top: -5px; z-index: 10; position: relative;
    }
    .status-card-custom .timeline-step.completed {
        background: var(--reclam-blue) !important;
        border: 2px solid white !important;
        color: white !important;
        z-index: 10; position: relative;
    }
    .status-card-custom .timeline-step {
        background: var(--reclam-blue);
        border: 2px solid rgba(255, 255, 255, 0.5);
        color: white; font-weight: 600;
        z-index: 10; position: relative;
    }
</style>

<div class="detail-page-wrapper">
    <!-- Header -->
    <div class="detail-header" style="background: var(--reclam-blue); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between;">
        <div style="display:flex; align-items:center; gap:15px;">
            <h1 style="margin:0;">🐾 Détail réclamation #<?= $reclamation['id'] ?></h1>
        </div>
    </div>

    <!-- Main Columns Container -->
    <div class="detail-columns">
        
        <!-- Colonne GAUCHE (Détails) - Scrollable -->
        <div class="col-details">
            <!-- Timeline Status -->
            <div class="card border-0 shadow-sm status-card-custom mb-4" style="border-radius: 20px; background-color: var(--reclam-blue); width: 100%;">
                <div class="card-body p-4">
                    <div class="timeline-container mb-0">
                        <?php
                        $steps = ['En attente', 'En cours', 'Acceptée', 'Fermée'];
                        $currentStatus = $reclamation['statut'];
                        $progress = 0; $activeIndex = 0;
                        foreach ($steps as $index => $step) {
                            if ($step === $currentStatus) {
                                $activeIndex = $index;
                                $progress = ($index / (count($steps) - 1)) * 100;
                                break;
                            }
                        }
                        ?>
                        <div class="timeline-progress" style="background: rgba(255,255,255,0.2);">
                            <div class="timeline-progress-bar" style="width: <?= $progress ?>%; background: white;"></div>
                        </div>
                        <div class="timeline-steps">
                            <?php foreach ($steps as $index => $step):
                                $isActive = $index <= $activeIndex;
                                $isCompleted = $index < $activeIndex;
                            ?>
                                <div class="text-center" style="width: 80px;">
                                    <div class="timeline-step mx-auto mb-2 <?= $isActive ? 'active' : '' ?> <?= $isCompleted ? 'completed' : '' ?>">
                                        <?php if ($index === $activeIndex): ?><i class="fa fa-paw"></i>
                                        <?php elseif ($index < $activeIndex): ?><i class="fa fa-check"></i>
                                        <?php else: ?><?= $index + 1 ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small fw-semibold text-white" style="text-shadow: 0 1px 2px rgba(0,0,0,0.1);"><?= $step ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations Clés (Horizontal) -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; background-color: rgba(220, 220, 220, 0.4); flex-shrink: 0;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-muted small mb-3">INFORMATIONS CLÉS</h6>
                    <div class="row g-3">
                        <div class="col-md-2 col-6">
                            <div class="text-muted small mb-1">Référence</div>
                            <div class="fw-bold font-monospace">#<?= $reclamation['id'] ?></div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="text-muted small mb-1">Demandeur</div>
                            <div class="fw-bold text-truncate"><?= htmlspecialchars($reclamation['user_nom']) ?></div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-muted small mb-1">Catégorie</div>
                            <div class="fw-semibold text-primary"><?= htmlspecialchars($reclamation['categorie_nom']) ?></div>
                        </div>
                        <div class="col-md-3 col-6">
                             <div class="text-muted small mb-1">Urgence</div>
                             <?php
                                $prio = $reclamation['priorite'] ?? 'low';
                                $prioLabel = match ($prio) { 'high'=>'Haute', 'medium'=>'Moyenne', 'low'=>'Normale', default=>'Normale' };
                                $prioColor = match ($prio) { 'high'=>'text-danger', 'medium'=>'text-warning', 'low'=>'text-success', default=>'text-muted' };
                             ?>
                             <div class="fw-bold <?= $prioColor ?>"><i class="fa-solid fa-circle small me-1"></i><?= $prioLabel ?></div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-muted small mb-1">Statut actuel</div>
                            <?php
                            $statusClass = match ($reclamation['statut']) { 'En attente'=>'status-warning', 'En cours'=>'status-info', 'Acceptée'=>'status-success', 'Fermée'=>'status-secondary', default=>'status-secondary' };
                            ?>
                            <span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($reclamation['statut']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description & Pièces jointes (Auto Height) -->
            <div class="card hover-card border-0 shadow-sm mb-4" style="flex-shrink: 0;">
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
            
             <!-- Espace vide pour éviter collé en bas -->
             <div style="height: 20px;"></div>
        </div>

        <!-- Colonne DROITE (Chat) - Fixed Height -->
        <div class="col-chat">
            <div class="chat-card hover-card bg-white h-100 d-flex flex-column shadow-sm">
                <div class="chat-header bg-white border-bottom pt-4 px-4 pb-3">
                    <h5 class="fw-bold mb-0"><i class="fa-regular fa-comments me-2 text-primary"></i>Discussion</h5>
                </div>

                <div class="chat-body-container">
                    <!-- Zone de messages scrollable -->
                    <div class="chat-messages-area" id="chatContainer">
                        <div class="comment-thread">
                            <?php if (empty($commentaires)): ?>
                                <div class="text-center py-5 text-muted">
                                    <div class="mb-3 opacity-50"><i class="fa-regular fa-comment-dots fa-3x"></i></div>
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
                                                <span class="small opacity-75" style="font-size: 0.75rem;"><?= date('d/m H:i', strtotime($c['date'])) ?></span>
                                            </div>
                                            <div class="message-content"><?= nl2br(htmlspecialchars($c['message'])) ?></div>
                                        </div>
                                    </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>

                    <!-- Zone de saisie fixe en bas -->
                    <div class="chat-input-area p-3">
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