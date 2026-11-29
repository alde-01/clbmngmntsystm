<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// 🔐 Session check
if (!isset($_SESSION['email'], $_SESSION['role']) || 
   !in_array($_SESSION['role'], ['club_leader','club_member'])) {
    header("Location: ../login.php");
    exit();
}

$userEmail = $_SESSION['email'];

// 📌 Get club + membership info for logged-in user
$clubStmt = $pdo->prepare("
    SELECT c.club_id, c.club_name, s.student_id, m.membership_id
    FROM memberships m
    INNER JOIN students s ON m.student_id = s.student_id
    INNER JOIN clubs c ON m.club_id = c.club_id
    WHERE s.email = :email AND m.status = 'approved'
    LIMIT 1
");
$clubStmt->execute([':email' => $userEmail]);
$club = $clubStmt->fetch(PDO::FETCH_ASSOC);

if (!$club) {
    die("⚠️ No club found for this user.");
}

// ✅ Store club_id and membership_id in session
$_SESSION['club_id']      = $club['club_id'];
$_SESSION['membership_id'] = $club['membership_id'];

$club_id       = $club['club_id'];
$membership_id = $club['membership_id'];

// 📋 Fetch tasks assigned to this membership
$stmt = $pdo->prepare("
    SELECT t.task_id, e.event_name, t.task_name, t.description, t.due_date, t.status
    FROM tasks t
    INNER JOIN events e ON t.event_id = e.event_id
    WHERE t.membership_id = ?
    ORDER BY t.due_date ASC
");
$stmt->execute([$membership_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tasks | ClubConnect</title>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.0/css/all.css">
  <link rel="stylesheet" href="../styles/clubmemberdashboard.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <div class="dashboard-container">
    <aside class="sidebar">
      <h2>🏛️ClubConnect</h2>
      <nav>
        <ul>
          <li><a href="clubmember_dashboard.php"><i class="fas fa-home"></i> Home</a></li>
          <li><a href="view_events.php"><i class="fas fa-calendar-alt"></i> Events</a></li>
          <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Announcements</a></li>
          <li><a href="view_tasks.php" class="active"><i class="fas fa-tasks"></i> My Tasks</a></li>
          <li><a href="account.php"><i class="fas fa-user"></i> Account</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>
    </aside>

    <main class="content">
        <section class="card">
  <div class="card-header">
    <h2>📝 My Tasks</h2>
  </div>

  <?php if ($tasks): ?>
    <table class="tasks-table">
      <thead>
        <tr>
          <th>Event</th>
          <th>Task Name</th>
          <th>Description</th>
          <th>Due Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tasks as $task): ?>
          <tr>
            <td><?= htmlspecialchars($task['event_name']) ?></td>
            <td><?= htmlspecialchars($task['task_name']) ?></td>
            <td><?= htmlspecialchars($task['description']) ?></td>
            <td><?= htmlspecialchars($task['due_date']) ?></td>
            <td>
              <span class="status <?= strtolower($task['status']) ?>">
                <?= htmlspecialchars($task['status']) ?>
              </span>
            </td>
            <td>
              <?php if (strtolower($task['status']) === 'pending'): ?>
                <form method="POST" action="../phphandler/club_member/mark_task_done.php" style="display:inline;">
                  <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">
                  <button type="submit" class="action-button">
                    <i class="fas fa-check"></i> Done
                  </button>
                </form>
              <?php else: ?>
                <p> No Action</p>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No tasks assigned to you.</p>
  <?php endif; ?>
</section>


    </main>
      

<script>


</script>
</body>
</html>
