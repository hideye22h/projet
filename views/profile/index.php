<?php $pageTitle = 'Mon Profil'; ?>

<!-- Header Profil (Full Width relative to container) -->
<div class="card bg-primary text-white mb-5 rounded-4 border-0 overflow-hidden position-relative shadow-sm" style="background: linear-gradient(135deg, var(--reclam-blue), #516dff); min-height: 130px; display: flex; align-items: center;">
    <div class="card-body p-3 p-lg-4 position-relative z-1 w-100">
        <div class="d-flex flex-column flex-md-row align-items-center gap-5 justify-content-center justify-content-md-start ps-md-5">
            
            <!-- Avatar Section -->
            <div class="position-relative" style="margin-top: 10px;">
                <!-- Avatar Container -->
                <div class="bg-white p-1 rounded-circle shadow-lg position-relative" style="width: 120px; height: 120px;">
                    <div class="d-flex align-items-center justify-content-center bg-light rounded-circle overflow-hidden" style="width: 100%; height: 100%;">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="<?= BASE_URL ?>../public/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" id="avatarPreview" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div id="avatarPlaceholder" class="d-flex align-items-center justify-content-center w-100 h-100" style="font-size: 3rem; color: var(--reclam-blue); font-weight: bold;">
                                <?= strtoupper(substr($user['nom'], 0, 1)) ?>
                            </div>
                            <img src="" alt="Avatar" id="avatarPreview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                        <?php endif; ?>
                    </div>

                    <!-- Camera Icon Button -->
                    <button type="button" class="position-absolute bottom-0 end-0 btn btn-light border rounded-circle shadow-sm d-flex align-items-center justify-content-center p-0" 
                            style="width: 36px; height: 36px; transform: translate(-5px, -5px);"
                            onclick="document.getElementById('avatarInput').click()"
                            title="Modifier la photo">
                        <i class="fa-solid fa-camera text-primary"></i>
                    </button>
                </div>
            </div>

            <!-- User Info Section -->
            <div class="text-center text-md-start">
                <h1 class="h2 fw-bold mb-2"><?= htmlspecialchars($user['nom']) ?></h1>
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3 opacity-90">
                    <span class="d-flex align-items-center gap-2"><i class="fa-regular fa-envelope"></i><?= htmlspecialchars($user['email']) ?></span>
                    <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold fs-7 shadow-sm">
                        <?= ucfirst($user['role']) ?>
                    </span>
                </div>
            </div>

        </div>
    </div>
    <!-- Décoration Background -->
    <div class="position-absolute top-0 end-0 opacity-10 pe-none" style="transform: translate(20%, -20%);">
        <i class="fa-solid fa-user-circle" style="font-size: 25rem;"></i>
    </div>
</div>

<!-- Hidden Form for Avatar Upload (Preserved) -->
<form id="avatarForm" method="post" enctype="multipart/form-data" style="display: none;">
     <input type="file" name="avatar" id="avatarInput" accept="image/png, image/jpeg, image/gif" onchange="previewAndSubmit()">
</form>

<script>
function previewAndSubmit() {
    const input = document.getElementById('avatarInput');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            const placeholder = document.getElementById('avatarPlaceholder');
            
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';

            document.getElementById('avatarForm').submit();
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>


<!-- Content Section (Cards) -->
<div class="row justify-content-center">
    <div class="col-12 col-xl-11"> 
        <div class="row g-5">
            <!-- Informations Personnelles -->
            <div class="col-12 col-lg-7">
                <div class="card hover-card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h4 class="fw-bold text-dark d-flex align-items-center gap-2">
                            <span class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;"><i class="fa-regular fa-id-card"></i></span>
                            Informations
                        </h4>
                    </div>
                    <div class="card-body p-4 pt-3">
                        
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-success rounded-3 border-0 shadow-sm d-flex align-items-center gap-2 mb-4">
                                <i class="fa-solid fa-check-circle text-success"></i><?= htmlspecialchars($message) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger rounded-3 border-0 shadow-sm d-flex align-items-center gap-2 mb-4">
                                <i class="fa-solid fa-circle-exclamation text-danger"></i><?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" class="vstack gap-4 mt-2">
                            <input type="hidden" name="update_profile" value="1">

                            <div>
                                <label class="form-label small text-muted fw-bold ms-3 mb-1">NOM COMPLET</label>
                                <input type="text" name="nom" class="form-control rounded-3 border-light shadow-sm custom-input" value="<?= htmlspecialchars($user['nom']) ?>" required>
                            </div>

                            <div>
                                <label class="form-label small text-muted fw-bold ms-3 mb-1">ADRESSE EMAIL</label>
                                <input type="email" name="email" class="form-control rounded-3 border-light shadow-sm custom-input" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border border-light">
                                        <small class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.7rem;">Rôle</small>
                                        <span class="fw-bold text-dark"><?= ucfirst($user['role']) ?></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border border-light">
                                        <small class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.7rem;">Membre depuis</small>
                                        <span class="fw-bold text-dark"><?= date('d M Y', strtotime($user['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-2">
                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm bg-icon-blue border-0">
                                    Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sécurité -->
            <div class="col-12 col-lg-5">
                <div class="card hover-card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h4 class="fw-bold text-dark d-flex align-items-center gap-2">
                            <span class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:40px; height:40px;"><i class="fa-solid fa-shield-halved"></i></span>
                            Sécurité
                        </h4>
                    </div>
                    <div class="card-body p-4 pt-3">
                        <p class="text-muted small mb-4">Modifiez votre mot de passe pour sécuriser votre compte.</p>

                        <form method="post" class="vstack gap-3">
                            <input type="hidden" name="update_password" value="1">

                            <div>
                                <label class="form-label small text-muted fw-bold ms-3 mb-1">NOUVEAU MOT DE PASSE</label>
                                <input type="password" name="password" class="form-control rounded-3 border-light shadow-sm custom-input" required placeholder="••••••••">
                            </div>

                            <div>
                                <label class="form-label small text-muted fw-bold ms-3 mb-1">CONFIRMER LE MOT DE PASSE</label>
                                <input type="password" name="password_confirm" class="form-control rounded-3 border-light shadow-sm custom-input" required placeholder="••••••••">
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm bg-icon-blue border-0">
                                    Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>