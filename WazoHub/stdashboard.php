<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: index.php");
    exit();
}
$user = $_SESSION['user'];
$uid = $user['id'];

// counts for quick stats
$stmt = $conn->prepare("SELECT COUNT(*) FROM milestones WHERE user_id = ?");
$stmt->bind_param("i",$uid); $stmt->execute(); $stmt->bind_result($milestones_count); $stmt->fetch(); $stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) FROM progress_reports WHERE user_id = ?");
$stmt->bind_param("i",$uid); $stmt->execute(); $stmt->bind_result($progress_count); $stmt->fetch(); $stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) FROM mentorship_requests WHERE user_id = ?");
$stmt->bind_param("i",$uid); $stmt->execute(); $stmt->bind_result($ment_requests_count); $stmt->fetch(); $stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) FROM pitches WHERE user_id = ?");
$stmt->bind_param("i",$uid); $stmt->execute(); $stmt->bind_result($pitches_count); $stmt->fetch(); $stmt->close();

$fullname = htmlspecialchars($user['fullname']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Dashboard - Wazo Hub</title>
  <style>
    /* kept same visual style you used */
    body { font-family: "Segoe UI", Tahoma, sans-serif; margin: 0; background: #f4f6f9; }
    .sidebar { width: 220px; height: 100vh; background: linear-gradient(135deg,#1e3c72,#2a5298); color: white; position: fixed; top:0; left:0; padding:20px; }
    .sidebar h2 { text-align:center; margin-bottom:20px; }
    .sidebar a { display:block; color:white; text-decoration:none; padding:12px; border-radius:8px; margin-bottom:10px; transition:background .2s; }
    .sidebar a:hover{background: rgba(255,255,255,0.08);}
    .main { margin-left:240px; padding:30px; }
    .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
    .card { background:white; padding:20px; border-radius:12px; box-shadow:0 3px 8px rgba(0,0,0,0.08); margin-bottom:20px; }
    .stats { display:flex; gap:20px; }
    .stat { flex:1; padding:18px; border-radius:10px; background:linear-gradient(90deg,#fff,#f7fbff); text-align:center; }
    .actions a { display:inline-block; margin-right:10px; padding:10px 14px; background:#1e3c72; color:#fff; border-radius:8px; text-decoration:none; }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Student Panel</h2>
    <a href="stdashboard.php">Dashboard</a>
    <a href="log-milestone.php">Log Milestone</a>
    <a href="update-progress.php">Update Progress</a>
    <a href="request-mentorship.php">Request Mentorship</a>
    <a href="upload-pitch.php">Upload Pitch</a>
    <a href="feedback-dashboard.php">View Feedback</a>
    <a href="../logout.php">Logout</a>
  </div>

  <div class="main">
    <div class="topbar">
      <h1>Welcome, <?= htmlspecialchars($fullname) ?></h1>
      <a href="../logout.php" style="background:#1e3c72;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;">Logout</a>
    </div>

    <div class="card">
      <h3>Quick Overview</h3>
      <div class="stats">
        <div class="stat"><strong><?= $milestones_count ?></strong><div>Milestones</div></div>
        <div class="stat"><strong><?= $progress_count ?></strong><div>Progress Reports</div></div>
        <div class="stat"><strong><?= $ment_requests_count ?></strong><div>Mentorship Requests</div></div>
        <div class="stat"><strong><?= $pitches_count ?></strong><div>Pitches Uploaded</div></div>
      </div>
      <div style="margin-top:15px;" class="actions">
        <a href="log-milestone.php">Log Milestone</a>
        <a href="update-progress.php">Update Progress</a>
        <a href="request-mentorship.php">Request Mentor</a>
        <a href="upload-pitch.php">Upload Pitch</a>
      </div>
    </div>

    <div class="card">
      <h3>Recent Feedback</h3>
      <?php
      $stmt = $conn->prepare("SELECT f.feedback_text, f.created_at, u.fullname AS mentor_name FROM feedback f JOIN users u ON f.mentor_id = u.id WHERE f.student_id = ? ORDER BY f.created_at DESC LIMIT 5");
      $stmt->bind_param("i",$uid);
      $stmt->execute();
      $res = $stmt->get_result();
      if ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {
              echo "<div style='margin-bottom:12px;padding:12px;border-radius:8px;background:#f7fbff;'><strong>".htmlspecialchars($row['mentor_name'])."</strong> <em style='color:#666;font-size:12px;'>".htmlspecialchars($row['created_at'])."</em><div style='margin-top:6px;'>".nl2br(htmlspecialchars($row['feedback_text']))."</div></div>";
          }
      } else {
          echo "<p>No feedback yet. Keep updating progress to get feedback from mentors.</p>";
      }
      $stmt->close();
      ?>
    </div>
  </div>
</body>
</html>
