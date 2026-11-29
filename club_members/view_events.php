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

// 📅 Fetch events for this club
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
  <title>Events | ClubConnect</title>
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
          <li><a href="view_events.php" class="active"><i class="fas fa-calendar-alt"></i> Events</a></li>
          <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Announcements</a></li>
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
              📅 Manage Events
            <?php else: ?>
              📅 Events
            <?php endif; ?>
          </h2>
        </div>

        <?php if ($_SESSION['role'] === 'club_leader'): ?>
  <div class="addevent">
    <button type="button" class="action-button" onclick="openAddEventModal()">➕ Add Event</button>
  </div>

  <!-- Add Event Modal -->
  <div id="addEventModal" class="modal-overlay">
    <div class="modal-content">
      <button class="close-button" onclick="closeAddEventModal()">×</button>
      <h3>➕ Add New Event</h3>
      <form method="POST" action="../phphandler/club_leader/add_event.php" class="event-form-container">
        <div class="event-form-group">
          <label for="eventName">Event Name:</label>
          <input type="text" name="event_name" id="eventName" required>
        </div>
        <div class="event-form-group">
          <label for="eventDate">Date:</label>
          <input type="date" name="date" id="eventDate" required>
        </div>
        <div class="event-form-group">
          <label for="eventTime">Time:</label>
          <input type="time" name="time" id="eventTime" required>
        </div>
        <div class="event-form-group">
          <label for="eventLocation">Location:</label>
          <input type="text" name="location" id="eventLocation" required>
        </div>
        <div class="event-form-button">
          <button type="submit" class="action-button"><i class="fas fa-save"></i> Save Event</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>


        <?php if ($events): ?>
          <table class="events-table">
            <thead>
              <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <?php if ($_SESSION['role'] === 'club_leader'): ?>
                  <th>Actions</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($events as $event): ?>
                <tr>
                  <td><?= htmlspecialchars($event['event_name']) ?></td>
                  <td><?= htmlspecialchars($event['date']) ?></td>
                  <td><?= htmlspecialchars($event['time']) ?></td>
                  <td><?= htmlspecialchars($event['location']) ?></td>
                  <?php if ($_SESSION['role'] === 'club_leader'): ?>
                    <td>
                      <button type="button" class="action-button edit-button"
                        onclick="openEditModal(
                          <?= $event['event_id'] ?>,
                          '<?= htmlspecialchars($event['event_name'], ENT_QUOTES) ?>',
                          '<?= $event['date'] ?>',
                          '<?= $event['time'] ?>',
                          '<?= htmlspecialchars($event['location'], ENT_QUOTES) ?>'
                        )">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button type="button" class="action-button delete-button"
                        onclick="confirmDelete(<?= $event['event_id'] ?>)">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <p>No events found for this club.</p>
        <?php endif; ?>
      </section>

      <!-- Edit Modal -->
<div id="editModal" class="modal-overlay">
  <div class="modal-content">
    <button class="close-button" onclick="closeEditModal()">×</button>
    <h3>✏️ Edit Event</h3>
    <form method="POST" action="../phphandler/club_leader/edit_event.php">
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

<!-- Delete Modal -->
<div id="deleteModal" class="modal-overlay">
  <div class="modal-content">
    <button class="close-button" onclick="closeDeleteModal()">×</button>
    <h3>⚠️ Confirm Deletion</h3>
    <p>Are you sure you want to delete this event?</p>
    <form method="POST" action="../phphandler/club_leader/delete_event.php">
      <input type="hidden" name="event_id" id="deleteEventId">
      <div class="button-wrapper">
        <button type="submit" class="action-button danger">Yes, Delete</button>
        <button type="button" class="action-button" onclick="closeDeleteModal()">Cancel</button>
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
function confirmDelete(eventId) {
  document.getElementById('deleteEventId').value = eventId;
  document.getElementById('deleteModal').classList.add('active');
}
function closeDeleteModal() {
  document.getElementById('deleteModal').classList.remove('active');
}

function openEditModal(id, name, date, time, location) {
  document.getElementById('editEventId').value = id;
  document.getElementById('editEventName').value = name;
  document.getElementById('editDate').value = date;
  document.getElementById('editTime').value = time;
  document.getElementById('editLocation').value = location;
  document.getElementById('editModal').classList.add('active');
}
function closeEditModal() {
  document.getElementById('editModal').classList.remove('active');
}

function openAddEventModal() {
  document.getElementById('addEventModal').classList.add('active');
}
function closeAddEventModal() {
  document.getElementById('addEventModal').classList.remove('active');
}





</script>
</body>
</html>
