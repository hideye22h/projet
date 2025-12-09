<?php $pageTitle = 'Mon Profil'; ?>

<div class="row justify-content-center">
    <div class="col-12 col-xl-10">

        <!-- Header Profil -->
        <div class="card bg-primary text-white mb-4 rounded-lg border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, var(--reclam-blue), #516dff);">
            <div class="card-body p-4 p-lg-5 position-relative z-1">
                <div class="d-flex flex-column flex-md-row align-items-center gap-4">
                    <div class="position-relative">
                        <div class="bg-white p-1 rounded-circle shadow-lg">
                            <div class="d-flex align-items-center justify-content-center bg-light rounded-circle" style="width: 100px; height: 100px; font-size: 2.5rem; color: var(--reclam-blue); font-weight: bold;">
                                <?= strtoupper(substr($user['nom'], 0, 1)) ?>
                            </div>
                        </div>
                        <div class="position-absolute bottom-0 end-0 bg-success border border-2 border-white rounded-circle p-2"></div>
                    </div>
                    <div class="text-center text-md-start">
                        <h1 class="h2 fw-bold mb-1"><?= htmlspecialchars($user['nom']) ?></h1>
                        <p class="mb-2 opacity-75"><i class="fa-regular fa-envelope me-2"></i><?= htmlspecialchars($user['email']) ?></p>
                        <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </div>
                </div>
            </div>
            <!-- Décoration -->
            <div class="position-absolute top-0 end-0 opacity-10" style="transform: translate(30%, -30%);">
                <i class="fa-solid fa-user-circle" style="font-size: 20rem;"></i>
            </div>
        </div>

        <div class="row g-4">
            <!-- Informations Personnelles -->
            <div class="col-12 col-lg-7">
                <div class="card hover-card h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 text-dark">
                            <i class="fa-regular fa-id-card me-2 text-primary"></i>Informations personnelles
                        </h4>

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
                                <i class="fa-solid fa-check-circle me-2"></i><?= htmlspecialchars($message) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                                <i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" class="vstack gap-4">
                            <input type="hidden" name="update_profile" value="1">

                            <div>
                                <label class="form-label small text-muted fw-bold ms-3 mb-1">NOM COMPLET</label>
                                <input type="text" name="nom" class="form-control custom-input"
                                    value="<?= htmlspecialchars($user['nom']) ?>" required>
                            </div>

                            <div>
                                <label class="form-label small text-muted fw-bold ms-3 mb-1">ADRESSE EMAIL</label>
                                <input type="email" name="email" class="form-control custom-input"
                                    value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted fw-bold ms-3 mb-1">RÔLE</label>
                                    <input type="text" class="form-control custom-input bg-light text-muted" disabled
                                        value="<?= ucfirst($user['role']) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted fw-bold ms-3 mb-1">MEMBRE DEPUIS</label>
                                    <input type="text" class="form-control custom-input bg-light text-muted" disabled
                                        value="<?= date('d/m/Y', strtotime($user['created_at'])) ?>">
                                </div>
                            </div>

                            <div class="text-end mt-2">
                                <button type="submit" class="btn btn-primary-custom px-4">
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sécurité -->
            <div class="col-12 col-lg-5">
                <div class="card hover-card h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 text-dark">
                            <i class="fa-solid fa-shield-halved me-2 text-primary"></i>Sécurité
                        </h4>
                        <p class="text-muted small mb-4">Pour votre sécurité, choisissez un mot de passe fort et unique.</p>

                        <form method="post" class="vstack gap-4">
                            <input type="hidden" name="update_password" value="1">

                            <div>
                                <label class="form-label small text-muted fw-bold ms-3 mb-1">NOUVEAU MOT DE PASSE</label>
                                <input type="password" name="password" class="form-control custom-input" required placeholder="••••••••">
                            </div>

                            <div>
                                <label class="form-label small text-muted fw-bold ms-3 mb-1">CONFIRMER LE MOT DE PASSE</label>
                                <input type="password" name="password_confirm" class="form-control custom-input" required placeholder="••••••••">
                            </div>

                            <div class="text-end mt-2">
                                <button type="submit" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                                    Changer le mot de passe
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>