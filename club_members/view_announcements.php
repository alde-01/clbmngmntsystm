<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// 🔐 Session check
if (!isset($_SESSION['email'], $_SESSION['role']) || 
   !in_array($_SESSION['role'], ['club_leader','club_member'])) {
    header("Location: ../login.php");
    exit();
}

// 📌 Get club info based on logged-in user (via memberships)
$userEmail = $_SESSION['email'];

$clubStmt = $pdo->prepare("
    SELECT c.club_id, c.club_name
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

// ✅ Store club_id in session
$_SESSION['club_id'] = $club['club_id'];
$club_id = $club['club_id'];

// 📢 Fetch announcements for this club
$stmt = $pdo->prepare("
    SELECT announcement_id, message, date
    FROM announcements
    WHERE club_id = ?
    ORDER BY date DESC
");
$stmt->execute([$club_id]);
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Announcements | ClubConnect</title>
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
          <li><a href="view_announcements.php" class="active"><i class="fas fa-bullhorn"></i> Announcements</a></li>
          <li><a href="view_tasks.php"><i class="fas fa-tasks"></i> My Tasks</a></li>
          <li><a href="account.php"><i class="fas fa-user"></i> Account</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>
    </aside>

    <main class="content">
      <section class="card">
        <div class="card-header">
          <h2>
            <?php if ($_SESSION['role'] === 'club_leader'): ?>
              📢 Manage Announcements
            <?php else: ?>
              📢 Announcements
            <?php endif; ?>
          </h2>
        </div>

        <?php if ($_SESSION['role'] === 'club_leader'): ?>
  <div class="addannouncement">
    <button type="button" class="action-button" onclick="openAddAnnouncementModal()">➕ Add Announcement</button>
  </div>

  <!-- Add Announcement Modal -->
<div id="addAnnouncementModal" class="modal-overlay">
  <div class="modal-content">
    <button class="close-button" onclick="closeAddAnnouncementModal()">×</button>
    <h3>➕ Add New Announcement</h3>
    <form method="POST" action="../phphandler/club_member/add_announcement.php" class="announcement-form">
      <div class="form-group">
        <label for="announcementMessage">Message:</label>
        <textarea name="message" id="announcementMessage" required></textarea>
      </div>
      <div class="form-group">
        <label for="announcementDate">Date:</label>
        <input type="date" name="date" id="announcementDate" required>
      </div>
      <div class="event-form-button">
        <button type="submit" class="action-button"><i class="fas fa-save"></i> Save Announcement</button>
      </div>
    </form>
  </div>
</div>

<?php endif; ?>


        <?php if ($announcements): ?>
  <table class="announcements-table">
    <thead>
      <tr>
        <th>Message</th>
        <th>Date</th>
        <?php if ($_SESSION['role'] === 'club_leader'): ?>
          <th>Action</th>
        <?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($announcements as $announcement): ?>
        <tr>
          <td><?= htmlspecialchars($announcement['message']) ?></td>
          <td><?= htmlspecialchars($announcement['date']) ?></td>
          <?php if ($_SESSION['role'] === 'club_leader'): ?>
            <td>
              <button type="button" class="action-button edit-button"
                onclick="openEditAnnouncementModal(
                  <?= $announcement['announcement_id'] ?>,
                  '<?= htmlspecialchars($announcement['message'], ENT_QUOTES) ?>',
                  '<?= $announcement['date'] ?>'
                )">
                <i class="fas fa-edit"></i>
              </button>
              <button type="button" class="action-button delete-button"
                onclick="confirmDeleteAnnouncement(<?= $announcement['announcement_id'] ?>)">
                <i class="fas fa-trash-alt"></i>
              </button>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php else: ?>
  <p>No announcements found for this club.</p>
<?php endif; ?>

      </section>

      <!-- Edit Announcement Modal -->
<div id="editAnnouncementModal" class="modal-overlay">
  <div class="modal-content">
    <button class="close-button" onclick="closeEditAnnouncementModal()">×</button>
    <h3>✏️ Edit Announcement</h3>
    <form method="POST" action="../phphandler/club_member/edit_announcement.php">
      <input type="hidden" name="announcement_id" id="editAnnouncementId">
      <div class="form-group">
        <label for="editAnnouncementMessage">Message:</label>
        <textarea name="message" id="editAnnouncementMessage" required></textarea>
      </div>
      <div class="form-group">
        <label for="editAnnouncementDate">Date:</label>
        <input type="date" name="date" id="editAnnouncementDate" required>
      </div>
      <button type="submit" class="action-button"><i class="fas fa-save"></i> Update Announcement</button>
    </form>
  </div>
</div>


<!-- Delete Announcement Modal -->
<div id="deleteAnnouncementModal" class="modal-overlay">
  <div class="modal-content">
    <button class="close-button" onclick="closeDeleteAnnouncementModal()">×</button>
    <h3>⚠️ Confirm Deletion</h3>
    <p>Are you sure you want to delete this announcement?</p>
    <form method="POST" action="../phphandler/club_member/delete_announcement.php">
      <input type="hidden" name="announcement_id" id="deleteAnnouncementId">
      <div class="button-wrapper">
        <button type="submit" class="action-button danger">Yes, Delete</button>
        <button type="button" class="action-button" onclick="closeDeleteAnnouncementModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>



  <!-- Flash messages -->
  <?php
  if (isset($_SESSION['success'])) {
      echo "<script>alert('" . htmlspecialchars($_SESSION['success']) . "');</script>";
      unset($_SESSION['success']);
  }
  if (isset($_SESSION['info'])) {
      echo "<script>alert('" . htmlspecialchars($_SESSION['info']) . "');</script>";
      unset($_SESSION['info']);
  }
  if (isset($_SESSION['error'])) {
      echo "<script>alert('" . htmlspecialchars($_SESSION['error']) . "');</script>";
      unset($_SESSION['error']);
  }
  ?>

<script>
function openAddAnnouncementModal() {
  document.getElementById('addAnnouncementModal').classList.add('active');
}
function closeAddAnnouncementModal() {
  document.getElementById('addAnnouncementModal').classList.remove('active');
}

function openEditAnnouncementModal(id, message, date) {
  document.getElementById('editAnnouncementId').value = id;
  document.getElementById('editAnnouncementMessage').value = message;
  document.getElementById('editAnnouncementDate').value = date;
  document.getElementById('editAnnouncementModal').classList.add('active');
}
function closeEditAnnouncementModal() {
  document.getElementById('editAnnouncementModal').classList.remove('active');
}

function confirmDeleteAnnouncement(id) {
  document.getElementById('deleteAnnouncementId').value = id;
  document.getElementById('deleteAnnouncementModal').classList.add('active');
}
function closeDeleteAnnouncementModal() {
  document.getElementById('deleteAnnouncementModal').classList.remove('active');
}




</script>
</body>
</html>
