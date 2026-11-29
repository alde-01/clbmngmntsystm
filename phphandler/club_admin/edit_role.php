<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

$user_id = $_POST['user_id'] ?? null;
$role    = $_POST['role'] ?? null;

if ($user_id && $role) {
    try {
        $stmtUser = $pdo->prepare("UPDATE users SET role = :role WHERE user_id = :user_id");
        $stmtUser->execute([
            ':role'    => $role,
            ':user_id' => $user_id
        ]);
        header("Location: ../../club_admin/view_members.php?success=Role+updated+successfully");
        exit;
    } catch (Exception $e) {
        header("Location: ../../club_admin/view_members.php?error=Failed+to+update+role");
        exit;
    }
} else {
    header("Location: ../../club_admin/view_members.php?error=Missing+required+fields");
    exit;
}
?>
