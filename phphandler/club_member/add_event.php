<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// 🔐 Only allow club_leader to add events
if (!isset($_SESSION['email'], $_SESSION['role']) || $_SESSION['role'] !== 'club_leader') {
    $_SESSION['error'] = "Unauthorized access.";
    header("Location: ../../club_members/view_events.php");
    exit();
}

// 📌 Get club_id from session
$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    $_SESSION['error'] = "Club ID not found.";
    header("Location: ../../club_members/view_events.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = trim($_POST['event_name'] ?? '');
    $date       = $_POST['date'] ?? '';
    $time       = $_POST['time'] ?? '';
    $location   = trim($_POST['location'] ?? '');

    if ($event_name && $date && $time && $location) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO events (club_id, event_name, date, time, location)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$club_id, $event_name, $date, $time, $location]);

            $_SESSION['success'] = "Event added successfully.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "All fields are required.";
    }

    header("Location: ../../club_members/view_events.php");
    exit();
}
?>
