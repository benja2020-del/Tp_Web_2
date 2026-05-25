<?php
$page_title = "Notre Histoire";
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<main>
    <section class="hero-page d-flex align-items-center" style="background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.8)), url('assets/images/ecole_vue_generale.jpg') center/cover; min-height: 400px;">
        <div class="container text-center text-white">
            <h6 class="text-uppercase mb-3" style="color: #3498db;">Découvrez notre héritage</h6>
            <h1 class="display-3 mb-4">Ancrés dans le passé, <br>tournés vers <span style="color:#3498db;">l'avenir</span>.</h1>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">Une vision, <br><span>une mission.</span></h2>
                    <p class="lead-text">Depuis sa fondation, l'EP4 BAHUMBU s'est imposée comme un pilier de l'excellence académique à Kinshasa.</p>
                    <p class="body-text mt-4">Nous formons non seulement des techniciens, mais des leaders capables de transformer le paysage numérique de demain. Notre campus est un espace d'innovation où chaque élève est encouragé à repousser ses limites.</p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="assets/images/eleve1.jpg" class="img-fluid rounded shadow-sm mb-3" alt="Élèves en classe">
                            <img src="assets/images/ecole_couloir.jpg" class="img-fluid rounded shadow-sm" alt="Couloir école">
                        </div>
                        <div class="col-6 pt-5">
                            <img src="assets/images/laboratoire.jpg" class="img-fluid rounded shadow-sm mb-3" alt="Labo info">
                            <img src="assets/images/eleve2.jpg" class="img-fluid rounded shadow-sm" alt="Élève travaillant">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h2 class="section-title">Notre <span>Parcours</span></h2>
                    <p class="body-text">De la première pierre posée en 1955 aux innovations technologiques d'aujourd'hui.</p>
                </div>
            </div>
            <div class="history-narrative text-center mx-auto" style="max-width: 800px; font-size: 1.2rem; color: #2c3e50; line-height: 2; font-style: italic;">
                "L'histoire de notre école est celle d'une résilience constante. Elle a vu passer des générations de bâtisseurs qui ont façonné ce que nous sommes aujourd'hui."
            </div>
            <div class="mt-5 text-center">
                <div class="dirigeants-cta p-5 shadow-sm rounded-4 bg-white border">
                    <h4 class="mb-3">La lignée de nos bâtisseurs</h4>
                    <p class="text-muted mb-4">Découvrez la galerie complète des directeurs et dirigeants qui ont marqué l'histoire de l'école.</p>
                    <a href="dirigeants.php" class="btn-outline-premium">Consulter les archives</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section historique détaillée -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mb-5">
                        <h3 class="h3 mb-3">1. Historique</h3>
                        <p>L'école EP4 BAHUMBU a été fondée en 1955 par des missionnaires soucieux de l'éducation locale. Depuis, elle n'a cessé de grandir et de se moderniser pour répondre aux défis du XXIe siècle.</p>
                    </div>
                    <div class="mb-5">
                        <h3 class="h3 mb-3">2. Situation géographique</h3>
                        <p><strong>Adresse :</strong> C/Matete Q/Bahumbu1 N°10, Kinshasa, RDC</p>
                        <p>L'école est facilement accessible par tous les moyens de transport, au cœur d'un quartier dynamique.</p>
                    </div>
                    <div class="mb-5">
                        <h3 class="h3 mb-3">3. Organigramme</h3>
                        <div class="bg-light p-4 rounded">
                            <div class="text-center fw-bold mb-3">Direction Générale</div>
                            <div class="row text-center">
                                <div class="col-md-4"><div class="bg-white p-2 rounded border">Direction de Discipline</div></div>
                                <div class="col-md-4"><div class="bg-white p-2 rounded border">Direction Pédagogique</div></div>
                                <div class="col-md-4"><div class="bg-white p-2 rounded border">Secrétariat</div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require_once 'includes/footer.php'; ?>
<script src="js/main.js"></script>