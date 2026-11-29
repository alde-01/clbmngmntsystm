<?php
require 'db_connection.php';

// Fetch approved member counts per club
$memberCountsStmt = $pdo->query("
  SELECT club_id, COUNT(*) AS member_count
  FROM memberships
  WHERE status = 'approved'
  GROUP BY club_id
");
$memberCountsRaw = $memberCountsStmt->fetchAll(PDO::FETCH_ASSOC);

// Convert to associative array: [club_id => member_count]
$memberCounts = [];
foreach ($memberCountsRaw as $row) {
  $memberCounts[$row['club_id']] = $row['member_count'];
}

// Fetch featured clubs
$clubs = $pdo->query("
  SELECT club_id, club_name, description, club_admin
  FROM clubs
  LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch upcoming events grouped by club
$eventsByClub = $pdo->query("
  SELECT c.club_name, e.event_name, e.date, e.location
  FROM events e
  JOIN clubs c ON e.club_id = c.club_id
  WHERE e.date >= CURDATE()
  ORDER BY c.club_name ASC, e.date ASC
")->fetchAll(PDO::FETCH_ASSOC);

$groupedEvents = [];
foreach ($eventsByClub as $event) {
  $club = $event['club_name'];
  if (!isset($groupedEvents[$club])) {
    $groupedEvents[$club] = [];
  }
  $groupedEvents[$club][] = $event;
}

// Fetch top 2 latest announcements per club
$announcementsRaw = $pdo->query("
  SELECT a.club_id, c.club_name, a.message, a.date
  FROM announcements a
  JOIN clubs c ON a.club_id = c.club_id
  ORDER BY a.date DESC
")->fetchAll(PDO::FETCH_ASSOC);

$groupedAnnouncements = [];
foreach ($announcementsRaw as $announcement) {
  $club = $announcement['club_name'];
  if (!isset($groupedAnnouncements[$club])) {
    $groupedAnnouncements[$club] = [];
  }
  if (count($groupedAnnouncements[$club]) < 2) {
    $groupedAnnouncements[$club][] = $announcement;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ClubConnect Portal</title>
  <link rel="stylesheet" href="styles/index.css" />
  <script src="scripts/jquery.min.js"></script>
</head>
<body>

  <header class="hero">
    <div class="overlay">
      <img src="assets/logo.png" alt="ClubConnect Logo" class="logo" />
      <h1>Welcome to ClubConnect</h1>
      <p>Empowering students to connect, lead, and grow through vibrant school organizations</p>
    </div>
  </header>

  <main>
    <section>
      <h2>Featured Clubs</h2>
      <div class="horizontal-scroll">
        <?php foreach ($clubs as $club): ?>
          <div class="club-card">
            <h3><?= htmlspecialchars($club['club_name']) ?></h3>
            <p><?= htmlspecialchars($club['description']) ?></p>
            <p><strong>Admin:</strong> <?= htmlspecialchars($club['club_admin']) ?></p>
            <p><?= $memberCounts[$club['club_id']] ?? 0 ?> <strong>Members</strong></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section>
      <h2 style="margin: 30px 20px 10px; color: var(--accent);">Upcoming Events by Club</h2>
      <div class="horizontal-scroll">
        <?php if (empty($groupedEvents)): ?>
          <p style="margin: 20px; font-style: italic; color: gray;">No upcoming events at the moment.</p>
        <?php else: ?>
          <?php foreach ($groupedEvents as $clubName => $events): ?>
            <div class="club-card">
              <h3><?= htmlspecialchars($clubName) ?></h3>
              <?php foreach ($events as $event): ?>
                <div class="event-info">
                  <strong><?= htmlspecialchars($event['event_name']) ?></strong><br />
                  <small><?= htmlspecialchars($event['date']) ?> | <?= htmlspecialchars($event['location']) ?></small>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

    <section>
      <h2>Latest Announcements by Club</h2>
      <div class="horizontal-scroll">
        <?php foreach ($groupedAnnouncements as $clubName => $announcements): ?>
          <div class="club-card">
            <h3><?= htmlspecialchars($clubName) ?></h3>
            <?php foreach ($announcements as $announcement): ?>
              <div class="announcement-info">
                <p><strong><?= htmlspecialchars($announcement['date']) ?></strong></p>
                <p><?= htmlspecialchars($announcement['message']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section style="text-align:center;">
      <h2>Get Involved</h2>
      <a href="login.php?role=admin" class="button">Admin Login</a>
      <a href="login.php?role=club_admin" class="button">Club Admin Login</a>
      <a href="login.php?role=club_member" class="button">Club Member/Leader Login</a>
      <a href="club_admin/registerclub.php" class="button">Register a Club</a>
      <a href="club_members/club_portal.php" class="button">Join a Club</a>
    </section>
  </main>

  <footer>
    &copy; 2025 ClubConnect | Built for student collaboration
  </footer>

  <script>
    function toggleDarkMode() {
      document.body.classList.toggle('dark-mode');
    }
  </script>

</body>
</html>
