<?php 
include '../phphandler/admin/dashboard.php'; 
$yearFilter = !empty($_GET['year']) ? $_GET['year'] : null;
$collegeFilter = !empty($_GET['college']) ? $_GET['college'] : null;

$sql = "SELECT * FROM students WHERE 1=1";
$params = [];

if ($yearFilter) {
    $sql .= " AND year = :year";
    $params[':year'] = $yearFilter;
}
if ($collegeFilter) {
    $sql .= " AND college = :college";
    $params[':college'] = $collegeFilter;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$studentList = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | ClubConnect</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../styles/admindashboard.css">
</head>
<body>
  <div class="dashboard-container">
    <!-- SIDEBAR -->
    <aside class="sidebar">
      <h2>🏛️ ClubConnect</h2>
      <nav>
        <ul>
          <li><a href="admin_dashboard.php" class="active"><i class="fas fa-home"></i> Home</a></li>
          <li><a href="mng_club_registrations.php"><i class="fas fa-file-alt"></i> Manage Club Registrations</a></li>
          <li><a href="manage_clubs.php"><i class="fas fa-users-cog"></i> View Approved Clubs</a></li>
          <li><a href="manage_events.php"><i class="fas fa-calendar-check"></i> View Events</a></li>
          <li><a href="manage_members.php"><i class="fas fa-user-friends"></i> View Memberships</a></li>
          <li><a href="manage_announcements.php"><i class="fas fa-bullhorn"></i> View Announcements</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="content">
      <section class="card overview">
        <h1>Admin Dashboard</h1>
        <div class="grid stats-grid">
          <div class="stat-card">
            <i class="fas fa-users fa-2x stat-icon"></i>
            <div class="stat-value"><?= htmlspecialchars($clubCount ?? 0) ?></div>
            <div class="stat-label">Total Clubs</div>
          </div>

          <div class="stat-card">
            <i class="fas fa-calendar-alt fa-2x stat-icon"></i>
            <div class="stat-value"><?= htmlspecialchars($eventCount ?? 0) ?></div>
            <div class="stat-label">Events</div>
          </div>


          <div class="stat-card">
            <i class="fas fa-bullhorn fa-2x stat-icon"></i>
            <div class="stat-value"><?= htmlspecialchars($announcementCount ?? 0) ?></div>
            <div class="stat-label">Announcements</div>
          </div>
        </div>
      </section>

      <!-- IMPORT FORM -->
      <section class="card">
        <h2><i class="fas fa-file-upload"></i> Import Student Records</h2>
        <form method="POST" enctype="multipart/form-data" class="import-form">
          <input type="file" name="csv_file" accept=".csv" required>
          <div class="form-actions">
            <button type="submit" class="action-button"><i class="fas fa-upload"></i> Import Students</button>
          </div>

          <?php if (!empty($success)): ?>
            <div class="message success"><?= htmlspecialchars($success) ?></div>
          <?php elseif (!empty($error)): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
        </form>
      </section>

      <!-- BUTTONS TO OPEN MODALS -->
      <div class="center-button">
        <button onclick="toggleModal('studentModal')" class="action-button">🔍 View Student Records</button>
        <button onclick="toggleModal('clubAdminModal')" class="action-button">🔍 View Club Admins</button>
      </div>

      <!-- STUDENT RECORDS MODAL -->
      <div id="studentModal" class="modal-overlay">
        <div class="modal-content">
          <button class="close-button" onclick="toggleModal('studentModal')">Close</button>
          <h3>📋 Record Students</h3>

          <!-- ALERT MESSAGES INSIDE MODAL -->
        <?php if (isset($_GET['updated'])): ?>
            <div class="alert success">Student info updated successfully!</div>
        <?php endif; ?>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert danger">Student info deleted successfully!</div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert danger">Something went wrong. Try again.</div>
        <?php endif; ?>

          <form method="GET" action="" class="filter-form">
            <input type="hidden" name="openModal" value="studentModal">
            <div class="form-row">
              <label for="year">Year</label>
              <select name="year" id="year">
                <option value="">All Years</option>
                <option value="1" <?= isset($_GET['year']) && $_GET['year']=="1" ? "selected" : "" ?>>1st Year</option>
                <option value="2" <?= isset($_GET['year']) && $_GET['year']=="2" ? "selected" : "" ?>>2nd Year</option>
                <option value="3" <?= isset($_GET['year']) && $_GET['year']=="3" ? "selected" : "" ?>>3rd Year</option>
                <option value="4" <?= isset($_GET['year']) && $_GET['year']=="4" ? "selected" : "" ?>>4th Year</option>
              </select>
            </div>

            <div class="form-row">
              <label for="college">College</label>
              <select name="college" id="college">
                <option value="">All Colleges</option>
                <option value="SICT" <?= isset($_GET['college']) && $_GET['college']=="SICT" ? "selected" : "" ?>>SICT</option>
                <option value="SOM" <?= isset($_GET['college']) && $_GET['college']=="SOM" ? "selected" : "" ?>>SOM</option>
                <option value="SOIT" <?= isset($_GET['college']) && $_GET['college']=="SOIT" ? "selected" : "" ?>>SOIT</option>
                <option value="CCJE" <?= isset($_GET['college']) && $_GET['college']=="CCJE" ? "selected" : "" ?>>CCJE</option>
                <option value="COE" <?= isset($_GET['college']) && $_GET['college']=="COE" ? "selected" : "" ?>>COE</option>
              </select>
            </div>

            <div class="form-row">
              <button type="submit" class="action-button small">Apply Filter</button>
            </div>
          </form>

          <?php if (!empty($studentList)): ?>
    <table class="students-table">
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Year</th>
                <th>College</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($studentList as $student): ?>
            <tr>
                <td><?= htmlspecialchars($student['student_id']) ?></td>
                <td><?= htmlspecialchars($student['name']) ?></td>
                <td><?= htmlspecialchars($student['email']) ?></td>
                <td><?= htmlspecialchars($student['year']) ?></td>
                <td><?= htmlspecialchars($student['college']) ?></td>

                <td class="actions-td">
                    <button class="action-button small" 
                        onclick="openEditModal(
                            '<?= $student['id'] ?>',
                            '<?= htmlspecialchars($student['student_id'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($student['name'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($student['email'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($student['year'], ENT_QUOTES) ?>',
                            '<?= htmlspecialchars($student['college'], ENT_QUOTES) ?>'
                        )">✏️</button>

                    <button class="action-button danger small"
                        onclick="openDeleteModal('<?= $student['id'] ?>')">🗑️</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No student records found.</p>
<?php endif; ?>

        </div>
      </div>

      <!-- CLUB ADMINS MODAL -->
      <div id="clubAdminModal" class="modal-overlay">
        <div class="modal-content">
          <button class="close-button" onclick="toggleModal('clubAdminModal')">Close</button>
          <h3>👥 Club Admin List</h3>

          <?php if (isset($hasClubAdmins) && $hasClubAdmins): ?>
            <table class="admins-table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Club Name</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($clubAdmins as $admin): ?>
                  <tr>
                    <td><?= htmlspecialchars($admin['name']) ?></td>
                    <td><?= htmlspecialchars($admin['email']) ?></td>
                    <td><?= htmlspecialchars($admin['club_name']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php else: ?>
            <p>No club admins found.</p>
          <?php endif; ?>
        </div>
      </div>

      
    </main>

    
  </div>


  <!-- EDIT MODAL -->
<div id="editModal" class="editmodal">
    <div class="modal-content">
        <h2>✏️Edit Student Info</h2>

        <form method="POST" action="../phphandler/admin/edit_student.php">

            <input type="hidden" id="edit_id" name="id">

            <label>Student ID</label>
            <input type="text" id="edit_student_id" name="student_id">

            <label>Name</label>
            <input type="text" id="edit_name" name="name">

            <label>Email</label>
            <input type="email" id="edit_email" name="email">

            <label>Year</label>
            <input type="text" id="edit_year" name="year">

            <label>College</label>
            <input type="text" id="edit_college" name="college">

            <div class="modal-buttons">
                <button type="submit" class="save-btn">Save</button>
                <button type="button" class="cancel-btn" onclick="closeEditModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>


<!-- DELETE MODAL -->
<div id="deleteModal" class="deletemodal">
    <div class="modal-content delete">
        <h2>Confirm Delete</h2>
        <p>Are you sure you want to delete this student?</p>

        <form method="POST" action="../phphandler/admin/delete_student.php">
            <input type="hidden" id="delete_id" name="id">

            <div class="modal-buttons">
                <button type="submit" class="delete-btn">Delete</button>
                <button type="button" class="cancel-btn" onclick="closeDeleteModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>


  <footer class="page-footer">
        &copy; 2025 ClubConnect | Admin Panel
      </footer>

  <script>
    // Toggle modal for large modals (studentModal and clubAdminModal)
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.toggle('active');
    }

    // Auto-open student modal after update/delete
    <?php if (isset($_GET['updated']) || isset($_GET['deleted']) || isset($_GET['error'])): ?>
    document.addEventListener("DOMContentLoaded", function() {
        toggleModal('studentModal');
    });
    <?php endif; ?>

    // -------- EDIT MODAL (works with display:flex) --------
    function openEditModal(id, sid, name, email, year, college) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_student_id').value = sid;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_year').value = year;
        document.getElementById('edit_college').value = college;

        document.getElementById('editModal').style.display = "flex";
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = "none";
    }

    // -------- DELETE MODAL --------
    function openDeleteModal(id) {
        document.getElementById('delete_id').value = id;
        document.getElementById('deleteModal').style.display = "flex";
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = "none";
    }

    // Auto-hide alerts
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.display = 'none';
        });
    }, 3000);
</script>


  
</body>
</html>
