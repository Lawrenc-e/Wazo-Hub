<?php
session_start();
require_once "db_connect.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') { header("Location: index.php"); exit(); }
$user = $_SESSION['user']; $uid = $user['id'];
$errors=[];$success='';

if ($_SERVER['REQUEST_METHOD']==='POST'){
    $milestone_id = !empty($_POST['milestone_id']) ? intval($_POST['milestone_id']) : null;
    $text = trim($_POST['progress_text'] ?? '');
    $percent = intval($_POST['percent'] ?? 0);
    if ($text==='') $errors[]='Progress text required.';
    if ($percent<0 || $percent>100) $errors[]='Percent must be 0-100.';
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO progress_reports (user_id,milestone_id,progress_text,percent_complete) VALUES (?,?,?,?)");
        $stmt->bind_param("iisi",$uid,$milestone_id,$text,$percent);
        if ($stmt->execute()) $success='Progress updated.';
        else $errors[]='DB error saving progress.';
        $stmt->close();
    }
}

// fetch your milestones
$ms = $conn->prepare("SELECT id,title FROM milestones WHERE user_id = ? ORDER BY created_at DESC");
$ms->bind_param("i",$uid); $ms->execute(); $mres = $ms->get_result(); $milestones = $mres->fetch_all(MYSQLI_ASSOC); $ms->close();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Update Progress</title>
<style>
body{font-family:"Segoe UI",Tahoma,sans-serif;background:#f4f6f9;margin:0}
.sidebar{width:220px;position:fixed;left:0;top:0;height:100vh;background:linear-gradient(135deg,#1e3c72,#2a5298);color:#fff;padding:20px}
.main{margin-left:240px;padding:30px}
.card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 3px 8px rgba(0,0,0,0.08)}
input,textarea,select{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px}
button{background:#1e3c72;color:#fff;padding:10px 14px;border:none;border-radius:6px;cursor:pointer}
.msg{padding:10px;margin-bottom:10px;border-radius:6px}
.err{background:#ffe6e6;color:#7a1a1a}
.ok{background:#e6ffef;color:#0a7a3a}
</style>
</head>
<body>
  <div class="sidebar"><h2>Student Panel</h2><a href="dashboard.php" style="color:#fff">Dashboard</a></div>
  <div class="main">
    <div class="card">
      <h2>Progress Update Form</h2>
      <?php if($errors) foreach($errors as $e) echo "<div class='msg err'>".htmlspecialchars($e)."</div>"; ?>
      <?php if($success) echo "<div class='msg ok'>".htmlspecialchars($success)."</div>"; ?>
      <form method="post" action="">
        <label>Related Milestone (optional)</label>
        <select name="milestone_id">
          <option value="">-- none --</option>
          <?php foreach($milestones as $m) echo "<option value='".intval($m['id'])."'>".htmlspecialchars($m['title'])."</option>"; ?>
        </select>
        <label>Progress description</label>
        <textarea name="progress_text" rows="6" required></textarea>
        <label>Percent complete</label>
        <input type="number" name="percent" min="0" max="100" value="0">
        <button type="submit">Submit Progress</button>
      </form>
    </div>
  </div>
</body>
</html>
