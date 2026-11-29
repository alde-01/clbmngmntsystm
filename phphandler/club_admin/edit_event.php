<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';


$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = $_POST['event_id'] ?? null;
    $event_name = $_POST['event_name'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $location = $_POST['location'] ?? '';

    if ($event_id && $event_name && $date && $time && $location) {
        $stmt = $pdo->prepare("
            UPDATE events 
            SET event_name = ?, date = ?, time = ?, location = ?
            WHERE event_id = ? AND club_id = ?
        ");
        $stmt->execute([$event_name, $date, $time, $location, $event_id, $club_id]);
    }
}

header("Location: ../../club_admin/view_events.php?success=Event+updated+successfully");
exit();
