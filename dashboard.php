<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

redirectIfNotLoggedIn();

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$database = new Database();
$db = $database->getConnection();

$content = '';
$title = 'Tableau de bord';

// ------------------------------------------------------------
// ADMINISTRATEUR
// ------------------------------------------------------------
if ($role === 'admin') {
    $title = 'Administration - EP4 BAHUMBU';

    // 1. Statistiques
    $stats = [];
    $queries = [
        'students' => "SELECT COUNT(*) as count FROM students",
        'teachers' => "SELECT COUNT(*) as count FROM teachers",
        'payments' => "SELECT SUM(amount) as total FROM payments WHERE status = 'completed'",
        'users'    => "SELECT COUNT(*) as count FROM users"
    ];
    foreach ($queries as $key => $sql) {
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $stats[$key] = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 2. Récupération des classes (pour les listes déroulantes)
    $classes = $db->query("SELECT id, name FROM classes ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

    // 3. Traitement création enseignant
    $teacher_message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_teacher'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $class_id = $_POST['class_id'];

        $db->beginTransaction();
        try {
            $insertUser = "INSERT INTO users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, 'teacher')";
            $userStmt = $db->prepare($insertUser);
            $userStmt->execute([$email, $password, $name, $phone]);
            $user_id_new = $db->lastInsertId();

            $insertTeacher = "INSERT INTO teachers (user_id, class_id, hire_date) VALUES (?, ?, CURDATE())";
            $teacherStmt = $db->prepare($insertTeacher);
            $teacherStmt->execute([$user_id_new, $class_id]);

            $db->commit();
            $teacher_message = '<div class="alert alert-success">Enseignant créé avec succès !</div>';
        } catch(Exception $e) {
            $db->rollBack();
            $teacher_message = '<div class="alert alert-danger">Erreur : ' . $e->getMessage() . '</div>';
        }
    }

    // 4. Traitement création élève
    $student_message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_student'])) {
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'] ?? '';
        $class_id = $_POST['class_id'];
        $student_number = $_POST['student_number'];
        $birth_date = $_POST['birth_date'];
        $address = $_POST['address'];
        $plain_password = $_POST['password'] ?? 'student123';
        $password_hash = password_hash($plain_password, PASSWORD_DEFAULT);

        $db->beginTransaction();
        try {
            // Insérer dans users
            $insertUser = "INSERT INTO users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, 'student')";
            $userStmt = $db->prepare($insertUser);
            $userStmt->execute([$email, $password_hash, $full_name, $phone]);
            $user_id = $db->lastInsertId();

            // Insérer dans students
            $insertStudent = "INSERT INTO students (user_id, class_id, student_number, birth_date, address, enrollment_date) VALUES (?, ?, ?, ?, ?, CURDATE())";
            $studentStmt = $db->prepare($insertStudent);
            $studentStmt->execute([$user_id, $class_id, $student_number, $birth_date, $address]);

            $db->commit();
            $student_message = "<div class='alert alert-success'>Élève créé avec succès ! Mot de passe : <strong>$plain_password</strong></div>";
        } catch(Exception $e) {
            $db->rollBack();
            $student_message = '<div class="alert alert-danger">Erreur : ' . $e->getMessage() . '</div>';
        }
    }

    // 5. Derniers paiements
    $payments = $db->query("
        SELECT p.*, u.full_name as student_name 
        FROM payments p 
        JOIN students s ON p.student_id = s.id 
        JOIN users u ON s.user_id = u.id 
        ORDER BY p.created_at DESC LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);

    // 6. Génération du contenu HTML
    ob_start();
    ?>
    <!-- Cartes statistiques -->
    <div class="row mb-4">
        <div class="col-md-3"><div class="card bg-primary text-white"><div class="card-body"><h5>Élèves</h5><h2><?= $stats['students']['count'] ?></h2></div></div></div>
        <div class="col-md-3"><div class="card bg-success text-white"><div class="card-body"><h5>Enseignants</h5><h2><?= $stats['teachers']['count'] ?></h2></div></div></div>
        <div class="col-md-3"><div class="card bg-info text-white"><div class="card-body"><h5>Total paiements</h5><h2><?= number_format($stats['payments']['total'] ?? 0, 0, ',', ' ') ?> FC</h2></div></div></div>
        <div class="col-md-3"><div class="card bg-warning text-white"><div class="card-body"><h5>Utilisateurs</h5><h2><?= $stats['users']['count'] ?></h2></div></div></div>
    </div>

    <!-- Onglets -->
    <ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
        <li class="nav-item"><button class="nav-link active" id="teacher-tab" data-bs-toggle="tab" data-bs-target="#teacher" type="button">➕ Créer un enseignant</button></li>
        <li class="nav-item"><button class="nav-link" id="student-tab" data-bs-toggle="tab" data-bs-target="#student" type="button">🎓 Créer un élève</button></li>
    </ul>

    <div class="tab-content">
        <!-- Onglet Enseignant -->
        <div class="tab-pane fade show active" id="teacher">
            <div class="card shadow-sm">
                <div class="card-body">
                    <?= $teacher_message ?>
                    <form method="POST">
                        <div class="mb-3"><label>Nom complet</label><input type="text" name="name" class="form-control" required></div>
                        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                        <div class="mb-3"><label>Téléphone</label><input type="tel" name="phone" class="form-control"></div>
                        <div class="mb-3"><label>Mot de passe</label><input type="password" name="password" class="form-control" required></div>
                        <div class="mb-3"><label>Classe attribuée</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">Choisir</option>
                                <?php foreach($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" name="create_teacher" class="btn btn-primary">Créer l'enseignant</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Onglet Élève -->
        <div class="tab-pane fade" id="student">
            <div class="card shadow-sm">
                <div class="card-body">
                    <?= $student_message ?>
                    <form method="POST">
                        <div class="mb-3"><label>Nom complet</label><input type="text" name="full_name" class="form-control" required></div>
                        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                        <div class="mb-3"><label>Téléphone</label><input type="tel" name="phone" class="form-control"></div>
                        <div class="mb-3"><label>Matricule (ex: STU-2025-001)</label><input type="text" name="student_number" class="form-control" required></div>
                        <div class="mb-3"><label>Date de naissance</label><input type="date" name="birth_date" class="form-control" required></div>
                        <div class="mb-3"><label>Adresse</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                        <div class="mb-3"><label>Classe</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">Choisir</option>
                                <?php foreach($classes as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3"><label>Mot de passe</label><input type="text" name="password" class="form-control" placeholder="Laissez vide pour 'student123'"></div>
                        <button type="submit" name="create_student" class="btn btn-success">Créer l'élève</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Derniers paiements -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white"><h5 class="mb-0">Derniers paiements</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead><tr><th>Élève</th><th>Trimestre</th><th>Montant</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php foreach($payments as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['student_name']) ?></td>
                            <td><?= $p['trimester'] ?></td>
                            <td><?= number_format($p['amount'],0,',',' ') ?> FC</td>
                            <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php
    $content = ob_get_clean();

// ------------------------------------------------------------
// ENSEIGNANT
// ------------------------------------------------------------
} elseif ($role === 'teacher') {
    $title = 'Espace Enseignant';
    // ... (votre code existant pour enseignant, inchangé)
    // Je ne le recopie pas ici pour garder la réponse lisible.
    // Vous pouvez conserver votre code actuel pour enseignant, parent et étudiant.

// ------------------------------------------------------------
// PARENT
// ------------------------------------------------------------
} elseif ($role === 'parent') {
    $title = 'Espace Parent - Suivi Scolarité';
    // ... (votre code existant)

// ------------------------------------------------------------
// ÉLÈVE
// ------------------------------------------------------------
} elseif ($role === 'student') {
    $title = 'Mon Espace Élève';
    // ... (votre code existant)
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <main style="padding-top: 100px;">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="display-6"><?= $_SESSION['role'] === 'admin' ? 'Administration' : 'Tableau de bord' ?></h1>
                <span class="badge bg-primary"><?= ucfirst($_SESSION['role']) ?></span>
            </div>
            <?= $content ?>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>