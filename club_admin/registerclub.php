<?php 
include '../phphandler/club_admin/registerclub.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Club | ClubConnect</title>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.0/css/all.css">
  <link rel="stylesheet" href="../styles/registerclub.css">
  <script src="../scripts/jquery.min.js"></script>
</head>
<body>

  <header class="hero">
    <div class="overlay">
      <img src="../assets/logo.png" alt="ClubConnect Logo" class="logo" />
      <h1>Welcome to ClubConnect</h1>
      <p>Empowering students to connect, lead, and grow through vibrant school organizations</p>
    </div>
  </header>

  <main>
    <form method="POST">
      <h3><i class="fas fa-plus-circle"></i> Club Registration</h3>

      <label for="club_name">Club Name</label>
      <input type="text" name="club_name" id="club_name" required>

      <label for="description">Description</label>
      <textarea name="description" id="description" rows="4" required></textarea>

      <label for="academic_based">Academic-based:</label>
      <select name="academic_based" id="academic_based" required>
        <option value="">Select Type</option>
        <option value="General">General</option>
        <option value="COE">COE</option>
        <option value="CCJE">CCJE</option>
        <option value="SOIT">SOIT</option>
        <option value="SICT">SICT</option>
        <option value="SOM">SOM</option>
      </select>

      <label for="club_admin">Club Admin</label>
      <input type="text" name="club_admin" id="club_admin" required>

      <label for="email">Email</label>
      <input type="email" name="email" id="email" required>

      <label for="academic_year">Academic Year</label>
      <input type="text" name="academic_year" id="academic_year" required>

      <div class="button-group">
        <a href="../index.php" class="cancel-button"><i class="fas fa-times-circle"></i> Cancel</a>
        <button type="submit"><i class="fas fa-check-circle"></i> Submit Registration</button>
      </div>

      <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
      <?php elseif ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
    </form>
  </main>

  <footer>
    &copy; 2025 ClubConnect | Built for student collaboration
  </footer>
</body>
</html>
