<nav class="navbar navbar-expand-md fixed-top custom-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            EP4 <span>BAHUMBU</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav ms-auto mb-2 mb-md-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="histoire.php">Notre Histoire</a></li>
                <li class="nav-item"><a class="nav-link" href="payment.php">Je Paie</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link btn btn-outline-primary ms-2" href="dashboard.php">Tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-danger text-grey ms-2" href="logout.php">Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link btn btn-primary ms-2 text-grey" href="login.php">Connexion</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>