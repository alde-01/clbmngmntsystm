<?php
session_start();
require_once '../db_connection.php';

$placeholder = 'Create your password';

// ✅ Declare normalize() once at the top
function normalize($value) {
    return strtoupper(trim(preg_replace('/[^A-Z]/i', '', $value)));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $email = $_POST['email'];
    $input_password = $_POST['password'];

    // Fetch student record first
    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ? AND email = ?");
    $stmt->execute([$student_id, $email]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    // Set placeholder based on password presence
    if ($student && !empty($student['password'])) {
        $placeholder = 'Put your password';
    }

    // Handle login session
    if ($student) {
        // ✅ Check password
        if (!empty($student['password'])) {
            if ($input_password !== $student['password']) {
                $error = "Incorrect password.";
                return;
            }
        }

        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['name'] = $student['name'];
        $_SESSION['email'] = $student['email'];
        $_SESSION['college'] = isset($student['college']) ? normalize($student['college']) : '';
    } else {
        $error = "Invalid Student ID or Email.";
    }
}


if (isset($_GET['logout'])) {
    session_start();
    session_destroy();
    header("Location: ../index.php");
    exit;
}

if (isset($_SESSION['student_id'])) {
    $stmt = $pdo->query("SELECT club_id, club_name, description, club_admin, academic_based FROM clubs");
    $clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Join Club | ClubConnect</title>
    <link rel="stylesheet" href="../styles/clubportal.css">
</head>
<body>
    <header class="hero">
  <div class="overlay">
    <img src="../assets/logo.png" alt="ClubConnect Logo" class="logo" />
    <h1>ClubConnect</h1>
    <p>Empowering students to connect, lead, and grow through vibrant school organizations</p>
    <?php if (isset($_SESSION['student_id'])): ?>
      <form method="GET" action="club_portal.php" style="margin-top: 10px;">
        <button class="button cancel" name="logout" value="1">↩️ Exit</button>
      </form>
    <?php endif; ?>
  </div>
</header>


    <?php if (!isset($_SESSION['student_id'])): ?>
        <div class="container">
            <h1>Access Portal</h1>
            <h4>Log in to explore and join clubs</h4>
            <?php if (isset($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="login" value="1">
                <input type="text" name="student_id" placeholder="Student ID" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Create a password" required>



                <div style="display: flex; justify-content: center; gap: 10px;">
                    <a href="../index.php" class="button cancel">Cancel</a>
                    <button type="submit" class="button">Next</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <main>
            <h2 style="text-align:center; color:var(--accent); margin-top:30px;">
                Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!
            </h2>
            <p style="text-align:center; font-size:16px; color:white; margin-bottom:20px;">
                <em>Check your status of membership here. Once you're approved, you are now part of the club and can log in as a club member.</em>
            </p>
            <div class="summary-button-container">
                <button class="summary-button" onclick="showSummary()">📋 View Summary of Membership</button>
            </div>

            <div class="grid">
                <?php foreach ($clubs as $club): ?>
                    <div class="card">
                        <h2><?php echo htmlspecialchars($club['club_name']); ?></h2>
                        <p><?php echo htmlspecialchars($club['description']); ?></p>
                        <p><strong>Admin:</strong> <?php echo htmlspecialchars($club['club_admin']); ?></p>
                        <p><strong>Academic Based:</strong> <?php echo htmlspecialchars($club['academic_based']); ?></p>
                        <button class="button" onclick="showModal('<?php echo $club['club_id']; ?>', '<?php echo addslashes($club['club_name']); ?>')">Join</button>
                        <?php
                        $restricted_colleges = ['SICT', 'SOIT', 'SOM', 'CCJE', 'COE'];
                        if (in_array($club['academic_based'], $restricted_colleges)) {
                            echo '<p style="color:#f39c12; font-weight:bold; font-size:14px;">🔒 For ' . htmlspecialchars(string: $club['academic_based']) . ' students only</p>';
                        }
                        ?>

                    </div>
                <?php endforeach; ?>
            </div>
        </main>

        <!-- Join Modal -->
        <div id="overlay" onclick="hideModal()"></div>
        <div id="modal">
            <h3>Join Club</h3>
            <form id="joinForm">
                <input type="hidden" name="submit_registration" value="1">
                <input type="hidden" name="membership_id" value="<?php echo uniqid('mem_'); ?>">
                <input type="hidden" name="club_id" id="club_id">
                <input type="hidden" name="club_name" id="club_name">
                <p>Club Name: <span id="club_name_display"></span></p>

                <input type="text" name="student_id" value="<?php echo htmlspecialchars($_SESSION['student_id']); ?>" readonly>
                <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" readonly>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>

                <div style="display: flex; justify-content: center; gap: 10px;">
                    <button type="submit" class="button">Confirm</button>
                    <button type="button" class="button cancel" onclick="hideModal()">Cancel</button>
                </div>
            </form>
        </div>

        <!-- Summary Modal -->
        <div id="summaryOverlay" onclick="hideSummary()"></div>
        <div id="summaryModal">
            <h3>Club Membership Summary</h3>
            <div id="summaryContent">
                <p>Loading summary...</p>
            </div>
            <div style="text-align:center; margin-top:15px;">
                <button class="button cancel" onclick="hideSummary()">Close</button>
            </div>
        </div>
    <?php endif; ?>

    <script>
        function showModal(clubId, clubName) {
            document.getElementById('club_id').value = clubId;
            document.getElementById('club_name').value = clubName;
            document.getElementById('club_name_display').textContent = clubName;
            document.getElementById('modal').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
        }

        function hideModal() {
            document.getElementById('modal').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        }

        document.getElementById('joinForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('../phphandler/club_member/joinclub.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text())
            .then(text => {
                console.log("Raw response:", text); // Debug line
                try {
                    const data = JSON.parse(text);
                    alert(data.success ? data.message : 'Error: ' + data.reason);
                    if (data.success) hideModal();
                } catch (err) {
                    alert("Join error: Invalid response from server.");
                }
            })
            .catch(err => {
                alert('Join error: ' + err.message);
            });
        });

        function showSummary() {
            document.getElementById('summaryModal').style.display = 'block';
            document.getElementById('summaryOverlay').style.display = 'block';

            fetch('../phphandler/club_member/fetchsummary.php?student_id=<?php echo $_SESSION['student_id']; ?>')
                .then(res => res.text())
                .then(text => {
                    try {
                        const data = JSON.parse(text);
                        const container = document.getElementById('summaryContent');
                        container.innerHTML = '';

                        if (data.length === 0) {
                            container.innerHTML = '<p>No club memberships found.</p>';
                        } else {
                            data.forEach(item => {
                                let color, icon;
                                switch (item.status) {
                                    case 'approved': color = '#4CAF50'; icon = '✅'; break;
                                    case 'rejected': color = '#C0392B'; icon = '❌'; break;
                                    default: color = '#D4AC0D'; icon = '⏳';
                                }

                                let passwordLine = '';
                                if (item.status === 'approved' && item.password) {
                                    passwordLine = `
                                        <br><small>📋Password: <strong>${item.password}</strong>
                                        <span style="color:#888;">(Use this to log in as a club member.)</span></small>
                                    `;
                                }

                                container.innerHTML += `
                                    <div style="margin-bottom:15px;">
                                        <p>
                                            <strong>${item.club_name}</strong> — ${icon} 
                                            <span style="color:${color}; font-weight:bold;">${item.status}</span>
                                            ${passwordLine}
                                        </p>
                                    </div>
                                `;
                            });
                        }
                    } catch (err) {
                        document.getElementById('summaryContent').innerHTML = '<p>Error loading summary.</p>';
                    }
                })
                .catch(() => {
                    document.getElementById('summaryContent').innerHTML = '<p>Error loading summary.</p>';
                });
        }


        function hideSummary() {
            document.getElementById('summaryModal').style.display = 'none';
            document.getElementById('summaryOverlay').style.display = 'none';
        }
    </script>
</body>
</html>
