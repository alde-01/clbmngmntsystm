<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

// Ensure user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    die("User not logged in. Please log in first.");
}

// Fetch user details + club name
$stmt = $pdo->prepare("
    SELECT u.user_id, u.name, u.email, u.password, u.role,
           c.club_name
    FROM users u
    LEFT JOIN clubs c ON u.name = c.club_admin
    WHERE u.user_id = ?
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
        <li><a href="clubadmin_dashboard.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="view_members.php"><i class="fas fa-users"></i> Manage Members</a></li>
        <li><a href="view_events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
        <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Manage Announcements</a></li>
        <li><a href="view_tasks.php"><i class="fas fa-tasks"></i> Manage Tasks</a></li>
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
        <label>Email:</label>
        <span><?= htmlspecialchars($user['email']) ?></span>
      </div>

      <div class="account-field">
        <label>Password:</label>
        <span>******** (hidden)</span>
      </div>

      <div class="account-field">
        <label>Role:</label>
        <span><?= htmlspecialchars($user['role']) ?></span>
      </div>

      <div class="account-field">
        <label>Club:</label>
        <span><?= htmlspecialchars($user['club_name'] ?? 'No club assigned') ?></span>
      </div>

      <!-- Edit button -->
      <button type="button" class="action-button edit-button" onclick="openAccountEditModal()">
        ✏️Edit Account
      </button>
  
    </section>

    <div id="accountEditModal" class="modal-overlay" style="display:none;">
  <div class="modal-content">
    <button class="close-button" onclick="closeAccountEditModal()">Close</button>
    <h3>✏️ Edit Account</h3>
    <form method="POST" action="../phphandler/club_admin/update_account.php">
      <input type="hidden" name="user_id" value="<?= htmlspecialchars($user['user_id']) ?>">

      <div class="form-group">
        <label for="editName">Name:</label>
        <input type="text" name="name" id="editName" value="<?= htmlspecialchars($user['name']) ?>" required>
      </div>

      <div class="form-group">
        <label for="editEmail">Email:</label>
        <input type="email" name="email" id="editEmail" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>

      <div class="form-group">
        <label for="editPassword">New Password:</label>
        <input type="password" name="password" id="editPassword" placeholder="Leave blank to keep current">
      </div>

      <div class="form-group">
        <label for="editRole">Role:</label>
        <input type="text" id="editRole" name="role" 
                value="<?= htmlspecialchars($user['role']) ?>" readonly>
      </div>


      <div class="form-group">
        <label for="editClub">Club:</label>
        <input type="text" name="club_name" id="editClub" value="<?= htmlspecialchars($user['club_name']) ?>" readonly>
        <!-- If you want to allow changing club, replace with a dropdown of clubs -->
      </div>

      <button type="submit" class="action-button"><i class="fas fa-save"></i> Update Account</button>
    </form>
  </div>
</div>

<?php if (isset($_GET['success'])): ?>
  <script>
    alert("<?= htmlspecialchars($_GET['success']) ?>");
    // Remove query string so alert doesn't repeat on refresh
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
