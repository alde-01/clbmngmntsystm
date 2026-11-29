<?php
session_start();

// 🔐 Session check
if (!isset($_SESSION['name'], $_SESSION['role']) || $_SESSION['role'] !== 'club_admin') {
    header("Location: ../login.php?role=club_admin");
    exit();
}

require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 📌 Get club info
$adminName = $_SESSION['name'];
$clubStmt = $pdo->prepare("SELECT club_id, club_name, status, approval_date FROM clubs WHERE club_admin = ?");
$clubStmt->execute([$adminName]);
$club = $clubStmt->fetch(PDO::FETCH_ASSOC);

if (!$club || empty($club['club_id'])) {
    echo "<p>⚠️ Club not found for admin: " . htmlspecialchars($adminName) . "</p>";
    exit();
}

// ✅ Store club_id in session for use across pages
$club_id = $club['club_id'];
$_SESSION['club_id'] = $club_id;


// ✅ Store club_id in session for use across pages


// 👥 Memberships
$membersStmt = $pdo->prepare("
    SELECT m.membership_id, s.name, s.email, s.college, m.status, m.date_joined
    FROM memberships m
    INNER JOIN students s ON m.student_id = s.student_id
    WHERE m.club_id = ?
    ORDER BY m.status DESC, s.name ASC
    LIMIT 2
");

$fullMemberStmt = $pdo->prepare("
  SELECT m.membership_id, s.name, s.email, s.college, m.status, m.date_joined
  FROM memberships m
  INNER JOIN students s ON m.student_id = s.student_id
  WHERE m.club_id = ?
  ORDER BY m.date_joined DESC
");
$fullMemberStmt->execute([$club['club_id']]);
$fullMemberList = $fullMemberStmt->fetchAll(PDO::FETCH_ASSOC);
  

$membersStmt->execute([$club['club_id']]);
$memberList = $membersStmt->fetchAll(PDO::FETCH_ASSOC);

// 📅 Events
$eventsStmt = $pdo->prepare("
  SELECT event_name, date, location 
  FROM events 
  WHERE club_id = ? AND date >= CURDATE() 
  ORDER BY date ASC 
  LIMIT 2
");
$eventsStmt->execute([$club['club_id']]);
$eventList = $eventsStmt->fetchAll(PDO::FETCH_ASSOC);

// 📢 Announcements
$announcementsStmt = $pdo->prepare("
  SELECT date, message 
  FROM announcements 
  WHERE club_id = ? 
  ORDER BY date DESC 
  LIMIT 2
");
$announcementsStmt->execute([$club['club_id']]);
$announcementList = $announcementsStmt->fetchAll(PDO::FETCH_ASSOC);


// ✅ Approved members for task assignment
$approvedStmt = $pdo->prepare("
    SELECT m.membership_id, m.student_name, s.name
    FROM memberships m
    INNER JOIN students s ON m.student_id = s.student_id
    WHERE m.club_id = ? AND m.status = 'approved'
    ORDER BY s.name ASC
");
$approvedStmt->execute([$club['club_id']]);
$members = $approvedStmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ Events for dropdown
$eventsStmt = $pdo->prepare("
    SELECT event_id, event_name
    FROM events
    WHERE club_id = ?
    ORDER BY event_name ASC
");
$eventsStmt->execute([$club['club_id']]);
$events = $eventsStmt->fetchAll(PDO::FETCH_ASSOC);


$taskStmt = $pdo->prepare("
    SELECT t.task_name, t.description, t.due_date, t.status,
           e.event_name,
           s.name AS student_name
    FROM tasks t
    JOIN events e ON t.event_id = e.event_id
    JOIN memberships m ON t.membership_id = m.membership_id
    JOIN students s ON m.student_id = s.student_id
    WHERE e.club_id = :club_id
    ORDER BY t.due_date ASC
    LIMIT 3
");
$taskStmt->execute([':club_id' => $club_id]);
$taskList = $taskStmt->fetchAll(PDO::FETCH_ASSOC);

$updateStmt = $pdo->prepare("
    UPDATE tasks 
    SET status = 'missed' 
    WHERE due_date < CURDATE() AND status = 'pending'
");
$updateStmt->execute();



?>
