<?php 
include '../phphandler/club_admin/dashboard.php'; 

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Club Admin Dashboard | ClubConnect</title>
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
          <li><a href="clubadmin_dashboard.php" class="active"><i class="fas fa-home"></i> Home</a></li>
          <li><a href="view_members.php"><i class="fas fa-users"></i> Manage Members</a></li>
          <li><a href="view_events.php"><i class="fas fa-calendar-alt"></i> Manage Events</a></li>
          <li><a href="view_announcements.php"><i class="fas fa-bullhorn"></i> Manage Announcements</a></li>
          <li><a href="view_tasks.php"><i class="fas fa-tasks"></i> Manage Tasks</a></li>
          <li><a href="account.php"><i class="fas fa-user"></i> Account</a></li>
          <li><a href="../index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </nav>

    </aside>

    <main class="content">
      <p style="  color:  #94b7ee; font-weight: bolder;">CLUB ADMIN DASHBOARD</p>
      <section id="overview" class="card">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['name']) ?> 👋</h1>
        <p><strong>Club:</strong> <?= htmlspecialchars($club['club_name']) ?></p>
        <p><strong>Status:</strong> <span class="status <?= $club['status'] ?>"><?= ucfirst($club['status']) ?></span></p>
        <p><strong>Approved on:</strong> <?= htmlspecialchars($club['approval_date']) ?></p>
      </section>
<section id="memberships" class="card">
  <div class="card-header">
    <h2>👥 Manage Memberships</h2>
    <button class="action-button" onclick="toggleModal()">👥Full Membership Request List</button>
  </div>

  <?php if ($memberList): ?>
    <table class="members-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>College</th>
          <th>Status</th>
          <th>Date Joined</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($memberList as $member): ?>
          <tr>
            <td><?= htmlspecialchars($member['name']) ?></td>
            <td><?= htmlspecialchars($member['email']) ?></td>
            <td><?= htmlspecialchars($member['college']) ?></td>
            <td><span class="status <?= $member['status'] ?>"><?= ucfirst($member['status']) ?></span></td>
            <td><?= date('F j, Y', strtotime($member['date_joined'])) ?></td>
             <td>
                <?php if ($member['status'] === 'pending'): ?>
                  <a href="../phphandler/club_admin/approve_member.php?id=<?= $member['membership_id'] ?>" class="action-button">Approve</a>
                  <a href="../phphandler/club_admin/reject_member.php?id=<?= $member['membership_id'] ?>" class="action-button danger">Reject</a>
                <?php else: ?>
                 <span style="color: #aaa; font-style: italic;">No action</span>
                <?php endif; ?>
              </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No membership requests or active members.</p>
  <?php endif; ?>
</section>

<!-- 🔍 Modal Container -->
<div id="memberModal" class="modal-overlay">
  <div class="modal-content">
    <button class="close-button" onclick="toggleModal()">Close</button>
    <h3>📋 Full Membership Requests</h3>

    <?php if ($fullMemberList): ?>
      <table class="members-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>College</th>
            <th>Status</th>
            <th>Date Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($fullMemberList as $member): ?>
            <tr>
              <td><?= htmlspecialchars($member['name']) ?></td>
              <td><?= htmlspecialchars($member['email']) ?></td>
              <td><?= htmlspecialchars($member['college']) ?></td>
              <td><span class="status <?= $member['status'] ?>"><?= ucfirst($member['status']) ?></span></td>
              <td><?= date('F j, Y', strtotime($member['date_joined'])) ?></td>
              <td>
                <?php if ($member['status'] === 'pending'): ?>
                  <a href="../phphandler/club_admin/approve_member.php?id=<?= $member['membership_id'] ?>" class="action-button">Approve</a>
                  <a href="../phphandler/club_admin/reject_member.php?id=<?= $member['membership_id'] ?>" class="action-button danger">Reject</a>
                <?php else: ?>
                 <span style="color: #aaa; font-style: italic;">No action</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No membership requests found.</p>
    <?php endif; ?>
  </div>
</div>
    </section>
  
      <section id="events" class="card">
        <div class="card-header">
          <h2>📅 Upcoming Events</h2>
          <a href="#" onclick="toggleEventModal()" class="action-button">+ 🗓️ Add Event</a>
        </div>

        <?php if ($eventList): ?>
          <div class="event-boxes">
            <?php foreach ($eventList as $event): ?>
              <div class="event-item">
                <div class="event-name"><strong><?= htmlspecialchars($event['event_name']) ?></strong></div>
                <div class="event-details">
                  <?= htmlspecialchars($event['date']) ?> @ <?= htmlspecialchars($event['location']) ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p>No upcoming events.</p>
        <?php endif; ?>
      </section>

      <!-- 🗓️ Add Event Modal -->
      <div id="eventModal" class="modal-overlay">
        <div class="modal-content">
          <button class="close-button" onclick="toggleEventModal()">Close</button>
          <h3>🗓️ Create New Event</h3>
          <form method="POST" action="../phphandler/club_admin/create_event.php" class="event-form-container">
          <input type="hidden" name="club_id" value="<?= htmlspecialchars($club['club_id']) ?>">

          <div class="event-form-group">
            <label for="event_name">Event Name:</label>
            <input type="text" id="event_name" name="event_name" required>
          </div>

          <div class="event-form-group">
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required>
          </div>

          <div class="event-form-group">
            <label for="time">Time:</label>
            <input type="time" id="time" name="time" required>
          </div>

          <div class="event-form-group">
            <label for="location">Location:</label>
            <input type="text" id="location" name="location" required>
          </div>

          <div class="event-form-button">
            <button type="submit" class="action-button">Save Event</button>
          </div>
        </form>
        </div>
      </div>


      <section id="announcements" class="card">
        <div class="card-header">
          <h2>📢 Announcements</h2>
          <a href="#" onclick="toggleAnnouncementModal()" class="action-button">+ 📢 Add Announcement</a>
        </div>

        <?php if ($announcementList): ?>
          <div class="announcement-boxes">
            <?php foreach ($announcementList as $announcement): ?>
              <div class="announcement-item">
                <div class="announcement-date"><?= htmlspecialchars($announcement['date']) ?></div>
                <div class="announcement-message"><?= htmlspecialchars($announcement['message']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p>No announcements posted.</p>
        <?php endif; ?>
      </section>

      
      <div id="announcementModal" class="modal-overlay">
        <div class="modal-content">
          <button class="close-button" onclick="toggleAnnouncementModal()">Close</button>
          <h3>📢 Create Announcement</h3>

          <form method="POST" action="../phphandler/club_admin/create_announcement.php" class="announcement-form">
            <input type="hidden" name="club_id" value="<?= htmlspecialchars($club['club_id']) ?>">

            <div class="form-group">
              <label for="message">Message:</label>
              <textarea id="message" name="message" rows="4" required></textarea>
            </div>

            <div class="button-wrapper">
              <button type="submit" class="action-button">Post Announcement</button>
            </div>
          </form>
        </div>
      </div>

<!--  Add Task Modal -->
<section id="tasks" class="card">
  <div class="card-header">
    <h2>📝 Tasks</h2>
    <a href="#" onclick="toggleTaskModal()" class="action-button">+ 📝 Add Task</a>
  </div>

  <table class="task-table">
  <thead>
    <tr>
      <th>Task Name</th>
      <th>Event</th>
      <th>Assigned To</th>
      <th>Description</th>
      <th>Due Date</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($taskList as $task): ?>
      <tr>
        <td><?= htmlspecialchars($task['task_name']) ?></td>
        <td><?= htmlspecialchars($task['event_name']) ?></td>
        <td><?= htmlspecialchars($task['student_name']) ?></td>
        <td><?= htmlspecialchars($task['description']) ?></td>
        <td><?= htmlspecialchars($task['due_date']) ?></td>
        <td>
          <span class="status <?= htmlspecialchars($task['status']) ?>">
            <?= htmlspecialchars($task['status']) ?>
          </span>
        </td>

      </tr>
    <?php endforeach; ?>
  </tbody>
</table>


</section>

<!-- 📝 Add Task Modal -->
<div id="taskModal" class="modal-overlay">
  <div class="modal-content">
    <button class="close-button" onclick="toggleTaskModal()">Close</button>
    <h3>📝 Add Task</h3>

    <form action="../phphandler/club_admin/assign_task.php" method="POST" class="task-form">
      
    <!-- Select Event -->
    <div class="form-group">
      <label>Select Event:</label>
      <select name="event_id" required>
        <option value="">Select Event</option>
        <?php foreach ($events as $event): ?>
          <option value="<?= $event['event_id'] ?>">
            <?= htmlspecialchars($event['event_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Select Approved Member -->
    <div class="form-group">
      <label>Select Member:</label>
      <select name="membership_id" required>
        <option value="">Select Approved Member</option>
        <?php foreach ($members as $member): ?>
          <option value="<?= $member['membership_id'] ?>">
            <?= htmlspecialchars($member['student_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

      <!-- Task Name -->
      <div class="form-group">
        <label>Task Name:</label>
        <input type="text" name="task_name" required>
      </div>

      <!-- Description -->
      <div class="form-group">
        <label>Description:</label>
        <textarea name="description"></textarea>
      </div>

      <!-- Due Date -->
      <div class="form-group">
        <label>Due Date:</label>
        <input type="date" name="due_date" required>
      </div>

      <!-- Save Button -->
      <div class="task-form-button">
        <button type="submit" class="action-button">Save Task</button>
      </div>
    </form>
  </div>
</div>



      
    </main>
  </div>


<script>
function toggleModal() {
  const modal = document.getElementById('memberModal');
  modal.classList.toggle('active');
}
</script>
<script>
function toggleEventModal() {
  const modal = document.getElementById('eventModal');
  modal.classList.toggle('active');
}
</script>
<script>
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('success') === '1') {
    alert('✅ Event added successfully!');
  } else if (urlParams.get('error') === '1') {
    alert('⚠️ All fields are required. Please try again.');
  }
  window.history.replaceState({}, document.title, window.location.pathname);
</script>
<script>
  function toggleAnnouncementModal() {
    const modal = document.getElementById('announcementModal');
    modal.classList.toggle('active');
  }
</script>
<script>
 const params = new URLSearchParams(window.location.search);
    if (params.get('announcement_success') === '1') {
      alert('✅ Announcement posted successfully!');
    } else if (params.get('announcement_error') === '1') {
      alert('⚠️ All fields are required. Please try again.');
    }
</script>
<script>
function toggleTaskModal() {
  document.getElementById('taskModal').classList.toggle('active');
}
</script>






</body>
</html>
