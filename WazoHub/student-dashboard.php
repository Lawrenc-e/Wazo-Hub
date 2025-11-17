<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];
$fullname = htmlspecialchars($user['fullname']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Wazo Hub | Student Dashboard</title>
  <style>
    body { font-family: "Segoe UI", Tahoma, sans-serif; margin: 0; background: #f4f6f9; }
    .sidebar { width: 220px; height: 100vh; background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; position: fixed; top: 0; left: 0; padding: 20px; }
    .sidebar h2 { text-align: center; margin-bottom: 40px; }
    .sidebar a { display: block; color: white; text-decoration: none; padding: 12px; border-radius: 8px; margin-bottom: 10px; transition: background 0.3s; }
    .sidebar a:hover { background: rgba(255,255,255,0.2); }
    .main-content { margin-left: 240px; padding: 30px; }
    .topbar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .topbar h1 { color: #1e3c72; }
    .logout-btn { background: #1e3c72; color: white; padding: 10px 18px; border-radius: 6px; text-decoration: none; }
    .logout-btn:hover { background: #2a5298; }
    .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
    .card h3 { color: #1e3c72; }
  </style>
</head>
<body>

<div class="sidebar">
  <h2>Student Panel</h2>
  <a href="dashboard.php">Dashboard</a>
  <a href="log-milestone.php">Log Milestone</a>
  <a href="update-progress.php">Update Progress</a>
  <a href="request-mentorship.php">Request Mentorship</a>
  <a href="upload-pitch.php">Upload Pitch</a>
  <a href="feedback-dashboard.php">View Feedback</a>
  <a href="../logout.php">Logout</a>
</div>

<div class="main-content">
  <div class="topbar">
    <h1>Welcome, <?= $fullname ?> </h1>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>

  <div class="card">
    <h3>Overview</h3>
    <p>As a student, you can log milestones, update progress, request mentorship, upload pitch materials, and view mentor feedback.</p>
  </div>
</div>

</body>
</html>