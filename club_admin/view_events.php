<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';


$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found. Please log in.");
}

$stmt = $pdo->prepare("
  SELECT event_id, event_name, date, time, location 
  FROM events 
  WHERE club_id = ? 
  ORDER BY date ASC, time ASC
");
$stmt->execute([$club_id]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Events | ClubConnect</title>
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
          <li><a href="view_events.php" class="active"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
          <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Manage Announcements</a></li>
          <li><a href="view_tasks.php"><i class="fas fa-tasks"></i> Manage Tasks</a></li>
          <li><a href="account.php"><i class="fas fa-user"></i> Account</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>
    </aside>

    <main class="content">
      <section class="card">
        <div class="card-header">
          <h2>📅 Manage Events</h2>
        </div>

        <?php if ($events): ?>
          <table class="events-table">
            <thead>
              <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($events as $event): ?>
                <tr>
                  <td><?= htmlspecialchars($event['event_name']) ?></td>
                  <td><?= htmlspecialchars($event['date']) ?></td>
                  <td><?= htmlspecialchars($event['time']) ?></td>
                  <td><?= htmlspecialchars($event['location']) ?></td>
                  <td>
                    <button type="button" class="action-button edit-button" onclick="openEditModal(<?= $event['event_id'] ?>, '<?= htmlspecialchars($event['event_name'], ENT_QUOTES) ?>', '<?= $event['date'] ?>', '<?= $event['time'] ?>', '<?= htmlspecialchars($event['location'], ENT_QUOTES) ?>')">
                      <i class="fas fa-edit"></i>
                    </button>
                      <button type="button" class="action-button delete-button" onclick="confirmDelete(<?= $event['event_id'] ?>)">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <p>No events found for this club.</p>
        <?php endif; ?>
      </section>
      <div id="editModal" class="modal-overlay" style="display:none;">
  <div class="modal-content">
    <button class="close-button" onclick="closeEditModal()">Close</button>
    <h3>✏️ Edit Event</h3>
    <form method="POST" action="../phphandler/club_admin/edit_event.php">
      <input type="hidden" name="event_id" id="editEventId">

      <div class="form-group">
        <label for="editEventName">Event Name:</label>
        <input type="text" name="event_name" id="editEventName" required>
      </div>

      <div class="form-group">
        <label for="editDate">Date:</label>
        <input type="date" name="date" id="editDate" required>
      </div>

      <div class="form-group">
        <label for="editTime">Time:</label>
        <input type="time" name="time" id="editTime" required>
      </div>

      <div class="form-group">
        <label for="editLocation">Location:</label>
        <input type="text" name="location" id="editLocation" required>
      </div>

      <button type="submit" class="action-button"><i class="fas fa-save"></i> Update Event</button>
    </form>
  </div>
</div>

      <div id="deleteModal" class="modal-overlay" style="display:none;">
        <div class="modal-content">
          <button class="close-button" onclick="closeDeleteModal()">Close</button>
          <h3>⚠️ Confirm Deletion</h3>
          <p>Are you sure you want to delete this event?</p>
          <form method="POST" action="../phphandler/club_admin/delete_event.php">
            <input type="hidden" name="event_id" id="deleteEventId">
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
  function confirmDelete(eventId) {
  document.getElementById('deleteEventId').value = eventId;
  document.getElementById('deleteModal').style.display = 'flex'; // use flex for centering
}

function closeDeleteModal() {
  document.getElementById('deleteModal').style.display = 'none';
}

</script>
<script>
  function openEditModal(id, name, date, time, location) {
    document.getElementById('editEventId').value = id;
    document.getElementById('editEventName').value = name;
    document.getElementById('editDate').value = date;
    document.getElementById('editTime').value = time;
    document.getElementById('editLocation').value = location;
    document.getElementById('editModal').style.display = 'flex';
  }

  function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
  }
</script>


</body>
</html>
