<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];
$student_id = $user['id'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topic = trim($_POST['topic'] ?? '');
    $date = !empty($_POST['preferred_date']) ? $_POST['preferred_date'] : null;
    $details = trim($_POST['details'] ?? '');

    if ($topic === '') $errors[] = 'Topic required.';

    // Get assigned mentor
    $stmt = $conn->prepare("SELECT mentor_id FROM mentor_student WHERE student_id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $stmt->bind_result($mentor_id);
    if (!$stmt->fetch()) $errors[] = "No mentor assigned. Contact admin.";
    $stmt->close();

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO mentorship_requests (student_id, mentor_id, topic, preferred_date, details, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iisss", $student_id, $mentor_id, $topic, $date, $details);
        if ($stmt->execute()) $success = 'Mentorship request sent successfully.';
        else $errors[] = 'Database error saving request.';
        $stmt->close();
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Request Mentorship</title>
<style>
body{font-family:"Segoe UI",Tahoma,sans-serif;background:#f4f6f9;margin:0}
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
    <a href="dashboard.php" style="color:#fff">Dashboard</a>
</div>

<div class="main">
<div class="card">
<h2>Mentorship Request Form</h2>

<?php if($errors) foreach($errors as $e) echo "<div class='msg err'>".htmlspecialchars($e)."</div>"; ?>
<?php if($success) echo "<div class='msg ok'>".htmlspecialchars($success)."</div>"; ?>

<form method="post" action="">
    <label>Topic</label>
    <input type="text" name="topic" required>

    <label>Preferred date & time</label>
    <input type="datetime-local" name="preferred_date">

    <label>Details</label>
    <textarea name="details" rows="5"></textarea>

    <button type="submit">Request Mentorship</button>
</form>
</div>
</div>
</body>
</html>
