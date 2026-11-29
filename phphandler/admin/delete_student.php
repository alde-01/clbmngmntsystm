<?php
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

if (isset($_POST['id'])) {

    $stmt = $pdo->prepare("DELETE FROM students WHERE id = :id");

    if ($stmt->execute([':id' => $_POST['id']])) {
        header("Location: ../../admin/admin_dashboard.php?deleted=1&openModal=studentModal");
        exit();
    } else {
        header("Location: ../../admin/admin_dashboard.php?error=1&openModal=studentModal");
        exit();
    }
} else {
    header("Location: ../../admin/admin_dashboard.php?error=1&openModal=studentModal");
    exit();
}
