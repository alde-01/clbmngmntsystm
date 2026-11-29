<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $announcement_id = $_POST['announcement_id'] ?? null;
    $message         = trim($_POST['message'] ?? '');
    $date            = $_POST['date'] ?? null;

    if (!empty($announcement_id) && !empty($message) && !empty($date)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE announcements
                SET message = :message, date = :date
                WHERE announcement_id = :announcement_id
            ");
            $stmt->execute([
                ':message'         => $message,
                ':date'            => $date,
                ':announcement_id' => $announcement_id
            ]);

            header("Location: ../../club_admin/view_announcements.php?success=Announcement+updated+successfully");
            exit;
        } catch (Exception $e) {
            header("Location: ../../club_admin/view_announcements.php?error=Failed+to+update+announcement");
            exit;
        }
    } else {
        header("Location: ../../club_admin/view_announcements.php?error=Missing+required+fields");
        exit;
    }
}
?>
