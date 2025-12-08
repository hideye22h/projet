<?php $pageTitle = 'Détail réclamation #' . $reclamation['id']; ?>


<div style="background: linear-gradient(90deg, #6dd5fa, #2980b9); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom:30px;">
    <div style="display:flex; align-items:center; gap:15px;">
        <h1 style="margin:0;">Traiter une réclamations</h1>
    </div>
</div>
<style>
/* ---------------- STYLE REFAIT ---------------- */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0f2f5;
    color: #333;
}

/* Cartes principales */
.card {
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    border: none;
    background: #fff;
}

/* Header de la réclamation */
.reclamation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.reclamation-header h2 {
    font-size: 1.4rem;
    margin: 0;
}

.reclamation-header .badges {
    text-align: right;
}

.badge {
    border-radius: 12px;
    padding: 6px 12px;
    font-weight: 600;
    font-size: 0.85rem;
    margin-left: 6px;
}

.badge-categorie { background: #f6d365; color:#4a3f35; }
.badge-en_attente { background:#ffecb3; color:#6a4c00; }
.badge-en_cours { background:#90caf9; color:#0d47a1; }
.badge-acceptee { background:#a5d6a7; color:#1b5e20; }
.badge-fermee { background:#b0b0b0; color:#333; }

/* Description */
.description {
    padding: 20px;
    line-height: 1.6;
    font-size: 0.95rem;
}

/* Pièces jointes */
.attachments {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding: 0 20px 20px;
}

.attachments a {
    background: #f3f6fa;
    border-radius: 10px;
    padding: 8px 12px;
    text-decoration: none;
    color: #333;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
}

.attachments a i {
    margin-right: 6px;
}

/* Discussion */
.comment-thread {
    padding: 20px;
}

.comment-item {
    background: #f9fbfd;
    border-radius: 12px;
    padding: 12px 16px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.comment-item.user { background:#d1e7ff; }
.comment-item.admin { background:#e0ffe0; }

.comment-item strong { font-size: 0.95rem; }
.comment-item .meta { font-size:0.8rem; color:#777; }

/* Formulaire message */
textarea.form-control {
    border-radius: 12px;
    padding: 12px;
}

.btn-send {
    background: #4a90e2;
    color: #fff;
    border-radius: 12px;
    font-weight: 600;
    padding: 8px 16px;
}

/* Sidebar */
.sidebar-info dt { font-weight:600; }
.sidebar-info dd { margin-left:0; margin-bottom:8px; }
</style>

<div class="row g-4">

    <!-- Colonne principale -->
    <div class="col-12 col-xl-8">

        <!-- Carte réclamation -->
        <div class="card mb-3">
            <div class="reclamation-header">
                <h2><?= htmlspecialchars($reclamation['objet']) ?> <small>#<?= $reclamation['id'] ?></small></h2>
                <div class="badges">
                    <span class="badge badge-categorie"><?= htmlspecialchars($reclamation['categorie_nom']) ?></span>
                    <?php
                    $statusClass = match ($reclamation['statut']) {
                        'En attente' => 'badge-en_attente',
                        'En cours' => 'badge-en_cours',
                        'Acceptée' => 'badge-acceptee',
                        'Fermée' => 'badge-fermee',
                        default => 'badge-secondary',
                    };
                    ?>
                    <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($reclamation['statut']) ?></span>
                </div>
            </div>

            <div class="description">
                <h5>Description</h5>
                <p><?= nl2br(htmlspecialchars($reclamation['description'])) ?></p>
            </div>

            <div class="attachments">
                <?php if(!empty($pieces)):
                    foreach($pieces as $p):
                        $fileUrl = BASE_URL . '../uploads/' . $p['fichier'];
                        $ext = strtolower(pathinfo($p['fichier'], PATHINFO_EXTENSION));
                ?>
                    <a href="<?= $fileUrl ?>" target="_blank">
                        <i class="fa fa-file-<?= ($ext==='pdf')?'pdf':'image' ?>"></i>
                        <?= htmlspecialchars($p['fichier']) ?>
                    </a>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <!-- Discussion -->
        <div class="card">
            <div class="card-header fw-semibold">Discussion</div>
            <div class="comment-thread">
                <?php if(empty($commentaires)): ?>
                    <p class="text-secondary small mb-0">Aucun message pour le moment.</p>
                <?php else: foreach($commentaires as $c):
                    $class = ($c['role'] === 'admin' || $c['role'] === 'gestionnaire') ? 'admin' : 'user';
                ?>
                    <div class="comment-item <?= $class ?>">
                        <strong><?= htmlspecialchars($c['user_nom']) ?></strong>
                        <span class="meta ms-2"><?= date('d/m/Y H:i', strtotime($c['date'])) ?> - <?= htmlspecialchars($c['role']) ?></span>
                        <p class="mt-1"><?= nl2br(htmlspecialchars($c['message'])) ?></p>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <form method="post" class="vstack gap-2 p-3">
                <label class="form-label">Nouveau message</label>
                <textarea name="message" rows="3" class="form-control" placeholder="Répondez ou demandez des précisions..."></textarea>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <?php if(in_array($user['role'],['gestionnaire','admin'],true)): ?>
                        <select name="statut" class="form-select form-select-sm w-auto">
                            <?php foreach(['En attente','En cours','Acceptée','Fermée'] as $s): ?>
                                <option value="<?= $s ?>" <?= ($reclamation['statut']===$s)?'selected':'' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-send">Envoyer</button>
                </div>
            </form>
        </div>

    </div>

    <!-- Sidebar -->
    <div class="col-12 col-xl-4">
        <div class="card">
            <div class="card-header fw-semibold">Informations réclamation</div>
            <div class="card-body sidebar-info">
                <dl class="row mb-0">
                    <dt class="col-5">ID</dt><dd class="col-7">#<?= $reclamation['id'] ?></dd>
                    <dt class="col-5">Client</dt><dd class="col-7"><?= htmlspecialchars($reclamation['user_nom']) ?></dd>
                    <dt class="col-5">Email</dt><dd class="col-7"><?= htmlspecialchars($reclamation['user_email']) ?></dd>
                    <dt class="col-5">Catégorie</dt><dd class="col-7"><?= htmlspecialchars($reclamation['categorie_nom']) ?></dd>
                    <dt class="col-5">Statut</dt><dd class="col-7"><?= htmlspecialchars($reclamation['statut']) ?></dd>
                </dl>
            </div>
        </div>
    </div>
                            </div>