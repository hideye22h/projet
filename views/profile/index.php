<?php $pageTitle = 'Profil utilisateur'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php if (!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header fw-semibold">
                Informations du profil
            </div>
            <div class="card-body">
                <form method="post" class="vstack gap-2">
                    <input type="hidden" name="update_profile" value="1">
                    <div>
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control"
                               value="<?= htmlspecialchars($user['nom']) ?>" required>
                    </div>
                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div>
                        <label class="form-label">Rôle</label>
                        <input type="text" class="form-control" disabled
                               value="<?= htmlspecialchars($user['role']) ?>">
                    </div>
                    <div>
                        <label class="form-label">Date de création</label>
                        <input type="text" class="form-control" disabled
                               value="<?= date('d/m/Y H:i', strtotime($user['created_at'])) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">
                        <i class="fa fa-save me-2"></i>Mettre à jour
                    </button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header fw-semibold">
                Changer le mot de passe
            </div>
            <div class="card-body">
                <form method="post" class="vstack gap-2">
                    <input type="hidden" name="update_password" value="1">
                    <div>
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div>
                        <label class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirm" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-primary mt-2">
                        <i class="fa fa-key me-2"></i>Changer le mot de passe
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


