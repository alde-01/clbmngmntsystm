<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found. Please log in.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $announcement_id = $_POST['announcement_id'] ?? null;

    if ($announcement_id) {
        try {
            $stmt = $pdo->prepare("DELETE FROM announcements WHERE announcement_id = ? AND club_id = ?");
            $stmt->execute([$announcement_id, $club_id]);

            if ($stmt->rowCount() > 0) {
                $_SESSION['success'] = "Announcement deleted successfully.";
            } else {
                $_SESSION['info'] = "No announcement found or already deleted.";
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Invalid announcement ID.";
    }

    header("Location: ../../club_members/view_announcements.php");
    exit();
}
?>
