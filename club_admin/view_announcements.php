<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found. Please log in.");
}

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Announcements | ClubConnect</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.0/css/all.css">
    <link rel="stylesheet" href="../styles/clubadmindashboard.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="dashboard-container">
    <aside class="sidebar">
      <h2>🏛️ClubConnect</h2>
      <nav>
        <ul>
          <li><a href="clubadmin_dashboard.php"><i class="fas fa-home"></i> Home</a></li>
          <li><a href="view_members.php"><i class="fas fa-users"></i> Manage Members</a></li>
          <li><a href="view_events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
          <li><a href="view_announcements.php" class="active"><i class="fas fa-bullhorn"></i> Manage Announcements</a></li>
          <li><a href="view_tasks.php"><i class="fas fa-tasks"></i> Manage Tasks</a></li>
          <li><a href="account.php"><i class="fas fa-user"></i> Account</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>
    </aside>

    <main class="content">
      <section class="card">
        <div class="card-header">
            <h2>📢 Manage Announcements</h2>
        </div>

        <?php if ($announcements): ?>
            <table class="announcements-table">
            <thead>
                <tr>
                <th>Message</th>
                <th>Date</th>
                <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($announcements as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['message']) ?></td>
                    <td><?= htmlspecialchars($a['date']) ?></td>
                    <td>
                    <button type="button" class="action-button edit-button"
                        onclick="openAnnouncementEditModal(
                        <?= $a['announcement_id'] ?>,
                        '<?= htmlspecialchars($a['message'], ENT_QUOTES) ?>',
                        '<?= $a['date'] ?>'
                        )">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="action-button delete-button"
                        onclick="confirmAnnouncementDelete(<?= $a['announcement_id'] ?>)">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            </table>
        <?php else: ?>
            <p>No announcements found for this club.</p>
        <?php endif; ?>
        </section>
<!-- Edit Announcement Modal -->
<div id="announcementEditModal" class="modal-overlay" style="display:none;">
  <div class="modal-content">
    <button class="close-button" onclick="closeAnnouncementEditModal()">Close</button>
    <h3>✏️ Edit Announcement</h3>
    <form method="POST" action="../phphandler/club_admin/edit_announcement.php">
      <input type="hidden" name="announcement_id" id="editAnnouncementId">

      <div class="form-group">
        <label for="editMessage">Message:</label>
        <textarea name="message" id="editMessage" required></textarea>
      </div>

      <div class="form-group">
        <label for="editDate">Date:</label>
        <input type="date" name="date" id="editDate" required>
      </div>

      <button type="submit" class="action-button"><i class="fas fa-save"></i> Update Announcement</button>
    </form>
  </div>
</div>

<!-- Delete Announcement Modal -->
<div id="announcementDeleteModal" class="modal-overlay" style="display:none;">
  <div class="modal-content">
    <button class="close-button" onclick="closeDeleteModal()">Close</button>
    <h3>⚠️ Confirm Deletion</h3>
    <p>Are you sure you want to delete this announcement?</p>
    <form method="POST" action="../phphandler/club_admin/delete_announcement.php">
      <input type="hidden" name="announcement_id" id="deleteAnnouncementId">
      <div class="button-wrapper">
        <button type="submit" class="action-button danger">Yes, Delete</button>
        <button type="button" class="action-button" onclick="closeDeleteModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>


    </main>
    </div>

<?php if (isset($_GET['success'])): ?>
  <script>
    alert("<?= htmlspecialchars($_GET['success']) ?>");
  </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
  <script>
    alert("<?= htmlspecialchars($_GET['error']) ?>");
  </script>
<?php endif; ?>


<script>
function openAnnouncementEditModal(announcement_id, message, date) {
  document.getElementById('editAnnouncementId').value = announcement_id;
  document.getElementById('editMessage').value = message;
  document.getElementById('editDate').value = date;
  document.getElementById('announcementEditModal').style.display = 'flex';
}

function closeAnnouncementEditModal() {
  document.getElementById('announcementEditModal').style.display = 'none';
}

function confirmAnnouncementDelete(id) {
  document.getElementById('deleteAnnouncementId').value = id;
  document.getElementById('announcementDeleteModal').style.display = 'flex';
}

function closeDeleteModal() {
  document.getElementById('announcementDeleteModal').style.display = 'none';
}
 
</script>

</body>
</html>