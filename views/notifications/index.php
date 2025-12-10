<?php $pageTitle = 'Mes Notifications'; ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div style="background: var(--reclam-blue); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom:30px;">
        <div style="display:flex; align-items:center; gap:15px;">
            <h1 style="margin:0; font-size: 1.5rem;">🔔 Mes Notifications</h1>
        </div>
    </div>

    <!-- Liste des notifications -->
    <div class="row">
        <div class="col-12 col-lg-10 col-xl-8 mx-auto">
            <?php if (empty($notifications)): ?>
                <div class="text-center py-5">
                    <div class="mb-3 opacity-50">
                        <i class="fa-regular fa-bell-slash fa-3x text-muted"></i>
                    </div>
                    <h5 class="text-muted fw-bold">Aucune notification</h5>
                    <p class="text-muted">Vous n'avez pas de nouveaux messages ou alertes.</p>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($notifications as $n): ?>
                        <div class="card border-0 shadow-sm" style="background-color: <?= $n['lu'] ? '#fff' : '#f0f7ff' ?>; border-left: 5px solid <?= $n['lu'] ? '#e9ecef' : 'var(--reclam-blue)' ?>;">
                            <div class="card-body p-3 d-flex align-items-center gap-3">
                                <!-- Icone -->
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; background-color: <?= $n['lu'] ? '#f8f9fa' : '#dbeafe' ?>;">
                                    <?php if ($n['type'] === 'nouveau_message'): ?>
                                        <i class="fa-regular fa-comments text-primary"></i>
                                    <?php elseif ($n['type'] === 'nouvelle_reclamation'): ?>
                                        <i class="fa-solid fa-file-circle-plus text-success"></i>
                                    <?php else: ?>
                                        <i class="fa-regular fa-bell text-secondary"></i>
                                    <?php endif; ?>
                                </div>

                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold mb-0 text-dark">
                                            <?= htmlspecialchars($n['message']) ?>
                                            <?php if (!$n['lu']): ?>
                                                <span class="badge bg-danger rounded-pill ms-2" style="font-size: 0.6rem;">Nouveau</span>
                                            <?php endif; ?>
                                        </h6>
                                        <small class="text-muted" style="font-size: 0.8rem;">
                                            <?= date('d/m/Y H:i', strtotime($n['date_creation'])) ?>
                                        </small>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <a href="<?= BASE_URL ?>index.php?page=reclamation_detail&id=<?= $n['reference_id'] ?>" class="text-decoration-none small text-primary fw-bold">
                                            Voir le détail <i class="fa-solid fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
