<?php
$page_title = "Contact";
require_once 'includes/header.php';
require_once 'includes/navbar.php';

$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Traitement simple (envoi email ou stockage)
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    // Ici vous pouvez ajouter un envoi d'email avec mail() ou stocker en base
    $message_sent = true;
}
?>
<main>
    <section class="hero-page-sm d-flex align-items-center bg-dark-blue">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white">Nous sommes à <span style="color:#3498db;">votre écoute</span></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center bg-transparent">
                    <li class="breadcrumb-item"><a href="index.php" class="text-info">Accueil</a></li>
                    <li class="breadcrumb-item active text-white-50">Contact</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-5">
            <?php if($message_sent): ?>
                <div class="alert alert-success text-center">Merci ! Votre message a bien été envoyé.</div>
            <?php endif; ?>
            <div class="row g-5">
                <div class="col-lg-5">
                    <div class="contact-info-box p-4 h-100 shadow-sm bg-light rounded-4">
                        <h3 class="mb-4">Kinshasa Campus</h3>
                        <div class="contact-item d-flex mb-4">
                            <i class="fas fa-map-marker-alt fa-lg text-primary me-3 mt-1"></i>
                            <div><strong>Adresse</strong><br><span class="text-muted">C/Matete Q/Bahumbu1 N°10, Kinshasa, RDC</span></div>
                        </div>
                        <div class="contact-item d-flex mb-4">
                            <i class="fas fa-envelope fa-lg text-primary me-3 mt-1"></i>
                            <div><strong>Email</strong><br><span class="text-muted">contact@ep4bahumbu.com</span></div>
                        </div>
                        <div class="contact-item d-flex mb-4">
                            <i class="fas fa-phone-alt fa-lg text-primary me-3 mt-1"></i>
                            <div><strong>Téléphone</strong><br><span class="text-muted">+243 81 000 0000</span></div>
                        </div>
                        <div class="contact-item d-flex">
                            <i class="fab fa-whatsapp fa-lg text-success me-3 mt-1"></i>
                            <div><strong>WhatsApp</strong><br><span class="text-muted">+243 82 000 0000</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="form-wrapper p-4 p-md-5 shadow-lg rounded-4 bg-white border">
                        <h2 class="mb-4">Envoyez-nous un <span class="text-primary">message</span></h2>
                        <form method="POST">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Votre nom" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Votre email" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="subject" class="form-control form-control-lg" placeholder="Objet">
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control form-control-lg" rows="6" placeholder="Votre message" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-premium px-5">Envoyer maintenant</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require_once 'includes/footer.php'; ?>
<script src="js/main.js"></script>