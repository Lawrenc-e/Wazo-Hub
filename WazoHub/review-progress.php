<?php 
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentor') {
  header("Location: index.php");
  exit();
}

$mentor_id = $_SESSION['user']['id'];
$fullname = htmlspecialchars($_SESSION['user']['fullname']);
$filter_student = !empty($_GET['student_id']) ? intval($_GET['student_id']) : null;

// Fetch progress reports
$sql = "
  SELECT pr.id, pr.user_id, u.fullname, pr.progress_text, pr.percent_complete, pr.created_at
  FROM progress_reports pr
  JOIN mentor_student ms ON pr.user_id = ms.student_id
  JOIN users u ON pr.user_id = u.id
  WHERE ms.mentor_id = ?
";
if ($filter_student) $sql .= " AND pr.user_id = ?";
$sql .= " ORDER BY pr.created_at DESC LIMIT 200";

$stmt = $conn->prepare($sql);
if ($filter_student) $stmt->bind_param("ii", $mentor_id, $filter_student);
else $stmt->bind_param("i", $mentor_id);
$stmt->execute();
$res = $stmt->get_result();

// Fetch assigned students
$students_q = $conn->prepare("
  SELECT u.id, u.fullname 
  FROM mentor_student ms 
  JOIN users u ON ms.student_id = u.id 
  WHERE ms.mentor_id = ? ORDER BY u.fullname
");
$students_q->bind_param("i", $mentor_id);
$students_q->execute();
$students_res = $students_q->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Review Progress - Mentor Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  * { box-sizing: border-box; }
  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #f3f6fc;
    color: #333;
  }

  /* Sidebar */
  .sidebar {
    position: fixed;
    width: 240px;
    height: 100vh;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 22px;
  }
  .sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
    text-decoration: none;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 10px;
    transition: all .3s ease;
  }
  .sidebar a:hover {
    background: rgba(255,255,255,0.15);
    transform: translateX(4px);
  }
  .logout-btn {
    background: #1e3c72;
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    transition: background .3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  .logout-btn:hover {
    background: #2a5298;
  }

  /* Main */
  .main {
    margin-left: 260px;
    padding: 40px;
  }
  .topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
  }
  .topbar h1 {
    font-size: 26px;
    font-weight: 600;
  }

  /* Card */
  .card {
    background: #fff;
    border-radius: 14px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    margin-bottom: 30px;
  }

  /* Filter Form */
  form {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
  }
  select {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-family: inherit;
    font-size: 14px;
  }

  /* Progress Card */
  .progress-card {
    background: #f7faff;
    border-left: 5px solid #1e3c72;
    padding: 18px;
    border-radius: 10px;
    margin-bottom: 15px;
  }
  .progress-card strong {
    color: #1e3c72;
    font-size: 16px;
  }
  .progress-card small {
    color: #666;
  }
  .progress-card .bar {
    height: 10px;
    background: #e0e6f1;
    border-radius: 8px;
    margin-top: 8px;
    position: relative;
  }
  .progress-card .bar span {
    display: block;
    height: 100%;
    background: linear-gradient(90deg, #1e3c72, #2a5298);
    border-radius: 8px;
  }

  /* Buttons */
  .btn {
    display: inline-block;
    padding: 8px 12px;
    background: #1e3c72;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    transition: background .3s;
  }
  .btn:hover {
    background: #2a5298;
  }

  @media (max-width: 800px) {
    .sidebar { display: none; }
    .main { margin: 0; padding: 20px; }
    form { flex-direction: column; align-items: flex-start; }
  }
</style>
</head>
<body>

<div class="sidebar">
  <div>
    <h2><i class="fas fa-chalkboard-teacher"></i> Mentor Panel</h2>
    <a href="mentor-dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="review-progress.php"><i class="fas fa-tasks"></i> Review Progress</a>
    <a href="provide-feedback.php"><i class="fas fa-comment-dots"></i> Provide Feedback</a>
    <a href="schedule-session.php"><i class="fas fa-calendar-alt"></i> Schedule Session</a>
    <a href="assess-pitch.php"><i class="fas fa-lightbulb"></i> Assess Pitch</a>
  </div>
  <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
  <div class="topbar">
    <h1>Review Student Progress</h1>
    <h3 style="color:#444;">Welcome, <?= $fullname ?> </h3>
  </div>

  <div class="card">
    <form method="get">
      <label for="student_id"><strong>Filter by student:</strong></label>
      <select name="student_id" id="student_id" onchange="this.form.submit()">
        <option value="">-- All Assigned Students --</option>
        <?php while($s = $students_res->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>" <?= ($filter_student && $filter_student==$s['id'])?'selected':'' ?>>
            <?= htmlspecialchars($s['fullname']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </form>

    <?php
    if ($res->num_rows === 0) {
      echo "<p>No progress reports found for your assigned students.</p>";
    } else {
      while ($r = $res->fetch_assoc()) {
        $pid = intval($r['id']);
        $student_name = htmlspecialchars($r['fullname']);
        $text = nl2br(htmlspecialchars($r['progress_text']));
        $percent = intval($r['percent_complete']);
        $date = htmlspecialchars($r['created_at']);
        echo "
        <div class='progress-card'>
          <div style='display:flex;justify-content:space-between;align-items:center'>
            <strong>{$student_name}</strong>
            <small>{$date}</small>
          </div>
          <p style='margin-top:10px'>{$text}</p>
          <div class='bar'><span style='width:{$percent}%'></span></div>
          <p style='margin-top:6px;font-weight:500;'>{$percent}% complete</p>
          <div style='margin-top:10px'>
            <a class='btn' href='provide-feedback.php?student_id={$r['user_id']}&related_type=progress&related_id={$pid}'>Give Feedback</a>
            <a class='btn' href='schedule-session.php?student_id={$r['user_id']}'>Schedule Session</a>
          </div>
        </div>";
      }
    }
    $stmt->close();
    ?>
  </div>
</div>

</body>
</html>
