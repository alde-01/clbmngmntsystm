<?php
session_start();
require '../../db_connection.php';

$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found. Please log in.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $_POST['message'] ?? '';
    date_default_timezone_set('Asia/Manila');
    $date = date('Y-m-d H:i:s'); 


    if ($message && $date) {
       $stmt = $pdo->prepare("
            INSERT INTO announcements (club_id, message, date)
            VALUES (:club_id, :message, :date)
        ");
        $stmt->execute([
            'club_id' => $club_id,
            'message' => $message,
            'date' => $date
        ]);


        header("Location: ../../club_admin/clubadmin_dashboard.php?announcement_success=1");
        exit();
    } else {
        header("Location: ../../club_admin/clubadmin_dashboard.php?announcement_error=1");
        exit();
    }
}
?>
