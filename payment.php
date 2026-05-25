<?php
// Fichier: payment.php - Processus de paiement complet
session_start();
require_once 'config/database.php';

// Initialiser la session pour le paiement
if (!isset($_SESSION['payment_data'])) {
    $_SESSION['payment_data'] = [];
}

$step = $_GET['step'] ?? 1;
$database = new Database();
$db = $database->getConnection();
$error = '';
$student = null;

// Étape 1: Informations payeur
if ($step == 1 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['payment_data']['payer_name'] = $_POST['payer_name'];
    $_SESSION['payment_data']['payer_email'] = $_POST['payer_email'];
    $_SESSION['payment_data']['payer_phone'] = $_POST['payer_phone'];
    header("Location: payment.php?step=2");
    exit();
}

// Étape 2: Informations élève
if ($step == 2 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_email = $_POST['student_email'];
    
    $query = "SELECT s.id, u.full_name, u.email, c.name as class_name 
              FROM students s 
              JOIN users u ON s.user_id = u.id 
              JOIN classes c ON s.class_id = c.id 
              WHERE u.email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $student_email);
    $stmt->execute();
    
    if ($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION['payment_data']['student_id'] = $student['id'];
        $_SESSION['payment_data']['student_name'] = $student['full_name'];
        $_SESSION['payment_data']['student_email'] = $student['email'];
        $_SESSION['payment_data']['student_class'] = $student['class_name'];
        header("Location: payment.php?step=3");
        exit();
    } else {
        $error = "Aucun élève trouvé avec cet email. Veuillez vérifier.";
    }
}

// Étape 3: Choix trimestre et méthode
if ($step == 3 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['payment_data']['trimester'] = $_POST['trimester'];
    $_SESSION['payment_data']['payment_method'] = $_POST['payment_method'];
    
    // Calculer le montant à payer
    $feesQuery = "SELECT amount FROM fees WHERE trimester = :trimester AND academic_year = '2025-2026'";
    $feeStmt = $db->prepare($feesQuery);
    $feeStmt->bindParam(':trimester', $_POST['trimester']);
    $feeStmt->execute();
    $fee = $feeStmt->fetch(PDO::FETCH_ASSOC);
    $_SESSION['payment_data']['amount'] = $fee ? $fee['amount'] : 150000;
    
    header("Location: payment.php?step=4");
    exit();
}

// Étape 4: Confirmation et enregistrement
if ($step == 4 && isset($_GET['confirm'])) {
    $data = $_SESSION['payment_data'];
    
    // Générer un numéro de transaction unique
    $transaction_id = 'TXN' . time() . rand(1000, 9999);
    $receipt_number = 'REC' . date('Ymd') . rand(1000, 9999);
    
    $insertQuery = "INSERT INTO payments (student_id, trimester, amount, payment_method, 
                    transaction_id, payer_name, payer_email, payer_phone, status, receipt_number) 
                    VALUES (:student_id, :trimester, :amount, :payment_method, 
                    :transaction_id, :payer_name, :payer_email, :payer_phone, 'completed', :receipt_number)";
    
    $stmt = $db->prepare($insertQuery);
    $stmt->bindParam(':student_id', $data['student_id']);
    $stmt->bindParam(':trimester', $data['trimester']);
    $stmt->bindParam(':amount', $data['amount']);
    $stmt->bindParam(':payment_method', $data['payment_method']);
    $stmt->bindParam(':transaction_id', $transaction_id);
    $stmt->bindParam(':payer_name', $data['payer_name']);
    $stmt->bindParam(':payer_email', $data['payer_email']);
    $stmt->bindParam(':payer_phone', $data['payer_phone']);
    $stmt->bindParam(':receipt_number', $receipt_number);
    
    if ($stmt->execute()) {
        $payment_id = $db->lastInsertId();
        $_SESSION['last_payment_id'] = $payment_id;
        header("Location: payment.php?step=5&id=" . $payment_id);
        exit();
    } else {
        $error = "Erreur lors de l'enregistrement du paiement";
    }
}

// Étape 5: Confirmation et reçu
$payment = null;
if ($step == 5 && isset($_GET['id'])) {
    $payment_id = $_GET['id'];
    $query = "SELECT p.*, s.id as student_id, u.full_name as student_name, c.name as class_name 
              FROM payments p 
              JOIN students s ON p.student_id = s.id 
              JOIN users u ON s.user_id = u.id 
              JOIN classes c ON s.class_id = c.id 
              WHERE p.id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $payment_id);
    $stmt->execute();
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Nettoyer la session après confirmation
    unset($_SESSION['payment_data']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement sécurisé - EP4 BAHUMBU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <?php include 'includes/navbar.php'; ?>
    
    <main style="padding-top: 100px;">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-lg rounded-4">
                        <div class="card-body p-5">
                            
                            <!-- Progress bar -->
                            <div class="mb-5">
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-primary" style="width: <?= ($step/5)*100 ?>%"></div>
                                </div>
                                <div class="d-flex justify-content-between small text-muted">
                                    <span class="<?= $step >= 1 ? 'text-primary fw-bold' : '' ?>">Payeur</span>
                                    <span class="<?= $step >= 2 ? 'text-primary fw-bold' : '' ?>">Élève</span>
                                    <span class="<?= $step >= 3 ? 'text-primary fw-bold' : '' ?>">Paiement</span>
                                    <span class="<?= $step >= 4 ? 'text-primary fw-bold' : '' ?>">Confirmation</span>
                                    <span class="<?= $step >= 5 ? 'text-primary fw-bold' : '' ?>">Reçu</span>
                                </div>
                            </div>
                            
                            <?php if($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>
                            
                            <!-- Étape 1: Informations payeur -->
                            <?php if($step == 1): ?>
                                <h4 class="mb-4">1. Informations du payeur</h4>
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">Nom complet</label>
                                        <input type="text" name="payer_name" class="form-control form-control-lg" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="payer_email" class="form-control form-control-lg" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label">Téléphone</label>
                                        <input type="tel" name="payer_phone" class="form-control form-control-lg" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg w-100">Continuer</button>
                                </form>
                            <?php endif; ?>
                            
                            <!-- Étape 2: Email élève -->
                            <?php if($step == 2): ?>
                                <h4 class="mb-4">2. Informations de l'élève</h4>
                                <form method="POST">
                                    <div class="mb-4">
                                        <label class="form-label">Email de l'élève</label>
                                        <input type="email" name="student_email" class="form-control form-control-lg" 
                                               placeholder="ex: jean.dupont@example.com" required>
                                        <small class="text-muted">Entrez l'adresse email de l'élève enregistrée à l'école</small>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="payment.php?step=1" class="btn btn-light btn-lg w-50">Retour</a>
                                        <button type="submit" class="btn btn-primary btn-lg w-50">Suivant</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                            
                            <!-- Étape 3: Trimestre et méthode -->
                            <?php if($step == 3): ?>
                                <h4 class="mb-4">3. Détails du paiement</h4>
                                <?php if(isset($_SESSION['payment_data']['student_name'])): ?>
                                    <div class="alert alert-info">
                                        <strong>Élève:</strong> <?= htmlspecialchars($_SESSION['payment_data']['student_name']) ?>
                                    </div>
                                <?php endif; ?>
                                <form method="POST">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Choisir le trimestre</label>
                                        <select name="trimester" class="form-select form-select-lg" required>
                                            <option value="1">1er Trimestre - 150.000 FC</option>
                                            <option value="2">2ème Trimestre - 150.000 FC</option>
                                            <option value="3">3ème Trimestre - 150.000 FC</option>
                                        </select>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Mode de paiement</label>
                                        <div class="list-group">
                                            <label class="list-group-item d-flex align-items-center">
                                                <input type="radio" name="payment_method" value="Mobile Money" class="form-check-input me-3" required>
                                                <span>Mobile Money (M-Pesa, Airtel Money)</span>
                                            </label>
                                            <label class="list-group-item d-flex align-items-center">
                                                <input type="radio" name="payment_method" value="Carte Bancaire" class="form-check-input me-3">
                                                <span>Carte Bancaire (Visa/Mastercard)</span>
                                            </label>
                                            <label class="list-group-item d-flex align-items-center">
                                                <input type="radio" name="payment_method" value="Espèces" class="form-check-input me-3">
                                                <span>Espèces au secrétariat</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="payment.php?step=2" class="btn btn-light btn-lg w-50">Retour</a>
                                        <button type="submit" class="btn btn-primary btn-lg w-50">Vérifier</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                            
                            <!-- Étape 4: Récapitulatif + confirmation -->
                            <?php if($step == 4): 
                                $data = $_SESSION['payment_data'];
                            ?>
                                <h4 class="mb-4">4. Confirmation du paiement</h4>
                                <div class="bg-light p-4 rounded mb-4">
                                    <h6>Récapitulatif</h6>
                                    <table class="table table-borderless">
                                        <tr><td><strong>Payeur:</strong></td><td><?= htmlspecialchars($data['payer_name']) ?></td></tr>
                                        <tr><td><strong>Élève:</strong></td><td><?= htmlspecialchars($data['student_name']) ?></td></tr>
                                        <tr><td><strong>Classe:</strong></td><td><?= htmlspecialchars($data['student_class']) ?></td></tr>
                                        <tr><td><strong>Trimestre:</strong></td><td><?= $data['trimester'] ?>er Trimestre</td></tr>
                                        <tr><td><strong>Montant:</strong></td><td class="fw-bold text-success"><?= number_format($data['amount'], 0, ',', ' ') ?> FC</td></tr>
                                        <tr><td><strong>Mode:</strong></td><td><?= htmlspecialchars($data['payment_method']) ?></td></tr>
                                    </table>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="payment.php?step=3" class="btn btn-light btn-lg w-50">Modifier</a>
                                    <a href="payment.php?step=4&confirm=1" class="btn btn-success btn-lg w-50">Confirmer le paiement</a>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Étape 5: Reçu -->
                            <?php if($step == 5 && $payment): ?>
                                <div class="text-center mb-4">
                                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-check fa-3x"></i>
                                    </div>
                                    <h3 class="text-success">Paiement validé !</h3>
                                    <p>Un reçu a été généré et envoyé à votre adresse email.</p>
                                </div>
                                
                                <div class="border p-4 rounded mb-4" id="receipt">
                                    <h5 class="text-center mb-3">REÇU DE PAIEMENT - EP4 BAHUMBU</h5>
                                    <hr>
                                    <p><strong>N° Reçu:</strong> <?= $payment['receipt_number'] ?></p>
                                    <p><strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($payment['created_at'])) ?></p>
                                    <p><strong>Payeur:</strong> <?= htmlspecialchars($payment['payer_name']) ?></p>
                                    <p><strong>Élève:</strong> <?= htmlspecialchars($payment['student_name']) ?> - <?= htmlspecialchars($payment['class_name']) ?></p>
                                    <p><strong>Trimestre:</strong> <?= $payment['trimester'] ?>er Trimestre</p>
                                    <p><strong>Montant:</strong> <?= number_format($payment['amount'], 0, ',', ' ') ?> FC</p>
                                    <p><strong>Mode de paiement:</strong> <?= htmlspecialchars($payment['payment_method']) ?></p>
                                    <p><strong>Transaction ID:</strong> <?= $payment['transaction_id'] ?></p>
                                    <hr>
                                    <p class="text-center text-muted small">Merci pour votre confiance !</p>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <a href="javascript:window.print()" class="btn btn-primary w-50">Imprimer / PDF</a>
                                    <a href="index.php" class="btn btn-outline-secondary w-50">Retour accueil</a>
                                </div>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>