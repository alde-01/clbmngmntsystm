<?php 
include '../phphandler/admin/manageevents.php';
$clubFilter = "";
$params = [];

if (!empty($_GET['club_id'])) {
    $clubFilter = " WHERE events.club_id = ? ";
    $params[] = $_GET['club_id'];
}

$sql = "
    SELECT events.*, clubs.club_name 
    FROM events
    JOIN clubs ON clubs.club_id = events.club_id
    $clubFilter
    ORDER BY events.date DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

$clubs = $pdo->query("SELECT club_id, club_name FROM clubs ORDER BY club_name")->fetchAll(PDO::FETCH_ASSOC);


?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Events | Admin Panel</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../styles/admindashboard.css"> 
</head>

<body>

  <div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <h2>🏛️ ClubConnect</h2>
      <nav>
        <ul>
          <li><a href="admin_dashboard.php"><i class="fas fa-home"></i> Home</a></li>
          <li><a href="mng_club_registrations.php"><i class="fas fa-file-alt"></i> Manage Club Registrations</a></li>
          <li><a href="manage_clubs.php"><i class="fas fa-users-cog"></i> View Approved Clubs</a></li>
          <li><a href="manage_events.php" class="active"><i class="fas fa-calendar-check"></i> View Events</a></li>
          <li><a href="manage_members.php"><i class="fas fa-user-friends"></i> View Memberships</a></li>
          <li><a href="manage_announcements.php"><i class="fas fa-bullhorn"></i> View Announcements</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="content">

      <section class="card overview">
        <h1>Admin Dashboard</h1>
      </section>

      <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
      <?php elseif ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <section class="card">
        <h2>📅 List of All Events</h2>

        

        <form method="GET" class="filter-form">
            <label for="club_id">Filter by Club:</label>
            <select name="club_id" id="club_id" onchange="this.form.submit()">
                <option value="">All Clubs</option>

                <?php foreach ($clubs as $club): ?>
                    <option value="<?= $club['club_id']; ?>" 
                      <?= isset($_GET['club_id']) && $_GET['club_id'] == $club['club_id'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($club['club_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>



        <table class="students-table">
          <thead>
              <tr>
                <th>Club Name</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
              </tr>
          </thead>

          <tbody>
              <?php if (empty($events)): ?>
                  <tr>
                      <td colspan="5" style="text-align:center; padding:20px; color:#ff6b6b;">
                          ❗ No events found for this club.
                      </td>
                  </tr>
              <?php else: ?>
                  <?php foreach ($events as $event): ?>
                      <tr>
                          <td><?= htmlspecialchars($event['club_name']) ?></td>
                          <td><?= htmlspecialchars($event['event_name']) ?></td>
                          <td><?= date('F j, Y', strtotime($event['date'])) ?></td>
                          <td><?= date('g:i A', strtotime($event['time'])) ?></td>
                          <td><?= htmlspecialchars($event['location']) ?></td>
                      </tr>
                  <?php endforeach; ?>
              <?php endif; ?>
          </tbody>

        </table>

      </section>

    </main>

  </div>

  <footer class="page-footer">
    &copy; 2025 ClubConnect | Admin Panel
  </footer>

</body>
</html>
