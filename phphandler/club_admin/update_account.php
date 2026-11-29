<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id   = $_POST['user_id'] ?? null;
    $name      = trim($_POST['name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $role      = $_POST['role'] ?? '';
    $club_name = trim($_POST['club_name'] ?? '');

    if ($user_id && $name && $email && $role) {
        try {
            // Step 1: Resolve club_id if club_name provided
            $club_id = null;
            if (!empty($club_name)) {
                $clubStmt = $pdo->prepare("SELECT club_id FROM clubs WHERE club_name = ?");
                $clubStmt->execute([$club_name]);
                $clubRow = $clubStmt->fetch(PDO::FETCH_ASSOC);
                if ($clubRow) {
                    $club_id = $clubRow['club_id'];
                }
            }

            // Step 2: Build query depending on password
            if (!empty($password)) {
                // Update with new password (plain text)
                $stmt = $pdo->prepare("
                    UPDATE users
                    SET name = :name,
                        email = :email,
                        password = :password,
                        role = :role
                    WHERE user_id = :user_id
                ");
                $stmt->execute([
                    ':name'     => $name,
                    ':email'    => $email,
                    ':password' => $password, // plain text
                    ':role'     => $role,
                    ':user_id'  => $user_id
                ]);
            } else {
                // Update without changing password
                $stmt = $pdo->prepare("
                    UPDATE users
                    SET name = :name,
                        email = :email,
                        role = :role
                    WHERE user_id = :user_id
                ");
                $stmt->execute([
                    ':name'    => $name,
                    ':email'   => $email,
                    ':role'    => $role,
                    ':user_id' => $user_id
                ]);
            }

            // Step 3: Check affected rows
            if ($stmt->rowCount() > 0) {
                header("Location: ../../club_admin/account.php?success=Account+updated+successfully");
            } else {
                header("Location: ../../club_admin/account.php?error=No+changes+made");
            }
            exit;

        } catch (Exception $e) {
            die("Update failed: " . $e->getMessage()); // show real error for debugging
        }
    } else {
        header("Location: ../../club_admin/account.php?error=Missing+required+fields");
        exit;
    }
}
?>
