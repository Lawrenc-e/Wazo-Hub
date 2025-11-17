<?php
session_start();
require_once "db_connect.php";

// Ensure mentor is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentor') {
    header("Location: index.php");
    exit();
}

$mentor_id = $_SESSION['user']['id'];
$fullname  = htmlspecialchars($_SESSION['user']['fullname']);
$errors = [];
$success = "";

// ✅ Fetch assigned students from the correct table
$students_q = $conn->prepare("
    SELECT u.id, u.fullname 
    FROM mentor_student ms
    JOIN users u ON ms.student_id = u.id 
    WHERE ms.mentor_id = ?
    ORDER BY u.fullname
");
if (!$students_q) {
    die("Prepare failed: " . $conn->error);
}

$students_q->bind_param("i", $mentor_id);
$students_q->execute();
$students = $students_q->get_result();

// ✅ Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id   = intval($_POST['student_id'] ?? 0);
    $topic        = trim($_POST['topic'] ?? '');
    $session_date = trim($_POST['session_date'] ?? '');
    $notes        = trim($_POST['notes'] ?? '');

    // ✅ Verify that the student is assigned to this mentor
    $v = $conn->prepare("
        SELECT COUNT(*) 
        FROM mentor_student 
        WHERE mentor_id = ? AND student_id = ?
    ");
    $v->bind_param("ii", $mentor_id, $student_id);
    $v->execute();
    $v->bind_result($cnt);
    $v->fetch();
    $v->close();

    if ($cnt == 0) $errors[] = "This student is not assigned to you.";
    if ($topic === '') $errors[] = "Please enter a topic for the session.";
    if ($session_date === '') $errors[] = "Please select a session date and time.";

    if (empty($errors)) {
        $ins = $conn->prepare("
            INSERT INTO mentorship_sessions (mentor_id, student_id, session_date, topic, notes)
            VALUES (?, ?, ?, ?, ?)
        ");
        $ins->bind_param("iisss", $mentor_id, $student_id, $session_date, $topic, $notes);

        if ($ins->execute()) {
            $success = "✅ Mentorship session scheduled successfully!";
        } else {
            $errors[] = "❌ Failed to schedule session: " . $conn->error;
        }
        $ins->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mentor | Schedule Mentorship Session</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, sans-serif;
      margin: 0;
      background: #f4f6f9;
      color: #333;
    }
    .sidebar {
      width: 230px;
      position: fixed;
      left: 0;
      top: 0;
      height: 100vh;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: #fff;
      padding: 25px;
    }
    .sidebar h2 {
      margin-bottom: 20px;
    }
    .sidebar a {
      display: block;
      color: #fff;
      text-decoration: none;
      padding: 10px 0;
      transition: 0.3s;
    }
    .sidebar a:hover {
      text-decoration: underline;
    }
    .main {
      margin-left: 260px;
      padding: 40px;
    }
    .card {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
      max-width: 700px;
    }
    h2 {
      color: #1e3c72;
    }
    input, select, textarea, button {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      margin-bottom: 16px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
    }
    button {
      background: #1e3c72;
      color: #fff;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background 0.3s;
    }
    button:hover {
      background: #2a5298;
    }
    .msg {
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 15px;
      font-size: 14px;
    }
    .err {
      background: #ffe6e6;
      color: #7a1a1a;
      border-left: 4px solid #b30000;
    }
    .ok {
      background: #e6ffef;
      color: #0a7a3a;
      border-left: 4px solid #00b359;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Mentor Panel</h2>
    <a href="mentor-dashboard.php">Dashboard</a>
    <a href="review-progress.php">Review Student Progress</a>
    <a href="schedule-session.php">Schedule Session</a>
  </div>

  <div class="main">
    <div class="card">
      <h2>Schedule Mentorship Session</h2>

      <?php foreach ($errors as $e): ?>
        <div class="msg err"><?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <?php if ($success): ?>
        <div class="msg ok"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="post" action="">
        <label for="student_id">Select Student</label>
        <select name="student_id" id="student_id" required>
          <option value="">-- Choose Student --</option>
          <?php while ($s = $students->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['fullname']) ?></option>
          <?php endwhile; ?>
        </select>

        <label for="topic">Session Topic</label>
        <input type="text" name="topic" id="topic" placeholder="e.g. Web Development Best Practices" required>

        <label for="session_date">Session Date & Time</label>
        <input type="datetime-local" name="session_date" id="session_date" required>

        <label for="notes">Notes (optional)</label>
        <textarea name="notes" id="notes" rows="4" placeholder="Any special preparation or focus areas..."></textarea>

        <button type="submit">Schedule Session</button>
      </form>
    </div>
  </div>
</body>
</html>
