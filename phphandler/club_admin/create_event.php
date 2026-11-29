<?php
session_start();
require '../../db_connection.php';

$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found. Please log in.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = $_POST['event_name'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $location = $_POST['location'] ?? '';

    if ($event_name && $date && $time && $location) {
        $stmt = $pdo->prepare("
            INSERT INTO events (club_id, event_name, date, time, location)
            VALUES (:club_id, :event_name, :date, :time, :location)
        ");
        $stmt->execute([
            'club_id' => $club_id,
            'event_name' => $event_name,
            'date' => $date,
            'time' => $time,
            'location' => $location
        ]);
        header("Location: ../../club_admin/clubadmin_dashboard.php?success=1");
        exit();
    } else {
        header("Location: ../../club_admin/clubadmin_dashboard.php?error=1");
        exit();
    }
}
?>