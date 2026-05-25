<?php
// Fichier: index.php
require_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EP4 BAHUMBU - École d'Excellence</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/carousel.css">
    <link rel="stylesheet" href="css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <main>
        <!-- Carrousel -->
        <div id="myCarousel" class="carousel slide carousel-fade mb-6" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="hero-overlay"></div>
                    <img src="assets/images/paiement_un.jpg" class="carousel-img" alt="Famille">
                    <div class="container">
                        <div class="carousel-caption text-start">
                            <h1 class="display-3">Payez <br><span>les frais de Scolarité de votre enfant.</span></h1>
                            <p class="lead">Remplissez le formulaire de paiement en cliquant sur le bouton ci-bas.</p>
                            <div class="mt-4">
                                <a class="btn btn-premium" href="payment.php">Payer maintenant</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="hero-overlay"></div>
                    <img src="assets/images/school_trois.jpg" class="carousel-img" alt="Histoire">
                    <div class="container">
                        <div class="carousel-caption">
                            <h1 class="display-3">Nous racontons <br><span>notre histoire.</span></h1>
                            <p class="lead">Découvrez notre parcours pour mieux préparer l'avenir ensemble.</p>
                            <div class="mt-4">
                                <a class="btn btn-premium" href="histoire.php">Découvrir le récit</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="hero-overlay"></div>
                    <img src="assets/images/contact_un.jpg" class="carousel-img" alt="Contact">
                    <div class="container">
                        <div class="carousel-caption text-end">
                            <h1 class="display-3">Contactez-nous <br><span>nous sommes là pour vous.</span></h1>
                            <p class="lead">Nous répondons à toutes préoccupations dans un délai raisonnable.</p>
                            <div class="mt-4">
                                <a class="btn btn-premium" href="contact.php">Contactez-nous ici</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <!-- Section Histoire -->
        <section id="histoire" class="section-histoire py-5">
            <div class="container py-5">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="image-stack">
                            <img src="assets/images/school_quatre.jpg" alt="Notre Histoire" class="img-fluid main-img shadow-lg">
                            <div class="experience-badge">
                                <span class="number">25</span>
                                <span class="text">Ans d'Excellence</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="ps-lg-5">
                            <h6 class="text-uppercase text-primary fw-bold mb-3">Depuis 1999</h6>
                            <h2 class="display-5 mb-4 section-title">Forger l'avenir, <br><span>ancré dans nos racines.</span></h2>
                            <p class="lead-text mb-4">L'EP4 BAHUMBU n'est pas seulement une institution, c'est le fruit d'une vision commune. Notre voyage a commencé avec une poignée de passionnés et s'est transformé en une communauté vibrante.</p>
                            <a href="histoire.php" class="btn-outline-premium">Lire le récit complet</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Paiement -->
        <section id="paiement" class="section-paiement py-5 bg-light">
            <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-xl-8">
                        <div class="payment-wrapper shadow-lg">
                            <div class="row g-0">
                                <div class="col-md-6 bg-dark-blue p-5 text-white">
                                    <h6 class="text-uppercase mb-3 text-info">Sécurisé</h6>
                                    <h2 class="display-6 mb-4">Finalisez votre <span>Scolarité</span></h2>
                                    <p>Accédez à notre plateforme de paiement simplifiée pour régler vos frais en toute tranquillité.</p>
                                </div>
                                <div class="col-md-6 bg-white p-5 text-center">
                                    <h4 class="mb-4">Modes de paiement</h4>
                                    <div class="payment-methods mb-5">
                                        <i class="fab fa-cc-visa fa-3x mx-2"></i>
                                        <i class="fab fa-cc-mastercard fa-3x mx-2"></i>
                                        <i class="fas fa-mobile-alt fa-3x mx-2"></i>
                                    </div>
                                    <a href="payment.php" class="btn-pay-now">Procéder au paiement</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Contact -->
        <section id="contact" class="section-contact py-5 bg-white">
            <div class="container py-5">
                <div class="row mb-5 text-center">
                    <div class="col-lg-8 mx-auto">
                        <h6 class="text-uppercase text-primary fw-bold mb-3">Contactez-nous</h6>
                        <h2 class="display-5 section-title">Restons en <span>contact</span>.</h2>
                    </div>
                </div>
                <div class="row g-5">
                    <div class="col-lg-5">
                        <div class="contact-info-box p-4 h-100 shadow-sm bg-light">
                            <h4 class="mb-4">Nos Coordonnées</h4>
                            <ul class="list-unstyled">
                                <li class="mb-3"><i class="fas fa-map-marker-alt text-primary me-3"></i> C/Matete Q/Bahumbu1 N°10, Kinshasa, RDC</li>
                                <li class="mb-3"><i class="fas fa-phone text-primary me-3"></i> +243 81 000 0000</li>
                                <li class="mb-3"><i class="fas fa-envelope text-primary me-3"></i> contact@ep4bahumbu.com</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <form action="contact.php" method="POST" class="p-4 shadow-sm bg-light rounded">
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Votre nom" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Votre email" required>
                            </div>
                            <div class="mb-3">
                                <textarea name="message" class="form-control" rows="5" placeholder="Votre message" required></textarea>
                            </div>
                            <button type="submit" class="btn-premium w-100">Envoyer le message</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>