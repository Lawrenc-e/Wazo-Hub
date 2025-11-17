<?php
require_once "auth_admin.php"; 
require_once "db_connect.php"; 

// Get logged-in user data
$user = $_SESSION['user'];
$fullname = htmlspecialchars($user['fullname']);
$email = htmlspecialchars($user['email']);

// Dashboard summary
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$totalMentors = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='mentor'")->fetch_assoc()['total'];
$totalStudents = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='student'")->fetch_assoc()['total'];
$totalCategories = $conn->query("SELECT COUNT(*) AS total FROM project_categories")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Wazo Hub | Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      background: #eef2f7;
      color: #333;
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      width: 250px;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 25px 20px;
      position: fixed;
      height: 100%;
      left: 0;
      top: 0;
    }

    .sidebar h2 { text-align: center; margin-bottom: 35px; font-size: 1.6em; }
    .sidebar a {
      display: flex;
      align-items: center;
      color: white;
      text-decoration: none;
      padding: 12px 14px;
      border-radius: 8px;
      margin-bottom: 12px;
      transition: 0.3s;
    }

    .sidebar a i { margin-right: 10px; width: 20px; }
    .sidebar a:hover { background: rgba(255,255,255,0.2); transform: translateX(5px); }
    .sidebar-footer { text-align: center; font-size: 0.8em; color: #ddd; }

    .main-content { flex-grow: 1; margin-left: 270px; padding: 30px; transition: 0.3s; }
    .topbar {
      background: white; padding: 15px 25px; border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      display: flex; justify-content: space-between; align-items: center;
    }
    .topbar h1 { font-size: 1.5em; color: #1e3c72; font-weight: 600; }
    .logout-btn { background: #1e3c72; color: #fff; padding: 10px 18px; border-radius: 6px; text-decoration: none; }
    .logout-btn:hover { background: #2a5298; }

    .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px,1fr)); gap: 20px; margin-top: 30px; }
    .card {
      background: white; border-radius: 12px; padding: 25px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align: center;
      transition: transform 0.2s ease, box-shadow 0.3s ease;
    }
    .card:hover { transform: translateY(-5px); box-shadow: 0 6px 14px rgba(0,0,0,0.15); }
    .card i { font-size: 2em; color: #1e3c72; margin-bottom: 10px; }
    .card h3 { font-size: 1.1em; color: #1e3c72; }
    .card p { font-size: 1.8em; color: #2a5298; font-weight: bold; }

    .section { margin-top: 40px; }
    .section h2 { color: #1e3c72; margin-bottom: 15px; font-weight: 600; }
    .info-box {
      background: white; border-radius: 10px; padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1); line-height: 1.6;
    }

    form select, form input {
      width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px;
    }
    form button {
      background:#1e3c72;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;margin-top:10px;
    }
    form button:hover { background:#2a5298; }

    table {
      width:100%;border-collapse:collapse;margin-top:15px;
    }
    th,td {
      border:1px solid #ddd;padding:8px;text-align:left;
    }
    th { background:#1e3c72;color:white; }
    tr:nth-child(even) { background:#f2f2f2; }

    .footer { text-align: center; color: #666; margin-top: 50px; font-size: 0.9em; }

    @media (max-width: 768px) {
      .sidebar { width: 100%; position: relative; height: auto; }
      .main-content { margin-left: 0; }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <h2><i class="fas fa-cogs"></i> Admin Panel</h2>
      <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
      <a href="manage-students.php"><i class="fas fa-user-graduate"></i> Manage Students</a>
      <a href="manage-mentors.php"><i class="fas fa-chalkboard-teacher"></i> Manage Mentors</a>
      <a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a>
      <a href="project-categories.php"><i class="fas fa-folder"></i> Project Categories</a>
      <a href="reports.php"><i class="fas fa-chart-line"></i> Reports</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
    <div class="sidebar-footer">&copy; <?= date('Y'); ?> Wazo Hub</div>
  </div>

  <!-- Main -->
  <div class="main-content">
    <div class="topbar">
      <h1>Welcome, <?= $fullname; ?></h1>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- Stats -->
    <div class="cards">
      <div class="card"><i class="fas fa-users"></i><h3>Total Users</h3><p><?= $totalUsers; ?></p></div>
      <div class="card"><i class="fas fa-chalkboard-teacher"></i><h3>Mentors</h3><p><?= $totalMentors; ?></p></div>
      <div class="card"><i class="fas fa-user-graduate"></i><h3>Students</h3><p><?= $totalStudents; ?></p></div>
      <div class="card"><i class="fas fa-folder-open"></i><h3>Categories</h3><p><?= $totalCategories; ?></p></div>
    </div>

    <!-- Chart -->
    <div class="section">
      <h2>Mentor vs Student Ratio</h2>
      <div class="info-box">
        <canvas id="userChart" style="max-height:300px;"></canvas>
      </div>
    </div>

    <!-- Assign Students to Mentors -->
    <div class="section">
      <h2>Assign Students to Mentors</h2>
      <div class="info-box">
        <form method="POST" action="assign_mentorship.php">
          <label><b>Select Student:</b></label>
          <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php
              $students = $conn->query("SELECT id, fullname FROM users WHERE role='student'");
              while ($row = $students->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['fullname']}</option>";
              }
            ?>
          </select>

          <br><br>

          <label><b>Select Mentor:</b></label>
          <select name="mentor_id" required>
            <option value="">-- Select Mentor --</option>
            <?php
              $mentors = $conn->query("SELECT id, fullname FROM users WHERE role='mentor'");
              while ($row = $mentors->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['fullname']}</option>";
              }
            ?>
          </select>

          <br><br>

          <label><b>Topic / Area of Mentorship:</b></label>
          <input type="text" name="topic" placeholder="e.g. Web Development, AI, Entrepreneurship" required>

          <br><br>
          <button type="submit">Assign Mentorship</button>
        </form>
      </div>
    </div>

    <!-- Display All Assignments -->
    <div class="section">
      <h2>Current Mentorship Assignments</h2>
      <div class="info-box">
        <table>
          <tr>
            <th>#</th>
            <th>Student</th>
            <th>Mentor</th>
            <th>Topic</th>
            <th>Status</th>
            <th>Assigned On</th>
          </tr>
          <?php
            $assignments = $conn->query("
              SELECT mr.id, u1.fullname AS student, u2.fullname AS mentor, mr.topic, mr.status, mr.created_at 
              FROM mentorship_requests mr 
              JOIN users u1 ON mr.user_id = u1.id 
              JOIN users u2 ON mr.mentor_id = u2.id 
              ORDER BY mr.created_at DESC
            ");
            if ($assignments->num_rows > 0) {
              $count = 1;
              while ($a = $assignments->fetch_assoc()) {
                echo "
                  <tr>
                    <td>{$count}</td>
                    <td>{$a['student']}</td>
                    <td>{$a['mentor']}</td>
                    <td>{$a['topic']}</td>
                    <td>{$a['status']}</td>
                    <td>{$a['created_at']}</td>
                  </tr>
                ";
                $count++;
              }
            } else {
              echo "<tr><td colspan='6'>No mentorships assigned yet.</td></tr>";
            }
          ?>
        </table>
      </div>
    </div>

    <div class="footer">&copy; <?= date('Y'); ?> Wazo Hub! Empowering Young Innovators 💡</div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('userChart').getContext('2d');
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['Mentors', 'Students'],
        datasets: [{
          data: [<?= $totalMentors; ?>, <?= $totalStudents; ?>],
          backgroundColor: ['#1e3c72','#2a5298'],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' },
          title: { display: true, text: 'User Distribution' }
        }
      }
    });
  </script>
</body>
</html>
