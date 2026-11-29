<?php 
include '../phphandler/admin/mngclubregistrations.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Club Registrations | Admin Panel</title>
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
          <li><a href="mng_club_registrations.php" class="active"><i class="fas fa-file-alt"></i> Manage Club Registrations</a></li>
          <li><a href="manage_clubs.php"><i class="fas fa-users-cog"></i> View Approved Clubs</a></li>
          <li><a href="manage_events.php"><i class="fas fa-calendar-check"></i> View Events</a></li>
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
        <h2>📄 Manage Club Registrations</h2>

        <table class="students-table">
          <thead>
            <tr>
              <th>Club Name</th>
              <th>Description</th>
              <th>Academic Based</th>
              <th>Club Admin</th>
              <th>Academic Year</th>
              <th>Status</th>
              <th>Registration Date</th>
              <th style="width: 150px;">Actions</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($registrations as $club): ?>
              <tr>
                <td><?= htmlspecialchars($club['club_name']) ?></td>
                <td><?= htmlspecialchars($club['description']) ?></td>
                <td><?= htmlspecialchars($club['academic_based']) ?></td>
                <td><?= htmlspecialchars($club['club_admin']) ?></td>
                <td><?= htmlspecialchars($club['academic_year']) ?></td>
                <td>
                    <?php 
                        $status = strtolower($club['status']);
                        $class = "status-badge status-" . $status;
                    ?>
                    <span class="<?= $class ?>">
                        <?= htmlspecialchars($club['status']) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($club['registration_date']) ?></td>
                <td class="actions">
                    <div class="action-buttons">
                        <?php if ($club['status'] === 'Pending'): ?>
                            <a href="?approve=<?= $club['registration_id'] ?>" class="approve">
                              <i class="fas fa-check-circle"></i> Approve
                            </a>
                            <a href="?reject=<?= $club['registration_id'] ?>" class="reject">
                              <i class="fas fa-times-circle"></i> Reject
                            </a>
                        <?php else: ?>
                            <span style="color: #7f8c8d;">No actions</span>
                        <?php endif; ?>
                    </div>
                </td>


              </tr>
            <?php endforeach; ?>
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
