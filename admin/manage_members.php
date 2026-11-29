<?php 
include '../phphandler/admin/managemembers.php'; 

// Fetch clubs for filter dropdown
$clubs = $pdo->query("SELECT club_id, club_name FROM clubs ORDER BY club_name")->fetchAll(PDO::FETCH_ASSOC);

// Apply club filter
$clubFilter = "";
$params = [];

if (!empty($_GET['club_id'])) {
    $clubFilter = " WHERE memberships.club_id = ? ";
    $params[] = $_GET['club_id'];
}

// Fetch members with possible filter
$sql = "
    SELECT memberships.*, clubs.club_name 
    FROM memberships
    JOIN clubs ON clubs.club_id = memberships.club_id
    $clubFilter
    ORDER BY memberships.membership_id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Members | Admin Panel</title>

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
        <li><a href="manage_events.php"><i class="fas fa-calendar-check"></i> View Events</a></li>
        <li><a href="manage_members.php" class="active"><i class="fas fa-user-friends"></i> View Memberships</a></li>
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

      <section class="card">
        <h2>👬 List of All Club Memberships</h2>

        <!-- FILTER FORM -->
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
              <th>Membership ID</th>
              <th>Student ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Club Name</th>
              <th>Date Joined</th>
              <th>Status</th>
            </tr>
          </thead>

          <tbody>
            <?php if (!empty($members)): ?>
              <?php foreach ($members as $member): ?>
                <tr>
                  <td><?= htmlspecialchars($member['membership_id']) ?></td>
                  <td><?= htmlspecialchars($member['student_id']) ?></td>
                  <td><?= htmlspecialchars($member['student_name']) ?></td>
                  <td><?= htmlspecialchars($member['email']) ?></td>
                  <td><?= htmlspecialchars($member['club_name'] ?? 'Unknown') ?></td>
                  <td><?= date('F j, Y', strtotime($member['date_joined'])) ?></td>

                  <td>
                    <span class="status-badge status-<?= strtolower($member['status']) ?>">
                        <?= ucfirst($member['status']) ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>

            <?php else: ?>
              <tr>
                <td colspan="7" style="text-align:center; padding:20px; color:#ff6b6b;">
                  ❗ No members found for this club.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>

        </table>
      </section>

  </main>
</div>

</body>
</html>
