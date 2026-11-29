<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found. Please log in.");
}

// Fetch tasks joined with event name and member name
$stmt = $pdo->prepare("
  SELECT t.task_id, t.task_name, t.description, t.due_date, t.status,
         e.event_name,
         m.membership_id,
         s.name AS student_name
  FROM tasks t
  JOIN events e ON t.event_id = e.event_id
  JOIN memberships m ON t.membership_id = m.membership_id
  JOIN students s ON m.student_id = s.student_id
  WHERE e.club_id = ?
  ORDER BY t.due_date ASC
");
$stmt->execute([$club_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tasks | ClubConnect</title>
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
          <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Manage Announcements</a></li>
          <li><a href="view_tasks.php"  class="active"><i class="fas fa-tasks"></i> Manage Tasks</a></li>
          <li><a href="account.php"><i class="fas fa-user"></i> Account</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>
    </aside>

    <main class="content">
    <section class="card">
    <div class="card-header">
        <h2>📝 Manage Tasks</h2>
    </div>

    <?php if ($tasks): ?>
        <table class="tasks-table">
        <thead>
            <tr>
            <th>Event</th>
            <th>Task Name</th>
            <th>Description</th>
            <th>Due Date</th>
            <th>Assigned To</th>
            <th>Status</th>
            <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['event_name']) ?></td>
                <td><?= htmlspecialchars($t['task_name']) ?></td>
                <td><?= htmlspecialchars($t['description']) ?></td>
                <td><?= htmlspecialchars($t['due_date']) ?></td>
                <td><?= htmlspecialchars($t['student_name'])?></td>
                <td>
                <span class="status <?= htmlspecialchars($t['status']) ?>">
                    <?= htmlspecialchars($t['status']) ?>
                </span>
                </td>
                <td>
                <button type="button" class="action-button edit-button"
                    onclick="openTaskEditModal(
                    <?= $t['task_id'] ?>,
                    '<?= htmlspecialchars($t['task_name'], ENT_QUOTES) ?>',
                    '<?= htmlspecialchars($t['description'], ENT_QUOTES) ?>',
                    '<?= $t['due_date'] ?>',
                    '<?= $t['status'] ?>'
                    )">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" class="action-button delete-button"
                    onclick="confirmTaskDelete(<?= $t['task_id'] ?>)">
                    <i class="fas fa-trash-alt"></i>
                </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
    <?php else: ?>
        <p>No tasks found for this club.</p>
    <?php endif; ?>
    </section>

<div id="taskEditModal" class="modal-overlay" style="display:none;">
  <div class="modal-content">
    <button class="close-button" onclick="closeTaskEditModal()">Close</button>
    <h3>✏️ Edit Task</h3>
    <form method="POST" action="../phphandler/club_admin/edit_task.php">
      <input type="hidden" name="task_id" id="editTaskId">

      <div class="form-group">
        <label for="editTaskName">Task Name:</label>
        <input type="text" name="task_name" id="editTaskName" required>
      </div>

      <div class="form-group">
        <label for="editDescription">Description:</label>
        <textarea name="description" id="editDescription" required></textarea>
      </div>

      <div class="form-group">
        <label for="editDueDate">Due Date:</label>
        <input type="date" name="due_date" id="editDueDate" required>
      </div>

      <div class="form-group">
        <label for="editStatus">Status:</label>
        <select name="status" id="editStatus" required>
          <option value="pending">Pending</option>
          <option value="performed">Performed</option>
          <option value="missed">Missed</option>
        </select>
      </div>

      <button type="submit" class="action-button"><i class="fas fa-save"></i> Update Task</button>
    </form>
  </div>
</div>


 <div id="taskDeleteModal" class="modal-overlay" style="display:none;">
    <div class="modal-content">
      <button class="close-button" onclick="closeDeleteModal()">Close</button>
      <h3>⚠️ Confirm Deletion</h3>
        <p>Are you sure you want to delete this task?</p>
      <form method="POST" action="../phphandler/club_admin/delete_task.php">
        <input type="hidden" name="membership_id" id="removeMembershipId">
        <input type="hidden" name="task_id" id="deleteTaskId">
        <button type="submit" class="action-button danger">Yes, Delete</button>
        <button type="button" class="action-button" onclick="closeDeleteModal()">Cancel</button>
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
function openTaskEditModal(id, name, description, due_date, status) {
  document.getElementById('editTaskId').value = id;
  document.getElementById('editTaskName').value = name;
  document.getElementById('editDescription').value = description;
  document.getElementById('editDueDate').value = due_date;
  document.getElementById('editStatus').value = status;
  document.getElementById('taskEditModal').style.display = 'flex';
}

function closeTaskEditModal() {
  document.getElementById('taskEditModal').style.display = 'none';
}

function confirmTaskDelete(id) {
  document.getElementById('deleteTaskId').value = id;
  document.getElementById('taskDeleteModal').style.display = 'flex';
}

function closeDeleteModal() {
  document.getElementById('taskDeleteModal').style.display = 'none';
}
</script>

</body>
</html>