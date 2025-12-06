<?php
$pageTitle = 'Connexion';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Bienvenue sur ReclamApp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>../css/login.css">
</head>

<body>

    <div class="login-page">
        <!-- Bulles de fond animées -->
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>

        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="login-card shadow-lg d-flex flex-column flex-lg-row overflow-hidden">

                        <!-- Colonne gauche : formulaire -->
                        <div class="login-form-side p-4 p-md-5">
                            <div class="text-center mb-3">
                                <img src="<?= BASE_URL ?>images/logo.png" alt="Logo ReclamApp" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover;">
                            </div>
                            <h1 class="login-title mb-1 text-center">Bienvenue sur ReclamApp</h1>
                            <p class="login-subtitle mb-4 text-center">Gérez vos réclamations efficacement</p>

                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                                    <?= htmlspecialchars($error) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form method="post" class="vstack gap-3">
                                <div>
                                    <label class="form-label small text-dark fw-semibold mb-1" for="email">
                                        Email
                                    </label>
                                    <div class="input-group input-animated">
                                        <span class="input-group-text">
                                            <i class="fa-regular fa-envelope"></i>
                                        </span>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="vous@exemple.com" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="form-label small text-dark fw-semibold mb-1" for="password">
                                        Mot de passe
                                    </label>
                                    <div class="input-group input-animated">
                                        <span class="input-group-text">
                                            <i class="fa-solid fa-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" id="password" name="password"
                                            placeholder="••••••••" required>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <a href="#" class="link-forgot small">Mot de passe oublié ?</a>
                                </div>

                                <button type="submit" class="btn btn-signin w-100 mt-2">
                                    <span>Se connecter</span>
                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                </button>

                                <p class="small text-center mt-3 mb-0" style="color: #4b5563; font-weight: 500;">
                                    ReclamApp — Système de gestion des réclamations pour animaux
                                </p>
                            </form>
                        </div>

                        <!-- Colonne droite : illustration -->
                        <div class="login-illustration-side d-flex align-items-center justify-content-center p-4 p-md-5">
                            <div class="illustration-wrapper text-center">
                                <div class="bubble-tag mb-3">
                                    <i class="fa-solid fa-paw me-1"></i>
                                    Pour hôpitaux vétérinaires & hôtels pour animaux
                                </div>

                                <!-- Image des animaux -->
                                <div class="animal-illustration floating">
                                    <img src="/projet_html/images/animaux.jpg" alt="Animaux de compagnie" class="animal-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                    <div style="display:none; padding:2rem; color:rgba(255,255,255,0.8);">
                                        <i class="fa-solid fa-image fa-3x mb-3"></i>
                                        <p class="small">Image non trouvée<br>Placez <code>animaux.jpg</code> dans le dossier <code>images/</code></p>
                                    </div>
                                </div>

                                <p class="mt-3 mb-0 text-white small fw-medium">
                                    Suivez les problèmes, restez en contact avec les agents et gardez chaque propriétaire d'animal satisfait.
                                </p>
                            </div>
                        </div>

                    </div><!-- /login-card -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>