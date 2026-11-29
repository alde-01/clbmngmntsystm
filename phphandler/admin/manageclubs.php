<?php

require '../db_connection.php';

$success = null;
$error = null;

try {
  $stmt = $pdo->prepare("
    SELECT club_name, description, academic_based, club_admin, academic_year, approval_date, last_activity_date, status
    FROM clubs
    ORDER BY approval_date DESC
  ");
  $stmt->execute();
  $approvedClubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  $error = "Failed to fetch approved clubs.";
  $approvedClubs = [];
}
?>