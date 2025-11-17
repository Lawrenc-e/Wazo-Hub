<?php
session_start();
require_once "db_connect.php";

// Only mentors can approve
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentor') {
    header("Location: index.php");
    exit();
}

$mentor_id = (int) $_SESSION['user']['id'];
$request_id = (int)($_GET['id'] ?? 0);

if ($request_id > 0) {
    // Update the request to accepted and assign mentor
    $stmt = $conn->prepare("UPDATE mentorship_requests SET status='accepted', mentor_id=? WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("ii", $mentor_id, $request_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to dashboard
header("Location: mentor-dashboard.php");
exit();
