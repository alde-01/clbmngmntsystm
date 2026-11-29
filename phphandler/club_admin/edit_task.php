<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id     = $_POST['task_id'] ?? null;
    $task_name   = trim($_POST['task_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date    = $_POST['due_date'] ?? null;
    $status      = $_POST['status'] ?? null;

    if (!empty($task_id) && !empty($task_name) && !empty($description) && !empty($due_date) && !empty($status)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE tasks
                SET task_name = :task_name,
                    description = :description,
                    due_date = :due_date,
                    status = :status
                WHERE task_id = :task_id
            ");
            $stmt->execute([
                ':task_name'   => $task_name,
                ':description' => $description,
                ':due_date'    => $due_date,
                ':status'      => $status,
                ':task_id'     => $task_id
            ]);

            header("Location: ../../club_admin/view_tasks.php?success=Task+updated+successfully");
            exit;
        } catch (Exception $e) {
            header("Location: ../../club_admin/view_tasks.php?error=Failed+to+update+task");
            exit;
        }
    } else {
        header("Location: ../../club_admin/view_tasks.php?error=Missing+required+fields");
        exit;
    }
}
?>
