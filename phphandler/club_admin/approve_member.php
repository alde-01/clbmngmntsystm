<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'club_admin') {
    header("Location: ../login.php?role=club_admin");
    exit();
}

require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $membershipId = $_GET['id'];

    // 1. Approve the membership
    $approveStmt = $pdo->prepare("UPDATE memberships SET status = 'approved' WHERE membership_id = ?");
    $approveStmt->execute([$membershipId]);

    // 2. Get student info and club name
    $studentStmt = $pdo->prepare("
        SELECT s.name, s.email, c.club_name
        FROM memberships m
        INNER JOIN students s ON m.student_id = s.student_id
        INNER JOIN clubs c ON m.club_id = c.club_id
        WHERE m.membership_id = ?
    ");
    $studentStmt->execute([$membershipId]);
    $student = $studentStmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        // 3. Check if user already exists
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $checkStmt->execute([$student['email']]);
        $exists = $checkStmt->fetchColumn();

        if (!$exists) {
            // 4. Generate plain password from club name
            $plainPassword = strtolower(str_replace(' ', '', $student['club_name']));

            // 5. Insert into users table
            $insertStmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'club_member')");
            $insertStmt->execute([$student['name'], $student['email'], $plainPassword]);
        }
    }

    header("Location: ../../club_admin/clubadmin_dashboard.php");
    exit();
} else {
    echo "<p>Invalid membership ID.</p>";
}
?>
