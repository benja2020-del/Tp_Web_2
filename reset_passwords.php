<?php
require_once 'config/database.php';

$db = (new Database())->getConnection();

// Liste des emails à corriger avec leurs mots de passe en clair
$accounts = [
    'admin@ep4bahumbu.com' => 'admin123',
    'jean.dupont@example.com' => 'student123',
    'prof.marie@ep4bahumbu.com' => 'teacher123'
];

echo "<h2>Réinitialisation des mots de passe</h2>";

foreach ($accounts as $email => $plain_password) {
    // Générer un nouveau hash
    $new_hash = password_hash($plain_password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("UPDATE users SET password = :hash WHERE email = :email");
    $stmt->execute(['hash' => $new_hash, 'email' => $email]);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ $email mis à jour.<br>";
    } else {
        echo "❌ $email non trouvé.<br>";
    }
}

echo "<p>Terminé. Vous pouvez maintenant vous connecter :<br>
- admin@ep4bahumbu.com / admin123<br>
- jean.dupont@example.com / student123<br>
- prof.marie@ep4bahumbu.com / teacher123</p>";
?>