<?php
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("
        UPDATE students SET
            student_id = :student_id,
            name = :name,
            email = :email,
            year = :year,
            college = :college
        WHERE id = :id
    ");

    $success = $stmt->execute([
        ':student_id' => $_POST['student_id'],
        ':name'       => $_POST['name'],
        ':email'      => $_POST['email'],
        ':year'       => $_POST['year'],
        ':college'    => $_POST['college'],
        ':id'         => $_POST['id'],
    ]);

    if ($success) {
        header("Location: ../../admin/admin_dashboard.php?updated=1&openModal=studentModal");
        exit();
    } else {
        header("Location: ../../admin/admin_dashboard.php?error=1&openModal=studentModal");
        exit();
    }
}
