<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// 🔐 Allow only club_member and club_leader to mark tasks done
if (!isset($_SESSION['email'], $_SESSION['role']) || 
   !in_array($_SESSION['role'], ['club_member','club_leader'])) {
    $_SESSION['error'] = "Unauthorized access.";
    header("Location: ../../club_members/view_tasks.php");
    exit();
}

$club_id       = $_SESSION['club_id'] ?? null;
$membership_id = $_SESSION['membership_id'] ?? null;

if (!$club_id || !$membership_id) {
    $_SESSION['error'] = "Club or membership ID not found.";
    header("Location: ../../club_members/view_tasks.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'] ?? null;

    if ($task_id) {
        try {
            $stmt = $pdo->prepare("
                UPDATE tasks 
                SET status = 'performed'
                WHERE task_id = ? AND membership_id = ? AND club_id = ?
            ");
            $stmt->execute([$task_id, $membership_id, $club_id]);

            if ($stmt->rowCount() > 0) {
                $_SESSION['success'] = "Task marked as done.";
            } else {
                $_SESSION['info'] = "No changes made. Task may not belong to you or is already completed.";
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Invalid task ID.";
    }

    header("Location: ../../club_members/view_tasks.php");
    exit();
}
?>
