<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

$database = new Database();
$db = $database->getConnection();

switch($action) {
    case 'get_student':
        $email = $data['email'] ?? '';
        $query = "SELECT s.id, u.full_name, c.name as class_name 
                  FROM students s 
                  JOIN users u ON s.user_id = u.id 
                  JOIN classes c ON s.class_id = c.id 
                  WHERE u.email = :email";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'student' => $student]);
        break;
        
    case 'get_fees':
        $trimester = $data['trimester'] ?? 1;
        $query = "SELECT amount FROM fees WHERE trimester = :trimester AND academic_year = '2025-2026'";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':trimester', $trimester);
        $stmt->execute();
        $fee = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'amount' => $fee['amount'] ?? 150000]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action inconnue']);
}
?>