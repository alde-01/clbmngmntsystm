<?php
session_start();
require_once '../db_connection.php';

$success = '';
$error = '';
$members = [];



try {
    $stmt = $pdo->prepare("
        SELECT m.membership_id, m.student_id, m.student_name, m.email,
               c.club_name, m.date_joined, m.status
        FROM memberships m
        LEFT JOIN clubs c ON m.club_id = c.club_id
        ORDER BY m.date_joined DESC
    ");
    $stmt->execute();
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error loading members: " . $e->getMessage();
}
