<?php 
include '../phphandler/club_member/dashboard.php'; 

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>
        <?php if ($_SESSION['role'] === 'club_leader'): ?>
          Club Leader Dashboard | ClubConnect
        <?php else: ?>
          Club Member Dashboard | ClubConnect
        <?php endif; ?>
  </title>
  <link rel="stylesheet" href="../styles/clubmemberdashboard.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.0/css/all.css">
</head>
<body>
  <div class="dashboard-container">
    <aside class="sidebar">
        <h2>🏛️ClubConnect</h2>
      <nav>
        <ul>
          <li><a href="clubmember_dashboard.php" class="active"><i class="fas fa-home"></i> Home</a></li>
          <li><a href="view_events.php"><i class="fas fa-calendar-alt"></i> Events</a></li>
          <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Announcements</a></li>
          <li><a href="view_tasks.php"><i class="fas fa-tasks"></i> My Tasks</a></li>
          <li><a href="account.php"><i class="fas fa-user"></i> Account</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>
    </aside>

    <main class="content">
      <p style="  color:  #94b7ee; font-weight: bolder;">
        <?php if ($_SESSION['role'] === 'club_leader'): ?>
          CLUB LEADER DASHBOARD
        <?php else: ?>
          CLUB MEMBER DASHBOARD
        <?php endif; ?>
      </p>
      <section id="overview" class="card">
        <h1>Welcome, <?= htmlspecialchars($student_name) ?>! 🎉</h1>
        <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
        <p><strong>Student ID:</strong> <?= htmlspecialchars($student_id) ?></p>
        <p><strong>Club:</strong> <?= htmlspecialchars($club_name) ?></p>
        <p><em>You're now part of the club. Explore your dashboard below.</em></p>
      </section>

      <section id="announcements" class="card">
        <div class="card-header">
          <h2>📢 Announcements</h2>
        </div>
        <?php if ($announcementList): ?>
          <ul class="list">
            <?php foreach ($announcementList as $announcement): ?>
              <li>
                <?= htmlspecialchars($announcement['date']) ?> — <?= htmlspecialchars($announcement['message']) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p>No announcements posted.</p>
        <?php endif; ?>
      </section>

      <section id="events" class="card">
        <div class="card-header">
          <h2>📅 Upcoming Events</h2>
        </div>
        <?php if ($eventList): ?>
          <ul class="list">
            <?php foreach ($eventList as $event): ?>
              <li>
                <strong><?= htmlspecialchars($event['event_name']) ?></strong><br>
                <?= htmlspecialchars($event['date']) ?> @ <?= htmlspecialchars($event['location']) ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p>No upcoming events.</p>
        <?php endif; ?>
      </section>

      <section id="tasks" class="card">
        <div class="card-header">
          <h2>📝 My Assigned Tasks</h2>
        </div>
        <?php if ($taskList && count($taskList) > 0): ?>
          <ul class="list">
            <?php foreach ($taskList as $task): ?>
              <li>
                <?= htmlspecialchars($task['task_name'] ?? 'Untitled task') ?>
                — <span class="status <?= htmlspecialchars(strtolower($task['status'] ?? 'pending')) ?>">
                    <?= htmlspecialchars($task['status'] ?? 'pending') ?>
                  </span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p>No tasks assigned yet.</p>
        <?php endif; ?>
      </section>

    </main>
  </div>
</body>
</html>
