<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['club_member','club_leader'])) {
    header("Location: ../../login.php?error=Unauthorized");
    exit;
}

$user_id = $_SESSION['user_id'];
$email   = $_SESSION['email'];

// Fetch student info
$stmt = $pdo->prepare("
    SELECT s.student_id, s.name, c.club_name, m.membership_id
    FROM students s
    INNER JOIN memberships m ON s.student_id = m.student_id
    INNER JOIN clubs c ON m.club_id = c.club_id
    WHERE s.email = :email AND m.status = 'approved'
    LIMIT 1
");
$stmt->execute([':email' => $email]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$student_name = $student['name'] ?? 'Unknown';
$student_id   = $student['student_id'] ?? 'N/A';
$club_name    = $student['club_name'] ?? 'N/A';
$membership_id  = $student['membership_id'] ?? null;

// Fetch announcements for this club
$announcementList = [];
if (!empty($club_name)) {
    $stmtAnn = $pdo->prepare("
        SELECT a.date, a.message
        FROM announcements a
        INNER JOIN clubs c ON a.club_id = c.club_id
        WHERE c.club_name = :club_name
        ORDER BY a.date DESC
        LIMIT 3
    ");
    $stmtAnn->execute([':club_name' => $club_name]);
    $announcementList = $stmtAnn->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch upcoming events for this club
$eventList = [];
if (!empty($club_name)) {
    $stmtEvt = $pdo->prepare("
        SELECT e.event_name, e.date, e.location
        FROM events e
        INNER JOIN clubs c ON e.club_id = c.club_id
        WHERE c.club_name = :club_name AND e.date >= CURDATE()
        ORDER BY e.date ASC
        LIMIT 3
    ");
    $stmtEvt->execute([':club_name' => $club_name]);
    $eventList = $stmtEvt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch tasks assigned to this student
$taskList = [];
$stmtTask = $pdo->prepare("
    SELECT t.task_name, t.status
    FROM tasks t
    WHERE t.membership_id = :membership_id
    ORDER BY t.due_date DESC
    LIMIT 3
");
$stmtTask->execute([':membership_id' => $membership_id]);
$taskList = $stmtTask->fetchAll(PDO::FETCH_ASSOC);
?>