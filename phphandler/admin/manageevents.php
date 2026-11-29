<?php

require '../db_connection.php';

$success = null;
$error = null;

$events = [];
$stmt = $pdo->prepare("
  SELECT e.event_name, e.date, e.time, e.location, c.club_name
  FROM events e
  JOIN clubs c ON e.club_id = c.club_id
  ORDER BY e.date ASC
");
if ($stmt->execute()) {
  $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>