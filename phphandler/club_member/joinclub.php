<?php
ob_start();
session_start();
header('Content-Type: application/json');
require_once '../../db_connection.php';

ini_set('display_errors', 0);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/joinclub_error.log');

// Utility function to normalize strings
function normalize($value) {
    return strtoupper(trim(preg_replace('/[^A-Z]/i', '', $value)));
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_registration'])) {
        // Sanitize inputs
        $membership_id = trim($_POST['membership_id'] ?? '');
        $club_id = trim($_POST['club_id'] ?? '');
        $student_id = trim($_POST['student_id'] ?? '');
        $student_name = trim($_POST['name'] ?? '');
        $student_email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (!$membership_id || !$club_id || !$student_id || !$student_name || !$student_email) {
            echo json_encode(["success" => false, "reason" => "Missing required fields."]);
            exit;
        }

        // Fetch student record including password
        $studentStmt = $pdo->prepare("SELECT college, password FROM students WHERE student_id = ?");
        $studentStmt->execute([$student_id]);
        $student = $studentStmt->fetch(PDO::FETCH_ASSOC);

        if (!$student || empty($student['college'])) {
            echo json_encode(["success" => false, "reason" => "Student not found or missing college info."]);
            exit;
        }

        // Fetch club academic base
        $clubStmt = $pdo->prepare("SELECT academic_based FROM clubs WHERE club_id = ?");
        $clubStmt->execute([$club_id]);
        $club = $clubStmt->fetch(PDO::FETCH_ASSOC);

        if (!$club || empty($club['academic_based'])) {
            echo json_encode(["success" => false, "reason" => "Club not found or missing academic base."]);
            exit;
        }

        // Normalize both values
        $student_college = normalize($student['college']);
        $club_base = normalize($club['academic_based']);

        // Eligibility logic
        if ($club_base !== 'GENERAL' && $club_base !== $student_college) {
            echo json_encode([
                "success" => false,
                "reason" => "You are not eligible to join this club. It is for " . $club_base . " students only."
            ]);
            exit;
        }

        // Check for duplicate membership
        $check = $pdo->prepare("SELECT COUNT(*) FROM memberships WHERE club_id = ? AND student_id = ?");
        $check->execute([$club_id, $student_id]);
        if ($check->fetchColumn() > 0) {
            echo json_encode([
                "success" => false,
                "reason" => "You have already requested to join this club."
            ]);
            exit;
        }

        // Save password if not yet set
        if (empty($student['password']) && $password) {
            $updatePassword = $pdo->prepare("UPDATE students SET password = ? WHERE student_id = ?");
            $updatePassword->execute([$password, $student_id]);

            if ($updatePassword->rowCount() > 0) {
                error_log("✅ Password saved for student_id: $student_id");
            } else {
                error_log("❌ Password update failed or already set for student_id: $student_id");
            }
        }

        // Insert membership request
        $stmt = $pdo->prepare("INSERT INTO memberships 
            (membership_id, student_id, student_name, email, club_id,  date_joined, status) 
            VALUES (?, ?, ?, ?, ?, NOW(), ?)");
        $stmt->execute([
            $membership_id,
            $student_id,
            $student_name,
            $student_email,
            $club_id,
            'Pending'
        ]);

        echo json_encode([
            "success" => true,
            "message" => "Your request to join has been submitted. Status: Pending"
        ]);
    } else {
        echo json_encode(["success" => false, "reason" => "Invalid request."]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "reason" => "Server error: " . $e->getMessage()]);
}
ob_end_flush();
?>
