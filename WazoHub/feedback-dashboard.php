<?php
session_start();
require_once "db_connect.php";

// Ensure student is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user']; 
$uid = $user['id'];
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Feedback Dashboard</title>
<style>
body{font-family:"Segoe UI",Taha, sans-serif;margin:0;background:#f4f6f9}
.sidebar{width:220px;position:fixed;left:0;top:0;height:100vh;background:linear-gradient(135deg,#1e3c72,#2a5298);color:#fff;padding:20px}
.sidebar h2{margin-bottom:20px}
.sidebar a{display:block;color:#fff;text-decoration:none;padding:8px 0;margin-bottom:6px;transition:0.3s}
.sidebar a:hover{text-decoration:underline}
.main{margin-left:240px;padding:30px}
.card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 3px 8px rgba(0,0,0,0.08);margin-bottom:12px}
.card strong{color:#1e3c72}
.card em{font-size:12px;color:#666}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Student Panel</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="feedback.php">Your Feedback</a>
</div>

<div class="main">
    <h2>Your Feedback</h2>

    <?php
    // Fetch feedback from mentors who accepted the student
    $stmt = $conn->prepare("
        SELECT f.*, u.fullname AS mentor_name 
        FROM feedback f
        JOIN users u ON f.mentor_id = u.id
        JOIN mentor_student ms ON ms.mentor_id = f.mentor_id AND ms.student_id = f.student_id
        WHERE f.student_id = ? AND ms.status = 'accepted'
        ORDER BY f.created_at DESC
    ");

    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        echo "<div class='card'><p>No feedback yet. Keep engaging with mentors.</p></div>";
    } else {
        while ($row = $res->fetch_assoc()) {
            echo "<div class='card'>
                    <strong>".htmlspecialchars($row['mentor_name'])."</strong> 
                    <em>".htmlspecialchars($row['created_at'])."</em>
                    <div style='margin-top:8px;'>".nl2br(htmlspecialchars($row['feedback_text']))."</div>
                  </div>";
        }
    }

    $stmt->close();
    ?>
</div>

</body>
</html>
