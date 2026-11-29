<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// Ensure user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: ../../login.php?error=Not+logged+in");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newEmail    = trim($_POST['email'] ?? '');
    $newPassword = trim($_POST['password'] ?? '');

    if ($newEmail) {
        try {
            if ($newPassword) {
                // Update both email and password (plain text)
                $stmt = $pdo->prepare("
                    UPDATE users 
                    SET email = ?, password = ?
                    WHERE user_id = ?
                ");
                $stmt->execute([$newEmail, $newPassword, $user_id]);
            } else {
                // Update only email
                $stmt = $pdo->prepare("
                    UPDATE users 
                    SET email = ?
                    WHERE user_id = ?
                ");
                $stmt->execute([$newEmail, $user_id]);
            }

            if ($stmt->rowCount() > 0) {
                header("Location: ../../club_members/account.php?success=Account+updated+successfully");
                exit();
            } else {
                header("Location: ../../club_members/account.php?info=No+changes+were+made");
                exit();
            }
        } catch (PDOException $e) {
            header("Location: ../../club_members/account.php?error=" . urlencode("Database error: " . $e->getMessage()));
            exit();
        }
    } else {
        header("Location: ../../club_members/account.php?error=Email+is+required");
        exit();
    }
} else {
    header("Location: ../../club_members/account.php?error=Invalid+request");
    exit();
}
?>
