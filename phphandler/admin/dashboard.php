<?php

require '../db_connection.php';

// Fetch counts
$clubCount = $pdo->query("SELECT COUNT(*) FROM clubs")->fetchColumn();
$eventCount = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$memberCount = $pdo->query("SELECT COUNT(*) FROM memberships")->fetchColumn();
$announcementCount = $pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
?>

<?php
$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];

    if (($handle = fopen($file, 'r')) !== false) {
        $header = fgetcsv($handle); // skip header row

        try {
            // Prepare statements once (better performance)
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM students WHERE student_id = ?");
            $stmtInsert = $pdo->prepare("INSERT INTO students (student_id, name, email, year, college) VALUES (?, ?, ?, ?, ?)");

            $importedCount = 0;
            $skippedCount = 0;

            while (($data = fgetcsv($handle)) !== false) {
                // Skip rows with fewer than 5 columns
                if (count($data) < 5) {
                    $skippedCount++;
                    continue;
                }

                $student_id = trim($data[0]);
                $name = trim($data[1]);
                $email = trim($data[2]);
                $year = trim($data[3]);
                $college = trim($data[4]);

                // Check for existing student_id
                $stmtCheck->execute([$student_id]);
                $exists = $stmtCheck->fetchColumn();

                if (!$exists) {
                    $stmtInsert->execute([$student_id, $name, $email, $year, $college]);
                    $importedCount++;
                } else {
                    $skippedCount++;
                }
            }
            $success = "✅ Import completed..";

        } catch (Exception $e) {
            $error = "❌ Error during import: " . $e->getMessage();
        }

        fclose($handle);
    } else {
        $error = "❌ Failed to open the file.";
    }
}

// Fetch student records
$studentQuery = $pdo->query("SELECT id, student_id, name, email, year, college FROM students");
$studentList = $studentQuery->fetchAll(PDO::FETCH_ASSOC);

// Flag to check if there are records
$recordstudents = count($studentList) > 0;

/// Always initialize to a safe default
$clubAdmins = [];
$hasClubAdmins = false;

try {
    // Adjust column names and role filter to match your schema
    $stmt = $pdo->prepare("
        SELECT 
            u.user_id,
            u.name,
            u.email,
            c.club_name
        FROM users u
        INNER JOIN clubs c ON c.club_admin = u.name
        WHERE u.role = 'club_admin'
    ");
    $stmt->execute();
    $clubAdmins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $hasClubAdmins = !empty($clubAdmins);
} catch (Exception $e) {
    // Optional: log error
    $hasClubAdmins = false;
}

?>
