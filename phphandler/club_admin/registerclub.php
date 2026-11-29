<?php
require '../db_connection.php';

$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $club_name = trim($_POST['club_name']);
    $description = trim($_POST['description']);
    $academic_based = trim($_POST['academic_based']);
    $club_admin = trim($_POST['club_admin']);
    $email = trim($_POST['email']);
    $academic_year = trim($_POST['academic_year']);

    $status = "Pending";
    $registration_date = date('Y-m-d');
    $club_id = null;

    if ($club_name && $description && $club_admin) {
        try {
            // Check for duplicates
            $check = $pdo->prepare("SELECT COUNT(*) FROM club_registrations WHERE club_name = ? AND club_admin = ?");
            $check->execute([$club_name, $club_admin]);
            $exists = $check->fetchColumn();

            if ($exists > 0) {
                $error = "❌ This club has already been registered by the same admin.";
            } else {
                // Insert new registration
                $stmt = $pdo->prepare("INSERT INTO club_registrations (club_name, description, academic_based, club_admin, email, academic_year, status, registration_date, club_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$club_name, $description, $academic_based, $club_admin, $email, $academic_year, $status, $registration_date, $club_id]);
                $success = "✅ Club registration submitted. Please wait for an email for your status of registration send by the admin.";
            }

        } catch (Exception $e) {
            $error = "❌ Error: " . $e->getMessage();
        }
    } else {
        $error = "❌ All fields are required.";
    }
}
?>