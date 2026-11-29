<?php
require '../db_connection.php';

$success = null;
$error = null;

// Handle approval
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);

    try {
        $stmt = $pdo->prepare("SELECT * FROM club_registrations WHERE registration_id = ?");
        $stmt->execute([$id]);
        $club = $stmt->fetch();

        if (!$club) {
            $error = "⚠️ Club registration not found.";
        } elseif ($club['status'] !== 'Pending') {
            $error = "⚠️ This club has already been processed.";
        } else {
            // Check if club already exists
            $check = $pdo->prepare("SELECT COUNT(*) FROM clubs WHERE club_name = ? AND club_admin = ?");
            $check->execute([$club['club_name'], $club['club_admin']]);
            $exists = $check->fetchColumn();

            if ($exists > 0) {
                $error = "❌ This club already exists in the approved list.";
            } else {
                // Generate default password
                $defaultPassword = strtolower(str_replace(' ', '', $club['club_name']));

                // ✅ Insert into clubs (approval_date uses CURRENT_TIMESTAMP automatically)
                $insert = $pdo->prepare("INSERT INTO clubs 
                    (club_name, description, academic_based, club_admin, academic_year, status, last_activity_date)
                    VALUES (?, ?, ?, ?, ?, 'active', NOW())");
                $insert->execute([
                    $club['club_name'],
                    $club['description'],
                    $club['academic_based'],
                    $club['club_admin'],
                    $club['academic_year']
                ]);

                $club_id = $pdo->lastInsertId();

                // Create club admin account (no hashing)
                $userInsert = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'club_admin')");
                $userInsert->execute([
                    $club['club_admin'],
                    $club['email'], 
                    $defaultPassword
                ]);

                // ✅ Update registration status
                $update = $pdo->prepare("UPDATE club_registrations 
                    SET status = 'Approved', club_id = ? 
                    WHERE registration_id = ?");
                $update->execute([$club_id, $id]);

                // Send approval email using PHPMailer
                require 'send_email.php';
                sendEmail(
                    $club['email'],
                    "ClubConnect Approval Notification",
                    "Hello {$club['club_admin']},<br><br>
                    Your club \"{$club['club_name']}\" has been officially approved!<br>
                    <br><b>Login Details:</b><br>
                    Username: {$club['club_admin']}<br>
                    Password: {$defaultPassword}<br>
                    <br>Please change your password after logging in.<br><br>
                    Thank you,<br>ClubConnect Admin"
                );

                $success = "✅ Club approved, account created, and email sent.";

            }
        }
    } catch (Exception $e) {
        $error = "❌ Approval failed: " . $e->getMessage();
    }
}



// Handle rejection
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);

    $stmt = $pdo->prepare("SELECT * FROM club_registrations WHERE registration_id = ?");
    $stmt->execute([$id]);
    $club = $stmt->fetch();

    if ($club) {
        $update = $pdo->prepare("UPDATE club_registrations SET status = 'Rejected' WHERE registration_id = ?");
        $update->execute([$id]);

        // Send rejection email
        require 'send_email.php'; 

        $to = $club['email'];
        $subject = "ClubConnect Registration Update";
        $message = "Hello {$club['club_admin']},\n\nWe regret to inform you that your club \"{$club['club_name']}\" was not approved.\n\nYou may contact the admin for further details.\n\nThank you,\nClubConnect Team";
        $headers = "From: no-reply@clubconnect.ph";

        @mail($to, $subject, $message, $headers);

        $success = "❌ Club registration rejected and email sent.";
    } else {
        $error = "⚠️ Club registration not found.";
    }
}

// Fetch all registrations
$registrations = $pdo->query("SELECT * FROM club_registrations ORDER BY registration_date DESC")->fetchAll();
?>
