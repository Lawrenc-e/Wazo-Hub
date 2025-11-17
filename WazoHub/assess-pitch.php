<?php
session_start();
require_once "db_connect.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentor') { header("Location: ../index.php"); exit(); }

$mentor_id = $_SESSION['user']['id'];
$fullname = htmlspecialchars($_SESSION['user']['fullname']);
$errors=[];$success='';

// list pitches uploaded by assigned students (with whether this mentor already assessed each)
$stmt = $conn->prepare("
  SELECT p.id AS pitch_id, p.user_id, p.title, p.filename, p.created_at, u.fullname,
    (SELECT COUNT(*) FROM pitch_assessments pa WHERE pa.pitch_id = p.id AND pa.mentor_id = ?) AS already_assessed
  FROM pitches p
  JOIN mentor_student ms ON p.user_id = ms.student_id
  JOIN users u ON p.user_id = u.id
  WHERE ms.mentor_id = ?
  ORDER BY p.created_at DESC
");
$stmt->bind_param("ii",$mentor_id,$mentor_id);
$stmt->execute(); $res = $stmt->get_result();

// handle assessment POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pitch_id = intval($_POST['pitch_id']);
    $student_id = intval($_POST['student_id']);
    $score = intval($_POST['score']);
    $comments = trim($_POST['comments'] ?? '');

    // ensure student assigned
    $v = $conn->prepare("SELECT COUNT(*) FROM mentor_student WHERE mentor_id = ? AND student_id = ?");
    $v->bind_param("ii",$mentor_id,$student_id); $v->execute(); $v->bind_result($ok); $v->fetch(); $v->close();
    if ($ok == 0) $errors[] = "Student not assigned to you.";
    if ($score < 1 || $score > 10) $errors[] = "Score must be between 1 and 10.";

    if (empty($errors)) {
        $ins = $conn->prepare("INSERT INTO pitch_assessments (mentor_id, student_id, pitch_id, score, comments) VALUES (?,?,?,?,?)");
        $ins->bind_param("iiiis",$mentor_id,$student_id,$pitch_id,$score,$comments);
        if ($ins->execute()) $success = "Pitch assessed successfully.";
        else $errors[] = "DB error saving assessment.";
        $ins->close();
    }
    // refresh list
    $stmt->execute(); $res = $stmt->get_result();
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Assess Pitch</title>
<style>
body{font-family:"Segoe UI",Tahoma,sans-serif;margin:0;background:#f4f6f9}
.sidebar{width:220px;position:fixed;left:0;top:0;height:100vh;background:linear-gradient(135deg,#1e3c72,#2a5298);color:#fff;padding:20px}
.main{margin-left:240px;padding:30px}
.card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 3px 8px rgba(0,0,0,0.08);margin-bottom:20px}
.btn{display:inline-block;padding:8px 10px;background:#1e3c72;color:#fff;border-radius:6px;text-decoration:none}
form select,input,textarea,button{width:100%;padding:10px;margin-bottom:10px;border-radius:6px;border:1px solid #ccc}
button{background:#1e3c72;color:#fff;border:none;padding:12px;border-radius:6px}
.msg{padding:10px;border-radius:6px;margin-bottom:12px}
.err{background:#ffe6e6;color:#7a1a1a}
.ok{background:#e6ffef;color:#0a7a3a}
</style>
</head><body>
<div class="sidebar"><h2>Mentor Panel</h2><a href="mentor-dashboard.php" style="color:#fff">Dashboard</a></div>
<div class="main">
  <div class="card">
    <h2>Assess Student Pitches</h2>
    <?php if($errors) foreach($errors as $e) echo "<div class='msg err'>".htmlspecialchars($e)."</div>"; ?>
    <?php if($success) echo "<div class='msg ok'>".htmlspecialchars($success)."</div>"; ?>

    <?php
    if ($res->num_rows === 0) {
        echo "<p>No pitches uploaded by your assigned students yet.</p>";
    } else {
        while ($p = $res->fetch_assoc()) {
            $pid = intval($p['pitch_id']);
            $student_name = htmlspecialchars($p['fullname']);
            $title = htmlspecialchars($p['title']);
            $filename = htmlspecialchars($p['filename']);
            $created = htmlspecialchars($p['created_at']);
            $assessed = intval($p['already_assessed']);
            echo "<div style='margin-bottom:16px;padding:12px;border-radius:8px;background:#f7fbff;'>";
            echo "<strong>{$title}</strong> by <strong>{$student_name}</strong> <small style='color:#666'> {$created}</small>";
            echo "<div style='margin-top:8px'><a class='btn' href='download_pitch.php?id={$pid}'>Download Pitch</a> ";
            if ($assessed) { echo "<span style='margin-left:8px;color:#666'>Already assessed by you</span>"; }
            echo "</div>";

            if (!$assessed) {
                // assessment form
                echo "<form method='post' style='margin-top:12px;'>";
                echo "<input type='hidden' name='pitch_id' value='{$pid}'>";
                echo "<input type='hidden' name='student_id' value='".intval($p['user_id'])."'>";
                echo "<label>Score (1-10)</label><input type='number' name='score' min='1' max='10' required>";
                echo "<label>Comments</label><textarea name='comments' rows='4'></textarea>";
                echo "<button type='submit'>Submit Assessment</button>";
                echo "</form>";
            }
            echo "</div>";
        }
    }
    ?>
  </div>
</div>
</body></html>
