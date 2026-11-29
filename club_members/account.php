<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// Ensure user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    die("User not logged in. Please log in first.");
}

// Fetch user details + student_id + club name
$stmt = $pdo->prepare("
    SELECT u.user_id, u.name, u.email, u.password, u.role,
           s.student_id, c.club_name
    FROM users u
    INNER JOIN students s ON u.email = s.email
    LEFT JOIN memberships m ON s.student_id = m.student_id AND m.status = 'approved'
    LEFT JOIN clubs c ON m.club_id = c.club_id
    WHERE u.user_id = ?
    LIMIT 1
");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Account not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Account | ClubConnect</title>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.0/css/all.css">
  <link rel="stylesheet" href="../styles/clubadmindashboard.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
       .account-field {
      margin-bottom: 1.1rem;
      padding: 14px 18px;
      background: linear-gradient(135deg, #4354766a, #38538474); /* smooth dual-tone card */
      border-radius: 12px;
      font-weight: bolder;
      width: 50%;
      border: 1px solid rgba(255, 255, 255, 0.04);
      box-shadow: 0 4px 12px rgba(0,0,0,0.25); /* soft depth */
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    /* Hover effect – subtle but modern */
    .account-field:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.3);
    }

    /* Label styling */
    .account-field label {
      font-weight: 600;
      display: block;
      margin-left: 50px;
      margin-bottom: 6px;
      color: #f0f4ff;   /* cleaner soft white-blue */
      font-size: 0.97rem;
      letter-spacing: 0.3px;
    }

    /* Value text */
    .account-field span {
      display: block;
      color: #bfc8d8;
      font-size: 0.9rem;
      margin-left: 100px;
      line-height: 1.4;
    }

    /* Optional: add a glow effect when the field is focused or hovered */
    .account-field:hover label {
      color: #ffffff;
    }

  </style>
</head>
<body>
<div class="dashboard-container">
  <aside class="sidebar">
    <h2>🏛️ClubConnect</h2>
    <nav>
      <ul>
        <li><a href="clubmember_dashboard.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="view_events.php"><i class="fas fa-calendar-alt"></i> Events</a></li>
        <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Announcements</a></li>
        <li><a href="view_tasks.php"><i class="fas fa-tasks"></i> My Tasks</a></li>
        <li><a href="account.php" class="active"><i class="fas fa-user"></i> Account</a></li>
        <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </nav>
  </aside>

  <main class="content">
    <section class="card" id="account-card">
      <h2>👤 My Account</h2>

      <div class="account-field">
        <label>Name:</label>
        <span><?= htmlspecialchars($user['name']) ?></span>
      </div>

      <div class="account-field">
        <label>Student ID:</label>
        <span><?= htmlspecialchars($user['student_id'] ?? 'N/A') ?></span>
      </div>

      <div class="account-field">
        <label>Club:</label>
        <span><?= htmlspecialchars($user['club_name'] ?? 'No club assigned') ?></span>
      </div>

      <div class="account-field">
        <label>Email:</label>
        <span><?= htmlspecialchars($user['email']) ?></span>
      </div>

      <div class="account-field">
        <label>Password:</label>
        <span>******** </span>
      </div>

      <div class="account-field">
        <label>Role:</label>
        <span><?= htmlspecialchars($user['role']) ?></span>
      </div>

      <!-- Edit button -->
      <button type="button" class="action-button edit-button" onclick="openAccountEditModal()">
         ✏️Edit Account
      </button>
  
    </section>

    <!-- Edit Modal -->
<div id="accountEditModal" class="modal-overlay" style="display:none;">
  <div class="modal-content">
    <button class="close-button" onclick="closeAccountEditModal()">Close</button>
    <h3>✏️ Edit Account</h3>
    <form method="POST" action="../phphandler/club_member/update_account.php">
      <input type="hidden" name="user_id" value="<?= htmlspecialchars($user['user_id']) ?>">

      <!-- Name (read-only) -->
      <div class="form-group">
        <label for="editName">Name:</label>
        <input type="text" id="editName" value="<?= htmlspecialchars($user['name']) ?>" readonly>
      </div>

      <!-- Student ID (read-only) -->
      <div class="form-group">
        <label for="editStudentId">Student ID:</label>
        <input type="text" id="editStudentId" value="<?= htmlspecialchars($user['student_id'] ?? 'N/A') ?>" readonly>
      </div>

      <!-- Club (read-only) -->
      <div class="form-group">
        <label for="editClub">Club:</label>
        <input type="text" id="editClub" value="<?= htmlspecialchars($user['club_name'] ?? 'No club assigned') ?>" readonly>
      </div>

      <!-- Email (editable) -->
      <div class="form-group">
        <label for="editEmail">Email:</label>
        <input type="email" name="email" id="editEmail" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>

      <!-- Password (editable) -->
      <div class="form-group">
        <label for="editPassword">New Password:</label>
        <input type="password" name="password" id="editPassword" placeholder="Leave blank to keep current">
      </div>

      <!-- Role (read-only) -->
      <div class="form-group">
        <label for="editRole">Role:</label>
        <input type="text" id="editRole" value="<?= htmlspecialchars($user['role']) ?>" readonly>
      </div>

      <button type="submit" class="action-button"><i class="fas fa-save"></i> Update Account</button>
    </form>
  </div>
</div>


    <?php if (isset($_GET['success'])): ?>
      <script>
        alert("<?= htmlspecialchars($_GET['success']) ?>");
        if (window.history.replaceState) {
          window.history.replaceState(null, null, window.location.pathname);
        }
      </script>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
      <script>
        alert("<?= htmlspecialchars($_GET['error']) ?>");
        if (window.history.replaceState) {
          window.history.replaceState(null, null, window.location.pathname);
        }
      </script>
    <?php endif; ?>
  </main>
</div>

<script>
function openAccountEditModal() {
  document.getElementById('accountEditModal').style.display = 'flex';
}
function closeAccountEditModal() {
  document.getElementById('accountEditModal').style.display = 'none';
}
</script>

</body>
</html>
