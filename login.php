<?php
session_start();
require $_SERVER['DOCUMENT_ROOT'] . '/clbmngmntsystm/db_connection.php';

$role = $_GET['role'] ?? null;
$error = '';

$validRoles = ['admin', 'club_admin', 'club_member', 'club_leader'];
if (!$role || !in_array($role, $validRoles)) {
  die("Invalid or missing role.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $submittedRole = $_POST['role'];

  $stmt = $pdo->prepare("
    SELECT user_id, name, email, password, role
    FROM users
    WHERE email = :email
  ");
  $stmt->execute(['email' => $email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user) {
    $validPassword = ($password === $user['password']); // Use password_verify if hashed

    if ($validPassword) {
      if ($user['role'] === $submittedRole) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        if ($user['role'] === 'club_admin') {
          $_SESSION['club_admin'] = $user['user_id'];
        }

        if ($user['role'] === 'admin') {
          header("Location: admin/admin_dashboard.php");
        } elseif ($user['role'] === 'club_admin') {
          header("Location: club_admin/clubadmin_dashboard.php");
        } elseif ($user['role'] === 'club_member') {
          header("Location: club_members/clubmember_dashboard.php");
        } elseif ($user['role'] === 'club_leader') {
          header("Location: club_members/clubmember_dashboard.php");
        }
        exit();
      } else {
        $error = "Role mismatch. Please log in using the correct page.";
      }
    } else {
      $error = "Invalid password.";
    }
  } else {
    $error = "No account found with that email.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= ucfirst(str_replace('_', ' ', $role)) ?> Login | ClubConnect</title>
  <link rel="stylesheet" href="styles/login.css" />
  <script src="scripts/jquery.min.js"></script>
</head>
<body>
  <header class="hero">
    <div class="overlay">
      <img src="assets/logo.png" alt="ClubConnect Logo" class="logo" />
      <h1>ClubConnect</h1>
      <p>Empowering students to connect, lead, and grow through vibrant school organizations</p>
    </div>
  </header>

<div class="login-container">
  <h1>
    <?php 
      if ($role === 'club_member') {
        echo "Club Member/Leader Login";
      } else {
        echo ucfirst(str_replace('_', ' ', $role)) . " Login";
      }
    ?>
  </h1>

  <form method="POST">
    <input type="text" name="email" placeholder="Email" required /><br />
    <input type="password" name="password" placeholder="Password" required /><br />

    <label for="role">Role:</label>

    <?php if ($role === 'club_member'): ?>
      <!-- Dropdown for member/leader -->
      <select name="role" id="role" required>
        <option value="club_member">Club Member</option>
        <option value="club_leader">Club Leader</option>
      </select>
    <?php else: ?>
      <!-- Fixed role for admin / club_admin -->
      <input type="text" name="role" id="role" value="<?= htmlspecialchars($role) ?>" readonly />
    <?php endif; ?>

    <div class="button-group">
      <a href="index.php" class="button cancel">Cancel</a>
      <button type="submit" class="button">Login</button>
    </div>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
  </form>
</div>


  <footer>
    &copy; 2025 ClubConnect | Built for student collaboration
  </footer>
</body>
</html>
