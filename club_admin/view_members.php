<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

$club_id = $_SESSION['club_id'] ?? null;
if (!$club_id) {
    die("Club ID not found. Please log in.");
}

// Fetch approved members
$stmt = $pdo->prepare("
  SELECT m.membership_id, s.student_id, s.name, s.email, s.college, 
         m.date_joined, m.status, u.role, u.user_id
  FROM memberships m
  INNER JOIN students s ON m.student_id = s.student_id
  INNER JOIN users u ON s.email = u.email
  WHERE m.club_id = ? AND m.status = 'approved'
  ORDER BY m.date_joined DESC
");
$stmt->execute([$club_id]);
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Members | ClubConnect</title>
  <link rel="stylesheet" href="../styles/clubadmindashboard.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.0/css/all.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
<div class="dashboard-container">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <h2>🏛️ClubConnect</h2>
    <nav>
      <ul>
        <li><a href="clubadmin_dashboard.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="view_members.php" class="active"><i class="fas fa-users"></i> Manage Members</a></li>
        <li><a href="view_events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
        <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Manage Announcements</a></li>
        <li><a href="view_tasks.php"><i class="fas fa-tasks"></i> Manage Tasks</a></li>
        <li><a href="account.php"><i class="fas fa-user"></i> Account</a></li>
        <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </nav>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="content">

    <section class="card">
      <div class="card-header">
        <h2>👥 Manage Approved Members</h2>
      </div>

      <?php if ($members): ?>
      <table class="members-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>College</th>
            <th>Date Joined</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($members as $member): ?>
          <tr>
            <td><?= htmlspecialchars($member['name']) ?></td>
            <td><?= htmlspecialchars($member['email']) ?></td>
            <td><?= htmlspecialchars($member['college']) ?></td>
            <td><?= date('F j, Y', strtotime($member['date_joined'])) ?></td>
            <td><?= htmlspecialchars($member['role']) ?></td>

            <td>
              <span class="status <?= htmlspecialchars($member['status']) ?>">
                <?= htmlspecialchars($member['status']) ?>
              </span>
            </td>

            <td>
              <button type="button" class="action-button delete-button"
                onclick="openRemoveModal(<?= $member['membership_id'] ?>, <?= $member['user_id'] ?>)">
                <i class="fas fa-user-minus"></i>
              </button>

              <button type="button" class="action-button edit-button"
                onclick="openRoleEditModal(<?= $member['user_id'] ?>, '<?= htmlspecialchars($member['role'], ENT_QUOTES) ?>')">
                <i class="fas fa-user-tag"></i>
              </button>
            </td>

          </tr>
          <?php endforeach; ?>
        </tbody>

      </table>

      <?php else: ?>
        <p>No approved members found.</p>
      <?php endif; ?>
    </section>

    <!-- REMOVE MODAL -->
    <div id="removeMemberModal" class="modal-overlay" style="display:none;">
      <div class="modal-content">
        <button class="close-button" onclick="closeRemoveModal()">Close</button>
        <h3>⚠️ Confirm Removal</h3>
        <p>Are you sure you want to remove this member?</p>

        <form method="POST" action="../phphandler/club_admin/remove_member.php">
          <input type="hidden" name="membership_id" id="removeMembershipId">
          <input type="hidden" name="user_id" id="removeUserId">

          <button type="submit" class="action-button danger">Yes, Remove</button>
          <button type="button" class="action-button" onclick="closeRemoveModal()">Cancel</button>
        </form>
      </div>
    </div>

    <!-- ROLE EDIT MODAL -->
    <div id="roleEditModal" class="modal-overlay" style="display:none;">
      <div class="modal-content">
        <button class="close-button" onclick="closeRoleEditModal()">Close</button>
        <h3>✏️ Edit Role</h3>

        <form method="POST" action="../phphandler/club_admin/edit_role.php">
          <input type="hidden" name="user_id" id="editRoleUserId">

          <div class="form-group">
            <label for="editRoleSelect">Role:</label>
            <select name="role" id="editRoleSelect" required>
              <option value="club_leader">Club Leader</option>
              <option value="club_member">Club Member</option>
            </select>
          </div>

          <button type="submit" class="action-button">
            <i class="fas fa-save"></i> Update Role
          </button>
        </form>
      </div>
    </div>

  </main>
</div>

<!-- SUCCESS / ERROR ALERTS -->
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

<!-- MODAL FUNCTIONS -->
<script>
function openRemoveModal(membershipId, userId) {
  document.getElementById('removeMembershipId').value = membershipId;
  document.getElementById('removeUserId').value = userId;
  document.getElementById('removeMemberModal').style.display = 'flex';
}

function closeRemoveModal() {
  document.getElementById('removeMemberModal').style.display = 'none';
}

function openRoleEditModal(userId, currentRole) {
  document.getElementById('editRoleUserId').value = userId;
  document.getElementById('editRoleSelect').value = currentRole;
  document.getElementById('roleEditModal').style.display = 'flex';
}

function closeRoleEditModal() {
  document.getElementById('roleEditModal').style.display = 'none';
}
</script>

</body>
</html>
