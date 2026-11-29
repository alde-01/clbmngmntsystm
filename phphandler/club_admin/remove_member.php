<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $membership_id = $_POST['membership_id'] ?? null;

    if ($membership_id) {
        try {
            // Step 1: Find the user_id linked to this membership via students
            $stmt = $pdo->prepare("
                SELECT s.user_id
                FROM memberships m
                INNER JOIN students s ON m.student_id = s.student_id
                WHERE m.membership_id = :membership_id
            ");
            $stmt->execute([':membership_id' => $membership_id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row && !empty($row['user_id'])) {
                $user_id = $row['user_id'];

                // Step 2: Delete the user account
                $deleteUser = $pdo->prepare("DELETE FROM users WHERE user_id = :user_id");
                $deleteUser->execute([':user_id' => $user_id]);

                // Step 3: Update membership status to 'removed'
                $updateMembership = $pdo->prepare("UPDATE memberships SET status = 'removed' WHERE membership_id = :membership_id");
                $updateMembership->execute([':membership_id' => $membership_id]);

                header("Location: ../../club_admin/view_members.php?success=Member+removed+successfully");
                exit;
            } else {
                header("Location: ../../club_admin/view_members.php?error=User+not+found+for+membership");
                exit;
            }
        } catch (Exception $e) {
            header("Location: ../../club_admin/view_members.php?error=Failed+to+remove+member");
            exit;
        }
    } else {
        header("Location: ../../club_admin/view_members.php?error=Invalid+membership+ID");
        exit;
    }
}
?>
