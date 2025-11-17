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

// Fetch assigned students for dropdown
$students_stmt = $conn->prepare("
    SELECT u.id, u.fullname 
    FROM mentor_student ms 
    JOIN users u ON ms.student_id = u.id 
    WHERE ms.mentor_id = ? 
    ORDER BY u.fullname
");
$students_stmt->bind_param("i", $mentor_id);
$students_stmt->execute();
$students_res = $students_stmt->get_result();

// Optional preselection (from links in review-progress)
$pre_student   = !empty($_GET['student_id']) ? intval($_GET['student_id']) : null;
$related_type  = !empty($_GET['related_type']) ? $_GET['related_type'] : 'general';
$related_id    = !empty($_GET['related_id']) ? intval($_GET['related_id']) : null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id     = intval($_POST['student_id'] ?? 0);
    $feedback_text  = trim($_POST['feedback_text'] ?? '');
    $related_type_p = $_POST['related_type'] ?? 'general';
    $related_id_p   = !empty($_POST['related_id']) ? intval($_POST['related_id']) : null;

    // Validate student ownership
    $v = $conn->prepare("SELECT COUNT(*) FROM mentor_student WHERE mentor_id = ? AND student_id = ?");
    $v->bind_param("ii", $mentor_id, $student_id);
    $v->execute();
    $v->bind_result($cnt);
    $v->fetch();
    $v->close();

    if ($cnt == 0) $errors[] = "The selected student is not assigned to you.";
    if ($feedback_text === '') $errors[] = "Please enter feedback before submitting.";

    if (empty($errors)) {
        $ins = $conn->prepare("
            INSERT INTO feedback (mentor_id, student_id, related_type, related_id, feedback_text)
            VALUES (?, ?, ?, ?, ?)
        ");
        $ins->bind_param("iiiss", $mentor_id, $student_id, $related_type_p, $related_id_p, $feedback_text);

        if ($ins->execute()) {
            $success = "✅ Feedback has been sent successfully.";
        } else {
            $errors[] = "❌ There was a database error while saving feedback. Please try again.";
        }
        $ins->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mentor | Provide Feedback</title>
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
      max-width: 800px;
    }
    h2 {
      color: #1e3c72;
    }
    select, textarea, input, button {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      margin-bottom: 16px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
    }
    textarea {
      resize: none;
      height: 150px;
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
    <a href="review-progress.php">Review Progress</a>
    <a href="schedule-session.php">Schedule Session</a>
    <a href="provide-feedback.php">Provide Feedback</a>
  </div>

  <div class="main">
    <div class="card">
      <h2>Provide Feedback to Assigned Student</h2>

      <!-- Feedback messages -->
      <?php foreach ($errors as $e): ?>
        <div class="msg err"><?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>

      <?php if ($success): ?>
        <div class="msg ok"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <!-- Feedback Form -->
      <form method="post" action="">
        <label for="student_id">Select Student</label>
        <select name="student_id" id="student_id" required>
          <option value="">-- Choose Student --</option>
          <?php while ($s = $students_res->fetch_assoc()): $sid = $s['id']; ?>
            <option value="<?= $sid ?>" <?= ($pre_student && $pre_student == $sid) ? 'selected' : '' ?>>
              <?= htmlspecialchars($s['fullname']) ?>
            </option>
          <?php endwhile; ?>
        </select>

        <label for="related_type">Related Type</label>
        <select name="related_type" id="related_type">
          <option value="general"   <?= $related_type == 'general'   ? 'selected' : '' ?>>General</option>
          <option value="milestone" <?= $related_type == 'milestone' ? 'selected' : '' ?>>Milestone</option>
          <option value="progress"  <?= $related_type == 'progress'  ? 'selected' : '' ?>>Progress</option>
          <option value="pitch"     <?= $related_type == 'pitch'     ? 'selected' : '' ?>>Pitch</option>
        </select>

        <label for="related_id">Related ID (optional)</label>
        <input type="text" name="related_id" id="related_id"
               value="<?= $related_id ? htmlspecialchars($related_id) : '' ?>">

        <label for="feedback_text">Feedback</label>
        <textarea name="feedback_text" id="feedback_text"
                  placeholder="Write clear, constructive feedback..." required></textarea>

        <button type="submit">Send Feedback</button>
      </form>
    </div>
  </div>
</body>
</html>
