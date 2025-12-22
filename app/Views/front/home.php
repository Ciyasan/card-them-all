<?= $this->extend('layouts/front') ?>

<?= $this->section('content') ?>

    <!-- Hero Section -->
    <div class="hero-section bg-gradient-primary text-white py-5 mb-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold mb-4">Card Them All</h1>
                    <p class="lead mb-4">
                        Plongez dans l'univers passionnant du Trading Card Game !
                        Collectionnez des monstres légendaires, ouvrez des boosters et affrontez d'autres joueurs
                        dans des combats épiques 3v3.
                    </p>

                    <?php if (session()->has('user')): ?>
                        <a href="<?= base_url('front/collections-monstres/index') ?>" class="btn btn-light btn-lg me-2">
                            <i class="fas fa-layer-group me-2"></i>Ma Collection
                        </a>
                        <a href="<?= base_url('/combat') ?>" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-fist-raised me-2"></i>Combattre
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/login') ?>" class="btn btn-light btn-lg me-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                        </a>
                        <a href="<?= base_url('/register') ?>" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i>S'inscrire
                        </a>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-dragon display-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container mb-5">
        <div class="row g-4">
            <!-- Collection -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm hover-card">
                    <div class="card-body text-center">
                        <div class="feature-icon bg-primary bg-gradient text-white rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-layer-group fa-2x"></i>
                        </div>
                        <h5 class="card-title">Collection</h5>
                        <p class="card-text text-muted">
                            Collectionnez des centaines de monstres différents avec leurs raretés :
                            commune, rare, légendaire et même shiny !
                        </p>
                    </div>
                </div>
            </div>

            <!-- Boosters -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm hover-card">
                    <div class="card-body text-center">
                        <div class="feature-icon bg-success bg-gradient text-white rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-box-open fa-2x"></i>
                        </div>
                        <h5 class="card-title">Boosters Gratuits</h5>
                        <p class="card-text text-muted">
                            Recevez un booster gratuit toutes les 10 minutes !
                            Échangez vos boosters de base contre des boosters spéciaux.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Combat -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm hover-card">
                    <div class="card-body text-center">
                        <div class="feature-icon bg-danger bg-gradient text-white rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-fist-raised fa-2x"></i>
                        </div>
                        <h5 class="card-title">Combats 3v3</h5>
                        <p class="card-text text-muted">
                            Affrontez d'autres joueurs (PvP) ou l'ordinateur (PvE)
                            dans des combats stratégiques au tour par tour.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Évolution -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm hover-card">
                    <div class="card-body text-center">
                        <div class="feature-icon bg-warning bg-gradient text-white rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-arrow-up fa-2x"></i>
                        </div>
                        <h5 class="card-title">Évolution</h5>
                        <p class="card-text text-muted">
                            Faites évoluer vos monstres en collectant 5 exemplaires
                            de la même carte pour les rendre plus puissants !
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How to Play Section -->
    <div class="container mb-5">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-4">Comment jouer ?</h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">1</span>
                            <h5 class="mb-0">Récupérez des boosters</h5>
                        </div>
                        <p class="text-muted mb-0">
                            Connectez-vous régulièrement pour récupérer vos boosters gratuits toutes les 10 minutes.
                            Validez la réception dans le temps imparti pour les stocker dans votre inventaire.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">2</span>
                            <h5 class="mb-0">Ouvrez vos boosters</h5>
                        </div>
                        <p class="text-muted mb-0">
                            Chaque booster contient 5 cartes de monstres. Découvrez des monstres communs, rares,
                            légendaires et avec un peu de chance, des versions shiny ultra rares !
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">3</span>
                            <h5 class="mb-0">Combattez et gagnez</h5>
                        </div>
                        <p class="text-muted mb-0">
                            Constituez votre équipe de 3 monstres et affrontez d'autres joueurs.
                            Le vainqueur remporte des boosters bonus pour agrandir sa collection !
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Types de Boosters -->
    <div class="bg-light py-5 mb-5">
        <div class="container">
            <h2 class="text-center mb-4">Types de boosters disponibles</h2>
            <div class="row g-3">
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-box text-secondary fa-2x mb-2"></i>
                            <h6 class="card-title small">Booster de Base</h6>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-fire text-danger fa-2x mb-2"></i>
                            <h6 class="card-title small">Booster Feu</h6>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-tint text-primary fa-2x mb-2"></i>
                            <h6 class="card-title small">Booster Eau</h6>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-leaf text-success fa-2x mb-2"></i>
                            <h6 class="card-title small">Booster Plante</h6>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-crown text-warning fa-2x mb-2"></i>
                            <h6 class="card-title small">Booster Légendaire</h6>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-star text-info fa-2x mb-2"></i>
                            <h6 class="card-title small">Booster Shiny</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
<?php if (!session()->has('user')): ?>
    <div class="container text-center mb-5">
        <div class="card bg-gradient-primary text-white shadow-lg">
            <div class="card-body py-5">
                <h2 class="mb-4">Prêt à commencer l'aventure ?</h2>
                <p class="lead mb-4">
                    Rejoignez des milliers de joueurs et construisez la collection de vos rêves !
                </p>
                <a href="<?= base_url('/register') ?>" class="btn btn-light btn-lg me-2">
                    <i class="fas fa-user-plus me-2"></i>Créer un compte
                </a>
                <a href="<?= base_url('/login') ?>" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #a09595 0%, #261515 100%);
        }

        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }

        .feature-icon {
            transition: transform 0.3s ease;
        }

        .hover-card:hover .feature-icon {
            transform: scale(1.1);
        }

        .hero-section {
            background: linear-gradient(135deg, #a09595 0%, #261515 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="none"/><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.03)"/></svg>');
            opacity: 0.3;
        }

        .hero-section > .container {
            position: relative;
            z-index: 1;
        }
    </style>

<?= $this->endSection() ?>