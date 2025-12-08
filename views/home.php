<?php
$pageTitle = 'Accueil - ReclamApp';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>../css/home.css">
</head>

<body>

    <!-- Background Elements -->
    <div class="bg-pattern"></div>
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    <div class="bg-shape shape-3"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container-fluid px-0" style="max-width: 1200px; margin: 0 auto;">
            <a href="#" class="navbar-brand">
                <img src="<?= BASE_URL ?>images/home/logo.png" alt="Logo">
                ReclamApp
            </a>
            <a href="<?= BASE_URL ?>index.php?page=login" class="btn-primary">
                <i class="fa-solid fa-right-to-bracket"></i> Espace Client
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content animate-fade-in">
            <h1>Bienvenue sur ReclamApp</h1>
            <p>La solution complète pour le bien-être de vos animaux. Hôtellerie de luxe et soins vétérinaires d'excellence.</p>

            <div class="d-flex justify-content-center gap-3 mb-5">
                <a href="<?= BASE_URL ?>index.php?page=login" class="btn-primary" style="padding: 1rem 2.5rem; font-size: 1.1rem;">
                    <span>Commencer maintenant</span>
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>

            <!-- Hero Image (Mockup) -->
            <div class="hero-mockup-wrapper animate-fade-in delay-200">
                <img src="<?= BASE_URL ?>images/home/app-mockup.png" alt="Interface de l'application" class="hero-mockup">
            </div>
        </div>
    </section>

    <!-- Highlights Section (Cards) -->
    <section class="highlights-section animate-fade-in delay-300">
        <div class="highlights-grid">
            <!-- Card 1 -->
            <div class="highlight-card">
                <div class="highlight-icon" style="color: #FFB84C;">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h3 class="highlight-title">Rapidité</h3>
                <p class="highlight-text">Gestion des réclamations en temps réel pour une prise en charge immédiate.</p>
            </div>

            <!-- Card 2 -->
            <div class="highlight-card">
                <div class="highlight-icon" style="color: #345CFF;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="highlight-title">Sécurité</h3>
                <p class="highlight-text">Vos données et celles de vos animaux sont protégées avec les meilleurs standards.</p>
            </div>

            <!-- Card 3 -->
            <div class="highlight-card">
                <div class="highlight-icon" style="color: #FF6B6B;">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <h3 class="highlight-title">Soin</h3>
                <p class="highlight-text">Un suivi personnalisé et attentionné pour le bien-être de chaque animal.</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-title animate-fade-in">
                <h2>Nos Services</h2>
                <p>Découvrez nos prestations haut de gamme conçues pour le confort et la santé de vos compagnons.</p>
            </div>

            <div class="services-grid">
                <!-- Hotel Service -->
                <div class="service-card animate-fade-in delay-100">
                    <div class="service-image-wrapper">
                        <img src="<?= BASE_URL ?>images/home/hotel.jpg" alt="Hôtel pour animaux" class="service-image">
                    </div>
                    <div class="service-content">
                        <h3><i class="fa-solid fa-hotel"></i> Hôtellerie</h3>
                        <p>Un hébergement confortable et sécurisé pour vos animaux pendant vos absences. Espaces de jeux, surveillance 24/7 et soins personnalisés.</p>
                    </div>
                </div>

                <!-- Hospital Service -->
                <div class="service-card animate-fade-in delay-200">
                    <div class="service-image-wrapper">
                        <img src="<?= BASE_URL ?>images/home/hospital.jpg" alt="Hôpital vétérinaire" class="service-image">
                    </div>
                    <div class="service-content">
                        <h3><i class="fa-solid fa-user-doctor"></i> Hôpital Vétérinaire</h3>
                        <p>Une équipe d'experts et des équipements de pointe pour prendre soin de la santé de vos animaux. Urgences, chirurgie et consultations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <a href="#" class="footer-logo">ReclamApp</a>
            <p>Votre partenaire de confiance pour le bien-être animal.</p>

            <div class="footer-contact mt-4 d-flex flex-column align-items-center gap-3">
                <span class="d-flex align-items-center" style="opacity: 0.9;"><i class="fa-solid fa-location-dot me-2" style="color: var(--reclam-yellow);"></i> Sidi Moussa, El Jadida</span>
                <a href="mailto:contact@reclamapp.ma" class="text-white text-decoration-none d-flex align-items-center" style="opacity: 0.9; transition: opacity 0.2s;"><i class="fa-solid fa-envelope me-2" style="color: var(--reclam-yellow);"></i> contact@reclamapp.ma</a>
                <a href="tel:+212600000000" class="text-white text-decoration-none d-flex align-items-center" style="opacity: 0.9; transition: opacity 0.2s;"><i class="fa-solid fa-phone me-2" style="color: var(--reclam-yellow);"></i> +212 6 00 00 00 00</a>
                <a href="https://instagram.com" target="_blank" class="text-white text-decoration-none d-flex align-items-center" style="opacity: 0.9; transition: opacity 0.2s;"><i class="fa-brands fa-instagram me-2" style="color: var(--reclam-yellow);"></i> @reclamapp.officiel</a>
            </div>

            <div class="mt-4 small opacity-50">
                &copy; <?= date('Y') ?> ReclamApp. Tous droits réservés.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>