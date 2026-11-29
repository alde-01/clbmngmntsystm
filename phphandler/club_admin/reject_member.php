<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'club_admin') {
    header("Location: ../login.php?role=club_admin");
    exit();
}

require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $membershipId = $_GET['id'];

    $stmt = $pdo->prepare("UPDATE memberships SET status = 'rejected' WHERE membership_id = ?");
    $stmt->execute([$membershipId]);

    header("Location: ../../club_admin/clubadmin_dashboard.php");
    exit();
} else {
    echo "<p>Invalid membership ID.</p>";
}
?>
