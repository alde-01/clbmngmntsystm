<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';


$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found. Please log in.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = $_POST['event_id'] ?? null;

    if ($event_id) {
        $stmt = $pdo->prepare("DELETE FROM events WHERE event_id = ? AND club_id = ?");
        $stmt->execute([$event_id, $club_id]);
    }
}

header("Location: ../../club_admin/view_events.php?error=Failed+to+update+event");

exit();
