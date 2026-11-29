<?php
require_once '../../db_connection.php';
header('Content-Type: application/json');

$student_id = $_GET['student_id'] ?? '';

if (!$student_id) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            c.club_name, 
            m.status,
            CASE 
                WHEN m.status = 'approved' THEN u.password 
                ELSE NULL 
            END AS password
        FROM memberships m
        JOIN clubs c ON m.club_id = c.club_id
        LEFT JOIN students s ON m.student_id = s.student_id
        LEFT JOIN users u ON s.email = u.email
        WHERE m.student_id = ?
    ");
    $stmt->execute([$student_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Remove password field entirely if not approved
    foreach ($rows as &$row) {
        if ($row['status'] !== 'approved') {
            unset($row['password']);
        }
    }

    echo json_encode($rows);
} catch (Exception $e) {
    echo json_encode([]);
}
?>