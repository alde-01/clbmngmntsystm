<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $announcement_id = $_POST['announcement_id'] ?? null;
    $message         = trim($_POST['message'] ?? '');
    $date            = $_POST['date'] ?? '';

    if ($announcement_id && $message && $date) {
        $stmt = $pdo->prepare("
            UPDATE announcements 
            SET message = ?, date = ?
            WHERE announcement_id = ? AND club_id = ?
        ");
        $stmt->execute([$message, $date, $announcement_id, $club_id]);

        if ($stmt->rowCount() > 0) {
            // ✅ Only show success if something was actually updated
            $_SESSION['success'] = "Announcement updated successfully.";
        } else {
            // No rows changed (same data or invalid ID)
            $_SESSION['info'] = "No changes were made to the announcement.";
        }
    } else {
        $_SESSION['error'] = "Missing required fields.";
    }

    header("Location: ../../club_members/view_announcements.php");
    exit();
}
?>
