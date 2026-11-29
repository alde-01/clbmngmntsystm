<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// 🔐 Only allow club_leader to add announcements
if (!isset($_SESSION['email'], $_SESSION['role']) || $_SESSION['role'] !== 'club_leader') {
    $_SESSION['error'] = "Unauthorized access.";
    header("Location: ../../club_members/view_announcements.php");
    exit();
}

// 📌 Get club_id from session
$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    $_SESSION['error'] = "Club ID not found.";
    header("Location: ../../club_members/view_announcements.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    $date    = $_POST['date'] ?? '';

    if ($message && $date) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO announcements (club_id, message, date)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$club_id, $message, $date]);

            $_SESSION['success'] = "Announcement added successfully.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "All fields are required.";
    }

    header("Location: ../../club_members/view_announcements.php");
    exit();
}
?>
