<?php
session_start();
require '../../db_connection.php'; // adjust path if needed
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Try existing club_id from session
$club_id = $_SESSION['club_id'] ?? null;

// If not set, derive club_id from the logged-in admin's name
if (!$club_id) {
    $adminName = $_SESSION['name'] ?? null;
    if (!$adminName) {
        die("Admin not found in session. Please log in.");
    }

    $clubStmt = $pdo->prepare("SELECT club_id, club_name FROM clubs WHERE club_admin = ?");
    $clubStmt->execute([$adminName]);
    $club = $clubStmt->fetch(PDO::FETCH_ASSOC);

    if (!$club || empty($club['club_id'])) {
        die("Club not found for admin: " . htmlspecialchars($adminName));
    }

    // Store club_id in session for future requests
    $_SESSION['club_id'] = $club['club_id'];
    $club_id = $club['club_id'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id      = $_POST['event_id'] ?? null;
    $membership_id = $_POST['membership_id'] ?? null;
    $task_name     = trim($_POST['task_name'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $due_date      = $_POST['due_date'] ?? null;

    if (!empty($event_id) && !empty($membership_id) && !empty($task_name) && !empty($due_date)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO tasks (event_id, task_name, description, due_date, membership_id)
                VALUES (:event_id, :task_name, :description, :due_date, :membership_id)
            ");
            $stmt->execute([
                ':event_id'      => $event_id,
                ':task_name'     => $task_name,
                ':description'   => $description,
                ':due_date'      => $due_date,
                ':membership_id' => $membership_id
            ]);

            header("Location: ../../club_admin/clubadmin_dashboard.php?success=Task+assigned+successfully");
            exit;
        } catch (Exception $e) {
            header("Location: ../../club_admin/clubadmin_dashboard.php?error=Failed+to+assign+task");
            exit;
        }
    } else {
        header("Location: ../../club_admin/clubadmin_dashboard.php?error=Missing+required+fields");
        exit;
    }
}
