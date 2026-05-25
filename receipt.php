<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
redirectIfNotLoggedIn();

$payment_id = $_GET['id'] ?? 0;
if (!$payment_id) {
    header("Location: dashboard.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$query = "SELECT p.*, u.full_name as student_name, c.name as class_name,
          u2.full_name as payer_name, u2.email as payer_email, u2.phone as payer_phone
          FROM payments p
          JOIN students s ON p.student_id = s.id
          JOIN users u ON s.user_id = u.id
          JOIN classes c ON s.class_id = c.id
          LEFT JOIN users u2 ON p.payer_email = u2.email
          WHERE p.id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $payment_id);
$stmt->execute();
$payment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$payment) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de paiement - EP4 BAHUMBU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { padding: 20px; }
            .receipt-container { box-shadow: none; border: 1px solid #ddd; }
        }
        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light pt-5">
    <div class="container py-4">
        <div class="receipt-container p-4">
            <div class="text-center mb-4">
                <h2 class="mb-0">EP4 BAHUMBU</h2>
                <p class="text-muted">C/Matete Q/Bahumbu1 N°10 - Kinshasa, RDC</p>
                <h4 class="mt-3">REÇU DE PAIEMENT</h4>
                <hr>
            </div>
            
            <div class="row mb-4">
                <div class="col-sm-6">
                    <strong>N° Reçu :</strong> <?= htmlspecialchars($payment['receipt_number']) ?><br>
                    <strong>Date :</strong> <?= date('d/m/Y H:i', strtotime($payment['created_at'])) ?>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <strong>Transaction ID :</strong> <?= htmlspecialchars($payment['transaction_id']) ?>
                </div>
            </div>
            
            <div class="mb-4">
                <h5>Informations du payeur</h5>
                <p class="mb-1"><?= htmlspecialchars($payment['payer_name'] ?? $payment['payer_email']) ?></p>
                <p class="mb-1">Email : <?= htmlspecialchars($payment['payer_email']) ?></p>
                <p>Téléphone : <?= htmlspecialchars($payment['payer_phone'] ?? '-') ?></p>
            </div>
            
            <div class="mb-4">
                <h5>Informations de l'élève</h5>
                <p class="mb-1"><?= htmlspecialchars($payment['student_name']) ?></p>
                <p>Classe : <?= htmlspecialchars($payment['class_name']) ?></p>
            </div>
            
            <div class="mb-4">
                <h5>Détails du paiement</h5>
                <table class="table table-bordered">
                    <tr><th>Trimestre</th><td><?= $payment['trimester'] ?>er Trimestre</td></tr>
                    <tr><th>Montant</th><td class="fw-bold text-success"><?= number_format($payment['amount'], 0, ',', ' ') ?> FC</td></tr>
                    <tr><th>Mode de paiement</th><td><?= htmlspecialchars($payment['payment_method']) ?></td></tr>
                    <tr><th>Statut</th><td><span class="badge bg-success">Validé</span></td></tr>
                </table>
            </div>
            
            <div class="text-center mt-4 pt-3 border-top">
                <p class="text-muted">Merci pour votre confiance !<br>Ce reçu fait office de preuve de paiement.</p>
            </div>
        </div>
        
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary">Imprimer / PDF</button>
            <a href="dashboard.php" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</body>
</html>