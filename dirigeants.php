<?php
$page_title = "Nos Dirigeants";
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<main>
    <section class="hero-page-sm d-flex align-items-center bg-dark-blue">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white">Galerie des <span style="color:#3498db;">Dirigeants</span></h1>
            <p class="text-white-50">L'excellence traversant les générations</p>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row justify-content-center mb-5 text-center">
                <div class="col-lg-7">
                    <h2 class="section-title mb-4">Portraits de <span>Gouvernance</span></h2>
                    <p class="body-text">Chaque ère a été marquée par des leaders visionnaires. Voici ceux qui ont tenu le gouvernail de l'EP4 BAHUMBU depuis sa création.</p>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="leader-card shadow-sm">
                        <div class="leader-img-wrapper position-relative">
                            <img src="assets/images/directeur1.jpg" class="leader-img" alt="Directeur Fondateur">
                            <div class="service-date">1999 — 2005</div>
                        </div>
                        <div class="leader-content text-center">
                            <h4 class="leader-name">Jean-Marc Kabila</h4>
                            <p class="leader-role">Directeur Fondateur</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="leader-card shadow-sm">
                        <div class="leader-img-wrapper position-relative">
                            <img src="assets/images/directeur2.jpg" class="leader-img" alt="Directrice Académique">
                            <div class="service-date">2005 — 2012</div>
                        </div>
                        <div class="leader-content text-center">
                            <h4 class="leader-name">Marie-Thérèse Mwamba</h4>
                            <p class="leader-role">Directrice Académique</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="leader-card shadow-sm">
                        <div class="leader-img-wrapper position-relative">
                            <img src="assets/images/directeur3.jpg" class="leader-img" alt="Directeur Général">
                            <div class="service-date">2012 — 2020</div>
                        </div>
                        <div class="leader-content text-center">
                            <h4 class="leader-name">Alain Mukendi</h4>
                            <p class="leader-role">Directeur Général</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="leader-card shadow-lg">
                        <div class="leader-img-wrapper position-relative">
                            <img src="assets/images/directeur4.jpg" class="leader-img" alt="Directrice Actuelle">
                            <div class="service-date bg-primary">Depuis 2020</div>
                        </div>
                        <div class="leader-content text-center">
                            <h4 class="leader-name">Sarah Tshilombo</h4>
                            <p class="leader-role">Directrice Actuelle</p>
                            <span class="badge rounded-pill bg-info text-dark mt-2">En fonction</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5 pt-5">
                <a href="histoire.php" class="btn-outline-premium">
                    ← Retour à l'histoire
                </a>
            </div>
        </div>
    </section>
</main>
<?php require_once 'includes/footer.php'; ?>
<script src="js/main.js"></script>