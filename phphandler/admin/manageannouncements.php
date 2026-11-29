<?php
session_start();
require_once '../db_connection.php';

$success = '';
$error = '';
$announcements = [];


try {
    $stmt = $pdo->prepare("
        SELECT a.announcement_id, a.message, a.date, c.club_name
        FROM announcements a
        LEFT JOIN clubs c ON a.club_id = c.club_id
        ORDER BY a.date DESC
    ");
    $stmt->execute();
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error loading announcements: " . $e->getMessage();
}
