<?php
session_start();
require_once "db_connect.php"; // connects to database

// Redirect if not logged in or not an admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Get logged-in user data
$user = $_SESSION['user'];
$fullname = htmlspecialchars($user['fullname']);
$email = htmlspecialchars($user['email']);

// Fetch dashboard summary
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
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: #f4f6f9;
      color: #333;
    }

    /* Sidebar */
    .sidebar {
      width: 230px;
      height: 100vh;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white;
      position: fixed;
      top: 0; left: 0;
      padding: 20px;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 40px;
      font-size: 1.5em;
      letter-spacing: 1px;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      color: white;
      text-decoration: none;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 10px;
      transition: background 0.3s ease;
    }

    .sidebar a i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
    }

    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    /* Main */
    .main-content {
      margin-left: 250px;
      padding: 30px;
    }

    /* Topbar */
    .topbar {
      background: white;
      padding: 15px 25px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .topbar h1 {
      font-size: 1.6em;
      color: #1e3c72;
    }

    .logout-btn {
      background: #1e3c72;
      color: #fff;
      padding: 10px 18px;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .logout-btn:hover {
      background: #2a5298;
    }

    /* Cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card i {
      font-size: 2em;
      color: #1e3c72;
      margin-bottom: 10px;
    }

    .card h3 {
      margin: 5px 0;
      font-size: 1.1em;
      color: #1e3c72;
    }

    .card p {
      font-size: 1.8em;
      color: #2a5298;
      font-weight: bold;
    }

    /* Section */
    .section {
      margin-top: 40px;
    }

    .section h2 {
      color: #1e3c72;
      margin-bottom: 15px;
    }

    .info-box {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      line-height: 1.6;
    }

    /* Footer */
    .footer {
      text-align: center;
      color: #666;
      margin-top: 50px;
      font-size: 0.9em;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
      }

      .main-content {
        margin-left: 0;
        padding: 20px;
      }

      .cards {
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2><i class="fas fa-cogs"></i> Admin Panel</h2>
    <a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="manage-students.php"><i class="fas fa-user-graduate"></i> Manage Students</a>
    <a href="manage-mentors.php"><i class="fas fa-chalkboard-teacher"></i> Manage Mentors</a>
    <a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a>
    <a href="project-categories.php"><i class="fas fa-folder"></i> Project Categories</a>
    <a href="reports.php"><i class="fas fa-chart-line"></i> Reports</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Main -->
  <div class="main-content">
    <div class="topbar">
      <h1>Welcome, <?= $fullname; ?> 👋</h1>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <!-- Stat Cards -->
    <div class="cards">
      <div class="card">
        <i class="fas fa-users"></i>
        <h3>Total Users</h3>
        <p><?= $totalUsers; ?></p>
      </div>
      <div class="card">
        <i class="fas fa-chalkboard-teacher"></i>
        <h3>Mentors</h3>
        <p><?= $totalMentors; ?></p>
      </div>
      <div class="card">
        <i class="fas fa-user-graduate"></i>
        <h3>Students</h3>
        <p><?= $totalStudents; ?></p>
      </div>
      <div class="card">
        <i class="fas fa-folder-open"></i>
        <h3>Categories</h3>
        <p><?= $totalCategories; ?></p>
      </div>
    </div>

    <!-- Overview Section -->
    <div class="section">
      <h2>Overview</h2>
      <div class="info-box">
        <p>Welcome to the Wazo Hub Admin Dashboard. From here, you can manage all users, mentors, students, and project categories within the system. Keep an eye on your community and ensure smooth collaboration between mentors and learners.</p>
      </div>
    </div>

    <div class="footer">
      &copy; <?= date('Y'); ?> Wazo Hub — Empowering Young Innovators 💡
    </div>
  </div>

</body>
</html>
