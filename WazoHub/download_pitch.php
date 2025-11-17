<?php
// download_pitch.php
session_start();
require_once "db_connect.php";

// check login (student or mentor or admin) to download - only assigned mentor or the student owner can download
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit(); }

$uid = $_SESSION['user']['id'];
$role = $_SESSION['user']['role'];

if (empty($_GET['id'])) { die("Missing id"); }
$pitch_id = intval($_GET['id']);

// fetch pitch with owner id
$stmt = $conn->prepare("SELECT user_id, filename, mimetype, filedata FROM pitches WHERE id = ?");
$stmt->bind_param("i",$pitch_id);
$stmt->execute(); $stmt->store_result();
if ($stmt->num_rows === 0) { $stmt->close(); die("File not found."); }
$stmt->bind_result($owner_id, $filename, $mimetype, $filedata);
$stmt->fetch();
$stmt->close();

// check access: if role is student -> only owner, if mentor -> only if mentor assigned to that student, if admin -> allow
$allow = false;
if ($role === 'admin') $allow = true;
elseif ($role === 'student' && $uid === intval($owner_id)) $allow = true;
elseif ($role === 'mentor') {
    $v = $conn->prepare("SELECT COUNT(*) FROM mentor_student WHERE mentor_id = ? AND student_id = ?");
    $v->bind_param("ii",$uid,$owner_id); $v->execute(); $v->bind_result($c); $v->fetch(); $v->close();
    if ($c > 0) $allow = true;
}

if (!$allow) die("Access denied.");

// send headers and stream blob
header("Content-Description: File Transfer");
header("Content-Type: " . ($mimetype ?: "application/octet-stream"));
header('Content-Disposition: attachment; filename="'.basename($filename).'"');
header("Content-Length: " . strlen($filedata));
echo $filedata;
exit();
