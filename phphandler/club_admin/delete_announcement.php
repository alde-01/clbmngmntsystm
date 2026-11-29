<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $announcement_id = $_POST['announcement_id'] ?? null;

    if (!empty($announcement_id)) {
        try {
            $stmt = $pdo->prepare("DELETE FROM announcements WHERE announcement_id = :announcement_id");
            $stmt->execute([':announcement_id' => $announcement_id]);

            header("Location: ../../club_admin/view_announcements.php?success=Announcement+deleted+successfully");
            exit;
        } catch (Exception $e) {
            header("Location: ../../club_admin/view_announcements.php?error=Failed+to+delete+announcement");
            exit;
        }
    } else {
        header("Location: ../../club_admin/view_announcements.php?error=Invalid+announcement+ID");
        exit;
    }
}
?>
