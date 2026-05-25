<?php
// Fichier: signup.php
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $child_email = $_POST['child_email'] ?? '';
    
    if ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas";
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        // Vérifier si l'élève existe avec cet email
        $query = "SELECT s.id, u.id as user_id FROM students s 
                  JOIN users u ON s.user_id = u.id 
                  WHERE u.email = :email AND u.role = 'student'";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $child_email);
        $stmt->execute();
        
        if ($student = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Vérifier si le parent existe déjà
            $checkParent = "SELECT id FROM users WHERE email = :email";
            $checkStmt = $db->prepare($checkParent);
            $checkStmt->bindParam(':email', $email);
            $checkStmt->execute();
            
            if ($checkStmt->fetch()) {
                $error = "Cet email est déjà utilisé";
            } else {
                // Créer le compte parent
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insertUser = "INSERT INTO users (email, password, full_name, phone, role) 
                               VALUES (:email, :password, :full_name, :phone, 'parent')";
                $userStmt = $db->prepare($insertUser);
                $userStmt->bindParam(':email', $email);
                $userStmt->bindParam(':password', $hashed_password);
                $userStmt->bindParam(':full_name', $full_name);
                $userStmt->bindParam(':phone', $phone);
                
                if ($userStmt->execute()) {
                    $parent_id = $db->lastInsertId();
                    
                    // Lier le parent à l'élève
                    $linkQuery = "INSERT INTO parent_students (parent_id, student_id) VALUES (:parent_id, :student_id)";
                    $linkStmt = $db->prepare($linkQuery);
                    $linkStmt->bindParam(':parent_id', $parent_id);
                    $linkStmt->bindParam(':student_id', $student['id']);
                    $linkStmt->execute();
                    
                    // Mettre à jour student.parent_id
                    $updateStudent = "UPDATE students SET parent_id = :parent_id WHERE id = :student_id";
                    $updateStmt = $db->prepare($updateStudent);
                    $updateStmt->bindParam(':parent_id', $parent_id);
                    $updateStmt->bindParam(':student_id', $student['id']);
                    $updateStmt->execute();
                    
                    $success = "Compte créé avec succès! Vous pouvez maintenant vous connecter.";
                } else {
                    $error = "Erreur lors de la création du compte";
                }
            }
        } else {
            $error = "Aucun élève trouvé avec cet email. Veuillez vérifier l'email de votre enfant.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Parent - EP4 BAHUMBU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="display-6">EP4 <span class="text-primary">BAHUMBU</span></h2>
                            <p class="text-muted">Inscription des parents</p>
                        </div>
                        
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>
                        <?php if($success): ?>
                            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Nom complet</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mot de passe</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirmer le mot de passe</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email de votre enfant</label>
                                <input type="email" name="child_email" class="form-control" placeholder="email de l'élève" required>
                                <small class="text-muted">Votre enfant doit déjà avoir un compte à l'école</small>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">S'inscrire</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>