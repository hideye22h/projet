<?php
$pageTitle = 'Mot de passe oublié';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Réinitialisation - ReclamApp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>../css/login.css">
</head>

<body>

    <div class="login-page">
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>

        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="login-card shadow-lg p-4 p-md-5">

                        <div class="text-center mb-4">
                            <div class="logo-badge mb-3">
                                <i class="fa-solid fa-key logo-exclam"></i>
                            </div>
                            <h2 class="fw-bold text-dark">Réinitialisation</h2>
                            <p class="text-muted small">Entrez votre email pour recevoir un lien.</p>
                        </div>

                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success fade show" role="alert">
                                <i class="fa-solid fa-check-circle me-2"></i>
                                <?= htmlspecialchars($success) ?>
                            </div>
                            <div class="text-center mt-3">
                                <a href="<?= BASE_URL ?>index.php?page=login" class="btn btn-primary rounded-pill px-4">Retour à la connexion</a>
                            </div>
                        <?php else: ?>

                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger fade show" role="alert">
                                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                                    <?= htmlspecialchars($error) ?>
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

                                <button type="submit" class="btn btn-signin w-100 mt-3">
                                    <span>Envoyer le lien</span>
                                    <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>

                                <a href="<?= BASE_URL ?>index.php?page=login" class="btn btn-light w-100 mt-2 rounded-pill fw-semibold text-muted">
                                    <i class="fa-solid fa-arrow-left me-2"></i> Retour
                                </a>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>