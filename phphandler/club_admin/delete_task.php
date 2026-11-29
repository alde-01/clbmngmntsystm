<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? null;

    if (!empty($task_id)) {
        try {
            $stmt = $pdo->prepare("DELETE FROM tasks WHERE task_id = :task_id");
            $stmt->execute([':task_id' => $task_id]);

            header("Location: ../../club_admin/view_tasks.php?success=Task+deleted+successfully");
            exit;
        } catch (Exception $e) {
            header("Location: ../../club_admin/view_tasks.php?error=Failed+to+delete+task");
            exit;
        }
    } else {
        header("Location: ../../club_admin/view_tasks.php?error=Invalid+task+ID");
        exit;
    }
}
?>
