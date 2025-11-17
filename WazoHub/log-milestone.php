<?php
session_start();
require_once "db_connect.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: index.php"); exit();
}
$user = $_SESSION['user'];
$uid = $user['id'];
$errors = []; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $due_date = !empty($_POST['due_date']) ? $_POST['due_date'] : null;

    if ($title === '') $errors[] = "Title is required.";
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO milestones (user_id,title,description,due_date) VALUES (?,?,?,?)");
        $stmt->bind_param("isss", $uid, $title, $desc, $due_date);
        if ($stmt->execute()) $success = "Milestone logged successfully.";
        else $errors[] = "DB error: could not save milestone.";
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"><title>Log Milestone</title>
  <style>
    body{font-family:"Segoe UI", Tahoma, sans-serif;margin:0;background:#f4f6f9}
    .sidebar{width:220px;position:fixed;left:0;top:0;height:100vh;background:linear-gradient(135deg,#1e3c72,#2a5298);color:#fff;padding:20px}
    .main{margin-left:240px;padding:30px}
    .card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 3px 8px rgba(0,0,0,0.08)}
    input,textarea{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px}
    button{background:#1e3c72;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer}
    .msg{padding:10px;margin-bottom:10px;border-radius:6px}
    .err{background:#ffe6e6;color:#7a1a1a}
    .ok{background:#e6ffef;color:#0a7a3a}
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Student Panel</h2>
    <a href="dashboard.php" style="color:#fff;">Dashboard</a>
    <!-- links omitted for brevity -->
  </div>

  <div class="main">
    <div class="card">
      <h2>Log Project Milestone</h2>
      <?php if($errors) foreach($errors as $e) echo "<div class='msg err'>".htmlspecialchars($e)."</div>"; ?>
      <?php if($success) echo "<div class='msg ok'>".htmlspecialchars($success)."</div>"; ?>
      <form method="post" action="">
        <label>Title</label>
        <input type="text" name="title" required>
        <label>Description</label>
        <textarea name="description" rows="5"></textarea>
        <label>Due date</label>
        <input type="date" name="due_date">
        <button type="submit">Save Milestone</button>
      </form>
    </div>
  </div>
</body>
</html>
