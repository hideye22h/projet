<?php $pageTitle = 'Profil utilisateur'; ?>

<style>
/* ======== STYLE MODERNE PROFIL ======== */

body {
    background: #f3f5f9;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

/* Header titre */
/* Header full width moderne */
.profile-title {
    width: 100%;
    background: linear-gradient(90deg, #6dd5fa, #2980b9);
    padding: 22px;
    color: white;
    border-radius: 12px;
    margin-bottom: 30px;
}

.profile-title h2 {
    margin: 0;
    font-size: 1.9rem;
    font-weight: 700;
    display: flex;
    align-items: center;
}

.profile-title i {
    color: white !important;
    font-size: 2rem;
}


/* Cartes */
.card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
}

/* Card header */
.card-header {
    background: linear-gradient(135deg, #6ea8fe, #4a6cf7);
    color: white;
    border-radius: 16px 16px 0 0 !important;
    font-size: 1.1rem;
    padding: 14px 18px;
}

/* Form inputs */
.form-label {
    font-weight: 600;
    color: #34495e;
}

.form-control {
    border-radius: 12px;
    padding: 10px 14px;
    border: 1px solid #ccd4e0;
    transition: 0.2s;
}

.form-control:focus {
    border-color: #4a6cf7;
    box-shadow: 0 0 0 3px rgba(74,108,247,0.2);
}

/* Boutons */
.btn-primary,
.btn-outline-primary {
    border-radius: 12px;
    padding: 10px 16px;
    font-weight: 600;
    transition: 0.2s;
}

.btn-primary {
    background: #4a6cf7;
    border-color: #4a6cf7;
}

.btn-primary:hover {
    background: #3d5ce0;
}

.btn-outline-primary {
    border-color: #4a6cf7;
    color: #4a6cf7;
}

.btn-outline-primary:hover {
    background: #4a6cf7;
    color: white;
}

/* Alert messages */
.alert {
    border-radius: 12px;
}

/* Espacement interne */
.card-body {
    padding: 25px;
}
</style>

<div class="row justify-content-center">
    <div class="col-lg-7">

        <!-- Titre de la page -->
        <div style="background: linear-gradient(90deg, #6dd5fa, #2980b9); color: white; padding: 20px; border-radius: 10px; display:flex; align-items:center; justify-content: space-between; margin-bottom:30px;" class="profile-title" >

        
            <h2><i class="fa fa-user-circle icon-white me-2"></i>Mon Profil</h2>

        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show mb-3">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-3">
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- === Carte informations du profil === -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa fa-id-card me-2"></i>Informations du profil
            </div>
            <div class="card-body">
                <form method="post" class="vstack gap-3">
                    <input type="hidden" name="update_profile" value="1">

                    <div>
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="nom" class="form-control"
                               value="<?= htmlspecialchars($user['nom']) ?>" required>
                    </div>

                    <div>
                        <label class="form-label">Adresse Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div>
                        <label class="form-label">Rôle</label>
                        <input type="text" class="form-control" disabled
                               value="<?= htmlspecialchars($user['role']) ?>">
                    </div>

                    <div>
                        <label class="form-label">Compte créé le</label>
                        <input type="text" class="form-control" disabled
                               value="<?= date('d/m/Y H:i', strtotime($user['created_at'])) ?>">
                    </div>

                    <button type="submit" class="btn btn-primary mt-2">
                        <i class="fa fa-save me-2"></i>Mettre à jour
                    </button>
                </form>
            </div>
        </div>

        <!-- === Carte changer mot de passe === -->
        <div class="card">
            <div class="card-header">
                <i class="fa fa-lock me-2"></i>Changer le mot de passe
            </div>
            <div class="card-body">
                <form method="post" class="vstack gap-3">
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
